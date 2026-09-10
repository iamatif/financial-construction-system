@php $tz = \App\Models\AppSetting::get('timezone', 'Asia/Karachi'); @endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $account->account_name }} — Ledger</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; color: #333; }
        h1 { margin: 0 0 4px; font-size: 22px; }
        .meta { color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; font-size: 12px; }
        th { background: #f0f0f0; }
        .right { text-align: right; }
        .opening { background: #f7f7f7; font-weight: bold; }
    </style>
</head>
<body>
    <h1>Account Ledger</h1>
    <div class="meta">
        {{ $account->account_name }} ({{ ucfirst($account->type) }}){{ $account->account_no ? ' — ' . $account->account_no : '' }}
        <br>Generated on: {{ now()->setTimezone($tz)->format('d M Y, h:i A') }} &nbsp;|&nbsp;
        Currency: {{ $currency }} &nbsp;|&nbsp; Closing Balance: {{ $currency }} {{ number_format($account->current_balance, 2) }}
    </div>

    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Ref #</th>
                <th>Description</th>
                <th class="right">Money In (Rs)</th>
                <th class="right">Money Out (Rs)</th>
                <th class="right">Balance (Rs)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $t)
            <tr class="{{ $t->type === 'opening' ? 'opening' : '' }}">
                <td>{{ $t->date }}</td>
                <td>{{ ucfirst($t->type) }}</td>
                <td>{{ $t->ref }}</td>
                <td>{{ $t->description }}</td>
                <td class="right">{{ $t->credit > 0 ? number_format($t->credit, 2) : '—' }}</td>
                <td class="right">{{ $t->debit > 0 ? number_format($t->debit, 2) : '—' }}</td>
                <td class="right">{{ number_format($t->balance, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
