@extends('backend.layouts.master')

@section('title', 'Payment ' . $payment->payment_no)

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
<div class="row justify-content-center">
    <div class="col-12">

        <div class="card border-0 text-white mb-4" style="background: linear-gradient(135deg, #ea5455 0%, #f08181 100%); border-radius: 1rem;">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center">
                    <span class="rounded d-inline-flex align-items-center justify-content-center me-3" style="width:52px;height:52px;background:rgba(255,255,255,.25);">
                        <i class="icon-base ti tabler-cash text-white fs-3"></i>
                    </span>
                    <div>
                        <h4 class="mb-0 text-white">{{ $payment->payment_no }}</h4>
                        <span class="text-white-50 small">{{ $payment->payment_date ? $payment->payment_date->format('d M Y') : '—' }}</span>
                    </div>
                </div>
                <div class="text-end">
                    <div class="opacity-75 small">Amount Paid</div>
                    <h3 class="mb-0 text-white fw-bold">{{ $currency }} {{ number_format($payment->amount, 2) }}</h3>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Payment Details</h5>
                        <a href="{{ route('payments.edit', $payment->id) }}" class="btn btn-outline-primary btn-sm"><i class="icon-base ti tabler-pencil me-1"></i>Edit</a>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="text-muted small">Party</div>
                                <div class="fw-semibold">
                                    @if($payment->party)
                                        <a href="{{ route('parties.show', $payment->party_id) }}" class="text-heading">{{ $payment->party->name }}</a>
                                    @else — @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-muted small">Site</div>
                                <div class="fw-semibold">{{ $payment->site->name ?? '—' }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-muted small">Account (Paid From)</div>
                                <div class="fw-semibold">{{ $payment->bankAccount->account_name ?? '—' }} <span class="badge bg-label-light text-capitalize">{{ $payment->bankAccount->type ?? '' }}</span></div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-muted small">Bill</div>
                                @if($payment->bill)
                                    <a href="{{ route('bills.show', $payment->bill_id) }}" class="fw-semibold text-heading">{{ $payment->bill->bill_no }}</a>
                                @else
                                    <div class="fw-semibold text-muted">General payment (no bill)</div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <div class="text-muted small">Ref No / Cheque</div>
                                <div class="fw-semibold">{{ $payment->ref_no ?: '—' }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-muted small">Payment Date</div>
                                <div class="fw-semibold">{{ $payment->payment_date ? $payment->payment_date->format('d M Y') : '—' }}</div>
                            </div>
                            <div class="col-12">
                                <div class="text-muted small">Notes</div>
                                <div class="fw-semibold">{{ $payment->notes ?: '—' }}</div>
                            </div>
                            @if($payment->payment_proof)
                                <div class="col-12">
                                    <label class="text-muted small d-block mb-1">Payment Proof</label>
                                    <a href="{{ route('media.download', ['payment', $payment->id, basename($payment->payment_proof), 'inline' => 1], false) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="icon-base ti tabler-paperclip me-1"></i>View Proof
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header"><h5 class="card-title mb-0">Linked Bill Status</h5></div>
                    <div class="card-body">
                        @if($payment->bill)
                            <div class="row text-center">
                                <div class="col-4">
                                    <div class="text-muted small">Total</div>
                                    <div class="fw-bold">{{ $currency }} {{ number_format($payment->bill->total_amount, 2) }}</div>
                                </div>
                                <div class="col-4">
                                    <div class="text-muted small">Paid</div>
                                    <div class="fw-bold text-success">{{ $currency }} {{ number_format($payment->bill->paid_amount, 2) }}</div>
                                </div>
                                <div class="col-4">
                                    <div class="text-muted small">Balance</div>
                                    <div class="fw-bold text-danger">{{ $currency }} {{ number_format($payment->bill->balance_amount, 2) }}</div>
                                </div>
                            </div>
                            <div class="mt-3 text-center">
                                <span class="badge bg-label-{{ $payment->bill->status_badge }}">{{ ucfirst(str_replace('_',' ',$payment->bill->status)) }}</span>
                            </div>
                        @else
                            <p class="text-muted mb-0">This payment was not linked to a specific bill.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary btn-sm"><i class="icon-base ti tabler-arrow-left me-1"></i>Back to Payments</a>
        </div>
    </div>
</div>
@endsection
