<?php

namespace App\Http\Controllers;

use App\Models\Situation;
use App\Models\MonthlyBudget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\DepositHistory;
use Illuminate\Support\Facades\DB; // Ajoutez en haut si nécessaire

class SituationController extends Controller
{
    public function dashboard()
    {
        $currentMonth = date('n');
        $currentYear = date('Y');

        return redirect()->route('situations.index', [
            'month' => $currentMonth,
            'year' => $currentYear
        ]);
    }

    public function index(Request $request)
    {
        $month = $request->get('month', date('n'));
        $year = $request->get('year', date('Y'));

        $userId = Auth::id();

        // Récupérer ou créer le budget du mois
        $budget = MonthlyBudget::firstOrCreate(
            [
                'user_id' => $userId,
                'month' => $month,
                'year' => $year
            ],
            ['deposited_amount' => 0]
        );

        // Récupérer les situations du mois
        $situations = Situation::where('user_id', $userId)
            ->where('month', $month)
            ->where('year', $year)
            ->orderBy('created_at', 'asc')
            ->get();

        $totalExpenses = $situations->sum('amount');
        $remainingBalance = $budget->deposited_amount - $totalExpenses;

        // Liste des mois pour le sélecteur
        $months = [
            1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
            5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
            9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
        ];

        return view('situations.index', compact(
            'situations', 'budget', 'totalExpenses', 'remainingBalance',
            'month', 'year', 'months'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer',
            'nature' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0'
        ]);

        $validated['user_id'] = Auth::id();

        Situation::create($validated);

        return redirect()->route('situations.index', [
            'month' => $validated['month'],
            'year' => $validated['year']
        ])->with('success', 'Dépense ajoutée avec succès !');
    }

    public function updateDeposit(Request $request)
    {
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer',
            'additional_amount' => 'required|numeric|min:0',
            'note' => 'nullable|string|max:255'
        ]);

        $budget = MonthlyBudget::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'month' => $validated['month'],
                'year' => $validated['year']
            ],
            ['deposited_amount' => 0]
        );

        // Ajouter l'historique
        DepositHistory::create([
            'user_id' => Auth::id(),
            'monthly_budget_id' => $budget->id,
            'amount' => $validated['additional_amount'],
            'note' => $validated['note'] ?? null
        ]);

        $budget->deposited_amount += $validated['additional_amount'];
        $budget->save();

        return redirect()->route('situations.index', [
            'month' => $validated['month'],
            'year' => $validated['year']
        ])->with('success', 'Solde déposé mis à jour avec succès !');
    }

    public function destroy(Situation $situation)
    {
        $month = $situation->month;
        $year = $situation->year;

        $situation->delete();

        return redirect()->route('situations.index', [
            'month' => $month,
            'year' => $year
        ])->with('success', 'Dépense supprimée avec succès !');
    }

    public function edit(Situation $situation)
    {
        // Vérifier que l'utilisateur est propriétaire
        if ($situation->user_id !== Auth::id()) {
            abort(403);
        }

        return response()->json($situation);
    }

    public function update(Request $request, Situation $situation)
    {
        if ($situation->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'nature' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0'
        ]);

        $situation->update($validated);

        return redirect()->route('situations.index', [
            'month' => $situation->month,
            'year' => $situation->year
        ])->with('success', 'Dépense modifiée avec succès !');
    }





    public function exportPdf($month, $year)
    {
        $userId = Auth::id();

        $budget = MonthlyBudget::where('user_id', $userId)
            ->where('month', $month)
            ->where('year', $year)
            ->first();

        $situations = Situation::where('user_id', $userId)
            ->where('month', $month)
            ->where('year', $year)
            ->orderBy('created_at', 'desc')
            ->get();

        $totalExpenses = $situations->sum('amount');
        $remainingBalance = $budget ? $budget->deposited_amount - $totalExpenses : -$totalExpenses;

        $months = [
            1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
            5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
            9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
        ];

        $pdf = Pdf::loadView('exports.situations-pdf', compact(
            'situations', 'budget', 'totalExpenses', 'remainingBalance',
            'month', 'year', 'months'
        ));

        return $pdf->download("situations_{$months[$month]}_{$year}.pdf");
    }


    // app/Http/Controllers/SituationController.php
// Ajouter cette méthode

    public function getHistory($month, $year)
    {
        $userId = Auth::id();

        $budget = MonthlyBudget::where('user_id', $userId)
            ->where('month', $month)
            ->where('year', $year)
            ->first();

        if (!$budget) {
            return response()->json([]);
        }

        $histories = DepositHistory::where('monthly_budget_id', $budget->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($history) {
                return [
                    'id' => $history->id,
                    'amount' => $history->amount,
                    'note' => $history->note,
                    'date' => $history->created_at->format('d/m/Y H:i'),
                    'formatted_amount' => number_format($history->amount, 0, ',', ' ') . ' FCFA'
                ];
            });

        return response()->json($histories);
    }


    public function resetDeposit(Request $request)
    {
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer',
        ]);

        $budget = MonthlyBudget::where('user_id', Auth::id())
            ->where('month', $validated['month'])
            ->where('year', $validated['year'])
            ->first();

        if ($budget) {
            // Enregistrer dans l'historique le montant retiré
            if ($budget->deposited_amount > 0) {
                DepositHistory::create([
                    'user_id' => Auth::id(),
                    'monthly_budget_id' => $budget->id,
                    'amount' => -$budget->deposited_amount, // Montant négatif pour indiquer un retrait
                    'note' => 'VIDAGE DU SOLDE - Réinitialisation'
                ]);
            }

            $budget->deposited_amount = 0;
            $budget->save();

            return redirect()->route('situations.index', [
                'month' => $validated['month'],
                'year' => $validated['year']
            ])->with('success', 'Le solde déposé a été vidé avec succès !');
        }

        return redirect()->route('situations.index', [
            'month' => $validated['month'],
            'year' => $validated['year']
        ])->with('error', 'Aucun solde trouvé pour ce mois.');
    }
}
