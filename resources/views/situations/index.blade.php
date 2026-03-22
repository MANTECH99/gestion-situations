{{-- resources/views/situations/index.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 py-6">
        <!-- Messages de succès -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <!-- Sélecteur de mois -->
        <div class="bg-white rounded-lg shadow p-4 mb-4">
            <div class="flex items-center justify-between">
                <a href="{{ route('situations.index', ['month' => $month == 1 ? 12 : $month-1, 'year' => $month == 1 ? $year-1 : $year]) }}"
                   class="text-blue-600 text-2xl">
                    <i class="fas fa-chevron-left"></i>
                </a>

                <form method="GET" action="{{ route('situations.index') }}" class="flex-1 mx-4">
                    <select name="month" onchange="this.form.submit()"
                            class="w-full px-3 py-2 border rounded-lg text-center">
                        @foreach($months as $key => $name)
                            <option value="{{ $key }}" {{ $month == $key ? 'selected' : '' }}>
                                {{ $name }} {{ $year }}
                            </option>
                        @endforeach
                    </select>
                    <input type="hidden" name="year" value="{{ $year }}">
                </form>

                <a href="{{ route('situations.index', ['month' => $month == 12 ? 1 : $month+1, 'year' => $month == 12 ? $year+1 : $year]) }}"
                   class="text-blue-600 text-2xl">
                    <i class="fas fa-chevron-right"></i>
                </a>
            </div>

        </div>

        <!-- Cartes des soldes -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg shadow p-4 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-90">Solde déposé</p>
                        <p class="text-2xl font-bold">{{ number_format($budget->deposited_amount, 0, ',', ' ') }} FCFA</p>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="openDepositModal()" class="bg-white text-blue-600 px-3 py-1 rounded text-sm">
                            <i class="fas fa-plus"></i> Ajouter
                        </button>
                        <!-- NOUVEAU BOUTON VIDER -->
                        <button onclick="openResetModal()" class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                        <button onclick="openHistoryModal()" class="bg-white text-blue-600 px-3 py-1 rounded text-sm">
                            <i class="fas fa-history"></i>
                        </button>
                    </div>
                </div>
            </div>
            <!-- Modal Confirmation Vider Solde -->
            <div id="resetModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
                <div class="bg-white rounded-lg max-w-md w-full">
                    <div class="p-4 border-b">
                        <h3 class="text-lg font-semibold">Vider le solde déposé</h3>
                    </div>
                    <div class="p-4">
                        <div class="mb-4">
                            <p class="text-gray-700 mb-2">Êtes-vous sûr de vouloir vider le solde déposé du mois de <strong>{{ $months[$month] }} {{ $year }}</strong> ?</p>
                            <p class="text-sm text-red-600">⚠️ Cette action est irréversible !</p>
                            <p class="text-sm text-gray-500 mt-2">Le solde actuel de <strong>{{ number_format($budget->deposited_amount, 0, ',', ' ') }} FCFA</strong> sera remis à zéro.</p>
                        </div>
                        <form action="{{ route('situations.reset-deposit') }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="hidden" name="month" value="{{ $month }}">
                            <input type="hidden" name="year" value="{{ $year }}">
                            <button type="button" onclick="closeResetModal()"
                                    class="flex-1 px-4 py-2 border rounded-lg hover:bg-gray-50">
                                Annuler
                            </button>
                            <button type="submit"
                                    class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                                <i class="fas fa-trash-alt mr-1"></i> Vider
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-lg shadow p-4 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm opacity-90">Solde restant</p>
                        <p class="text-2xl font-bold">{{ number_format($remainingBalance, 0, ',', ' ') }} FCFA</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('situations.export', ['month' => $month, 'year' => $year]) }}"
                           class="bg-white text-blue-600 px-3 py-1 rounded text-sm">
                            <i class="fas fa-file-pdf"></i> Exporter PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des situations -->
        <div class="bg-white rounded-lg shadow">
            <div class="flex justify-between items-center p-4 border-b">
                <h2 class="text-lg font-semibold">Dépenses du mois</h2>
                <button onclick="openAddSituationModal()"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-blue-700">
                    <i class="fas fa-plus"></i> Ajouter
                </button>
            </div>

            @if($situations->count() > 0)
                <div class="divide-y">
                    @foreach($situations as $situation)
                        <div class="p-4 flex justify-between items-center hover:bg-gray-50">
                            <div class="flex-1 min-w-0">
                                <!-- Texte tronqué avec points de suspension -->
                                <p class="font-medium line-clamp-2 break-words">
                                    {{ Str::limit($situation->nature, 19) }}
                                </p>
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $situation->created_at->format('d/m/Y H:i') }}
                                </p>
                                <button onclick='viewSituationDetails({{ $situation->id }}, {{ json_encode($situation->nature) }}, "{{ number_format($situation->amount, 0, ',', ' ') }} FCFA", "{{ $situation->created_at->format('d/m/Y H:i') }}")'
                                        class="text-blue-500 text-xs mt-1 hover:text-blue-700 inline-flex items-center">
                                    <i class="fas fa-eye mr-1"></i> Voir plus
                                </button>
                            </div>
                            <div class="flex items-center gap-3 flex-shrink-0 ml-2">
            <span class="font-semibold text-red-600 whitespace-nowrap">
                -{{ number_format($situation->amount, 0, ',', ' ') }} FCFA
            </span>
                                <button onclick="editSituation({{ $situation->id }})"
                                        class="text-blue-500 hover:text-blue-700">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteSituation({{ $situation->id }})"
                                        class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="p-4 border-t bg-gray-50">
                    <div class="flex justify-between font-semibold">
                        <span>Total dépenses</span>
                        <span class="text-red-600">{{ number_format($totalExpenses, 0, ',', ' ') }} FCFA</span>
                    </div>
                </div>
            @else
                <div class="p-8 text-center text-gray-500">
                    <i class="fas fa-receipt text-4xl mb-2"></i>
                    <p>Aucune dépense enregistrée pour ce mois</p>
                    <p class="text-sm">Cliquez sur "Ajouter" pour commencer</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Historique des dépôts -->
    <div id="historyModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg max-w-md w-full max-h-[80vh] overflow-y-auto">
            <div class="p-4 border-b sticky top-0 bg-white">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold">Historique des dépôts</h3>
                    <button onclick="closeHistoryModal()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            <div class="p-4">
                @php
                    $deposits = App\Models\DepositHistory::where('monthly_budget_id', $budget->id)
                                ->orderBy('created_at', 'desc')
                                ->get();
                @endphp

                @if($deposits->count() > 0)
                    <div class="space-y-3">
                        @foreach($deposits as $deposit)
                            <div class="border rounded-lg p-3">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <p class="font-semibold text-green-600">
                                            +{{ number_format($deposit->amount, 0, ',', ' ') }} FCFA
                                        </p>
                                        @if($deposit->note)
                                            <p class="text-sm text-gray-600 mt-1">{{ $deposit->note }}</p>
                                        @endif
                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $deposit->created_at->format('d/m/Y H:i') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-history text-4xl mb-2"></i>
                        <p>Aucun historique de dépôt</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal Voir les détails de la situation -->
    <div id="viewSituationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg max-w-md w-full">
            <div class="p-4 border-b">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold">Détails de la dépense</h3>
                    <button onclick="closeViewModal()" class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            <div class="p-4">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nature</label>
                    <div class="bg-gray-50 rounded-lg p-3 break-words">
                        <p id="view_nature" class="text-gray-800"></p>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Montant</label>
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p id="view_amount" class="text-red-600 font-semibold text-lg"></p>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date d'ajout</label>
                    <div class="bg-gray-50 rounded-lg p-3">
                        <p id="view_date" class="text-gray-600"></p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button onclick="closeViewModal()"
                            class="flex-1 px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700">
                        Fermer
                    </button>
                    <button onclick="editFromView()"
                            class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        <i class="fas fa-edit"></i> Modifier
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Modifier dépense -->
    <div id="editSituationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg max-w-md w-full">
            <div class="p-4 border-b">
                <h3 class="text-lg font-semibold">Modifier la dépense</h3>
            </div>
            <form id="editForm" method="POST" class="p-4">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Nature de la dépense</label>
                    <textarea id="edit_nature" name="nature" required rows="3"
                              class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Montant (FCFA)</label>
                    <input type="number" id="edit_amount" name="amount" required step="0.01" min="0"
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex gap-2">
                    <button type="button" onclick="closeEditModal()"
                            class="flex-1 px-4 py-2 border rounded-lg hover:bg-gray-50">
                        Annuler
                    </button>
                    <button type="submit"
                            class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Modifier
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Ajouter dépense -->
    <div id="addSituationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg max-w-md w-full">
            <div class="p-4 border-b">
                <h3 class="text-lg font-semibold">Ajouter une dépense</h3>
            </div>
            <form action="{{ route('situations.store') }}" method="POST" class="p-4">
                @csrf
                <input type="hidden" name="month" value="{{ $month }}">
                <input type="hidden" name="year" value="{{ $year }}">

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Nature de la dépense</label>
                    <textarea name="nature" required rows="3"
                              class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Décrivez la dépense..."></textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Montant (FCFA)</label>
                    <input type="number" name="amount" required step="0.01" min="0"
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="flex gap-2">
                    <button type="button" onclick="closeAddSituationModal()"
                            class="flex-1 px-4 py-2 border rounded-lg hover:bg-gray-50">
                        Annuler
                    </button>
                    <button type="submit"
                            class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Ajouter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Ajouter solde -->
    <div id="depositModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-lg max-w-md w-full">
            <div class="p-4 border-b">
                <h3 class="text-lg font-semibold">Ajouter au solde déposé</h3>
            </div>
            <form action="{{ route('situations.update-deposit') }}" method="POST" class="p-4">
                @csrf
                <input type="hidden" name="month" value="{{ $month }}">
                <input type="hidden" name="year" value="{{ $year }}">

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Montant à ajouter (FCFA)</label>
                    <input type="number" name="additional_amount" required step="0.01" min="0"
                           class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2">Note (optionnelle)</label>
                    <textarea name="note" rows="2"
                              class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Ex: Dépôt Wave, Virement bancaire..."></textarea>
                </div>

                <div class="flex gap-2">
                    <button type="button" onclick="closeDepositModal()"
                            class="flex-1 px-4 py-2 border rounded-lg hover:bg-gray-50">
                        Annuler
                    </button>
                    <button type="submit"
                            class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Ajouter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Formulaire de suppression -->
    <form id="delete-form" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>

    <script>
        let currentViewSituationId = null;
        let currentViewSituationNature = null;
        let currentViewSituationAmount = null;
        let currentViewSituationDate = null;

        function viewSituationDetails(id, nature, amount, date) {
            currentViewSituationId = id;
            currentViewSituationNature = nature;
            currentViewSituationAmount = amount;
            currentViewSituationDate = date;

            // Afficher le texte COMPLET dans le modal
            document.getElementById('view_nature').innerText = nature;
            document.getElementById('view_amount').innerHTML = amount;
            document.getElementById('view_date').innerText = date;

            document.getElementById('viewSituationModal').classList.remove('hidden');
            document.getElementById('viewSituationModal').classList.add('flex');
        }

        function closeViewModal() {
            document.getElementById('viewSituationModal').classList.add('hidden');
            document.getElementById('viewSituationModal').classList.remove('flex');
        }

        // Fonction pour réinitialiser complètement (appelée quand nécessaire)
        function resetViewData() {
            currentViewSituationId = null;
            currentViewSituationNature = null;
            currentViewSituationAmount = null;
            currentViewSituationDate = null;
        }

        function editFromView() {
            if (currentViewSituationId) {
                // Sauvegarder l'ID dans une variable locale avant de fermer le modal
                var idToEdit = currentViewSituationId;
                // Fermer le modal (sans réinitialiser)
                closeViewModal();
                // Appeler editSituation avec l'ID sauvegardé
                editSituation(idToEdit);
                // Réinitialiser après l'appel
                resetViewData();
            } else {
                console.error('Aucune situation sélectionnée');
            }
        }

        function openAddSituationModal() {
            document.getElementById('addSituationModal').classList.remove('hidden');
            document.getElementById('addSituationModal').classList.add('flex');
        }

        function closeAddSituationModal() {
            document.getElementById('addSituationModal').classList.add('hidden');
            document.getElementById('addSituationModal').classList.remove('flex');
        }

        function openDepositModal() {
            document.getElementById('depositModal').classList.remove('hidden');
            document.getElementById('depositModal').classList.add('flex');
        }

        function closeDepositModal() {
            document.getElementById('depositModal').classList.add('hidden');
            document.getElementById('depositModal').classList.remove('flex');
        }

        function openHistoryModal() {
            document.getElementById('historyModal').classList.remove('hidden');
            document.getElementById('historyModal').classList.add('flex');
        }

        function closeHistoryModal() {
            document.getElementById('historyModal').classList.add('hidden');
            document.getElementById('historyModal').classList.remove('flex');
        }

        function deleteSituation(id) {
            if (confirm('Êtes-vous sûr de vouloir supprimer cette dépense ?')) {
                const form = document.getElementById('delete-form');
                form.action = '/situations/' + id;
                form.submit();
            }
        }

        let currentEditId = null;

        function editSituation(id) {
            currentEditId = id;
            fetch('/situations/' + id + '/edit')
                .then(function(response) {
                    return response.json();
                })
                .then(function(data) {
                    document.getElementById('edit_nature').value = data.nature;
                    document.getElementById('edit_amount').value = data.amount;
                    var form = document.getElementById('editForm');
                    form.action = '/situations/' + id;
                    document.getElementById('editSituationModal').classList.remove('hidden');
                    document.getElementById('editSituationModal').classList.add('flex');
                })
                .catch(function(error) {
                    console.error('Erreur:', error);
                });
        }

        function closeEditModal() {
            document.getElementById('editSituationModal').classList.add('hidden');
            document.getElementById('editSituationModal').classList.remove('flex');
            currentEditId = null;
        }

        // Fermer les modals en cliquant en dehors
        window.onclick = function(event) {
            var addModal = document.getElementById('addSituationModal');
            var depositModal = document.getElementById('depositModal');
            var historyModal = document.getElementById('historyModal');
            var editModal = document.getElementById('editSituationModal');
            var viewModal = document.getElementById('viewSituationModal');
            var resetModal = document.getElementById('resetModal'); // AJOUTER

            if (event.target === addModal) {
                closeAddSituationModal();
            }
            if (event.target === depositModal) {
                closeDepositModal();
            }
            if (event.target === historyModal) {
                closeHistoryModal();
            }
            if (event.target === editModal) {
                closeEditModal();
            }
            if (event.target === viewModal) {
                closeViewModal();
            }
            if (event.target === resetModal) { // AJOUTER
                closeResetModal();
            }
        }

        function openResetModal() {
            document.getElementById('resetModal').classList.remove('hidden');
            document.getElementById('resetModal').classList.add('flex');
        }

        function closeResetModal() {
            document.getElementById('resetModal').classList.add('hidden');
            document.getElementById('resetModal').classList.remove('flex');
        }
    </script>
@endsection
