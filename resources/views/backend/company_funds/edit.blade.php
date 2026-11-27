@extends('backend.layouts.master')

@section('title', 'Edit Fund')

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if($errors->any()) toastr.error("{{ $errors->first() }}", 'Validation Error'); @endif
    });
</script>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit Fund: {{ $fund->ref_no }}</h5>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('company_funds.update', $fund->id) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="amount">Amount <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" class="form-control @error('amount') is-invalid @enderror" id="amount" name="amount" value="{{ old('amount', $fund->amount) }}" required />
                            <div class="form-text text-warning">Changing amount also adjusts the bank balance.</div>
                            @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="received_date">Received Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('received_date') is-invalid @enderror" id="received_date" name="received_date" value="{{ old('received_date', $fund->received_date ? $fund->received_date->format('Y-m-d') : '') }}" required />
                            @error('received_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="bank_account_id">Bank / Cash Account <span class="text-danger">*</span></label>
                            <select class="form-select @error('bank_account_id') is-invalid @enderror" id="bank_account_id" name="bank_account_id" required>
                                <option value="">Select account...</option>
                                @foreach($accounts as $account)
                                    <option value="{{ $account->id }}" {{ old('bank_account_id', $fund->bank_account_id) == $account->id ? 'selected' : '' }}>
                                        {{ $account->account_name }} ({{ ucfirst($account->type) }})
                                    </option>
                                @endforeach
                            </select>
                            @error('bank_account_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="payment_method">Payment Method <span class="text-danger">*</span></label>
                            <select class="form-select @error('payment_method') is-invalid @enderror" id="payment_method" name="payment_method" required>
                                @foreach(['Online Transfer'=>'Online Transfer','Cheque'=>'Cheque','Bank Transfer'=>'Bank Transfer','Cash Deposit'=>'Cash Deposit','Demand Draft'=>'Demand Draft'] as $val=>$label)
                                    <option value="{{ $val }}" {{ old('payment_method', $fund->payment_method) === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('payment_method')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="ref_no">Ref No / Transaction ID <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('ref_no') is-invalid @enderror" id="ref_no" name="ref_no" value="{{ old('ref_no', $fund->ref_no) }}" required />
                            @error('ref_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="attachment">Attachment (Proof)</label>
                            <input type="file" class="form-control @error('attachment') is-invalid @enderror" id="attachment" name="attachment" accept=".jpg,.jpeg,.png,.webp,.pdf" />
                            @if($fund->attachment)
                                <div class="form-text">Current: <a href="{{ route('media.download', ['fund', $fund->id, basename($fund->attachment), 'inline' => 1], false) }}" target="_blank">{{ basename($fund->attachment) }}</a></div>
                            @endif
                            @error('attachment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="notes">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $fund->notes) }}</textarea>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <a href="{{ route('company_funds.show', $fund->id) }}" class="btn btn-outline-info">View</a>
                        <a href="{{ route('company_funds.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
