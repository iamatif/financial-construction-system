@extends('backend.layouts.master')

@section('title', 'Bank & Cash Accounts')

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
{{-- Summary stats --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="avatar flex-shrink-0 me-3">
                    <span class="avatar-initial rounded bg-label-primary"><i class="icon-base ti tabler-wallet fs-4"></i></span>
                </div>
                <div>
                    <div class="text-muted small">Total Balance</div>
                    <h5 class="mb-0 fw-bold">Rs {{ number_format($summary->total_balance, 2) }}</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="avatar flex-shrink-0 me-3">
                    <span class="avatar-initial rounded bg-label-info"><i class="icon-base ti tabler-building-bank fs-4"></i></span>
                </div>
                <div>
                    <div class="text-muted small">Bank Balance ({{ $summary->bank_count }})</div>
                    <h5 class="mb-0 fw-bold">Rs {{ number_format($summary->bank_balance, 2) }}</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <div class="avatar flex-shrink-0 me-3">
                    <span class="avatar-initial rounded bg-label-success"><i class="icon-base ti tabler-cash fs-4"></i></span>
                </div>
                <div>
                    <div class="text-muted small">Cash in Hand ({{ $summary->cash_count }})</div>
                    <h5 class="mb-0 fw-bold">Rs {{ number_format($summary->cash_balance, 2) }}</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Accounts</div>
                    <h5 class="mb-0 fw-bold">{{ $summary->accounts }}</h5>
                </div>
                <a href="{{ route('bank_accounts.create') }}" class="btn btn-primary btn-sm">
                    <i class="icon-base ti tabler-plus me-1"></i>Add Account
                </a>
            </div>
        </div>
    </div>
</div>

@if($accounts->isEmpty())
    <div class="card">
        <div class="card-body text-center text-muted py-5">
            <i class="icon-base ti tabler-building-bank fs-1 mb-3 d-block"></i>
            <p class="mb-3">No accounts found. Add your first bank or cash account.</p>
            <a href="{{ route('bank_accounts.create') }}" class="btn btn-primary">+ Add Account</a>
        </div>
    </div>
@else
    <div class="row g-4">
        @foreach($accounts as $account)
            @php
                $isBank = $account->type === 'bank';
                $gradient = $isBank
                    ? 'linear-gradient(135deg, #7367f0 0%, #9b8cff 100%)'
                    : 'linear-gradient(135deg, #28c76f 0%, #00bad1 100%)';
                $chip = '#e8e6ff';
                $decorOpacity = '0.15';
                $masked = $account->account_no ? preg_replace('/(\d{4})(?=\d)/', '••••  ', $account->account_no) : null;
            @endphp
            <div class="col-lg-6 col-xl-4">
                <div class="card border-0 text-white h-100 d-flex flex-column overflow-hidden" style="background: {{ $gradient }}; border-radius: 1rem;">
                    <div class="card-body position-relative overflow-hidden" style="min-height: 205px; padding-bottom: 1.25rem;">
                        {{-- Decorative circles --}}
                        <span class="position-absolute rounded-circle" style="width:160px;height:160px;background:#fff;opacity:{{ $decorOpacity }};top:-60px;right:-50px;"></span>
                        <span class="position-absolute rounded-circle" style="width:130px;height:130px;background:#fff;opacity:{{ $decorOpacity }};bottom:-45px;left:-35px;"></span>

                        <div class="position-relative">
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div class="d-flex align-items-center">
                                    <span class="rounded d-inline-flex align-items-center justify-content-center me-2" style="width:40px;height:40px;background:{{ $chip }};">
                                        <i class="icon-base ti {{ $isBank ? 'tabler-building-bank' : 'tabler-wallet' }} text-dark fs-4"></i>
                                    </span>
                                    <div>
                                        <h6 class="mb-0 text-white text-capitalize">{{ $account->account_name }}</h6>
                                        <small class="opacity-75">{{ $isBank ? $account->bank_name : 'Cash Account' }}</small>
                                    </div>
                                </div>
                                <span class="badge bg-white text-dark">{{ $isBank ? 'BANK' : 'CASH' }}</span>
                            </div>

                            <div class="d-flex justify-content-between align-items-end mb-3">
                                <div>
                                    <small class="opacity-75 d-block">Current Balance</small>
                                    <h3 class="mb-0 fw-bold text-white">Rs {{ number_format($account->current_balance, 2) }}</h3>
                                </div>
                                <i class="icon-base ti tabler-credit-card fs-3 opacity-75"></i>
                            </div>

                            @if($masked)
                                <div class="opacity-75 small mb-1">Account No</div>
                                <div class="fw-bold mb-0">{{ $masked }}</div>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer position-relative mt-auto py-3" style="background:rgba(0,0,0,.18);border-top:1px solid rgba(255,255,255,.25)!important;">
                        <div class="d-flex gap-2">
                            <a href="{{ route('bank_accounts.edit', $account->id) }}" class="btn btn-sm btn-white text-dark flex-fill">
                                <i class="icon-base ti tabler-pencil me-1"></i>Edit
                            </a>
                            <a href="{{ route('bank_accounts.ledger', $account->id) }}" class="btn btn-sm btn-white text-dark flex-fill"><i class="icon-base ti tabler-receipt me-1"></i>Ledger</a>
                            <form method="POST" action="{{ route('bank_accounts.destroy', $account->id) }}" onsubmit="return confirm('Delete this account?')" class="flex-fill">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger w-100"><i class="icon-base ti tabler-trash me-1"></i>Delete</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
