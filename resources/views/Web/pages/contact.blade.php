@extends('Web.layouts.app')

@section('title', __('contact.meta_title'))
@section('meta_description', __('contact.meta_description'))

@section('content')

<section class="team0001-contact-page">

    {{-- HERO SECTION --}}
    <div class="team0001-contact-hero">
        <div class="team0001-contact-container">

            <div class="team0001-contact-hero-content">

                <div class="team0001-contact-hero-logo">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="Team 0001 Community Logo"
                        width="90"
                        height="90"
                        loading="eager">
                </div>

                <nav class="team0001-contact-breadcrumb"
                    aria-label="Breadcrumb">

                    <a href="{{ url('/') }}">
                        Home
                    </a>

                    <span aria-hidden="true">/</span>

                    <span aria-current="page">
                        {{ __('contact.breadcrumb') }}
                    </span>

                </nav>

                <span class="team0001-contact-badge">
                    <i class="bi bi-people-fill" aria-hidden="true"></i>
                    {{ __('contact.badge') }}
                </span>

                <h1>{{ __('contact.hero_title') }}</h1>

                <p>{{ __('contact.hero_description') }}</p>

                <div class="team0001-contact-branding">
                    <strong>TEAM 0001</strong>
                    <span>Together We Build, Together We Grow</span>
                </div>

            </div>
        </div>
    </div>


    {{-- MAIN CONTENT --}}
    <div class="team0001-contact-container">

        <div class="team0001-contact-grid">


            {{-- LEFT: CONTACT INFORMATION --}}
            <div class="team0001-contact-info">

                <span class="team0001-contact-small-title">
                    {{ __('contact.info_badge') }}
                </span>

                <h2>{{ __('contact.info_title') }}</h2>

                <p class="team0001-contact-info-description">
                    {{ __('contact.info_description') }}
                </p>


                {{-- EMAIL --}}
                @if (!empty($contactSettings['email']))

                <a href="mailto:{{ $contactSettings['email'] }}"
                    class="team0001-contact-info-card">

                    <div class="team0001-contact-icon" aria-hidden="true">
                        <i class="fa-solid fa-envelope"></i>
                    </div>

                    <div>
                        <span>{{ __('contact.email_label') }}</span>
                        <strong>{{ $contactSettings['email'] }}</strong>
                    </div>

                    <i class="fa-solid fa-arrow-up-right-from-square ms-auto"
                        aria-hidden="true"></i>

                </a>

                @endif


                {{-- PHONE --}}
                @if (!empty($contactSettings['phone']))

                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactSettings['phone']) }}"
                    class="team0001-contact-info-card">

                    <div class="team0001-contact-icon" aria-hidden="true">
                        <i class="fa-solid fa-phone"></i>
                    </div>

                    <div>
                        <span>{{ __('contact.phone_label') }}</span>
                        <strong>{{ $contactSettings['phone'] }}</strong>
                    </div>

                    <i class="fa-solid fa-arrow-up-right-from-square ms-auto"
                        aria-hidden="true"></i>

                </a>

                @endif


                {{-- ADDRESS --}}
                @if (!empty($contactSettings['address']))

                <div class="team0001-contact-info-card">

                    <div class="team0001-contact-icon" aria-hidden="true">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>

                    <div>
                        <span>{{ __('contact.address_label') }}</span>
                        <strong>{{ $contactSettings['address'] }}</strong>
                    </div>

                </div>

                @endif


                {{-- SOCIAL LINKS --}}
                @if (!empty($socialLinks))

                <!-- <div class="team0001-contact-social">

                    <span>{{ __('contact.follow_us') }}</span>

                    <div class="team0001-contact-social-links">

                        @foreach ($socialLinks as $social)

                        @if (!empty($social['url']))

                        <a
                            href="{{ $social['url'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="{{ $social['name'] ?? 'Team 0001 Social Media' }}"
                            title="{{ $social['name'] ?? 'Social Media' }}">

                            @if (!empty($social['icon']) && is_string($social['icon']))
                            {!! $social['icon'] !!}
                            @else
                            <i class="fa-solid fa-arrow-up-right-from-square"
                                aria-hidden="true"></i>
                            @endif

                        </a>

                        @endif

                        @endforeach

                    </div>

                </div> -->

                @endif

            </div>



            {{-- RIGHT: CONTACT FORM --}}
            <div class="team0001-contact-form-wrapper">

                <div class="team0001-contact-form-header">

                    <span>
                        <i class="bi bi-chat-dots-fill"
                            aria-hidden="true"></i>
                        {{ __('contact.form_badge') }}
                    </span>

                    <h2>{{ __('contact.form_title') }}</h2>

                    <p>{{ __('contact.form_description') }}</p>

                </div>


                {{-- SUCCESS MESSAGE --}}
                @if (session('success'))

                <div class="team0001-contact-alert team0001-contact-success"
                    role="status"
                    aria-live="polite">

                    <i class="bi bi-check-circle-fill"
                        aria-hidden="true"></i>

                    {{ session('success') }}

                </div>

                @endif


                {{-- GENERAL ERROR --}}
                @if (session('error'))

                <div class="team0001-contact-alert team0001-contact-error"
                    role="alert">

                    <i class="bi bi-exclamation-triangle-fill"
                        aria-hidden="true"></i>

                    {{ session('error') }}

                </div>

                @endif


                {{-- VALIDATION SUMMARY --}}
                @if ($errors->any())

                <div class="team0001-contact-alert team0001-contact-error"
                    role="alert"
                    tabindex="-1"
                    id="contactValidationSummary">

                    <strong>
                        <i class="bi bi-exclamation-circle-fill"
                            aria-hidden="true"></i>
                        {{ __('contact.validation_title') }}
                    </strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>

                </div>

                @endif


                {{-- FORM --}}
                <form
                    action="{{ route('contact.submit') }}"
                    method="POST"
                    class="team0001-contact-form"
                    id="team0001ContactForm"
                    autocomplete="off"
                    novalidate>

                    @csrf

                    <div class="team0001-contact-form-row">

                        {{-- NAME --}}
                        <div class="team0001-contact-field">

                            <label for="name">
                                {{ __('contact.name') }}
                                <span aria-hidden="true" style="color: red;"> *</span>
                            </label>

                            <div class="team0001-contact-input-wrap">

                                <i class="bi bi-person"
                                    aria-hidden="true"></i>

                                <input
                                    type="text"
                                    id="name"
                                    name="name"
                                    value="{{ old('name') }}"
                                    placeholder="{{ __('contact.name_placeholder') }}"
                                    minlength="2"
                                    maxlength="80"
                                    autocomplete="off"
                                    required
                                    aria-required="true"
                                    aria-describedby="nameError"
                                    class="@error('name') is-invalid @enderror">

                            </div>

                            <small class="team0001-contact-field-error"
                                id="nameError"
                                role="alert">
                                @error('name')
                                {{ $message }}
                                @enderror
                            </small>

                        </div>


                        {{-- EMAIL --}}
                        <div class="team0001-contact-field">

                            <label for="email">
                                {{ __('contact.email') }}
                                <span aria-hidden="true" style="color: red;"> *</span>
                            </label>

                            <div class="team0001-contact-input-wrap">

                                <i class="bi bi-envelope"
                                    aria-hidden="true"></i>

                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    placeholder="{{ __('contact.email_placeholder') }}"
                                    maxlength="150"
                                    autocomplete="off"
                                    required
                                    aria-required="true"
                                    aria-describedby="emailError"
                                    class="@error('email') is-invalid @enderror">

                            </div>

                            <small class="team0001-contact-field-error"
                                id="emailError"
                                role="alert">
                                @error('email')
                                {{ $message }}
                                @enderror
                            </small>

                        </div>

                    </div>


                    {{-- PHONE --}}
                    <div class="team0001-contact-field">

                        <label for="phone">
                            {{ __('contact.phone') }}
                            <span aria-hidden="true" style="color: red;"> *</span>
                        </label>

                        <div class="team0001-contact-input-wrap">

                            <i class="bi bi-telephone"
                                aria-hidden="true"></i>

                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                value="{{ old('phone') }}"
                                placeholder="{{ __('contact.phone_placeholder') }}"
                                minlength="10"
                                maxlength="10"
                                pattern="[0-9]{10}"
                                inputmode="numeric"
                                autocomplete="off"
                                aria-describedby="phoneError phoneHint"
                                class="@error('phone') is-invalid @enderror"
                                required>


                        </div>

                        <small id="phoneHint">
                            Enter a 10-digit mobile number.
                        </small>

                        <small class="team0001-contact-field-error"
                            id="phoneError"
                            role="alert">
                            @error('phone')
                            {{ $message }}
                            @enderror
                        </small>

                    </div>


                    {{-- SUBJECT --}}
                    <div class="team0001-contact-field">

                        <label for="subject">
                            {{ __('contact.subject') }}
                            <span aria-hidden="true" style="color: red;"> *</span>
                        </label>

                        <div class="team0001-contact-input-wrap">

                            <i class="bi bi-list-task"
                                aria-hidden="true"></i>

                            <select
                                id="subject"
                                name="subject"
                                required
                                autocomplete="off"
                                aria-required="true"
                                aria-describedby="subjectError"
                                class="@error('subject') is-invalid @enderror">

                                <option value="">
                                    {{ __('contact.subject_placeholder') }}
                                </option>

                                @foreach (__('contact.subjects') as $key => $subject)

                                <option
                                    value="{{ $key }}"
                                    @selected(old('subject')===(string) $key)>
                                    {{ $subject }}
                                </option>

                                @endforeach

                            </select>

                        </div>

                        <small class="team0001-contact-field-error"
                            id="subjectError"
                            role="alert">
                            @error('subject')
                            {{ $message }}
                            @enderror
                        </small>

                    </div>


                    {{-- MESSAGE --}}
                    <div class="team0001-contact-field">

                        <label for="message">
                            {{ __('contact.message') }}
                            <span aria-hidden="true" style="color: red;"> *</span>
                        </label>

                        <div class="team0001-contact-input-wrap team0001-contact-textarea-wrap">

                            <i class="bi bi-pencil-square"
                                aria-hidden="true"></i>

                            <textarea
                                id="message"
                                name="message"
                                rows="6"
                                minlength="10"
                                maxlength="2000"
                                placeholder="{{ __('contact.message_placeholder') }}"
                                autocomplete="off"
                                required
                                aria-required="true"
                                aria-describedby="messageError messageCounter"
                                class="@error('message') is-invalid @enderror">{{ old('message') }}</textarea>

                        </div>

                        <div class="team0001-contact-message-footer">

                            <small class="team0001-contact-field-error"
                                id="messageError"
                                role="alert">
                                @error('message')
                                {{ $message }}
                                @enderror
                            </small>

                            <small id="messageCounter"
                                aria-live="polite">
                                0 / 2000
                            </small>

                        </div>

                    </div>


                    {{-- FOOTER --}}
                    <div class="team0001-contact-form-footer">

                        <p>
                            <i class="bi bi-shield-check"
                                aria-hidden="true"></i>
                            {{ __('contact.form_note') }}
                        </p>

                        <button
                            type="submit"
                            class="team0001-contact-submit"
                            id="contactSubmitButton">

                            <span class="team0001-contact-submit-content"
                                id="contactSubmitContent">

                                <span>{{ __('contact.submit') }}</span>

                                <i class="bi bi-arrow-right"
                                    aria-hidden="true"></i>

                            </span>

                            <span
                                class="team0001-contact-submit-loading"
                                id="contactSubmitLoading"
                                aria-hidden="true"
                                hidden>

                                <span class="team0001-contact-spinner"></span>

                                <span>{{ __('contact.sending') }}</span>

                            </span>

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</section>

@endsection





<script>
    document.addEventListener('DOMContentLoaded', function() {

        'use strict';

        const form = document.getElementById('team0001ContactForm');

        if (!form) return;

        const button = document.getElementById('contactSubmitButton');
        const content = document.getElementById('contactSubmitContent');
        const loading = document.getElementById('contactSubmitLoading');

        const name = document.getElementById('name');
        const email = document.getElementById('email');
        const phone = document.getElementById('phone');
        const subject = document.getElementById('subject');
        const message = document.getElementById('message');
        const counter = document.getElementById('messageCounter');

        let isSubmitting = false;

        // Clean text
        function cleanText(value) {
            return value.trim().replace(/\s+/g, ' ');
        }

        // NAME
        if (name) {
            name.addEventListener('input', function() {
                this.value = this.value.replace(/\s{2,}/g, ' ');
            });
        }

        // EMAIL
        if (email) {
            email.addEventListener('input', function() {
                this.value = this.value.trim();
            });
        }

        // PHONE
        if (phone) {
            phone.addEventListener('input', function() {
                this.value = this.value.replace(/\D/g, '').slice(0, 10);
            });
        }

        //  console.log('Contact form script loaded successfully.');

        // MESSAGE CHARACTER COUNTER
        function updateCounter() {

            if (!message || !counter) return;

            const currentLength = message.value.length;
            const maxLength = 2000;

            counter.textContent = `${currentLength} / ${maxLength}`;
            

            counter.classList.remove('is-warning', 'is-limit');

            if (currentLength >= maxLength) {
                counter.classList.add('is-limit');
            } else if (currentLength >= 1800) {
                counter.classList.add('is-warning');
            }
        }

        if (message) {

            message.addEventListener('input', updateCounter);

            message.addEventListener('keyup', updateCounter);

            message.addEventListener('paste', function() {
                setTimeout(updateCounter, 0);
            });

            updateCounter();
        }


        // VALIDATION
        function validateField(field) {

            if (!field) return true;

            const value = field.value.trim();

            field.setCustomValidity('');

            if (field === name) {

                if (value.length < 2) {
                    field.setCustomValidity(
                        'Name must contain at least 2 characters.'
                    );
                }

                if (value.length > 80) {
                    field.setCustomValidity(
                        'Name cannot exceed 80 characters.'
                    );
                }
            }

            if (field === phone && value !== '') {

                if (!/^[0-9]{10}$/.test(value)) {
                    field.setCustomValidity(
                        'Enter a valid 10-digit phone number.'
                    );
                }
            }

            if (field === message) {

                if (value.length < 10) {
                    field.setCustomValidity(
                        'Message must contain at least 10 characters.'
                    );
                }
            }

            const valid = field.checkValidity();

            field.classList.toggle('is-invalid', !valid);

            return valid;
        }


        // FIELD EVENTS
        [name, email, phone, subject, message]
        .filter(Boolean)
            .forEach(function(field) {

                field.addEventListener('blur', function() {
                    validateField(field);
                });

                field.addEventListener('input', function() {
                    if (field.classList.contains('is-invalid')) {
                        validateField(field);
                    }
                });

                field.addEventListener('change', function() {
                    validateField(field);
                });

            });


        // FORM SUBMISSION
        form.addEventListener('submit', function(event) {

            event.preventDefault();

            if (isSubmitting) return;

            name.value = cleanText(name.value);
            email.value = email.value.trim();
            message.value = message.value.trim();

            updateCounter();

            let firstInvalidField = null;

            [name, email, phone, subject, message]
            .filter(Boolean)
                .forEach(function(field) {

                    const valid = validateField(field);

                    if (!valid && !firstInvalidField) {
                        firstInvalidField = field;
                    }

                });

            if (firstInvalidField) {
                firstInvalidField.reportValidity();
                firstInvalidField.focus();
                return;
            }

            isSubmitting = true;

            if (button) {
                button.disabled = true;
                button.classList.add('is-loading');
            }

            if (content) content.hidden = true;

            if (loading) loading.hidden = false;

            form.submit();

        });


        // VALIDATION SUMMARY
        const summary = document.getElementById(
            'contactValidationSummary'
        );

        if (summary) {
            summary.focus();
        }

    });
</script>

