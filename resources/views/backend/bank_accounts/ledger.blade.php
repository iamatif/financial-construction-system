@extends('backend.layouts.master')

@section('title', 'Ledger — ' . $account->account_name)

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "4000",
            "extendedTimeOut": "1000"
        };
        @if(session('success'))
            toastr.success("{{ session('success') }}", 'Success');
        @endif
        @if(session('error'))
            toastr.error("{{ session('error') }}", 'Error');
        @endif
    });
</script>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12">

        {{-- Header --}}
        <div class="card border-0 text-white mb-4" style="background: linear-gradient(135deg, {{ $account->type === 'bank' ? '#7367f0' : '#28c76f' }} 0%, {{ $account->type === 'bank' ? '#9b8cff' : '#00bad1' }} 100%); border-radius: 1rem;">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center">
                    <span class="rounded d-inline-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;background:rgba(255,255,255,.25);">
                        <i class="icon-base ti {{ $account->type === 'bank' ? 'tabler-building-bank' : 'tabler-wallet' }} text-white fs-4"></i>
                    </span>
                    <div>
                        <h5 class="mb-0 text-white">{{ $account->account_name }}</h5>
                        <small class="opacity-75 text-capitalize">{{ $account->type }} account{{ $account->account_no ? ' • ' . $account->account_no : '' }}</small>
                    </div>
                </div>
                <div class="text-end">
                    <div class="opacity-75 small">Current Balance</div>
                    <h4 class="mb-0 text-white fw-bold">{{ $currency }} {{ number_format($account->current_balance, 2) }}</h4>
                </div>
            </div>
        </div>

        {{-- Totals --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center">
                        <span class="avatar-initial rounded bg-label-success me-3 fs-5"><i class="icon-base ti tabler-arrow-down-circle"></i></span>
                        <div>
                            <div class="text-muted small">Total In (Received)</div>
                            <h6 class="mb-0 fw-bold text-success">{{ $currency }} {{ number_format($totals->in, 2) }}</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center">
                        <span class="avatar-initial rounded bg-label-danger me-3 fs-5"><i class="icon-base ti tabler-arrow-up-circle"></i></span>
                        <div>
                            <div class="text-muted small">Total Out (Spent)</div>
                            <h6 class="mb-0 fw-bold text-danger">{{ $currency }} {{ number_format($totals->out, 2) }}</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card">
                    <div class="card-body d-flex align-items-center">
                        <span class="avatar-initial rounded bg-label-primary me-3 fs-5"><i class="icon-base ti tabler-wallet"></i></span>
                        <div>
                            <div class="text-muted small">Closing Balance</div>
                            <h6 class="mb-0 fw-bold">{{ $currency }} {{ number_format($totals->closing, 2) }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Ledger table --}}
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Transaction Ledger</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('bank_accounts.ledger.export', [$account->id, 'pdf']) }}" class="btn btn-outline-danger btn-sm">PDF</a>
                    <a href="{{ route('bank_accounts.ledger.export', [$account->id, 'excel']) }}" class="btn btn-outline-success btn-sm">Excel</a>
                    <a href="{{ route('bank_accounts.ledger.export', [$account->id, 'csv']) }}" class="btn btn-outline-info btn-sm">CSV</a>
                    <a href="{{ route('bank_accounts.ledger.export', [$account->id, 'txt']) }}" class="btn btn-outline-secondary btn-sm">TXT</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Ref #</th>
                            <th>Description</th>
                            <th class="text-end">Money In (Rs)</th>
                            <th class="text-end">Money Out (Rs)</th>
                            <th class="text-end">Balance (Rs)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $t)
                            <tr class="{{ $t->type === 'opening' ? 'table-secondary fw-semibold' : '' }}">
                                <td>{{ $t->date }}</td>
                                <td>
                                    @if($t->type === 'opening')
                                        <span class="badge bg-label-secondary">Opening</span>
                                    @elseif($t->type === 'fund')
                                        <span class="badge bg-label-success">Fund</span>
                                    @elseif($t->type === 'payment')
                                        <span class="badge bg-label-danger">Payment</span>
                                    @else
                                        <span class="badge bg-label-warning">Expense</span>
                                    @endif
                                </td>
                                <td>{{ $t->ref }}</td>
                                <td>{{ $t->description }}</td>
                                <td class="text-end text-success">{{ $t->credit > 0 ? number_format($t->credit, 2) : '—' }}</td>
                                <td class="text-end text-danger">{{ $t->debit > 0 ? number_format($t->debit, 2) : '—' }}</td>
                                <td class="text-end fw-semibold">{{ number_format($t->balance, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">No transactions for this account.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer text-muted small">
                Total transactions: {{ $transactions->count() }}
            </div>
        </div>

        <div class="mt-3">
            <a href="{{ route('bank_accounts.index') }}" class="btn btn-outline-secondary btn-sm"><i class="icon-base ti tabler-arrow-left me-1"></i>Back to Accounts</a>
        </div>
    </div>
</div>
@endsection
