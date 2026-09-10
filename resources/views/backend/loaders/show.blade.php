@extends('backend.layouts.master')

@section('title', 'Loader Khata — ' . $loader->name)

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if(session('success')) toastr.success("{{ session('success') }}", 'Success'); @endif
        @if(session('error')) toastr.error("{{ session('error') }}", 'Error'); @endif
        @if($errors->any()) toastr.error("{{ $errors->first() }}", 'Validation Error'); @endif
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
</script>
@endsection

@section('content')
<div class="row g-4">
    {{-- LOADER PROFILE --}}
    <div class="col-xl-7 col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Loader Khata — {{ $loader->name }}</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('loaders.edit', $loader->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                    <a href="{{ route('loaders.index') }}" class="btn btn-sm btn-outline-secondary">← Back</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row text-center g-3 mb-4">
                    <div class="col-3">
                        <h4 class="mb-0 text-muted">{{ number_format($loader->opening_balance, 2) }}</h4>
                        <small class="text-muted">Opening</small>
                    </div>
                    <div class="col-3">
                        <h4 class="mb-0 text-info">{{ number_format($loader->transactions->where('type', 'work')->sum('amount'), 2) }}</h4>
                        <small class="text-muted">Labour Work</small>
                    </div>
                    <div class="col-3">
                        <h4 class="mb-0 text-danger">{{ number_format($loader->transactions->where('type', 'payment')->sum('amount'), 2) }}</h4>
                        <small class="text-muted">Paid to Loader</small>
                    </div>
                    <div class="col-3">
                        <h4 class="mb-0 {{ $loader->current_balance > 0 ? 'text-warning' : 'text-success' }}">{{ number_format($loader->current_balance, 2) }}</h4>
                        <small class="text-muted">Current Balance</small>
                    </div>
                </div>

                <table class="table table-sm table-borderless">
                    <tr><th class="w-25">Phone</th><td>{{ $loader->phone ?: '—' }}</td></tr>
                    <tr><th>CNIC</th><td>{{ $loader->cnic ?: '—' }}</td></tr>
                    <tr><th>Address</th><td>{{ $loader->address ?: '—' }}</td></tr>
                    <tr><th>Status</th><td><span class="badge {{ $loader->status ? 'bg-label-success' : 'bg-label-secondary' }}">{{ $loader->status ? 'Active' : 'Inactive' }}</span></td></tr>
                </table>

                <div class="alert alert-light border mb-0 small">
                    <i class="icon-base ti tabler-info-circle me-1"></i>
                    <strong>How it works:</strong> Loader ka kaam is khata ka apna lena-dena hai — ye company ke reports me nahi aata.
                    "Work" labour kamai ko barhata hai (aap loader ke maqooze hotay), "Payment" paisa dene par kam karta hai.
                </div>
            </div>
        </div>
    </div>

    {{-- ADD TRANSACTION FORM --}}
    <div class="col-xl-5 col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Record Khata Entry</h5>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('loaders.transactions.store', $loader->id) }}">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="type">Type <span class="text-danger">*</span></label>
                            <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                <option value="work" {{ old('type') === 'work' ? 'selected' : '' }}>Work (Labour earned)</option>
                                <option value="payment" {{ old('type') === 'payment' ? 'selected' : '' }}>Payment (Money given)</option>
                            </select>
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="amount">Amount <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount') }}" required />
                            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="transaction_date">Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('transaction_date') is-invalid @enderror" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', now()->toDateString()) }}" required />
                            @error('transaction_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="ref_no">Ref No</label>
                            <input type="text" class="form-control @error('ref_no') is-invalid @enderror" id="ref_no" name="ref_no" value="{{ old('ref_no') }}" placeholder="Optional reference" />
                            @error('ref_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="notes">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2" placeholder="e.g. Urea loading, site material unloading">{{ old('notes') }}</textarea>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3">Save Entry</button>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- LEDGER --}}
<div class="row mt-2">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Khata Ledger</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 ledger-table">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Type</th>
                            <th>Ref</th>
                            <th>Notes</th>
                            <th class="text-end">Work ({{ $currency }})</th>
                            <th class="text-end">Payment ({{ $currency }})</th>
                            <th class="text-end">Balance ({{ $currency }})</th>
                            <th class="text-center"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="table-light">
                            <td>—</td>
                            <td><span class="badge bg-label-secondary">Opening</span></td>
                            <td>—</td>
                            <td>Starting balance</td>
                            <td class="text-end">—</td>
                            <td class="text-end">—</td>
                            <td class="text-end fw-semibold">{{ number_format($loader->opening_balance, 2) }}</td>
                            <td></td>
                        </tr>
                        @forelse($history as $h)
                            <tr>
                                <td>{{ $h->date }}</td>
                                <td>
                                    @if($h->type === 'work')
                                        <span class="badge bg-label-info">Work</span>
                                    @else
                                        <span class="badge bg-label-warning">Payment</span>
                                    @endif
                                </td>
                                <td>{{ $h->ref_no ?: '—' }}</td>
                                <td>{{ $h->notes ?: '—' }}</td>
                                <td class="text-end text-info">{{ $h->type === 'work' ? number_format($h->amount, 2) : '—' }}</td>
                                <td class="text-end text-danger">{{ $h->type === 'payment' ? number_format($h->amount, 2) : '—' }}</td>
                                <td class="text-end fw-semibold {{ $h->balance > 0 ? 'text-warning' : 'text-success' }}">{{ number_format($h->balance, 2) }}</td>
                                <td class="text-center">
                                    <form method="POST" action="{{ route('loaders.transactions.destroy', [$loader->id, $h->id]) }}" onsubmit="return confirm('Remove this khata entry and adjust balance?')" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" data-bs-toggle="tooltip" title="Remove"><i class="icon-base ti tabler-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted py-4">No khata entries yet — add one from the right panel.</td></tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-dark">
                        <tr>
                            <th colspan="4" class="text-end">Totals</th>
                            <th class="text-end">{{ number_format($loader->transactions->where('type', 'work')->sum('amount'), 2) }}</th>
                            <th class="text-end">{{ number_format($loader->transactions->where('type', 'payment')->sum('amount'), 2) }}</th>
                            <th class="text-end">{{ number_format($loader->current_balance, 2) }}</th>
                            <th></th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection