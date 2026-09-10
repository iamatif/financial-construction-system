@extends('backend.layouts.master')

@section('title', $party->name . ' — Profile')

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if(session('success')) toastr.success("{{ session('success') }}", 'Success'); @endif
        @if(session('error')) toastr.error("{{ session('error') }}", 'Error'); @endif
    });
</script>
@endsection

@section('content')

{{-- Header card --}}
<div class="card border-0 text-white mb-4" style="background: linear-gradient(135deg, #7367f0 0%, #9b8cff 100%); border-radius: 1rem;">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-start gap-3">
        <div class="d-flex align-items-center">
            <span class="rounded d-inline-flex align-items-center justify-content-center me-3" style="width:56px;height:56px;background:rgba(255,255,255,.25);">
                <i class="icon-base ti {{ $party->type === 'contractor' ? 'tabler-user' : ($party->type === 'vendor' ? 'tabler-shopping-cart' : 'tabler-briefcase') }} text-white fs-3"></i>
            </span>
            <div>
                <h4 class="mb-0 text-white">{{ $party->name }}</h4>
                <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                    @if($party->type === 'contractor')
                        <span class="badge bg-white text-info">Contractor</span>
                    @elseif($party->type === 'vendor')
                        <span class="badge bg-white text-warning">Vendor</span>
                    @else
                        <span class="badge bg-white text-secondary">Employee</span>
                    @endif
                    <span class="badge bg-white {{ $party->status ? 'text-success' : 'text-secondary' }}">{{ $party->status ? 'Active' : 'Inactive' }}</span>
                </div>
                <div class="d-flex flex-wrap gap-3 mt-2 small">
                    @if($party->phone)<span class="opacity-75"><i class="icon-base ti tabler-phone me-1"></i>{{ $party->phone }}</span>@endif
                    @if($party->cnic)<span class="opacity-75"><i class="icon-base ti tabler-id me-1"></i>{{ $party->cnic }}</span>@endif
                    @if($party->address)<span class="opacity-75"><i class="icon-base ti tabler-map-pin me-1"></i>{{ $party->address }}</span>@endif
                </div>
            </div>
        </div>
        <div class="text-end">
            <div class="opacity-75 small">Current Outstanding</div>
            <h3 class="mb-0 text-white fw-bold">{{ $currency }} {{ number_format($stats->remaining, 2) }}</h3>
        </div>
    </div>
</div>

{{-- Key stats --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <span class="avatar-initial rounded bg-label-primary me-3"><i class="icon-base ti tabler-clipboard-list"></i></span>
                <div>
                    <div class="text-muted small">Total Work Done (Bills)</div>
                    <h5 class="mb-0 fw-bold">{{ $currency }} {{ number_format($stats->total_work, 2) }}</h5>
                    <small class="text-muted">{{ $party->bills_count }} bill{{ $party->bills_count != 1 ? 's' : '' }}</small>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <span class="avatar-initial rounded bg-label-success me-3"><i class="icon-base ti tabler-cash"></i></span>
                <div>
                    <div class="text-muted small">Total Paid</div>
                    <h5 class="mb-0 fw-bold text-success">{{ $currency }} {{ number_format($stats->total_paid, 2) }}</h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body d-flex align-items-center">
                <span class="avatar-initial rounded {{ $stats->remaining > 0 ? 'bg-label-danger' : 'bg-label-secondary' }} me-3"><i class="icon-base ti tabler-wallet"></i></span>
                <div>
                    <div class="text-muted small">Remaining Balance</div>
                    <h5 class="mb-0 fw-bold {{ $stats->remaining > 0 ? 'text-danger' : '' }}">{{ $currency }} {{ number_format($stats->remaining, 2) }}</h5>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- Recent Bills --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Recent Bills</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>#</th><th>Date</th><th class="text-end">Amount</th><th class="text-end">Paid</th><th class="text-end">Balance</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentBills as $bill)
                            <tr>
                                <td>{{ $bill->bill_no }}</td>
                                <td>{{ $bill->bill_date }}</td>
                                <td class="text-end">{{ $currency }} {{ number_format($bill->total_amount, 2) }}</td>
                                <td class="text-end text-success">{{ $currency }} {{ number_format($bill->paid_amount, 2) }}</td>
                                <td class="text-end text-danger">{{ $currency }} {{ number_format($bill->balance_amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No bills yet. <br><span class="small">Bills module upcoming.</span></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Payment History --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Payment History</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr><th>Ref</th><th>Date</th><th class="text-end">Amount</th></tr>
                    </thead>
                    <tbody>
                        @forelse($recentPayments as $pay)
                            <tr>
                                <td>{{ $pay->payment_no }}</td>
                                <td>{{ $pay->payment_date }}</td>
                                <td class="text-end text-danger">{{ $currency }} {{ number_format($pay->amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">No payments yet. <br><span class="small">Payments module upcoming.</span></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="mt-4 d-flex gap-2">
    <a href="{{ route('parties.index') }}" class="btn btn-outline-secondary btn-sm"><i class="icon-base ti tabler-arrow-left me-1"></i>Back to Parties</a>
    <a href="{{ route('parties.edit', $party->id) }}" class="btn btn-outline-primary btn-sm"><i class="icon-base ti tabler-pencil me-1"></i>Edit</a>
</div>
@endsection
