@extends('adminlte::page')

@section('title', 'Admin Dashboard')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <h1>Dashboard</h1>
    <span class="text-muted">
        <i class="fas fa-tachometer-alt mr-1"></i>
        Admin Panel
    </span>
</div>
@stop

@section('content')

{{-- Dashboard Statistics --}}
<div class="row">

    {{-- Members --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $stats['members'] }}</h3>
                <p>Total Members</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    {{-- Events --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $stats['events'] }}</h3>
                <p>Total Events</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>
    </div>

    {{-- News --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $stats['news'] }}</h3>
                <p>Published News</p>
            </div>
            <div class="icon">
                <i class="fas fa-newspaper"></i>
            </div>
        </div>
    </div>

    {{-- Messages --}}
    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $stats['messages'] }}</h3>
                <p>Total Messages</p>
            </div>
            <div class="icon">
                <i class="fas fa-envelope"></i>
            </div>
        </div>
    </div>

</div>


{{-- Dashboard Information --}}
<div class="row">

    {{-- Welcome Card --}}
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-info-circle mr-2"></i>
                    Welcome to Team 0001 Admin Panel
                </h3>
            </div>

            <div class="card-body">

                <h5>Hello, {{ auth()->user()->name }}!</h5>

                <p class="text-muted mb-0">
                    Welcome to your administration dashboard.
                    You can manage community members, events,
                    news, gallery and other activities from here.
                </p>

            </div>
        </div>

    </div>


    {{-- Admin Account --}}
    <div class="col-md-4">

        <div class="card card-primary">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user mr-2"></i>
                    Admin Account
                </h3>
            </div>

            <div class="card-body text-center">

                <i class="fas fa-user-circle fa-4x text-primary mb-3"></i>

                <h5>{{ auth()->user()->name }}</h5>

                <p class="text-muted mb-3">
                    {{ auth()->user()->email }}
                </p>

                <hr>

                <div class="row">
                    <div class="col-6 text-left">
                        <strong>Member ID</strong>
                    </div>

                    <div class="col-6 text-right">
                        {{ auth()->user()->member_id ?? 'Pending' }}
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-6 text-left">
                        <strong>Role</strong>
                    </div>

                    <div class="col-6 text-right text-capitalize">
                        {{ str_replace('-', ' ', auth()->user()->getRoleNames()->first() ?? 'member') }}
                    </div>
                </div>

            </div>

            <div class="card-footer">
                <a href="{{ route('profile.edit') }}"
                    class="btn btn-primary btn-block">
                    <i class="fas fa-user-edit mr-1"></i>
                    Manage Profile
                </a>
            </div>

        </div>

    </div>

</div>


{{-- Quick Information --}}
<div class="row">

    <div class="col-md-4">
        <div class="info-box">
            <span class="info-box-icon bg-info">
                <i class="fas fa-users"></i>
            </span>

            <div class="info-box-content">
                <span class="info-box-text">Community Members</span>
                <span class="info-box-number">
                    {{ $stats['members'] }}
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-box">
            <span class="info-box-icon bg-success">
                <i class="fas fa-calendar-alt"></i>
            </span>

            <div class="info-box-content">
                <span class="info-box-text">Total Events</span>
                <span class="info-box-number">
                    {{ $stats['events'] }}
                </span>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="info-box">
            <span class="info-box-icon bg-warning">
                <i class="fas fa-newspaper"></i>
            </span>

            <div class="info-box-content">
                <span class="info-box-text">Published News</span>
                <span class="info-box-number">
                    {{ $stats['news'] }}
                </span>
            </div>
        </div>
    </div>

</div>


{{-- Latest Notifications --}}
<div class="row">
    <div class="col-12">

        <div class="card card-primary card-outline">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-bell mr-2"></i>
                    Latest Notifications
                </h3>

                <div class="card-tools">
                    <span class="badge badge-danger">
                        {{ $unreadNotifications }} Unread
                    </span>
                </div>
            </div>

            <div class="card-body p-0">

                @forelse($notifications as $notification)

                @php
                $data = $notification->data;
                $type = $data['type'] ?? 'activity';

                $icon = match($type) {
                'login' => 'fa-sign-in-alt',
                'logout' => 'fa-sign-out-alt',
                default => 'fa-bell',
                };

                $color = match($type) {
                'login' => 'success',
                'logout' => 'warning',
                default => 'info',
                };
                @endphp

                <div class="d-flex align-items-start p-3 border-bottom">

                    <div class="mr-3">
                        <span class="badge badge-{{ $color }} p-2">
                            <i class="fas {{ $icon }}"></i>
                        </span>
                    </div>

                    <div class="flex-grow-1">

                        <div class="d-flex justify-content-between flex-wrap">
                            <strong>
                                {{ $data['title'] ?? 'New Notification' }}
                            </strong>

                            <small class="text-muted">
                                {{ $notification->created_at->diffForHumans() }}
                            </small>
                        </div>

                        <p class="text-muted mb-1">
                            {{ $data['message'] ?? 'You have a new notification.' }}
                        </p>

                        @if($notification->read_at)
                        <small class="text-success">
                            <i class="fas fa-check-double"></i> Read
                        </small>
                        @else
                        <small class="text-primary">
                            <i class="fas fa-circle"></i> Unread
                        </small>
                        @endif

                    </div>

                    @if(!$notification->read_at)
                    <form action="{{ route('admin.notifications.read', $notification->id) }}"
                        method="POST">
                        @csrf

                        <button type="submit"
                            class="btn btn-sm btn-outline-primary"
                            title="Mark as read">
                            <i class="fas fa-check"></i>
                        </button>
                    </form>
                    @endif

                </div>

                @empty

                <div class="text-center p-4">
                    <i class="fas fa-bell-slash fa-2x text-muted mb-2"></i>

                    <p class="text-muted mb-0">
                        No notifications available yet.
                    </p>
                </div>

                @endforelse

            </div>

            <div class="card-footer text-center">
                <a href="{{ route('admin.notifications.index') }}">
                    View All Notifications
                    <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>

        </div>

    </div>
</div>


@stop