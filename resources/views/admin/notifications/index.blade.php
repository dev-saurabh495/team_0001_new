@extends('adminlte::page')

@section('title', 'Notifications')

@section('content_header')
<h1>All Notifications</h1>
<p class="text-muted">Monitor member activities and account notifications.</p>
@stop

@section('content')

<div class="row">
    <div class="col-md-6">
        <div class="info-box">
            <span class="info-box-icon bg-info">
                <i class="fas fa-bell"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Total Notifications</span>
                <span class="info-box-number">{{ $totalNotifications }}</span>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="info-box">
            <span class="info-box-icon bg-warning">
                <i class="fas fa-envelope"></i>
            </span>
            <div class="info-box-content">
                <span class="info-box-text">Unread Notifications</span>
                <span class="info-box-number">{{ $unreadNotifications }}</span>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">All Notifications</h3>

        @if($unreadNotifications > 0)
        <form action="{{ route('admin.notifications.readAll') }}"
            method="POST">
            @csrf
            <button class="btn btn-sm btn-primary">
                <i class="fas fa-check-double"></i>
                Mark All as Read
            </button>
        </form>
        @endif
    </div>

    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Title</th>
                    <th>Message</th>
                    <th>Date & Time</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($notifications as $notification)
                @php
                $type = $notification->data['type'] ?? 'activity';
                $isRead = !is_null($notification->read_at);
                @endphp

                <tr>
                    <td>
                        <span class="badge badge-info">
                            {{ ucfirst($type) }}
                        </span>
                    </td>

                    <td>
                        {{ $notification->data['title'] ?? 'Notification' }}
                    </td>

                    <td>
                        {{ $notification->data['message'] ?? 'No message available.' }}
                    </td>

                    <td>
                        {{ $notification->created_at->format('d M Y, h:i A') }}
                    </td>

                    <td>
                        @if($isRead)
                        <span class="badge badge-success">Read</span>
                        @else
                        <span class="badge badge-warning">Unread</span>
                        @endif
                    </td>

                    <td>
                        @if(!$isRead)
                        <form action="{{ route('admin.notifications.read', $notification->id) }}"
                            method="POST">
                            @csrf

                            <button class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-check"></i>
                                Mark Read
                            </button>
                        </form>
                        @else
                        <span class="text-muted">Completed</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                        <i class="fas fa-bell-slash fa-2x mb-2"></i>
                        <p class="mb-0">No notifications found.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($notifications->hasPages())
    <div class="card-footer clearfix">
        {{ $notifications->links() }}
    </div>
    @endif
</div>

@stop