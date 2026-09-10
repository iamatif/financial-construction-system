@extends($print ? 'backend.layouts.print' : 'backend.layouts.master')

@section('title', 'Bank / Cash Statement — ' . optional($account)->account_name)

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if(!$print)
        $('#btnPrint').on('click', function () { window.print(); });
        $('select[name="account"]').on('change', function () {
            var url = "{{ route('reports.bank-statement', 'ACCOUNT_ID') }}".replace('ACCOUNT_ID', $(this).val());
            url += '?from=' + ($('input[name="from"]').val() || '') + '&to=' + ($('input[name="to"]').val() || '');
            window.location = url;
        });
        @endif
    });
</script>
@endsection

@section('content')
@php
    $qs = '?id=' . $account->id;
    if ($from) $qs .= '&from=' . urlencode($from);
    if ($to) $qs .= '&to=' . urlencode($to);
@endphp
<div class="card">
    @if(!$print)
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 no-print">
        <div>
            <h5 class="card-title mb-0">Bank &amp; Cash Statement</h5>
            <small class="text-muted">{{ optional($account)->account_name }} ({{ optional($account)->type ? ucfirst($account->type) : '' }})</small>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <button class="btn btn-outline-primary btn-sm" id="btnPrint"><i class="icon-base ti tabler-printer me-1"></i>Print</button>
            <a class="btn btn-outline-success btn-sm" href="{{ route('reports.export', ['bank-statement', 'pdf']) }}{{ $qs }}"><i class="icon-base ti tabler-file-download me-1"></i>PDF</a>
            <a class="btn btn-outline-danger btn-sm" href="{{ route('reports.export', ['bank-statement', 'excel']) }}{{ $qs }}"><i class="icon-base ti tabler-table me-1"></i>Excel</a>
        </div>
    </div>

    <div class="card-body border-bottom no-print">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto"><label class="form-label mb-0">Account</label></div>
            <div class="col-md-4">
                <select name="account" class="form-select form-select-sm">
                    @foreach(\App\Models\BankAccount::orderBy('account_name')->get() as $a)
                        <option value="{{ $a->id }}" {{ $a->id == $account->id ? 'selected' : '' }}>{{ $a->account_name }} ({{ ucfirst($a->type) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto"><label class="form-label mb-0">From</label></div>
            <div class="col-md-2"><input type="date" name="from" value="{{ $from }}" class="form-control form-control-sm"></div>
            <div class="col-auto"><label class="form-label mb-0">To</label></div>
            <div class="col-md-2"><input type="date" name="to" value="{{ $to }}" class="form-control form-control-sm"></div>
            <div class="col-auto"><button class="btn btn-primary btn-sm"><i class="icon-base ti tabler-filter me-1"></i>Filter</button></div>
            <div class="col-auto"><a href="{{ route('reports.bank-statement', $account->id) }}" class="btn btn-outline-secondary btn-sm">Reset</a></div>
        </form>
    </div>
    @endif

    @if($print)
    <div class="report-head">
        <h1>Bank / Cash Statement</h1>
        <div class="meta">{{ optional($account)->account_name }} ({{ optional($account)->type ? ucfirst($account->type) : '' }}) &nbsp;|&nbsp;
            From: {{ $from ?: 'Start' }} &nbsp;To: {{ $to ?: 'End' }} &nbsp;|&nbsp; Generated: {{ now()->format('d M Y, h:i A') }}</div>
    </div>
    @endif

    <div class="card-body">
        <div class="row g-3 mb-4">
            <div class="col-md-3"><div class="border rounded p-2 text-center"><div class="text-muted small">Opening</div><h6 class="mb-0 fw-bold">{{ $currency }} {{ number_format($totals->opening, 2) }}</h6></div></div>
            <div class="col-md-3"><div class="border rounded p-2 text-center"><div class="text-muted small">Money In</div><h6 class="mb-0 fw-bold text-success">{{ $currency }} {{ number_format($totals->in, 2) }}</h6></div></div>
            <div class="col-md-3"><div class="border rounded p-2 text-center"><div class="text-muted small">Money Out</div><h6 class="mb-0 fw-bold text-danger">{{ $currency }} {{ number_format($totals->out, 2) }}</h6></div></div>
            <div class="col-md-3"><div class="border rounded p-2 text-center"><div class="text-muted small">Closing</div><h6 class="mb-0 fw-bold text-primary">{{ $currency }} {{ number_format($totals->closing, 2) }}</h6></div></div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0 ledger-table">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Description</th>
                        <th>Ref #</th>
                        <th class="text-end">Money In ({{ $currency }})</th>
                        <th class="text-end">Money Out ({{ $currency }})</th>
                        <th class="text-end">Balance ({{ $currency }})</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="table-secondary">
                        <td>—</td><td colspan="3"><strong>Opening Balance</strong></td>
                        <td></td>
                        <td class="text-end fw-bold">{{ number_format($totals->opening, 2) }}</td>
                    </tr>
                    @forelse($rows as $r)
                        <tr>
                            <td>{{ $r->date }}</td>
                            <td>{{ $r->description }}</td>
                            <td>{{ $r->ref }}</td>
                            <td class="text-end text-success">{{ $r->in > 0 ? number_format($r->in, 2) : '—' }}</td>
                            <td class="text-end text-danger">{{ $r->out > 0 ? number_format($r->out, 2) : '—' }}</td>
                            <td class="text-end fw-semibold">{{ number_format($r->balance, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">No transactions in this range.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
