<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport des situations - {{ $months[$month] }} {{ $year }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
        }
        .summary {
            margin-bottom: 30px;
            padding: 15px;
            background: #f5f5f5;
            border-radius: 5px;
        }
        .summary table {
            width: 100%;
        }
        .summary td {
            padding: 5px;
        }
        .summary .label {
            font-weight: bold;
            width: 150px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .total {
            font-weight: bold;
            background-color: #f9f9f9;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #666;
        }
        .amount-positive {
            color: green;
        }
        .amount-negative {
            color: red;
        }
    </style>
</head>
<body>
<div class="header">
    <h1>Rapport des situations mensuelles</h1>
    <p>{{ $months[$month] }} {{ $year }}</p>
</div>

<div class="summary">
    <table>
        <tr>
            <td class="label">Solde déposé :</td>
            <td class="amount-positive">{{ number_format($budget ? $budget->deposited_amount : 0, 0, ',', ' ') }} FCFA</td>
        </tr>
        <tr>
            <td class="label">Total dépenses :</td>
            <td class="amount-negative">{{ number_format($totalExpenses, 0, ',', ' ') }} FCFA</td>
        </tr>
        <tr>
            <td class="label">Solde restant :</td>
            <td class="{{ $remainingBalance >= 0 ? 'amount-positive' : 'amount-negative' }}">
                {{ number_format($remainingBalance, 0, ',', ' ') }} FCFA
            </td>
        </tr>
    </table>
</div>

<h3>Liste des dépenses</h3>
@if($situations->count() > 0)
    <table>
        <thead>
        <tr>
            <th>Date</th>
            <th>Nature</th>
            <th>Montant (FCFA)</th>
        </tr>
        </thead>
        <tbody>
        @foreach($situations as $situation)
            <tr>
                <td>{{ $situation->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $situation->nature }}</td>
                <td class="amount-negative">{{ number_format($situation->amount, 0, ',', ' ') }}</td>
            </tr>
        @endforeach
        <tr class="total">
            <td colspan="2"><strong>Total</strong></td>
            <td><strong>{{ number_format($totalExpenses, 0, ',', ' ') }} FCFA</strong></td>
        </tr>
        </tbody>
    </table>
@else
    <p>Aucune dépense enregistrée pour ce mois.</p>
@endif

<div class="footer">
    <p>Document généré le {{ date('d/m/Y H:i') }}</p>
    <p>Plateforme de gestion des situations</p>
</div>
</body>
</html>
