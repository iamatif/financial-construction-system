@extends('backend.layouts.master')

@section('title', 'Category-wise Report')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Category-wise Financial Report</h5>
                <a href="{{ route('work_categories.index') }}" class="btn btn-outline-secondary btn-sm">Back</a>
            </div>

            <div class="card-body border-bottom">
                <div class="row text-center g-3">
                    <div class="col-md-4">
                        <div class="border rounded p-3">
                            <div class="small text-muted">Total Budget / Billed</div>
                            <div class="fs-4 fw-semibold">{{ number_format($totals->total, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded p-3">
                            <div class="small text-muted">Total Paid</div>
                            <div class="fs-4 fw-semibold text-success">{{ number_format($totals->paid, 2) }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded p-3">
                            <div class="small text-muted">Total Outstanding</div>
                            <div class="fs-4 fw-semibold text-danger">{{ number_format($totals->outstanding, 2) }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive text-nowrap">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Category</th>
                            <th>Contractors</th>
                            <th class="text-end">Billed</th>
                            <th class="text-end">Paid</th>
                            <th class="text-end">Outstanding</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $row->name }}</td>
                            <td>
                                @if($row->contractors_count > 0)
                                    <span class="badge bg-label-primary">{{ $row->contractors_count }}</span>
                                @else
                                    <span class="text-muted small">Not Assigned</span>
                                @endif
                            </td>
                            <td class="text-end">{{ number_format($row->total, 2) }}</td>
                            <td class="text-end text-success">{{ number_format($row->paid, 2) }}</td>
                            <td class="text-end {{ $row->outstanding > 0 ? 'text-danger fw-semibold' : '' }}">{{ number_format($row->outstanding, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No categories found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr class="table-light fw-semibold">
                            <td colspan="3">Total</td>
                            <td class="text-end">{{ number_format($totals->total, 2) }}</td>
                            <td class="text-end">{{ number_format($totals->paid, 2) }}</td>
                            <td class="text-end">{{ number_format($totals->outstanding, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
