@extends('backend.layouts.master')

@section('title', 'Bill ' . $bill->bill_no)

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

        <div class="card border-0 text-white mb-4" style="background: linear-gradient(135deg, #7367f0 0%, #9b8cff 100%); border-radius: 1rem;">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex align-items-center">
                    <span class="rounded d-inline-flex align-items-center justify-content-center me-3" style="width:52px;height:52px;background:rgba(255,255,255,.25);">
                        <i class="icon-base ti tabler-file-invoice text-white fs-3"></i>
                    </span>
                    <div>
                        <h4 class="mb-0 text-white">{{ $bill->bill_no }}</h4>
                        <span class="badge bg-white text-{{ $bill->status_badge }}">{{ ucfirst(str_replace('_',' ',$bill->status)) }}</span>
                    </div>
                </div>
                <div class="text-end">
                    <div class="opacity-75 small">Total Amount</div>
                    <h3 class="mb-0 text-white fw-bold">{{ $currency }} {{ number_format($bill->total_amount, 2) }}</h3>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Bill Details</h5>
                        <a href="{{ route('bills.edit', $bill->id) }}" class="btn btn-outline-primary btn-sm"><i class="icon-base ti tabler-pencil me-1"></i>Edit</a>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="text-muted small">Party</div>
                                <div class="fw-semibold">{{ $bill->party->name ?? '—' }}</div>
                                <small class="text-muted text-capitalize">{{ $bill->party->type ?? '' }}</small>
                            </div>
                            <div class="col-md-6">
                                <div class="text-muted small">Site</div>
                                <div class="fw-semibold">{{ $bill->site->name ?? '—' }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-muted small">Work Category</div>
                                <div class="fw-semibold">{{ $bill->workCategory->name ?? '—' }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-muted small">Bill Date</div>
                                <div class="fw-semibold">{{ $bill->bill_date ? $bill->bill_date->format('d M Y') : '—' }}</div>
                            </div>
                            <div class="col-12">
                                <div class="text-muted small">Notes</div>
                                <div class="fw-semibold">{{ $bill->notes ?: '—' }}</div>
                            </div>
                            <div class="col-12">
                                <hr>
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="text-muted small">Total</div>
                                        <div class="fw-bold fs-5">{{ $currency }} {{ number_format($bill->total_amount, 2) }}</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-muted small">Paid</div>
                                        <div class="fw-bold fs-5 text-success">{{ $currency }} {{ number_format($bill->paid_amount, 2) }}</div>
                                    </div>
                                    <div class="col-4">
                                        <div class="text-muted small">Balance</div>
                                        <div class="fw-bold fs-5 {{ $bill->balance_amount > 0 ? 'text-danger' : '' }}">{{ $currency }} {{ number_format($bill->balance_amount, 2) }}</div>
                                    </div>
                                </div>
                            </div>
                            @if($bill->attachment)
                                <div class="col-12">
                                    <label class="text-muted small d-block mb-1">Attachment</label>
                                    <a href="{{ route('media.download', ['bill', $bill->id, basename($bill->attachment), 'inline' => 1], false) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="icon-base ti tabler-paperclip me-1"></i>View Attachment
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header"><h5 class="card-title mb-0">Payment History</h5></div>
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead class="table-light"><tr><th>Ref</th><th>Date</th><th class="text-end">Amount</th></tr></thead>
                            <tbody>
                                @forelse($bill->payments as $pay)
                                    <tr>
                                        <td>{{ $pay->payment_no }}</td>
                                        <td>{{ $pay->payment_date ? $pay->payment_date->format('d M Y') : '—' }}</td>
                                        <td class="text-end text-danger">{{ $currency }} {{ number_format($pay->amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-4">No payments recorded yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <a href="{{ route('bills.index') }}" class="btn btn-outline-secondary btn-sm"><i class="icon-base ti tabler-arrow-left me-1"></i>Back to Bills</a>
        </div>
    </div>
</div>
@endsection
