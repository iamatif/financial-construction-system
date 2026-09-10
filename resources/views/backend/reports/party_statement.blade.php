@extends($print ? 'backend.layouts.print' : 'backend.layouts.master')

@section('title', 'Contractor Statement — ' . optional($party)->name)

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if(!$print)
        $('#btnPrint').on('click', function () { window.print(); });
        $('select[name="party"]').on('change', function () {
            var url = "{{ route('reports.party-statement', 'PARTY_ID') }}".replace('PARTY_ID', $(this).val());
            url += '?from=' + ($('input[name="from"]').val() || '') + '&to=' + ($('input[name="to"]').val() || '');
            window.location = url;
        });
        @endif
    });
</script>
@endsection

@section('content')
@php
    $qs = '?id=' . $party->id;
    if ($from) $qs .= '&from=' . urlencode($from);
    if ($to) $qs .= '&to=' . urlencode($to);
@endphp
<div class="card">
    @if(!$print)
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 no-print">
        <div>
            <h5 class="card-title mb-0">Contractor / Vendor Statement (Udhaar)</h5>
            <small class="text-muted">{{ optional($party)->name }} — {{ optional($party)->type }}</small>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <button class="btn btn-outline-primary btn-sm" id="btnPrint"><i class="icon-base ti tabler-printer me-1"></i>Print</button>
            <a class="btn btn-outline-success btn-sm" href="{{ route('reports.export', ['party-statement', 'pdf']) }}{{ $qs }}"><i class="icon-base ti tabler-file-download me-1"></i>PDF</a>
            <a class="btn btn-outline-danger btn-sm" href="{{ route('reports.export', ['party-statement', 'excel']) }}{{ $qs }}"><i class="icon-base ti tabler-table me-1"></i>Excel</a>
        </div>
    </div>

    <div class="card-body border-bottom no-print">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto"><label class="form-label mb-0">Party</label></div>
            <div class="col-md-4">
                <select name="party" class="form-select form-select-sm">
                    @foreach(\App\Models\Party::orderBy('name')->get() as $pt)
                        <option value="{{ $pt->id }}" {{ $pt->id == $party->id ? 'selected' : '' }}>{{ $pt->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto"><label class="form-label mb-0">From</label></div>
            <div class="col-md-2"><input type="date" name="from" value="{{ $from }}" class="form-control form-control-sm"></div>
            <div class="col-auto"><label class="form-label mb-0">To</label></div>
            <div class="col-md-2"><input type="date" name="to" value="{{ $to }}" class="form-control form-control-sm"></div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><i class="icon-base ti tabler-filter me-1"></i>Filter</button></div>
            <div class="col-auto"><a href="{{ route('reports.party-statement', $party->id) }}" class="btn btn-outline-secondary btn-sm">Reset</a></div>
        </form>
    </div>
    @endif

    @if($print)
    <div class="report-head">
        <h1>Contractor / Vendor Statement</h1>
        <div class="meta">{{ optional($party)->name }} — {{ optional($party)->type }} &nbsp;|&nbsp;
            From: {{ $from ?: 'Start' }} &nbsp;To: {{ $to ?: 'End' }} &nbsp;|&nbsp;
            Generated: {{ now()->format('d M Y, h:i A') }}</div>
    </div>
    @endif

    <div class="card-body">
        {{-- Outstanding badge --}}
        <div class="mb-3">
            @if($totals->outstanding <= 0)
                <div class="alert alert-success mb-0"><i class="icon-base ti tabler-circle-check me-1"></i> Zero balance — No remaining udhaar (outstanding) for {{ optional($party)->name }}.</div>
            @else
                <div class="alert alert-danger mb-0"><i class="icon-base ti tabler-alert-triangle me-1"></i> Outstanding balance of <strong>{{ $currency }} {{ number_format($totals->outstanding, 2) }}</strong> payable to {{ optional($party)->name }}.</div>
            @endif
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4"><div class="border rounded p-2 text-center"><div class="text-muted small">Total Billed</div><h6 class="mb-0 fw-bold text-primary">{{ $currency }} {{ number_format($totals->billed, 2) }}</h6></div></div>
            <div class="col-md-4"><div class="border rounded p-2 text-center"><div class="text-muted small">Total Paid</div><h6 class="mb-0 fw-bold text-success">{{ $currency }} {{ number_format($totals->paid, 2) }}</h6></div></div>
            <div class="col-md-4"><div class="border rounded p-2 text-center"><div class="text-muted small">Total Outstanding</div><h6 class="mb-0 fw-bold {{ $totals->outstanding <= 0 ? 'text-success' : 'text-danger' }}">{{ $currency }} {{ number_format($totals->outstanding, 2) }}</h6></div></div>
        </div>

        <h6 class="fw-bold text-uppercase text-muted mb-2">Bills</h6>
        <div class="table-responsive mb-4">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th><th>Bill No</th><th>Site</th>
                        <th class="text-end">Total ({{ $currency }})</th>
                        <th class="text-end">Paid ({{ $currency }})</th>
                        <th class="text-end">Balance ({{ $currency }})</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bills as $b)
                        <tr>
                            <td>{{ $b->date }}</td>
                            <td>{{ $b->no }}</td>
                            <td>{{ $b->site ?: '—' }}</td>
                            <td class="text-end">{{ number_format($b->total, 2) }}</td>
                            <td class="text-end text-success">{{ number_format($b->paid, 2) }}</td>
                            <td class="text-end fw-semibold {{ $b->balance > 0 ? 'text-danger' : 'text-success' }}">{{ number_format($b->balance, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-3">No bills in this range.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <h6 class="fw-bold text-uppercase text-muted mb-2">Payments</h6>
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th><th>Payment No</th><th>Ref / Bill</th><th class="text-end">Amount ({{ $currency }})</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payments as $p)
                        <tr>
                            <td>{{ $p->date }}</td>
                            <td>{{ $p->no }}</td>
                            <td>{{ $p->ref }}</td>
                            <td class="text-end text-success">{{ number_format($p->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">No payments in this range.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
