<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 24px; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 9px; color: #111827; }
        h1 { font-size: 16px; margin: 0 0 12px; }
        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        th, td { border: 1px solid #cbd5e1; padding: 4px; vertical-align: top; }
        th { background: #e2e8f0; }
        .amount { text-align: right; white-space: nowrap; }
        .notice { margin-top: 14px; font-size: 8px; color: #475569; }
    </style>
</head>
<body>
<h1>{{ $title }}</h1>
<table>
    <thead><tr><th>Дата</th><th>Власник</th><th>ІПН</th><th>Контрагент</th><th>ЄДРПОУ</th><th>Призначення</th><th>Надходження</th><th>Списання</th><th>Валюта</th></tr></thead>
    <tbody>
    @foreach ($transactions as $transaction)
        <tr>
            <td>{{ $transaction->occurred_at->format('d.m.Y H:i') }}</td>
            <td>{{ $transaction->bankAccount->client->name }}</td>
            <td>{{ $transaction->bankAccount->client->tin }}</td>
            <td>{{ $transaction->counterparty_name }}</td>
            <td>{{ $transaction->counterparty_edrpou }}</td>
            <td>{{ $transaction->description }}</td>
            <td class="amount">{{ $transaction->amount_minor > 0 ? number_format($transaction->amount_minor / 100, 2, ',', ' ') : '' }}</td>
            <td class="amount">{{ $transaction->amount_minor < 0 ? number_format(abs($transaction->amount_minor) / 100, 2, ',', ' ') : '' }}</td>
            <td>{{ $transaction->currency_code }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
<p class="notice">Документ сформовано автоматично на підставі даних Monobank API. Не є офіційною банківською випискою.</p>
</body>
</html>
