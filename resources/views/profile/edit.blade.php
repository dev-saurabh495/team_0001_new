@extends('adminlte::page')

@section('title', 'My Profile')

@section('content_header')
    <div class="row">
        <div class="col-12">
            <div class="d-flex flex-wrap justify-content-between align-items-center">
                <h1 class="m-0">My Profile</h1>

                <ol class="breadcrumb mb-0 p-0 bg-transparent">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item active">Profile</li>
                </ol>
            </div>
        </div>
    </div>
@stop

@section('content')

    {{-- Profile Information --}}
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-primary mb-4">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-edit mr-2"></i>
                        Profile Information
                    </h3>
                </div>

                <div class="card-body p-3 p-md-4">
                    @include('profile.partials.update-profile-information-form')
                </div>

            </div>
        </div>
    </div>

    {{-- Update Password --}}
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-primary mb-4">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-lock mr-2"></i>
                        Update Password
                    </h3>
                </div>

                <div class="card-body p-3 p-md-4">
                    @include('profile.partials.update-password-form')
                </div>

            </div>
        </div>
    </div>

    {{-- Delete Account --}}
    <div class="row">
        <div class="col-12">
            <div class="card card-outline card-danger mb-4">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-trash-alt mr-2"></i>
                        Delete Account
                    </h3>
                </div>

                <div class="card-body p-3 p-md-4">
                    @include('profile.partials.delete-user-form')
                </div>

            </div>
        </div>
    </div>

@stop
