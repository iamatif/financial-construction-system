@extends('backend.layouts.master')

@section('title', 'Machinery Profiles')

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
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-primary me-3"><i class="icon-base ti tabler-engine"></i></span>
            <div><h5 class="mb-0">{{ $machineries->count() }}</h5><small class="text-muted">Machines</small></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-success me-3"><i class="icon-base ti tabler-loader"></i></span>
            <div><h5 class="mb-0">{{ $machineries->where('status', true)->count() }}</h5><small class="text-muted">Active</small></div>
        </div></div>
    </div>
    <div class="col-md-4">
        <div class="card"><div class="card-body d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <span class="avatar-initial rounded bg-label-info me-3"><i class="icon-base ti tabler-history"></i></span>
                <div><h5 class="mb-0">{{ $machineries->sum('logs_count') }}</h5><small class="text-muted">Work Logs</small></div>
            </div>
            <a href="{{ route('machinery.create') }}" class="btn btn-primary btn-sm"><i class="icon-base ti tabler-plus me-1"></i>Add Machine</a>
        </div></div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Machinery Profiles</h5>
                <a href="{{ route('machinery.create') }}" class="btn btn-primary btn-sm d-md-none"><i class="icon-base ti tabler-plus me-1"></i>Add</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Machine</th>
                            <th>Owner</th>
                            <th>Vehicle No</th>
                            <th class="text-end">Hourly Rate</th>
                            <th class="text-center">Work Logs</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($machineries as $machine)
                            <tr>
                                <td class="fw-semibold"><i class="icon-base ti tabler-engine me-2 text-primary"></i>{{ $machine->name }}</td>
                                <td>{{ $machine->owner_name ?: '—' }}</td>
                                <td>{{ $machine->vechile_no ?: '—' }}</td>
                                <td class="text-end">{{ $currency }} {{ number_format($machine->hourly_rate, 2) }}<small class="text-muted">/hr</small></td>
                                <td class="text-center">{{ $machine->logs_count }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $machine->status ? 'bg-label-success' : 'bg-label-secondary' }}">{{ $machine->status ? 'Active' : 'Inactive' }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1" style="white-space: nowrap;">
                                        <a href="{{ route('machinery.edit', $machine->id) }}" class="btn btn-sm btn-icon btn-outline-secondary" data-bs-toggle="tooltip" title="Edit"><i class="icon-base ti tabler-pencil"></i></a>
                                        <form method="POST" action="{{ route('machinery.destroy', $machine->id) }}" onsubmit="return confirm('Delete {{ $machine->name }}? Logs will also be removed.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" data-bs-toggle="tooltip" title="Delete"><i class="icon-base ti tabler-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted py-4">No machinery profiles yet. <a href="{{ route('machinery.create') }}">Add your first machine.</a></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
