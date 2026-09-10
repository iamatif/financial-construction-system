@extends('backend.layouts.master')

@section('title', 'Machinery Work Logs')

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if(session('success')) toastr.success("{{ session('success') }}", 'Success'); @endif
        @if(session('error')) toastr.error("{{ session('error') }}", 'Error'); @endif
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
</script>
@endsection

@section('content')

{{-- SUMMARY --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-primary me-3"><i class="icon-base ti tabler-hourglass"></i></span>
            <div><div class="text-muted small">Total Hours</div><h5 class="mb-0 fw-bold">{{ number_format($summary->total_hours, 2) }}</h5></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-info me-3"><i class="icon-base ti tabler-loader"></i></span>
            <div><div class="text-muted small">Work Entries</div><h5 class="mb-0 fw-bold">{{ $summary->count }}</h5></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <span class="avatar-initial rounded bg-label-success me-3"><i class="icon-base ti tabler-clock"></i></span>
                <div><div class="text-muted small">Total Machinery Cost</div><h5 class="mb-0 fw-bold text-success">{{ $currency }} {{ number_format($summary->total_cost, 2) }}</h5></div>
            </div>
            <a href="{{ route('machinery_logs.create') }}" class="btn btn-primary btn-sm"><i class="icon-base ti tabler-plus me-1"></i>Add Log</a>
        </div></div>
    </div>
</div>

{{-- COST PER SITE --}}
<div class="card mb-4">
    <div class="card-header"><h5 class="card-title mb-0">Total Machinery Cost per Site</h5></div>
    <div class="table-responsive">
        <table class="table table-sm mb-0">
            <thead class="table-light"><tr><th>Site</th><th class="text-end">Hours</th><th class="text-end">Total Cost</th></tr></thead>
            <tbody>
                @forelse($perSite as $row)
                    <tr>
                        <td class="fw-semibold">{{ $row->site->name ?? '—' }}</td>
                        <td class="text-end">{{ number_format($row->hours, 2) }}</td>
                        <td class="text-end fw-semibold text-primary">{{ $currency }} {{ number_format($row->cost, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted py-4">No machinery work recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- LOGS TABLE --}}
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Work Logs</h5>
        <a href="{{ route('machinery_logs.create') }}" class="btn btn-primary btn-sm d-md-none">+ Add Log</a>
    </div>

    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('machinery_logs.index') }}" class="row g-2 align-items-center">
            <div class="col-md-3 col-sm-6">
                <select name="machinery_id" class="form-select form-select-sm">
                    <option value="">All Machinery</option>
                    @foreach($machineries as $m)
                        <option value="{{ $m->id }}" {{ request('machinery_id') == $m->id ? 'selected' : '' }}>{{ $m->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <select name="site_id" class="form-select form-select-sm">
                    <option value="">All Sites</option>
                    @foreach($sites as $s)
                        <option value="{{ $s->id }}" {{ request('site_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-sm-4">
                <input type="date" name="from" value="{{ request('from') }}" class="form-control form-control-sm" placeholder="From" />
            </div>
            <div class="col-md-2 col-sm-4">
                <input type="date" name="to" value="{{ request('to') }}" class="form-control form-control-sm" placeholder="To" />
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="btn-group w-100">
                    <button class="btn btn-primary btn-sm"><i class="icon-base ti tabler-filter me-1"></i>Filter</button>
                    <a href="{{ route('machinery_logs.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Machinery</th>
                    <th>Site</th>
                    <th class="text-end">Hours</th>
                    <th class="text-end">Rate</th>
                    <th class="text-end">Total</th>
                    <th>Notes</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>{{ $log->work_date ? $log->work_date->format('d M Y') : '—' }}</td>
                        <td class="fw-semibold">{{ $log->machinery->name ?? '—' }}</td>
                        <td>{{ $log->site->name ?? '—' }}</td>
                        <td class="text-end">{{ number_format($log->total_hours, 2) }}</td>
                        <td class="text-end">{{ $currency }} {{ number_format($log->rate_at_time, 2) }}</td>
                        <td class="text-end fw-semibold">{{ $currency }} {{ number_format($log->total_amount, 2) }}</td>
                        <td class="text-truncate text-muted" style="max-width:160px">{{ $log->notes ?: '—' }}</td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1" style="white-space: nowrap;">
                                <a href="{{ route('machinery_logs.edit', $log->id) }}" class="btn btn-sm btn-icon btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="icon-base ti tabler-pencil"></i></a>
                                <form method="POST" action="{{ route('machinery_logs.destroy', $log->id) }}" onsubmit="return confirm('Delete this work log?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" data-bs-toggle="tooltip" title="Delete"><i class="icon-base ti tabler-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No work logs found. <a href="{{ route('machinery_logs.create') }}">Record your first log.</a></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
        <div class="card-footer">{{ $logs->links() }}</div>
    @endif
</div>
@endsection
