<div>
    <p class="text-muted mb-4">
        <i class="fas fa-info-circle mr-1"></i>
        Keep your account secure by using a strong password.
    </p>

    <form method="POST" action="{{ route('profile.password.update') }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="update_password_current_password">
                Current Password <span class="text-danger">*</span>
            </label>

            <div class="password-field">
                <input
                    type="password"
                    id="update_password_current_password"
                    name="current_password"
                    class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif"
                    placeholder="Enter your current password"
                    autocomplete="current-password"
                    required>

                <button type="button"
                    class="password-toggle"
                    data-target="update_password_current_password">
                    Show
                </button>
            </div>

            @if($errors->updatePassword->has('current_password'))
            <span class="text-danger small">
                {{ $errors->updatePassword->first('current_password') }}
            </span>
            @endif
        </div>

        <div class="form-group">
            <label for="update_password_password">
                New Password <span class="text-danger">*</span>
            </label>

            <div class="password-field">
                <input
                    type="password"
                    id="update_password_password"
                    name="password"
                    class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif"
                    placeholder="Enter your new password"
                    autocomplete="new-password"
                    required>

                <button type="button"
                    class="password-toggle"
                    data-target="update_password_password">
                    Show
                </button>
            </div>

            <div class="password-strength">
                <div class="password-strength-bar" id="password-strength-bar"></div>
            </div>

            <small class="password-hint text-muted">
                Password strength:
                <span id="password-strength-text">Enter a password</span>
            </small>

            @if($errors->updatePassword->has('password'))
            <div class="text-danger small mt-1">
                {{ $errors->updatePassword->first('password') }}
            </div>
            @endif
        </div>

        <div class="form-group">
            <label for="update_password_password_confirmation">
                Confirm New Password <span class="text-danger">*</span>
            </label>

            <div class="password-field">
                <input
                    type="password"
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Confirm your new password"
                    autocomplete="new-password"
                    required>

                <button type="button"
                    class="password-toggle"
                    data-target="update_password_password_confirmation">
                    Show
                </button>
            </div>
        </div>

        <hr>

        <div class="d-flex flex-wrap align-items-center justify-content-between">

            <small class="text-muted mb-2">
                <i class="fas fa-lock mr-1"></i>
                Your password is securely encrypted.
            </small>

            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-key mr-1"></i>
                Update Password
            </button>

        </div>

    </form>
</div>