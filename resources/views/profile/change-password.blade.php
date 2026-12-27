@extends('adminlte::page')

@section('title', 'Change Password')

@section('content_header')
<div class="d-flex flex-wrap justify-content-between align-items-center">
    <div>
        <h1 class="mb-1">
            <i class="fas fa-shield-alt text-primary mr-2"></i>
            Change Password
        </h1>
        <p class="text-muted mb-0">
            Manage your Team 0001 account security.
        </p>
    </div>

    <ol class="breadcrumb mb-0 p-0 bg-transparent">
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}">Dashboard</a>
        </li>
        <li class="breadcrumb-item active">Change Password</li>
    </ol>
</div>
@stop

@section('content')

<div class="row">

    {{-- Password Form --}}
    <div class="col-lg-8">

        <div class="card card-outline card-primary shadow-sm">

            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-key mr-2"></i>
                    Update Your Password
                </h3>
            </div>

            <div class="card-body p-3 p-md-4">

                @if(session('status') === 'password-updated')
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle mr-2"></i>
                    Your password has been updated successfully.
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
                @endif

                @include('profile.partials.update-password-form')

            </div>
        </div>

    </div>

    {{-- Security Information --}}
    <div class="col-lg-4 mt-4 mt-lg-0">

        <div class="card card-outline card-info shadow-sm">

            <div class="card-header">
                <h3 class="card-title font-weight-bold">
                    <i class="fas fa-user-shield mr-2"></i>
                    Password Security
                </h3>
            </div>


            <div class="card-body">

                @php
                $user = auth()->user();

                $profileImage = $user->profile_photo_path
                ? asset('storage/' . $user->profile_photo_path)
                : asset('images/default-avatar.png');
                @endphp

                <div class="text-center">

                    {{-- Profile Picture --}}
                    <div class="mb-3">
                        <img src="{{ $profileImage }}"
                            alt="Profile Picture"
                            class="rounded-circle shadow-sm"
                            style="width: 115px; height: 115px; object-fit: cover; border: 4px solid #f1f1f1;"
                            onerror="this.onerror=null; this.src='{{ asset('images/default-avatar.png') }}';">

                    </div>

                    {{-- User Name --}}
                    <h5 class="font-weight-bold mb-1">
                        {{ $user->name ?: 'Team 0001 Member' }}
                    </h5>

                    {{-- Email --}}
                    <p class="text-muted small mb-3">
                        {{ $user->email ?: 'Email not available' }}
                    </p>

                    {{-- Account Status --}}
                    <span class="badge badge-success px-3 py-2 mb-3">
                        Account Active
                    </span>

                    <hr>

                    {{-- Edit Profile Button --}}
                    <a href="{{ route('profile.edit') }}"
                        class="btn btn-primary btn-block">
                        Edit Profile
                    </a>

                    <p class="text-muted small mt-3 mb-0">
                        Keep your profile information up to date.
                    </p>

                </div>

            </div>

        </div>

        <div class="small-box bg-primary shadow-sm mt-4 rounded">
            <div class="inner">
                <h5 class="font-weight-bold">Team 0001</h5>
                <p class="mb-0">Together We Build, Together We Grow.</p>
            </div>
            <div class="icon">
                <i class="fas fa-users"></i>
            </div>
        </div>

    </div>

</div>

@stop

@section('css')
<style>
    .password-field {
        position: relative;
    }

    .password-field .form-control {
        padding-right: 48px;
        height: 44px;
    }

    .password-field {
        position: relative;
    }

    .password-field .form-control {
        padding-right: 75px;
        height: 44px;
    }

    .password-toggle {
        position: absolute;
        right: 8px;
        top: 7px;
        border: 1px solid #dee2e6;
        background: #f8f9fa;
        color: #495057;
        border-radius: 4px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .password-toggle:hover {
        background: #007bff;
        color: #fff;
        border-color: #007bff;
    }

    .password-strength {
        height: 6px;
        border-radius: 10px;
        background: #e9ecef;
        overflow: hidden;
        margin-top: 10px;
    }

    .password-strength-bar {
        height: 100%;
        width: 0;
        transition: width .25s ease;
        background: #dc3545;
    }

    .password-hint {
        font-size: 12px;
    }

    .card {
        border-radius: 8px;
    }
</style>
@stop

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function() {

        // Show / Hide Password
        document.querySelectorAll('.password-toggle').forEach(function(button) {

            button.addEventListener('click', function() {

                const input = document.getElementById(this.dataset.target);

                if (!input) return;

                if (input.type === 'password') {
                    input.type = 'text';
                    this.textContent = 'Hide';
                } else {
                    input.type = 'password';
                    this.textContent = 'Show';
                }

            });

        });

        // Password Strength Indicator
        const passwordInput = document.getElementById('update_password_password');
        const strengthBar = document.getElementById('password-strength-bar');
        const strengthText = document.getElementById('password-strength-text');

        if (passwordInput && strengthBar && strengthText) {

            passwordInput.addEventListener('input', function() {

                const value = this.value;
                let score = 0;

                if (value.length >= 8) score++;
                if (/[a-z]/.test(value) && /[A-Z]/.test(value)) score++;
                if (/[0-9]/.test(value)) score++;
                if (/[^A-Za-z0-9]/.test(value)) score++;

                const levels = [{
                        width: '0%',
                        text: 'Enter a password',
                        color: '#e9ecef'
                    },
                    {
                        width: '25%',
                        text: 'Weak',
                        color: '#dc3545'
                    },
                    {
                        width: '50%',
                        text: 'Fair',
                        color: '#fd7e14'
                    },
                    {
                        width: '75%',
                        text: 'Good',
                        color: '#ffc107'
                    },
                    {
                        width: '100%',
                        text: 'Strong',
                        color: '#28a745'
                    }
                ];

                const level = value.length === 0 ?
                    levels[0] :
                    levels[score];

                strengthBar.style.width = level.width;
                strengthBar.style.backgroundColor = level.color;
                strengthText.textContent = level.text;
            });
        }

    });
</script>
@stop