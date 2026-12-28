@extends('Web.layouts.app')

@section('title', __('home.meta_title'))

@section('meta_description', __('home.meta_description'))

@section('content')



{{-- =====================================================
     TEAM 0001 — WELCOME & DEVELOPMENT NOTICE POPUP
===================================================== --}}

<div class="t0001-welcome-overlay" id="t0001WelcomeOverlay"
    aria-hidden="true">

    <div class="t0001-welcome-modal"
        id="t0001WelcomeModal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="t0001WelcomeTitle">

        {{-- Close Button --}}
        <button type="button"
            class="t0001-close-btn"
            id="t0001CloseBtn"
            aria-label="Close popup">
            &times;
        </button>

        {{-- Top Branding --}}
        <div class="t0001-popup-header">

            <div class="t0001-logo-wrap">
                <img src="{{ asset('images/logo.png') }}"
                    alt="Team 0001 Logo"
                    class="t0001-popup-logo">
            </div>

            <div class="t0001-brand-name">TEAM 0001</div>

            <div class="t0001-brand-tagline">
                Together We Build, Together We Grow.
            </div>

            <div class="t0001-welcome-badge">
                <span class="t0001-pulse-dot"></span>
                <span data-i18n="badge">A NEW BEGINNING</span>
            </div>

        </div>

        {{-- Language Switcher --}}
        <div class="t0001-language-switch">
            <button type="button" class="t0001-lang-btn active"
                data-lang="en">English</button>

            <span></span>

            <button type="button" class="t0001-lang-btn"
                data-lang="hi">हिन्दी</button>
        </div>

        {{-- Main Content --}}
        <div class="t0001-popup-body">

            <h2 id="t0001WelcomeTitle" data-i18n="title">
                Welcome to Team 0001!
            </h2>

            <p class="t0001-popup-subtitle" data-i18n="subtitle">
                We're glad to have you here.
            </p>

            {{-- Development Notice --}}
            <div class="t0001-development-notice">

                <div class="t0001-notice-icon">
                    <i class="fas fa-code"></i>
                </div>

                <div>
                    <h3 data-i18n="noticeTitle">
                        Website Under Development
                    </h3>

                    <p data-i18n="noticeText">
                        Our website is currently in its development
                        phase. We are continuously working to make
                        your experience better.
                    </p>
                </div>

            </div>

            {{-- Feedback Section --}}
            <div class="t0001-feedback-section">

                <div class="t0001-feedback-icon">
                    <i class="fas fa-comments"></i>
                </div>

                <div>
                    <h4 data-i18n="feedbackTitle">
                        Your Feedback Matters!
                    </h4>

                    <p data-i18n="feedbackText">
                        If you notice any bugs, missing information,
                        or anything that needs improvement, please
                        let us know. Your suggestions are valuable
                        to us.
                    </p>
                </div>

            </div>

            {{-- Contact Button --}}
            <a href="{{ url('/contact') }}"
                class="t0001-contact-btn"
                data-i18n="contactBtn">

                <i class="fas fa-paper-plane"></i>
                Contact Us & Share Feedback
                <i class="fas fa-arrow-right t0001-arrow"></i>

            </a>

            <p class="t0001-thankyou" data-i18n="thankyou">
                Thank you for being a part of our journey!
            </p>

        </div>

        {{-- Footer --}}
        <div class="t0001-popup-footer">

            <label class="t0001-dont-show">
                <input type="checkbox" id="t0001DontShow">
                <span data-i18n="dontShow">Don't show this again</span>
            </label>

            <button type="button"
                class="t0001-continue-btn"
                id="t0001ContinueBtn"
                data-i18n="continue">
                Continue to Website
                <i class="fas fa-arrow-right"></i>
            </button>

        </div>

        <div class="t0001-popup-bottom-line"></div>

    </div>
</div>

<div class="team-page">

    <div class="team-page__noise"></div>



    <div class="team-page__glow team-page__glow--gold"></div>
    <div class="team-page__glow team-page__glow--blue"></div>



    {{-- =====================================================
     HERO
====================================================== --}}



    <section class="team-hero">



        <div class="team-hero__grid"></div>



        <div class="team-container">



            <div class="team-hero__content">



                <div class="team-eyebrow">
                    <span class="team-eyebrow__dot"></span>
                    {{ __('home.hero_eyebrow') }}
                </div>



                <h1>
                    {{ __('home.hero_title_line1') }}
                    <span>{{ __('home.hero_title_line2') }}</span>
                    {{ __('home.hero_title_line3') }}
                </h1>



                <p class="team-hero__description">
                    {{ __('home.hero_description') }}
                </p>



                <div class="team-hero__actions">



                    @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="team-btn team-btn--primary">
                        {{ __('home.join_team') }}
                        <span>→</span>
                    </a>
                    @else
                    <a href="#about" class="team-btn team-btn--primary">
                        {{ __('home.discover_team') }}
                        <span>→</span>
                    </a>
                    @endif



                    <a href="#activities" class="team-btn team-btn--secondary">
                        {{ __('home.explore_activities') }}
                    </a>



                </div>



            </div>



        </div>



        {{-- Hero logo --}}



        <div class="team-hero__visual" aria-hidden="true">



            <div class="team-orbit"></div>



            <div class="team-orbit team-orbit--two"></div>



            <div class="team-logo-card">



                <img src="{{ asset('images/logo.png') }}" alt="" loading="eager">



            </div>



        </div>



    </section>



    {{-- =====================================================
     STATS
====================================================== --}}



    <section class="team-stats">



        <div class="team-container">



            <div class="team-stats__box">



                <div class="team-stat">
                    <strong>01</strong>
                    <span>{{ __('home.stat_community') }}</span>
                </div>



                <div class="team-stat">
                    <strong>∞</strong>
                    <span>{{ __('home.stat_ideas') }}</span>
                </div>



                <div class="team-stat">
                    <strong>100%</strong>
                    <span>{{ __('home.stat_participation') }}</span>
                </div>



            </div>



        </div>



    </section>



    {{-- =====================================================
     ABOUT
====================================================== --}}



    <section id="about" class="team-section">



        <div class="team-container">



            <div class="team-section__header">



                <div class="team-kicker">
                    {{ __('home.about_kicker') }}
                </div>



                <h2>
                    {{ __('home.about_title_line1') }}
                    <br>
                    {{ __('home.about_title_line2') }}
                </h2>



                <p>
                    {{ __('home.about_description') }}
                </p>



            </div>



            <div class="team-about">



                <div class="
                    team-glass
                    team-about__main
                ">



                    <h3>
                        {{ __('home.why_title') }}
                    </h3>



                    <p>
                        {{ __('home.why_description') }}
                    </p>



                </div>



                <div class="team-about__values">



                    <div
                        class="
                        team-glass
                        team-value
                    ">



                        <div class="team-value__icon">
                            ✦
                        </div>



                        <h3>
                            {{ __('home.connect_title') }}
                        </h3>



                        <p>
                            {{ __('home.connect_description') }}
                        </p>



                    </div>



                    <div
                        class="
                        team-glass
                        team-value
                    ">



                        <div class="team-value__icon">
                            ↗
                        </div>



                        <h3>
                            {{ __('home.grow_title') }}
                        </h3>



                        <p>
                            {{ __('home.grow_description') }}
                        </p>



                    </div>



                </div>



            </div>



        </div>



    </section>



    {{-- =====================================================
     ACTIVITIES
====================================================== --}}



    <section id="activities" class="team-section">



        <div class="team-container">



            <div class="team-section__header">



                <div class="team-kicker">
                    {{ __('home.activities_kicker') }}
                </div>



                <h2>
                    {{ __('home.activities_title_line1') }}
                    <br>
                    {{ __('home.activities_title_line2') }}
                </h2>



                <p>
                    {{ __('home.activities_description') }}
                </p>



            </div>



            <div class="team-activities">



                <article class="
                    team-glass
                    team-activity
                ">



                    <span class="team-activity__number">
                        01
                    </span>



                    <div class="team-activity__icon">
                        ✦
                    </div>



                    <h3>
                        {{ __('home.creative_title') }}
                    </h3>



                    <p>
                        {{ __('home.creative_description') }}
                    </p>



                </article>



                <article class="
                    team-glass
                    team-activity
                ">



                    <span class="team-activity__number">
                        02
                    </span>



                    <div class="team-activity__icon">
                        ◎
                    </div>



                    <h3>
                        {{ __('home.community_events_title') }}
                    </h3>



                    <p>
                        {{ __('home.community_events_description') }}
                    </p>



                </article>



                <article class="
                    team-glass
                    team-activity
                ">



                    <span class="team-activity__number">
                        03
                    </span>



                    <div class="team-activity__icon">
                        ↗
                    </div>



                    <h3>
                        {{ __('home.learn_title') }}
                    </h3>



                    <p>
                        {{ __('home.learn_description') }}
                    </p>



                </article>



            </div>



        </div>



    </section>



    {{-- =====================================================
     EVENTS CTA
====================================================== --}}



    <section id="events" class="team-section">



        <div class="team-container">



            <div class="team-events">



                <div class="team-kicker">
                    {{ __('home.events_kicker') }}
                </div>



                <h2>
                    {{ __('home.events_title_line1') }}
                    <br>
                    {{ __('home.events_title_line2') }}
                </h2>



                <p>
                    {{ __('home.events_description') }}
                </p>



                @if (Route::has('events'))
                <a href="{{ route('events') }}" class="team-btn team-btn--primary">
                    {{ __('home.view_events') }}
                    <span>→</span>
                </a>
                @else
                <a href="#activities" class="team-btn team-btn--primary">
                    {{ __('home.explore_team') }}
                    <span>→</span>
                </a>
                @endif



            </div>



        </div>



    </section>



    {{-- =====================================================
     GALLERY
====================================================== --}}

    <section id="gallery" class="team-section">

        <div class="team-container">



            <div class="team-section__header">



                <div class="team-kicker">
                    {{ __('home.gallery_kicker') }}
                </div>



                <h2>
                    {{ __('home.gallery_title_line1') }}
                    <br>
                    {{ __('home.gallery_title_line2') }}
                </h2>

                <p>
                    {{ __('home.gallery_description') }}
                </p>
            </div>

            <div class="team-gallery">

                @foreach ($galleryImages as $index => $image)

                <div
                    class="team-gallery__item"
                    data-number="{{ $index === 0 ? 'TEAM 0001' : str_pad((string) $index, 2, '0', STR_PAD_LEFT) }}">

                    <img
                        src="{{ $image?->image_url ?? $defaultImage }}"
                        alt="{{ $image?->alt_text ?? 'Team 0001 Gallery' }}"
                        loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                        onerror="this.onerror=null; this.src='{{ $defaultImage }}';">

                    @if ($index === 0)
                    <div class="team-gallery__center"></div>
                    @endif

                </div>

                @endforeach

            </div>




        </div>



    </section>



    {{-- =====================================================
     FINAL MESSAGE
====================================================== --}}



    <section class="team-final">



        <div class="team-container">



            <div class="team-final__mark">
                “
            </div>



            <h2>
                {{ __('home.final_title') }}
            </h2>



            <p>
                {{ __('home.final_tagline') }}
            </p>



        </div>



    </section>


</div>


<script>
    document.addEventListener('DOMContentLoaded', function() {

        const overlay = document.getElementById('t0001WelcomeOverlay');

        if (!overlay) return;

        const closeBtn = document.getElementById('t0001CloseBtn');
        const continueBtn = document.getElementById('t0001ContinueBtn');
        const dontShow = document.getElementById('t0001DontShow');

        const langButtons = document.querySelectorAll('.t0001-lang-btn');

        const sessionKey = 'team0001_welcome_disabled';

        const translations = {

            en: {
                badge: 'A NEW BEGINNING',
                title: 'Welcome to Team 0001!',
                subtitle: "We're glad to have you here.",

                noticeTitle: 'Website Under Development',
                noticeText: 'Our website is currently in its development phase. We are continuously working to improve the website and make your experience better.',

                feedbackTitle: 'Your Feedback Matters!',
                feedbackText: 'If you notice any bugs, missing information, broken links, or anything that needs improvement, please let us know through our contact form. Your suggestions are valuable to us.',

                contactBtn: '<i class="fas fa-paper-plane"></i> Contact Us & Share Feedback <i class="fas fa-arrow-right t0001-arrow"></i>',

                thankyou: 'Thank you for being a part of our journey!',
                dontShow: "Don't show this again",
                continue: 'Continue to Website'
            },

            hi: {
                badge: 'एक नई शुरुआत',
                title: 'टीम 0001 में आपका स्वागत है!',
                subtitle: 'हमें खुशी है कि आप हमारी यात्रा का हिस्सा बने।',

                noticeTitle: 'वेबसाइट अभी निर्माणाधीन है',
                noticeText: 'हमारी वेबसाइट फिलहाल डेवलपमेंट फेज में है। हम इसे बेहतर और उपयोगी बनाने के लिए लगातार काम कर रहे हैं।',

                feedbackTitle: 'आपकी राय हमारे लिए महत्वपूर्ण है!',
                feedbackText: 'यदि आपको वेबसाइट पर कोई गलती, अधूरी जानकारी, काम न करने वाला लिंक या सुधार की आवश्यकता दिखाई दे, तो कृपया हमें Contact Form के माध्यम से जरूर बताएं। आपके सुझाव हमारे लिए बहुत महत्वपूर्ण हैं।',

                contactBtn: '<i class="fas fa-paper-plane"></i> संपर्क करें और सुझाव दें <i class="fas fa-arrow-right t0001-arrow"></i>',

                thankyou: 'हमारी इस यात्रा का हिस्सा बनने के लिए धन्यवाद!',
                dontShow: 'यह संदेश दोबारा न दिखाएं',
                continue: 'वेबसाइट पर आगे बढ़ें'
            }

        };

        /* LANGUAGE SWITCH */

        function setLanguage(lang) {

            const content = translations[lang];

            overlay.querySelectorAll('[data-i18n]').forEach(element => {

                const key = element.dataset.i18n;

                if (content[key] !== undefined) {
                    element.innerHTML = content[key];
                }

            });

            langButtons.forEach(button => {

                button.classList.toggle(
                    'active',
                    button.dataset.lang === lang
                );

            });

        }

        langButtons.forEach(button => {

            button.addEventListener('click', function() {
                setLanguage(this.dataset.lang);
            });

        });

        /* OPEN */

        function openPopup() {

            if (sessionStorage.getItem(sessionKey) === 'true') {
                return;
            }

            overlay.classList.add('show');

            overlay.setAttribute('aria-hidden', 'false');

            document.body.style.overflow = 'hidden';

        }

        /* CLOSE */

        function closePopup() {

            if (dontShow.checked) {

                sessionStorage.setItem(sessionKey, 'true');

            }

            overlay.classList.remove('show');

            overlay.setAttribute('aria-hidden', 'true');

            document.body.style.overflow = '';

        }

        closeBtn.addEventListener('click', closePopup);

        continueBtn.addEventListener('click', closePopup);

        /* OUTSIDE CLICK */

        overlay.addEventListener('click', function(event) {

            if (event.target === overlay) {
                closePopup();
            }

        });

        /* ESCAPE */

        document.addEventListener('keydown', function(event) {

            if (
                event.key === 'Escape' &&
                overlay.classList.contains('show')
            ) {
                closePopup();
            }

        });

        /* INITIALIZE */

        setLanguage('en');

        if (sessionStorage.getItem(sessionKey) !== 'true') {

            openPopup();

        }

    });
</script>
@endsection