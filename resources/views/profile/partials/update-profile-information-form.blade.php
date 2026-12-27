<div>
    <p class="text-muted mb-4">
        Update your personal information and email address.
    </p>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PATCH')

        <div class="row">

            {{-- Full Name --}}
            <div class="col-12 col-md-6">
                <div class="form-group">
                    <label for="name">Full Name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror shadow-none"
                        value="{{ old('name', $user->name) }}"
                        placeholder="Enter your full name"
                        autocomplete="name"
                        maxlength="255"
                        required
                        autofocus>

                    @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            {{-- Email Address --}}
            <div class="col-12 col-md-6">
                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class=" shadow-none form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $user->email) }}"
                        placeholder="Enter your email address"
                        autocomplete="email"
                        maxlength="255"
                        required>

                    @error('email')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            {{-- Phone Number --}}
            <div class="col-12 col-md-6 mt-4">
                <div class="form-group shadow-none">
                    <label class=" shadow-none" for="phone">Phone Number</label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        class=" shadow-none form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone', $user->phone ?? '') }}"
                        placeholder="Enter your phone number"
                        autocomplete="tel"
                        maxlength="15">

                    @error('phone')
                    <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>
            </div>

        </div>

        {{-- Actions --}}
        <div class="d-flex flex-wrap align-items-center mt-4">

            <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-save mr-1"></i>
                Save Changes
            </button>

            @if (session('status') === 'profile-updated')
            <span class="text-success ml-md-3 mt-2 mt-md-0">
                <i class="fas fa-check-circle mr-1"></i>
                Saved successfully.
            </span>
            @endif

        </div>

    </form>
</div>