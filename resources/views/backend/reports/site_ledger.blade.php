@extends($print ? 'backend.layouts.print' : 'backend.layouts.master')

@section('title', 'Site Ledger — ' . optional($site)->name)

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        $('[data-bs-toggle="tooltip"]').tooltip();

        @if(!$print)
        $('#btnPrint').on('click', function () { window.print(); });
        $('select[name="site"]').on('change', function () {
            var url = "{{ route('reports.site-ledger', 'SITE_ID') }}".replace('SITE_ID', $(this).val());
            url += '?from=' + ($('input[name="from"]').val() || '') + '&to=' + ($('input[name="to"]').val() || '');
            window.location = url;
        });
        $('#btnApply').on('click', function () {
            var url = "{{ route('reports.site-ledger', $site->id) }}";
            url += '?from=' + ($('#from').val() || '') + '&to=' + ($('#to').val() || '');
            window.location = url;
        });
        @endif
    });
</script>
@endsection

@section('content')
@php
    $qs = '?id=' . $site->id;
    if ($from) $qs .= '&from=' . urlencode($from);
    if ($to) $qs .= '&to=' . urlencode($to);
@endphp
<div class="card">
    @if(!$print)
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 no-print">
        <div>
            <h5 class="card-title mb-0">Site-wise Ledger</h5>
            <small class="text-muted">{{ optional($site)->name }} — {{ optional($site)->location }}</small>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <div class="input-group input-group-sm" style="max-width:250px">
                <input type="date" class="form-control form-control-sm" id="from" value="{{ $from ?? '' }}">
                <input type="date" class="form-control form-control-sm" id="to" value="{{ $to ?? '' }}">
                <button class="btn btn-outline-secondary btn-sm" id="btnApply"><i class="icon-base ti tabler-filter"></i></button>
            </div>
            <button class="btn btn-outline-primary btn-sm" id="btnPrint"><i class="icon-base ti tabler-printer me-1"></i>Print</button>
            <a class="btn btn-outline-success btn-sm" href="{{ route('reports.export', ['site-ledger', 'pdf']) }}{{ $qs }}"><i class="icon-base ti tabler-file-download me-1"></i>PDF</a>
            <a class="btn btn-outline-danger btn-sm" href="{{ route('reports.export', ['site-ledger', 'excel']) }}{{ $qs }}"><i class="icon-base ti tabler-table me-1"></i>Excel</a>
        </div>
    </div>

    <div class="card-body border-bottom no-print">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto"><label class="form-label mb-0">Site</label></div>
            <div class="col-md-4">
                <select name="site" class="form-select form-select-sm">
                    @foreach(\App\Models\Site::orderBy('name')->get() as $s)
                        <option value="{{ $s->id }}" {{ $s->id == $site->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto"><label class="form-label mb-0">From</label></div>
            <div class="col-md-2"><input type="date" name="from" value="{{ $from }}" class="form-control form-control-sm"></div>
            <div class="col-auto"><label class="form-label mb-0">To</label></div>
            <div class="col-md-2"><input type="date" name="to" value="{{ $to }}" class="form-control form-control-sm"></div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><i class="icon-base ti tabler-filter me-1"></i>Filter</button></div>
            <div class="col-auto"><a href="{{ route('reports.site-ledger', $site->id) }}" class="btn btn-outline-secondary btn-sm">Reset</a></div>
        </form>
    </div>
    @endif

    {{-- PDF / print header --}}
    @if($print)
    <div class="report-head">
        <h1>Site-wise Ledger</h1>
        <div class="meta">{{ optional($site)->name }} — {{ optional($site)->location }} &nbsp;|&nbsp;
            From: {{ $from ?: 'Start' }} &nbsp;To: {{ $to ?: 'End' }} &nbsp;|&nbsp;
            Generated: {{ now()->format('d M Y, h:i A') }}</div>
    </div>
    @endif

    <div class="card-body">
        <div class="row g-3 mb-3">
            <div class="col-md-4"><div class="border rounded p-2 text-center"><div class="text-muted small">Total Cash In</div><h6 class="mb-0 fw-bold text-success">{{ $currency }} {{ number_format($totals->in, 2) }}</h6></div></div>
            <div class="col-md-4"><div class="border rounded p-2 text-center"><div class="text-muted small">Total Cash Out</div><h6 class="mb-0 fw-bold text-danger">{{ $currency }} {{ number_format($totals->out, 2) }}</h6></div></div>
            <div class="col-md-4"><div class="border rounded p-2 text-center"><div class="text-muted small">Net Balance</div><h6 class="mb-0 fw-bold text-primary">{{ $currency }} {{ number_format($totals->balance, 2) }}</h6></div></div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-bordered mb-0 ledger-table">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Category</th>
                        <th class="text-end">Cash In ({{ $currency }})</th>
                        <th class="text-end">Cash Out ({{ $currency }})</th>
                        <th class="text-end">Balance ({{ $currency }})</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $t)
                        <tr>
                            <td>{{ $t->date }}</td>
                            <td>{{ $t->description }}</td>
                            <td><span class="badge bg-label-secondary">{{ $t->category }}</span></td>
                            <td class="text-end text-success">{{ $t->in > 0 ? number_format($t->in, 2) : '—' }}</td>
                            <td class="text-end text-danger">{{ $t->out > 0 ? number_format($t->out, 2) : '—' }}</td>
                            <td class="text-end fw-semibold">{{ number_format($t->balance, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No transactions in this range.</td></tr>
                    @endforelse
                </tbody>
                <tfoot class="table-dark">
                    <tr>
                        <th colspan="3" class="text-end">Totals</th>
                        <th class="text-end">{{ number_format($totals->in, 2) }}</th>
                        <th class="text-end">{{ number_format($totals->out, 2) }}</th>
                        <th class="text-end">{{ number_format($totals->balance, 2) }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
