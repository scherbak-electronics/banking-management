<!doctype html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <style>
        @page { margin: 32px; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 10px; color: #111827; }
        h1 { font-size: 18px; margin: 0 0 16px; }
        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        th, td { border: 1px solid #cbd5e1; padding: 6px; vertical-align: top; }
        th { background: #e2e8f0; }
        .amount { text-align: right; white-space: nowrap; }
        .notice { margin-top: 16px; font-size: 8px; color: #475569; }
    </style>
</head>
<body>
<h1>ЗВЕДЕНИЙ ЗВІТ</h1>
<table>
    <thead><tr><th>Власник</th><th>ІПН</th><th>Контрагент</th><th>ЄДРПОУ</th><th>Валюта</th><th>Кількість</th><th>Надходження</th><th>Списання</th><th>Чистий оборот</th></tr></thead>
    <tbody>
    @foreach ($summary as $row)
        <tr>
            <td>{{ $row['account_owner'] }}</td><td>{{ $row['owner_tin'] }}</td><td>{{ $row['name'] }}</td><td>{{ $row['edrpou'] }}</td><td>{{ $row['currency'] }}</td><td>{{ $row['count'] }}</td>
            <td class="amount">{{ number_format($row['income'], 2, ',', ' ') }}</td>
            <td class="amount">{{ number_format($row['expense'], 2, ',', ' ') }}</td>
            <td class="amount">{{ number_format($row['net'], 2, ',', ' ') }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
<p class="notice">Документ сформовано автоматично на підставі даних Monobank API. Не є офіційною банківською випискою.</p>
</body>
</html>
