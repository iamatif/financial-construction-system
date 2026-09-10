@extends('backend.layouts.master')

@section('title', 'Work Categories')

@section('scripts')
<script>
    $(document).ready(function () {
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "4000",
            "extendedTimeOut": "1000"
        };
        @if(session('success'))
            toastr.success("{{ session('success') }}", 'Success');
        @endif
        @if(session('error'))
            toastr.error("{{ session('error') }}", 'Error');
        @endif
        @if($errors->any())
            toastr.error("{{ $errors->first() }}", 'Validation Error');
        @endif
    });
</script>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-12">
        <div class="card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <h5 class="card-title mb-0">Work Categories</h5>
                <div class="d-flex gap-2">
                    <a href="{{ route('work_categories.report') }}" class="btn btn-outline-info btn-sm">Category-wise Report</a>
                    <a href="{{ route('work_categories.create') }}" class="btn btn-primary btn-sm">+ Add Category</a>
                </div>
            </div>

            <div class="card-body border-bottom">
                <form method="GET" action="{{ route('work_categories.index') }}" class="row g-2">
                    <div class="col-md-6">
                        <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Search categories..." />
                    </div>
                    <div class="col-md-auto">
                        <button type="submit" class="btn btn-outline-secondary">Search</button>
                    </div>
                </form>
            </div>

            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $category)
                        <tr>
                            <td>{{ $categories->firstItem() + $loop->index }}</td>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td>
                                <form method="POST" action="{{ route('work_categories.toggle', $category->id) }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="badge bg-label-{{ $category->is_active ? 'success' : 'secondary' }} border-0" style="cursor:pointer;" title="Click to toggle">
                                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                </form>
                            </td>
                            <td>
                                <a href="{{ route('work_categories.edit', $category->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="{{ route('work_categories.destroy', $category->id) }}" onsubmit="return confirm('Delete this category?')" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No work categories found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer">
                {{ $categories->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
