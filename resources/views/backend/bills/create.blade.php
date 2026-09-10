@extends('backend.layouts.master')

@section('title', 'Record New Bill')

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
    <div class="col-12 col-lg-10">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0">Record New Bill</h5></div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('bills.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="bill_no">Bill No</label>
                            <input type="text" class="form-control @error('bill_no') is-invalid @enderror" id="bill_no" name="bill_no" value="{{ old('bill_no', $maxBillNo) }}" />
                            <small class="text-muted">Auto-generated if left blank.</small>
                            @error('bill_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="bill_date">Bill Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('bill_date') is-invalid @enderror" id="bill_date" name="bill_date" value="{{ old('bill_date', date('Y-m-d')) }}" required />
                            @error('bill_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="party_id">Party <span class="text-danger">*</span></label>
                            <select class="form-select @error('party_id') is-invalid @enderror" id="party_id" name="party_id" required>
                                <option value="">Select party</option>
                                @foreach($parties as $p)<option value="{{ $p->id }}" {{ old('party_id') == $p->id ? 'selected' : '' }}>{{ $p->name }} ({{ ucfirst($p->type) }})</option>@endforeach
                            </select>
                            @error('party_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="site_id">Site <span class="text-danger">*</span></label>
                            <select class="form-select @error('site_id') is-invalid @enderror" id="site_id" name="site_id" required>
                                <option value="">Select site</option>
                                @foreach($sites as $s)<option value="{{ $s->id }}" {{ old('site_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>@endforeach
                            </select>
                            @error('site_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="work_category_id">Work Category</label>
                            <select class="form-select @error('work_category_id') is-invalid @enderror" id="work_category_id" name="work_category_id">
                                <option value="">Select category (optional)</option>
                                @foreach($categories as $c)<option value="{{ $c->id }}" {{ old('work_category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>@endforeach
                            </select>
                            @error('work_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="total_amount">Total Amount <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" class="form-control @error('total_amount') is-invalid @enderror" id="total_amount" name="total_amount" value="{{ old('total_amount') }}" required />
                            @error('total_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="paid_amount">Paid Amount</label>
                            <input type="number" step="0.01" min="0" class="form-control @error('paid_amount') is-invalid @enderror" id="paid_amount" name="paid_amount" value="{{ old('paid_amount', 0) }}" />
                            <small class="text-muted">Balance and status update automatically.</small>
                            @error('paid_amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label" for="attachment">Attachment</label>
                            <input type="file" class="form-control @error('attachment') is-invalid @enderror" id="attachment" name="attachment" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" />
                            <small class="text-muted">Scan/photo of the bill (optional).</small>
                            @error('attachment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="notes">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Save Bill</button>
                        <a href="{{ route('bills.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
