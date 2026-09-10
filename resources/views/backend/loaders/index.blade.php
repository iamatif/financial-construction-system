@extends('backend.layouts.master')

@section('title', 'Loaders')

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: "4000", extendedTimeOut: "1000" };
        @if(session('success')) toastr.success("{{ session('success') }}", 'Success'); @endif
        @if(session('error')) toastr.error("{{ session('error') }}", 'Error'); @endif
        @if($errors->any()) toastr.error("{{ $errors->first() }}", 'Validation Error'); @endif
        $('[data-bs-toggle="tooltip"]').tooltip();

        var timer = null;
        function go() {
            clearTimeout(timer);
            timer = setTimeout(function () {
                var val = $('#liveSearch').val();
                var url = @js(route('loaders.index')) + '?search=' + encodeURIComponent(val);
                window.location.href = url;
            }, 400);
        }
        $('#liveSearch').on('input', function () {
            $('#searchClear').toggleClass('d-none', $(this).val().length === 0);
            go();
        });
        $('#liveSearch').on('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); go(); } });
        $('#searchClear').on('click', function () { $('#liveSearch').val('').trigger('input'); });
    });
</script>
@endsection

@section('content')

{{-- SUMMARY --}}
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-primary me-3"><i class="icon-base ti tabler-truck"></i></span>
            <div><h5 class="mb-0">{{ $summary->total }}</h5><small class="text-muted">Total Loaders</small></div>
        </div></div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card"><div class="card-body d-flex align-items-center">
            <span class="avatar-initial rounded bg-label-success me-3"><i class="icon-base ti tabler-circle-check"></i></span>
            <div><h5 class="mb-0">{{ $summary->active }}</h5><small class="text-muted">Active</small></div>
        </div></div>
    </div>
    <div class="col-xl-6 col-12">
        <div class="card"><div class="card-body d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <span class="avatar-initial rounded bg-label-danger me-3"><i class="icon-base ti tabler-wallet"></i></span>
                <div><h5 class="mb-0">{{ $currency }} {{ number_format($summary->balance, 2) }}</h5><small class="text-muted">Total Balance (Work − Paid)</small></div>
            </div>
            <a href="{{ route('loaders.create') }}" class="btn btn-primary btn-sm"><i class="icon-base ti tabler-plus me-1"></i>Add Loader</a>
        </div></div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">All Loaders</h5>
                <a href="{{ route('loaders.create') }}" class="btn btn-primary btn-sm d-md-none">+ Add Loader</a>
            </div>

            <div class="card-body border-bottom">
                <form method="GET" action="{{ route('loaders.index') }}" class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <input type="text" name="search" id="liveSearch" value="{{ $search }}" class="form-control" placeholder="Search by name, phone or CNIC..." autocomplete="off" />
                    </div>
                    <div class="col-md-auto">
                        <button type="button" id="searchClear" class="btn btn-outline-secondary {{ empty($search) ? 'd-none' : '' }}">Clear</button>
                    </div>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>CNIC</th>
                            <th class="text-end">Transactions</th>
                            <th class="text-end">Current Balance</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($loaders as $loader)
                            <tr>
                                <td>
                                    <a href="{{ route('loaders.show', $loader->id) }}" class="text-heading fw-semibold">{{ $loader->name }}</a>
                                </td>
                                <td>{{ $loader->phone ?: '—' }}</td>
                                <td>{{ $loader->cnic ?: '—' }}</td>
                                <td class="text-end">{{ $loader->transactions_count }}</td>
                                <td class="text-end {{ $loader->current_balance > 0 ? 'text-danger fw-semibold' : 'text-success' }}">
                                    {{ $currency }} {{ number_format($loader->current_balance, 2) }}
                                </td>
                                <td class="text-center">
                                    <span class="badge {{ $loader->status ? 'bg-label-success' : 'bg-label-secondary' }}">{{ $loader->status ? 'Active' : 'Inactive' }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-1" style="white-space: nowrap;">
                                        <a href="{{ route('loaders.show', $loader->id) }}" class="btn btn-sm btn-icon btn-outline-primary" data-bs-toggle="tooltip" title="Khata / Profile">
                                            <i class="icon-base ti tabler-book"></i>
                                        </a>
                                        <a href="{{ route('loaders.edit', $loader->id) }}" class="btn btn-sm btn-icon btn-outline-secondary" data-bs-toggle="tooltip" title="Edit">
                                            <i class="icon-base ti tabler-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('loaders.destroy', $loader->id) }}" onsubmit="return confirm('Delete {{ $loader->name }}? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-icon btn-outline-danger" data-bs-toggle="tooltip" title="Delete">
                                                <i class="icon-base ti tabler-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    No loaders found. @if(!empty($search)) Try adjusting your search. @else <a href="{{ route('loaders.create') }}">Add your first loader.</a> @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($loaders->hasPages())
                <div class="card-footer">
                    {{ $loaders->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection