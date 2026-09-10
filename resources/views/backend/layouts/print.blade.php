<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <style>
        body { font-family: Arial, DejaVu Sans, sans-serif; font-size: 12px; color: #222; margin: 0; padding: 0; }
        .report-head { border-bottom: 2px solid #333; padding-bottom: 10px; margin-bottom: 16px; }
        .report-head h1 { margin: 0 0 4px; font-size: 20px; }
        .report-head .meta { font-size: 11px; color: #555; }

        table { width: 100%; border-collapse: collapse; }
        td, th { border: 1px solid #ccc; padding: 5px 7px; font-size: 11px; text-align: left; }
        th { background: #f0f0f0; font-weight: bold; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .text-success { color: #1a7f37; }
        .text-danger { color: #c62828; }
        .text-primary { color: #1565c0; }
        .fw-bold { font-weight: bold; }
        .table-dark th { background: #333; color: #fff; }
        .table-secondary td { background: #f5f5f5; }
        .border { border: 1px solid #ddd; }
        .rounded { border-radius: 4px; }
        .p-2 { padding: 4px; }
        .text-center { text-align: center; }
        .mt-4 { margin-top: 16px; }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
