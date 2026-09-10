@extends($print ? 'backend.layouts.print' : 'backend.layouts.master')

@section('title', 'Profit & Loss (Budget vs Actual)')

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if(!$print)
        $('#btnPrint').on('click', function () { window.print(); });
        $('#btnApply').on('click', function () {
            var url = "{{ route('reports.profit-loss') }}";
            url += '?from=' + ($('#from').val() || '') + '&to=' + ($('#to').val() || '');
            window.location = url;
        });
        @endif
    });
</script>
@endsection

@section('content')
@php
    $qs = '';
    if ($from) $qs .= ($qs ? '&' : '?') . 'from=' . urlencode($from);
    if ($to) $qs .= ($qs ? '&' : '?') . 'to=' . urlencode($to);
@endphp
<div class="card">
    @if(!$print)
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 no-print">
        <div>
            <h5 class="card-title mb-0">Site Profit / Loss (Quotation vs Actual)</h5>
            <small class="text-muted">Mafa (profit) ya Nuqsan (loss) — har site ka</small>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <div class="input-group input-group-sm" style="max-width:250px">
                <input type="date" class="form-control form-control-sm" id="from" value="{{ $from ?? '' }}">
                <input type="date" class="form-control form-control-sm" id="to" value="{{ $to ?? '' }}">
                <button class="btn btn-outline-secondary btn-sm" id="btnApply"><i class="icon-base ti tabler-filter"></i></button>
            </div>
            <button class="btn btn-outline-primary btn-sm" id="btnPrint"><i class="icon-base ti tabler-printer me-1"></i>Print</button>
            <a class="btn btn-outline-success btn-sm" href="{{ route('reports.export', ['profit-loss', 'pdf']) }}{{ $qs }}"><i class="icon-base ti tabler-file-download me-1"></i>PDF</a>
            <a class="btn btn-outline-danger btn-sm" href="{{ route('reports.export', ['profit-loss', 'excel']) }}{{ $qs }}"><i class="icon-base ti tabler-table me-1"></i>Excel</a>
        </div>
    </div>

    <div class="card-body border-bottom no-print">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto"><label class="form-label mb-0">From</label></div>
            <div class="col-md-2"><input type="date" name="from" value="{{ $from }}" class="form-control form-control-sm"></div>
            <div class="col-auto"><label class="form-label mb-0">To</label></div>
            <div class="col-md-2"><input type="date" name="to" value="{{ $to }}" class="form-control form-control-sm"></div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><i class="icon-base ti tabler-filter me-1"></i>Filter</button></div>
            <div class="col-auto"><a href="{{ route('reports.profit-loss') }}" class="btn btn-outline-secondary btn-sm">Reset</a></div>
        </form>
    </div>
    @endif

    @if($print)
    <div class="report-head">
        <h1>Site Profit / Loss (Quotation vs Actual)</h1>
        <div class="meta">From: {{ $from ?: 'Start' }} &nbsp;To: {{ $to ?: 'End' }} &nbsp;|&nbsp; Generated: {{ now()->format('d M Y, h:i A') }}</div>
    </div>
    @endif

    <div class="card-body">
        <div class="row g-3 mb-4">
            <div class="col-md-4"><div class="border rounded p-2 text-center"><div class="text-muted small">Total Budget (Quotations)</div><h6 class="mb-0 fw-bold text-primary">{{ $currency }} {{ number_format($totals->budget, 2) }}</h6></div></div>
            <div class="col-md-4"><div class="border rounded p-2 text-center"><div class="text-muted small">Total Actual Cost</div><h6 class="mb-0 fw-bold text-danger">{{ $currency }} {{ number_format($totals->actual, 2) }}</h6></div></div>
            <div class="col-md-4"><div class="border rounded p-2 text-center"><div class="text-muted small">Net Result</div><h6 class="mb-0 fw-bold {{ $totals->result >= 0 ? 'text-success' : 'text-danger' }}">{{ $currency }} {{ number_format($totals->result, 2) }}</h6></div></div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Site</th>
                        <th class="text-end">Budget / Quotation ({{ $currency }})</th>
                        <th class="text-end">Bills ({{ $currency }})</th>
                        <th class="text-end">Other Expenses ({{ $currency }})</th>
                        <th class="text-end">Actual Cost ({{ $currency }})</th>
                        <th class="text-end">Profit / Loss ({{ $currency }})</th>
                        <th class="text-end">Utilization</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $r)
                        <tr>
                            <td class="fw-semibold">{{ $r->site->name }}</td>
                            <td class="text-end">{{ number_format($r->budget, 2) }}</td>
                            <td class="text-end">{{ number_format($r->bills, 2) }}</td>
                            <td class="text-end">{{ number_format($r->expenses, 2) }}</td>
                            <td class="text-end fw-semibold text-danger">{{ number_format($r->actual, 2) }}</td>
                            <td class="text-end fw-bold {{ $r->status === 'profit' ? 'text-success' : 'text-danger' }}">
                                {{ $r->status === 'profit' ? '+' : '-' }}{{ number_format(abs($r->result), 2) }}
                                <span class="badge bg-label-{{ $r->status === 'profit' ? 'success' : 'danger' }}">{{ $r->status === 'profit' ? 'MAFA' : 'NUQSAN' }}</span>
                            </td>
                            <td class="text-end">
                                <div class="d-flex align-items-center justify-content-end gap-2">
                                    <span class="{{ $r->utilization > 100 ? 'text-danger fw-bold' : '' }}">{{ number_format($r->utilization, 2) }}%</span>
                                    <div class="progress" style="width:80px;height:6px">
                                        <div class="progress-bar {{ $r->utilization > 100 ? 'bg-danger' : 'bg-success' }}" style="width: {{ min(100, $r->utilization) }}%"></div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted py-4">No sites found.</td></tr>
                    @endforelse
                </tbody>
                <tfoot class="table-dark">
                    <tr>
                        <th class="text-end">Totals</th>
                        <th class="text-end">{{ number_format($totals->budget, 2) }}</th>
                        <th class="text-end">—</th>
                        <th class="text-end">—</th>
                        <th class="text-end">{{ number_format($totals->actual, 2) }}</th>
                        <th class="text-end">{{ number_format($totals->result, 2) }}</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
