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

@stop