@extends('backend.layouts.master')

@section('title', 'Notifications')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Notifications</h5>
        <form method="POST" action="{{ route('notifications.readall') }}" class="mb-0">
            @csrf
            <button class="btn btn-sm btn-primary" type="submit">Mark all as read</button>
        </form>
    </div>
    <div class="table-responsive text-nowrap">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Action</th>
                    <th>Module</th>
                    <th>Details</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notifications as $notification)
                <tr class="{{ $notification->is_read ? '' : 'table-active' }}">
                    <td>{{ $notification->user->name ?? 'System' }}</td>
                    <td><span class="badge bg-label-{{ $notification->action === 'created' ? 'success' : ($notification->action === 'updated' ? 'info' : 'warning') }}">{{ ucfirst($notification->action) }}</span></td>
                    <td>{{ Str::title(str_replace('_', ' ', $notification->model_name)) }}</td>
                    <td>
                        @php
                            $new = $notification->new_values ? json_decode($notification->new_values, true) : null;
                        @endphp
                        {{ is_array($new) ? Str::limit(json_encode($new), 60) : '—' }}
                    </td>
                    <td>{{ $notification->created_at->diffForHumans() }}</td>
                    <td>
                        @if(!$notification->is_read)
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="mb-0">
                                @csrf
                                <button class="btn btn-sm btn-outline-secondary" type="submit">Mark read</button>
                            </form>
                        @else
                            <span class="badge bg-label-secondary">Read</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-body-secondary py-4">No notifications found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">
        {{ $notifications->links() }}
    </div>
</div>
@endsection
