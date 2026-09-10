@extends('backend.layouts.master')

@section('title', 'Edit Work Log')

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
            <div class="card-header"><h5 class="card-title mb-0">Edit Work Log</h5></div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('machinery_logs.update', $machinery_log->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="machinery_id">Machinery <span class="text-danger">*</span></label>
                            <select class="form-select @error('machinery_id') is-invalid @enderror" id="machinery_id" name="machinery_id" required>
                                <option value="">Select machinery</option>
                                @foreach($machineries as $m)
                                    <option value="{{ $m->id }}" {{ old('machinery_id', $machinery_log->machinery_id) == $m->id ? 'selected' : '' }}>{{ $m->name }} ({{ number_format($m->hourly_rate, 2) }}/hr)</option>
                                @endforeach
                            </select>
                            @error('machinery_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="site_id">Site <span class="text-danger">*</span></label>
                            <select class="form-select @error('site_id') is-invalid @enderror" id="site_id" name="site_id" required>
                                <option value="">Select site</option>
                                @foreach($sites as $s)
                                    <option value="{{ $s->id }}" {{ old('site_id', $machinery_log->site_id) == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                @endforeach
                            </select>
                            @error('site_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="work_date">Work Date <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('work_date') is-invalid @enderror" id="work_date" name="work_date" value="{{ old('work_date', $machinery_log->work_date ? $machinery_log->work_date->format('Y-m-d') : '') }}" required />
                            @error('work_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="total_hours">Total Hours <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" class="form-control @error('total_hours') is-invalid @enderror" id="total_hours" name="total_hours" value="{{ old('total_hours', $machinery_log->total_hours) }}" required />
                            @error('total_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="rate_at_time">Rate at Time <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0" class="form-control @error('rate_at_time') is-invalid @enderror" id="rate_at_time" name="rate_at_time" value="{{ old('rate_at_time', $machinery_log->rate_at_time) }}" required />
                            @error('rate_at_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="notes">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes', $machinery_log->notes) }}</textarea>
                            @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Work Log</button>
                        <a href="{{ route('machinery_logs.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
