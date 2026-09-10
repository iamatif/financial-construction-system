@extends($print ? 'backend.layouts.print' : 'backend.layouts.master')

@section('title', 'Machinery Hourly Report')

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if(!$print)
        $('#btnPrint').on('click', function () { window.print(); });
        $('#btnApply').on('click', function () {
            var url = "{{ route('reports.machinery') }}";
            url += '?site_id=' + ($('#site_id').val() || '') + '&from=' + ($('#from').val() || '') + '&to=' + ($('#to').val() || '');
            window.location = url;
        });
        @endif
    });
</script>
@endsection

@section('content')
@php
    $qs = '?site_id=' . ($siteId ?? '');
    if ($from) $qs .= '&from=' . urlencode($from);
    if ($to) $qs .= '&to=' . urlencode($to);
@endphp
<div class="card">
    @if(!$print)
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 no-print">
        <div>
            <h5 class="card-title mb-0">Machinery Hourly Report</h5>
            <small class="text-muted">Hours worked &amp; cost per machine</small>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <div class="input-group input-group-sm" style="max-width:260px">
                <select id="site_id" class="form-select form-select-sm">
                    <option value="">All Sites</option>
                    @foreach(\App\Models\Site::orderBy('name')->get() as $s)
                        <option value="{{ $s->id }}" {{ ($siteId ?? null) == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="input-group input-group-sm" style="max-width:230px">
                <input type="date" class="form-control form-control-sm" id="from" value="{{ $from ?? '' }}">
                <input type="date" class="form-control form-control-sm" id="to" value="{{ $to ?? '' }}">
                <button class="btn btn-outline-secondary btn-sm" id="btnApply"><i class="icon-base ti tabler-filter"></i></button>
            </div>
            <button class="btn btn-outline-primary btn-sm" id="btnPrint"><i class="icon-base ti tabler-printer me-1"></i>Print</button>
            <a class="btn btn-outline-success btn-sm" href="{{ route('reports.export', ['machinery', 'pdf']) }}{{ $qs }}"><i class="icon-base ti tabler-file-download me-1"></i>PDF</a>
            <a class="btn btn-outline-danger btn-sm" href="{{ route('reports.export', ['machinery', 'excel']) }}{{ $qs }}"><i class="icon-base ti tabler-table me-1"></i>Excel</a>
        </div>
    </div>

    <div class="card-body border-bottom no-print">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto"><label class="form-label mb-0">Site (Optional)</label></div>
            <div class="col-md-3">
                <select name="site_id" class="form-select form-select-sm">
                    <option value="">All Sites</option>
                    @foreach(\App\Models\Site::orderBy('name')->get() as $s)
                        <option value="{{ $s->id }}" {{ ($siteId ?? null) == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto"><label class="form-label mb-0">From</label></div>
            <div class="col-md-2"><input type="date" name="from" value="{{ $from }}" class="form-control form-control-sm"></div>
            <div class="col-auto"><label class="form-label mb-0">To</label></div>
            <div class="col-md-2"><input type="date" name="to" value="{{ $to }}" class="form-control form-control-sm"></div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><i class="icon-base ti tabler-filter me-1"></i>Filter</button></div>
            <div class="col-auto"><a href="{{ route('reports.machinery') }}" class="btn btn-outline-secondary btn-sm">Reset</a></div>
        </form>
    </div>
    @endif

    @if($print)
    <div class="report-head">
        <h1>Machinery Hourly Report</h1>
        <div class="meta">Site: {{ $siteId ? (\App\Models\Site::find($siteId)->name ?? 'All') : 'All Sites' }} &nbsp;|&nbsp;
            From: {{ $from ?: 'Start' }} &nbsp;To: {{ $to ?: 'End' }} &nbsp;|&nbsp; Generated: {{ now()->format('d M Y, h:i A') }}</div>
    </div>
    @endif

    <div class="card-body">
        <div class="row g-3 mb-4">
            <div class="col-md-6"><div class="border rounded p-2 text-center"><div class="text-muted small">Total Hours</div><h6 class="mb-0 fw-bold">{{ number_format($totals->hours, 2) }}</h6></div></div>
            <div class="col-md-6"><div class="border rounded p-2 text-center"><div class="text-muted small">Total Cost</div><h6 class="mb-0 fw-bold text-danger">{{ $currency }} {{ number_format($totals->amount, 2) }}</h6></div></div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Machine</th>
                        <th>Owner</th>
                        <th>Vehicle No</th>
                        <th class="text-end">Rate ({{ $currency }})</th>
                        <th class="text-end">Logs</th>
                        <th class="text-end">Total Hours</th>
                        <th class="text-end">Total Cost ({{ $currency }})</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($machines as $m)
                        <tr>
                            <td class="fw-semibold">{{ $m->name }}</td>
                            <td>{{ $m->owner ?: '—' }}</td>
                            <td>{{ $m->vehicle ?: '—' }}</td>
                            <td class="text-end">{{ number_format($m->rate, 2) }}</td>
                            <td class="text-end">{{ $m->count }}</td>
                            <td class="text-end">{{ number_format($m->hours, 2) }}</td>
                            <td class="text-end fw-semibold">{{ $currency }} {{ number_format($m->amount, 2) }}</td>
                        </tr>
                        @if($m->bySite->isNotEmpty())
                            <tr class="table-light">
                                <td colspan="7" class="p-1">
                                    <div class="ms-4">
                                        @foreach($m->bySite as $bs)
                                            <span class="badge bg-label-secondary me-2">{{ $bs->site }}: {{ number_format($bs->hours, 2) }} hrs — {{ $currency }} {{ number_format($bs->amount, 2) }}</span>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No machinery found.</td></tr>
                    @endforelse
                </tbody>
                <tfoot class="table-dark">
                    <tr>
                        <th colspan="5" class="text-end">Totals</th>
                        <th class="text-end">{{ number_format($totals->hours, 2) }}</th>
                        <th class="text-end">{{ number_format($totals->amount, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
