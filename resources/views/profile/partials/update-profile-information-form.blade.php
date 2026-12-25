<div>
    <p class="text-muted mb-4">
        Update your personal information and email address.
    </p>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <div class="form-row">

            <div class="form-group col-12 col-md-6">
                <label for="name">Full Name</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $user->name) }}"
                    placeholder="Enter your full name"
                    required
                    autofocus
                >

                @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group col-12 col-md-6">
                <label for="email">Email Address</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $user->email) }}"
                    placeholder="Enter your email address"
                    required
                >

                @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

        </div>

        <div class="mt-2">
            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save mr-1"></i>
                Save Changes
            </button>

            @if (session('status') === 'profile-updated')
                <span class="text-success ml-2">
                    <i class="fas fa-check-circle"></i>
                    Saved successfully.
                </span>
            @endif
        </div>

    </form>
</div>
