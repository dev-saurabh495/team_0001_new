<div>
    <p class="text-muted mb-4">
        Keep your account secure by using a strong password.
    </p>

    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')

        <div class="form-row">

            {{-- Current Password --}}
            <div class="form-group col-12 col-lg-4">
                <label for="update_password_current_password">
                    Current Password
                </label>

                <input
                    type="password"
                    id="update_password_current_password"
                    name="current_password"
                    class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif"
                    placeholder="Current password"
                    autocomplete="current-password"
                >

                @if($errors->updatePassword->has('current_password'))
                    <span class="invalid-feedback">
                        {{ $errors->updatePassword->first('current_password') }}
                    </span>
                @endif
            </div>

            {{-- New Password --}}
            <div class="form-group col-12 col-lg-4">
                <label for="update_password_password">
                    New Password
                </label>

                <input
                    type="password"
                    id="update_password_password"
                    name="password"
                    class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif"
                    placeholder="New password"
                    autocomplete="new-password"
                >

                @if($errors->updatePassword->has('password'))
                    <span class="invalid-feedback">
                        {{ $errors->updatePassword->first('password') }}
                    </span>
                @endif
            </div>

            {{-- Confirm Password --}}
            <div class="form-group col-12 col-lg-4">
                <label for="update_password_password_confirmation">
                    Confirm New Password
                </label>

                <input
                    type="password"
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif"
                    placeholder="Confirm password"
                    autocomplete="new-password"
                >

                @if($errors->updatePassword->has('password_confirmation'))
                    <span class="invalid-feedback">
                        {{ $errors->updatePassword->first('password_confirmation') }}
                    </span>
                @endif
            </div>

        </div>

        <div class="mt-2">
            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-key mr-1"></i>
                Update Password
            </button>

            @if (session('status') === 'password-updated')
                <span class="text-success ml-2">
                    <i class="fas fa-check-circle"></i>
                    Password updated successfully.
                </span>
            @endif
        </div>

    </form>
</div>
