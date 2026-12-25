@extends('adminlte::page')

@section('title', 'My Dashboard')

@section('content_header')

@php
$currentRoute = Route::currentRouteName();

$breadcrumbs = [
[
'label' => 'Home',
'url' => route('dashboard'),
],
[
'label' => 'Dashboard',
'active' => true,
],
];
@endphp

<x-adminlte-content-header
    title="My Dashboard"
    :breadcrumbs="$breadcrumbs" />

@stop

@section('content')

{{-- Dashboard Statistics --}}
<div class="row">

    {{-- Community Members --}}
    <div class="col-lg-4 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $stats['members'] ?? 0 }}</h3>
                <p>Community Members</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    {{-- Events --}}
    <div class="col-lg-4 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $stats['events'] ?? 0 }}</h3>
                <p>Total Events</p>
            </div>
            <div class="icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
        </div>
    </div>

    {{-- News --}}
    <div class="col-lg-4 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $stats['news'] ?? 0 }}</h3>
                <p>Published News</p>
            </div>
            <div class="icon">
                <i class="fas fa-newspaper"></i>
            </div>
        </div>
    </div>

</div>


{{-- Welcome and Profile --}}
<div class="row">

    {{-- Welcome Card --}}
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-handshake mr-2"></i>
                    Welcome to Team 0001
                </h3>
            </div>

            <div class="card-body">

                <h4>Hello, {{ auth()->user()->name }}!</h4>

                <p class="text-muted">
                    Welcome to Team 0001 community.
                    Together we build, together we grow.
                    Stay connected with community members,
                    participate in events and be a part of our journey.
                </p>

                <hr>

                <h5>Our Values</h5>

                <span class="badge badge-primary mr-1">Unity</span>
                <span class="badge badge-success mr-1">Brotherhood</span>
                <span class="badge badge-info mr-1">Discipline</span>
                <span class="badge badge-warning mr-1">Respect</span>
                <span class="badge badge-danger mr-1">Growth</span>

            </div>
        </div>

    </div>


    {{-- Member Profile --}}
    <div class="col-md-4">

        <div class="card card-primary">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user mr-2"></i>
                    My Profile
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
                    Edit My Profile
                </a>
            </div>

        </div>

    </div>

</div>

@stop