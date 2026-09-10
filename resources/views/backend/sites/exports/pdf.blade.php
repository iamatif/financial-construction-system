@php $tz = \App\Models\AppSetting::get('timezone', 'Asia/Karachi'); @endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Sites Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 13px; color: #333; }
        h1 { margin: 0 0 4px; font-size: 22px; }
        .meta { color: #666; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; font-size: 12px; }
        th { background: #f0f0f0; }
        .right { text-align: right; }
        .text-center { text-align: center; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 11px; color: #fff; }
        .b-active { background: #198754; } .b-on-hold { background: #ffc107; color: #333; } .b-completed { background: #0dcaf0; } .b-pending { background: #6c757d; }
    </style>
</head>
<body>
    <h1>Site Report</h1>
    <div class="meta">Generated on: {{ now()->setTimezone($tz)->format('d M Y, h:i A') }} &nbsp;|&nbsp; Currency: {{ $currency }}</div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Site Name</th>
                <th>Location</th>
                <th>Status</th>
                <th class="right">Total Budget</th>
                <th class="right">Spent</th>
                <th class="right">Utilization</th>
                <th>Start</th>
                <th>End</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sites as $site)
            <tr>
                <td>{{ $site->id }}</td>
                <td>{{ $site->name }}</td>
                <td>{{ $site->location ?? '—' }}</td>
                <td><span class="badge b-{{ $site->status }}">{{ ucfirst($site->status) }}</span></td>
                <td class="right">{{ $currency }} {{ number_format($site->total_budget, 2) }}</td>
                <td class="right">{{ $currency }} {{ number_format($site->total_spent, 2) }}</td>
                <td class="right">{{ $site->budget_utilization }}%</td>
                <td>{{ $site->start_date ? $site->start_date->format('d M Y') : '—' }}</td>
                <td>{{ $site->end_date ? $site->end_date->format('d M Y') : '—' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
