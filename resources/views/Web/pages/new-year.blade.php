@extends('Web.layouts.app')

@section('content')

<div class="team0001-newyear-page">

    {{-- HERO SECTION --}}
    <section class="newyear-hero">

        <div class="newyear-glow newyear-glow-one"></div>
        <div class="newyear-glow newyear-glow-two"></div>

        <div class="newyear-particles">
            @for($i = 0; $i < 35; $i++)
                <span style="
                    --x: {{ rand(2, 98) }}%;
                    --y: {{ rand(5, 95) }}%;
                    --delay: {{ rand(0, 8) }}s;
                "></span>
                @endfor
        </div>

        <div class="newyear-hero-content">

            <div class="newyear-eyebrow">
                <span></span>
                CELEBRATING NEW BEGINNINGS
                <span></span>
            </div>

            <h1>
                HAPPY
                <span class="newyear-script">New Year</span>
                <strong>2027</strong>
            </h1>

            <div class="newyear-divider">
                <span></span>
                ✦
                <span></span>
            </div>

            <h2>
                TOGETHER WE BUILD,
                <span>TOGETHER WE GROW.</span>
            </h2>

            <p class="newyear-description">
                A new year brings new hopes, new dreams and new
                opportunities. Let's make 2027 a year of unity,
                growth and unforgettable memories.
            </p>

            <div class="newyear-actions">

                <a href="#create-card" class="newyear-primary-btn">
                    <span>✦</span>
                    Create Your Wish Card
                    <span>→</span>
                </a>

                <a href="#wishes-wall" class="newyear-secondary-btn">
                    Explore Wishes
                </a>

            </div>

            <div class="newyear-bottom-text">
                <span>UNITY</span>
                <span>✦</span>
                <span>BROTHERHOOD</span>
                <span>✦</span>
                <span>GROWTH</span>
            </div>

        </div>

        <div class="newyear-scroll">
            <span>SCROLL TO EXPLORE</span>
            <div></div>
        </div>

    </section>


    {{-- CARD CREATOR INTRO --}}
    <section class="newyear-create-section" id="create-card">

        <div class="newyear-section-heading">

            <span class="newyear-section-label">
                YOUR WISH, YOUR IDENTITY
            </span>

            <h2>
                Create Your
                <span>Personalized Wish Card</span>
            </h2>

            <p>
                Make your own New Year greeting card and share
                happiness with your friends, family and community.
            </p>

        </div>


        <div class="wish-studio" id="wish-studio">

            <div class="wish-editor">

                <div class="wish-editor-heading">
                    <span>✦ PERSONALIZE YOUR GREETING</span>
                    <h3>Create Your Card</h3>
                    <p>Make your New Year wish special.</p>
                </div>

                <label for="wishName">Your Name</label>
                <input type="text" id="wishName"
                    maxlength="40"
                    placeholder="Enter your name"
                    value="Your Name">

                <label for="wishMessage">Your Message</label>
                <textarea id="wishMessage" rows="4" maxlength="250">Wishing you and your family a wonderful New Year 2027! May this year bring happiness, success and endless opportunities.</textarea>

                <label>Select Your Card Design</label>

                <div class="wish-designs">

                    <button type="button" class="wish-design active"
                        data-design="royal">
                        <span class="design-preview royal-preview">2027</span>
                        <small>Royal Gold</small>
                    </button>

                    <button type="button" class="wish-design"
                        data-design="celebration">
                        <span class="design-preview celebration-preview">2027</span>
                        <small>Celebration</small>
                    </button>

                    <button type="button" class="wish-design"
                        data-design="minimal">
                        <span class="design-preview minimal-preview">2027</span>
                        <small>Minimal</small>
                    </button>

                    <button type="button" class="wish-design"
                        data-design="neon">
                        <span class="design-preview neon-preview">2027</span>
                        <small>Neon Night</small>
                    </button>

                </div>

                <label>Choose Background</label>

                <div class="wish-colors">

                    <button type="button" class="wish-color active"
                        data-theme="navy" style="background:#0d1b2a"></button>

                    <button type="button" class="wish-color"
                        data-theme="purple" style="background:#38205d"></button>

                    <button type="button" class="wish-color"
                        data-theme="black" style="background:#171717"></button>

                    <button type="button" class="wish-color"
                        data-theme="gold" style="background:#a77b24"></button>

                    <button type="button" class="wish-color"
                        data-theme="blue" style="background:#123f76"></button>

                </div>

                <button type="button" class="wish-generate-btn"
                    id="wishDownload">
                    <span>✦</span> Download My Wish Card
                    <span>→</span>
                </button>

                <p class="wish-editor-note">
                    Your personalized greeting is ready to share.
                </p>

            </div>


            {{-- LIVE CARD PREVIEW --}}

            <div class="wish-preview-area">

                <div class="wish-preview-heading">
                    <span>LIVE PREVIEW</span>
                    <span class="preview-live-dot"></span>
                </div>

                <div id="wishCard" class="wish-card royal navy">

                    <div class="wish-card-decoration decoration-one">✦</div>
                    <div class="wish-card-decoration decoration-two">✧</div>
                    <div class="wish-card-decoration decoration-three">✦</div>

                    <div class="wish-card-inner">
                        <div class="wish-brand">
                            <img
                                src="{{ asset('images/logo.png') }}"
                                alt="Team 0001 Logo"
                                class="wish-brand-logo">
                            <strong>TEAM 0001</strong>
                        </div>
                        <div class="wish-card-small">
                            WISHING YOU A YEAR FULL OF HAPPINESS
                        </div>

                        <div class="wish-card-title">
                            Happy
                            <span>New Year</span>
                        </div>

                        <div class="wish-card-year">2027</div>

                        <div class="wish-card-line"></div>

                        <p id="previewMessage">
                            Wishing you and your family a wonderful New Year 2027! May this year bring happiness, success and endless opportunities.
                        </p>

                        <div class="wish-card-signature">
                            With Best Wishes,
                            <strong id="previewName">Your Name</strong>
                        </div>

                        <div class="wish-card-footer">
                            TOGETHER WE BUILD, TOGETHER WE GROW.
                        </div>

                        <div class="wish-card-number">
                            TEAM 0001 · YOUR WISH CARD
                        </div>

                    </div>

                </div>

                <div class="wish-preview-caption">
                    <span>✦</span> Your creation, your memories.
                </div>

            </div>

        </div>


    </section>


    {{-- WISHES WALL PLACEHOLDER --}}
    <section class="newyear-wishes-section" id="wishes-wall">

        <span class="newyear-section-label">
            COMMUNITY CELEBRATION
        </span>

        <h2>
            New Year <span>Wishes Wall</span>
        </h2>

        <p>
            A place where our community shares happiness,
            positivity and new beginnings.
        </p>

    </section>

</div>


<style>
    /* =========================================
   TEAM 0001 NEW YEAR PAGE
========================================= */

    @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400;500;600;700&display=swap');

    #previewMessage {
        font-family: 'Dancing Script', cursive;
        font-style: normal;
        font-weight: 600;
    }


    .team0001-newyear-page {
        --ny-navy: #0d1b2a;
        --ny-navy-light: #1b263b;
        --ny-gold: #d4af37;
        --ny-gold-light: #f4d778;
        --ny-white: #f8f9fa;

        background: var(--ny-navy);
        color: var(--ny-white);
        overflow: hidden;
        font-family: 'Poppins', sans-serif;
    }

    .team0001-newyear-page *,
    .team0001-newyear-page *::before,
    .team0001-newyear-page *::after {
        box-sizing: border-box;
    }


    /* =========================================
   HERO
========================================= */
    /* TEAM 0001 BRAND LOGO */
    .wish-brand {
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
        justify-content: center !important;

        width: 100%;
        min-width: 0;
        height: auto;
        min-height: 110px;

        gap: 8px;
        flex: 0 0 auto;

        position: relative;
        z-index: 5;
        overflow: visible !important;
    }

    .wish-brand-logo {
        display: block !important;

        width: 75px !important;
        height: 75px !important;
        min-width: 75px;
        min-height: 75px;
        max-width: none !important;

        flex: 0 0 75px;

        object-fit: cover;
        object-position: center;

        border-radius: 50%;
        border: 2px solid #d4af37;

        box-shadow:
            0 0 12px rgba(212, 175, 55, .35),
            0 0 25px rgba(212, 175, 55, .18);
    }

    .wish-brand strong {
        display: block;
        color: #e6c65c;
        font-family: 'Cinzel', serif;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 2px;
        text-align: center;
    }

    /* MOBILE */
    @media screen and (max-width: 576px) {

        .wish-brand {
            min-height: 95px;
            gap: 6px;
            overflow: visible !important;
        }

        .wish-brand-logo {
            width: 65px !important;
            height: 65px !important;
            min-width: 65px;
            min-height: 65px;
            flex-basis: 65px;
        }

        .wish-brand strong {
            font-size: 11px;
            letter-spacing: 1.8px;
        }
    }

    /* ==========================================
   TEAM 0001 — MOBILE WISH CARD FIX
   ========================================== */

    @media screen and (max-width: 576px) {

        /* Card ki fixed height aur clipping remove */
        .team0001-newyear-page .wish-card {
            width: 100%;
            max-width: 100%;

            height: auto !important;
            min-height: 650px;
            aspect-ratio: auto !important;

            display: block !important;

            overflow: visible !important;

            padding: 25px 15px 30px;
            border-radius: 13px;
        }

        /* Card content */
        .team0001-newyear-page .wish-card-inner {
            position: relative;
            z-index: 3;

            width: 100%;
            height: auto;
            overflow: visible;

            text-align: center;
        }

        /* Logo container */
        .team0001-newyear-page .wish-brand {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;

            width: 100%;
            height: auto;
            min-height: unset;

            gap: 7px;
            margin: 0 auto 18px;

            overflow: visible !important;
            flex-shrink: 0;
        }

        /* Actual logo */
        .team0001-newyear-page .wish-brand-logo {
            display: block !important;

            width: 68px !important;
            height: 68px !important;

            min-width: 68px !important;
            min-height: 68px !important;

            max-width: 68px !important;
            max-height: 68px !important;

            flex: 0 0 68px !important;

            object-fit: contain !important;
            object-position: center;

            border-radius: 50%;
            border: 2px solid #d4af37;

            margin: 0 auto;

            box-shadow:
                0 0 12px rgba(212, 175, 55, .35),
                0 0 25px rgba(212, 175, 55, .15);
        }

        .team0001-newyear-page .wish-brand strong {
            display: block;

            font-family: 'Cinzel', serif;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;

            color: #e6c65c;
            text-align: center;
        }

        /* Card heading */
        .team0001-newyear-page .wish-card-small {
            margin-top: 12px;
            font-size: 8px;
            line-height: 1.7;
            letter-spacing: 1.5px;
        }

        .team0001-newyear-page .wish-card-title {
            margin-top: 12px;
            font-size: 27px;
            line-height: 1.3;
        }

        .team0001-newyear-page .wish-card-title span {
            font-size: 34px;
        }

        .team0001-newyear-page .wish-card-year {
            font-size: 55px;
            line-height: 1.15;
        }

        .team0001-newyear-page .wish-card-line {
            margin: 12px auto;
        }

        /* Message */
        .team0001-newyear-page .wish-card-inner>p {
            width: 100%;
            max-width: 100%;

            margin: 14px auto;

            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            line-height: 1.8;
            letter-spacing: .2px;

            overflow-wrap: anywhere;
            word-break: normal;
        }

        /* Sender name */
        .team0001-newyear-page .wish-card-signature {
            margin-top: 18px;
            line-height: 1.7;
        }

        .team0001-newyear-page .wish-card-signature strong {
            font-size: 19px;
            overflow-wrap: anywhere;
        }

        .team0001-newyear-page .wish-card-footer {
            margin-top: 22px;
            line-height: 1.8;
            font-size: 8px;
        }

        .team0001-newyear-page .wish-card-number {
            margin-top: 12px;
            font-size: 8px;
        }

        /* Decorative elements */
        .team0001-newyear-page .wish-card-decoration {
            z-index: 1;
            pointer-events: none;
        }
    }

    /* Extra small phones */
    @media screen and (max-width: 360px) {

        .team0001-newyear-page .wish-card {
            padding: 22px 12px 25px;
            min-height: 630px;
        }

        .team0001-newyear-page .wish-brand-logo {
            width: 62px !important;
            height: 62px !important;
            min-width: 62px !important;
            min-height: 62px !important;
            max-width: 62px !important;
            max-height: 62px !important;
            flex-basis: 62px !important;
        }

        .team0001-newyear-page .wish-card-year {
            font-size: 48px;
        }

        .team0001-newyear-page .wish-card-inner>p {
            font-size: 10px;
        }
    }

    .newyear-hero {
        position: relative;
        min-height: 760px;

        display: flex;
        align-items: center;
        justify-content: center;

        padding: 145px 20px 100px;

        overflow: hidden;

        background:
            radial-gradient(ellipse at 50% 35%,
                rgba(212, 175, 55, .12),
                transparent 45%),
            radial-gradient(circle at 10% 20%,
                rgba(30, 80, 140, .18),
                transparent 35%),
            linear-gradient(135deg,
                #071321,
                #0d1b2a 55%,
                #111b30);
    }


    /* Background decorative glow */

    .newyear-glow {
        position: absolute;
        width: 350px;
        height: 350px;
        border-radius: 50%;
        filter: blur(100px);
        pointer-events: none;
    }

    .newyear-glow-one {
        top: 10%;
        left: -180px;
        background: rgba(212, 175, 55, .12);
    }

    .newyear-glow-two {
        bottom: 0;
        right: -180px;
        background: rgba(40, 90, 160, .20);
    }


    /* =========================================
   PARTICLES
========================================= */

    .newyear-particles {
        position: absolute;
        inset: 0;
        pointer-events: none;
    }

    .newyear-particles span {
        position: absolute;

        left: var(--x);
        top: var(--y);

        width: 3px;
        height: 3px;

        background: var(--ny-gold-light);

        border-radius: 50%;

        box-shadow: 0 0 12px var(--ny-gold);

        opacity: .4;

        animation: newyear-twinkle 3s ease-in-out infinite;
        animation-delay: var(--delay);
    }

    @keyframes newyear-twinkle {

        0%,
        100% {
            opacity: .2;
            transform: scale(.7);
        }

        50% {
            opacity: 1;
            transform: scale(1.8);
        }
    }


    /* =========================================
   HERO CONTENT
========================================= */

    .newyear-hero-content {
        position: relative;
        z-index: 2;

        width: 100%;
        max-width: 900px;

        text-align: center;
    }

    .newyear-eyebrow {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 13px;

        margin-bottom: 25px;

        color: var(--ny-gold-light);

        font-size: 11px;
        font-weight: 600;
        letter-spacing: 4px;
    }

    .newyear-eyebrow span {
        width: 35px;
        height: 1px;
        background: var(--ny-gold);
    }


    /* Main typography */

    .newyear-hero h1 {
        margin: 0;

        display: flex;
        flex-direction: column;
        align-items: center;

        color: var(--ny-white);

        font-family: 'Cinzel', serif;

        font-size: clamp(35px, 7vw, 75px);
        font-weight: 600;
        line-height: 1.15;

        letter-spacing: 5px;
    }

    .newyear-script {
        margin: 5px 0;

        color: var(--ny-gold-light);

        font-family: 'Cinzel', serif;

        font-size: clamp(48px, 10vw, 110px);

        font-style: italic;
        font-weight: 500;

        letter-spacing: -3px;

        text-shadow:
            0 0 30px rgba(212, 175, 55, .22);
    }

    .newyear-hero h1 strong {
        color: var(--ny-gold);

        font-size: clamp(85px, 16vw, 175px);

        font-weight: 700;

        letter-spacing: 8px;

        line-height: 1.1;

        text-shadow:
            0 5px 35px rgba(212, 175, 55, .18);
    }


    /* Divider */

    .newyear-divider {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;

        margin: 25px auto;

        color: var(--ny-gold);
    }

    .newyear-divider span {
        width: 80px;
        height: 1px;

        background: linear-gradient(90deg,
                transparent,
                var(--ny-gold));
    }

    .newyear-divider span:last-child {
        transform: rotate(180deg);
    }


    /* Tagline */

    .newyear-hero h2 {
        margin: 0;

        color: var(--ny-gold-light);

        font-size: clamp(12px, 2vw, 17px);

        font-weight: 600;

        letter-spacing: 3px;
    }

    .newyear-hero h2 span {
        color: var(--ny-white);
    }

    .newyear-description {
        max-width: 620px;

        margin: 22px auto 32px;

        color: #b8c0cc;

        font-size: 14px;
        line-height: 1.9;
    }


    /* =========================================
   BUTTONS
========================================= */

    .newyear-actions {
        display: flex;
        align-items: center;
        justify-content: center;
        flex-wrap: wrap;

        gap: 14px;
    }

    .newyear-primary-btn,
    .newyear-secondary-btn {
        min-height: 52px;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        gap: 12px;

        padding: 0 25px;

        border-radius: 999px;

        text-decoration: none;

        font-size: 13px;
        font-weight: 600;

        transition: .3s ease;
    }

    .newyear-primary-btn {
        color: var(--ny-navy);

        background: linear-gradient(135deg,
                var(--ny-gold-light),
                var(--ny-gold));

        box-shadow: 0 8px 30px rgba(212, 175, 55, .18);
    }

    .newyear-primary-btn:hover {
        color: var(--ny-navy);
        transform: translateY(-4px);
        box-shadow: 0 12px 35px rgba(212, 175, 55, .30);
    }

    .newyear-secondary-btn {
        color: var(--ny-gold-light);

        border: 1px solid rgba(212, 175, 55, .4);

        background: rgba(255, 255, 255, .03);
    }

    .newyear-secondary-btn:hover {
        color: var(--ny-white);
        border-color: var(--ny-gold);
        background: rgba(212, 175, 55, .10);
    }


    /* =========================================
   BOTTOM TEXT
========================================= */

    .newyear-bottom-text {
        display: flex;
        justify-content: center;
        align-items: center;

        gap: 18px;

        margin-top: 65px;

        color: #8994a4;

        font-size: 10px;
        letter-spacing: 2px;
    }

    .newyear-bottom-text span:nth-child(even) {
        color: var(--ny-gold);
    }


    /* Scroll indicator */

    .newyear-scroll {
        position: absolute;
        bottom: 25px;
        left: 50%;

        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;

        transform: translateX(-50%);

        color: #8e98a7;

        font-size: 9px;
        letter-spacing: 2px;
    }

    .newyear-scroll div {
        width: 1px;
        height: 30px;

        background: linear-gradient(var(--ny-gold),
                transparent);
    }


    /* =========================================
   CARD CREATOR INTRO
========================================= */

    .newyear-create-section {
        padding: 100px 20px;

        background:
            linear-gradient(180deg,
                #111f32,
                #0d1b2a);
    }

    .newyear-section-heading {
        max-width: 700px;

        margin: auto;

        text-align: center;
    }

    .newyear-section-label {
        color: var(--ny-gold);

        font-size: 10px;
        font-weight: 600;

        letter-spacing: 3px;
    }

    .newyear-section-heading h2,
    .newyear-wishes-section h2 {
        margin: 18px 0;

        color: var(--ny-white);

        font-family: 'Cinzel', serif;

        font-size: clamp(26px, 5vw, 42px);
    }

    .newyear-section-heading h2 span,
    .newyear-wishes-section h2 span {
        color: var(--ny-gold);
    }

    .newyear-section-heading p,
    .newyear-wishes-section p {
        color: #aab4c1;

        font-size: 13px;
        line-height: 1.8;
    }

    .newyear-coming-soon {
        max-width: 700px;

        margin: 45px auto 0;

        padding: 45px 25px;

        text-align: center;

        border: 1px solid rgba(212, 175, 55, .20);

        border-radius: 20px;

        background: rgba(255, 255, 255, .025);
    }

    .newyear-card-icon {
        color: var(--ny-gold);

        font-size: 40px;
    }

    .newyear-coming-soon h3 {
        color: var(--ny-white);

        font-family: 'Cinzel', serif;
    }

    .newyear-coming-soon p {
        color: #aab4c1;
        font-size: 13px;
    }

    .newyear-coming-soon span {
        display: block;

        margin-top: 25px;

        color: var(--ny-gold);

        font-size: 10px;
        letter-spacing: 2px;
    }


    /* =========================================
   WISHES WALL
========================================= */

    .newyear-wishes-section {
        padding: 90px 20px 110px;

        text-align: center;

        background: #0d1b2a;
    }


    /* =========================================
   NEW YEAR WISH STUDIO
========================================= */

    .wish-studio {
        width: 100%;
        max-width: 1150px;
        margin: 55px auto 0;

        display: grid;
        grid-template-columns: 0.9fr 1.1fr;
        gap: 25px;

        align-items: start;
    }


    /* EDITOR */

    .wish-editor {
        padding: 30px;

        background: rgba(255, 255, 255, .035);

        border: 1px solid rgba(212, 175, 55, .22);
        border-radius: 20px;
    }

    .wish-editor-heading {
        margin-bottom: 25px;
    }

    .wish-editor-heading>span,
    .wish-preview-heading>span:first-child {
        color: #d4af37;
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 2px;
    }

    .wish-editor-heading h3 {
        margin: 10px 0 5px;
        color: #fff;
        font-family: 'Cinzel', serif;
        font-size: 25px;
    }

    .wish-editor-heading p {
        margin: 0;
        color: #aab4c1;
        font-size: 12px;
    }

    .wish-editor label {
        display: block;
        margin: 20px 0 9px;
        color: #f8f9fa;
        font-size: 12px;
        font-weight: 600;
    }

    .wish-editor input,
    .wish-editor textarea {
        width: 100%;
        padding: 13px 15px;

        color: #fff;
        background: #101f32;

        border: 1px solid rgba(255, 255, 255, .13);
        border-radius: 10px;

        outline: none;
        font-family: inherit;
        font-size: 13px;
    }

    .wish-editor input:focus,
    .wish-editor textarea:focus {
        border-color: #d4af37;
    }

    .wish-editor textarea {
        resize: vertical;
        line-height: 1.7;
    }


    /* DESIGN OPTIONS */

    .wish-designs {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 9px;
    }

    .wish-design {
        padding: 6px;

        background: #101f32;
        border: 1px solid rgba(255, 255, 255, .12);
        border-radius: 10px;

        cursor: pointer;
    }

    .wish-design.active {
        border: 2px solid #d4af37;
    }

    .design-preview {
        min-height: 75px;

        display: grid;
        place-items: center;

        border-radius: 6px;

        font-family: 'Cinzel', serif;
        font-size: 19px;
        font-weight: 700;
    }

    .royal-preview {
        background: linear-gradient(145deg, #0d1b2a, #263d5b);
        color: #e6c65c;
    }

    .celebration-preview {
        background: radial-gradient(circle, #e0a735, #173e70);
        color: white;
    }

    .minimal-preview {
        background: linear-gradient(145deg, #101010, #343434);
        color: #e6c65c;
    }

    .neon-preview {
        background: linear-gradient(145deg, #171044, #56217c);
        color: #d9b9ff;
    }

    .wish-design small {
        display: block;
        margin-top: 7px;
        color: #c4ccd5;
        font-size: 9px;
    }


    /* COLOR OPTIONS */

    .wish-colors {
        display: flex;
        align-items: center;
        gap: 13px;
    }

    .wish-color {
        width: 34px;
        height: 34px;

        border: 2px solid rgba(255, 255, 255, .25);
        border-radius: 50%;

        cursor: pointer;
    }

    .wish-color.active {
        outline: 2px solid #d4af37;
        outline-offset: 3px;
    }


    /* DOWNLOAD BUTTON */

    .wish-generate-btn {
        width: 100%;
        min-height: 52px;

        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;

        margin-top: 30px;

        border: none;
        border-radius: 999px;

        background: linear-gradient(135deg, #f4d778, #d4af37);

        color: #0d1b2a;

        font-size: 13px;
        font-weight: 700;

        cursor: pointer;
        transition: .25s ease;
    }

    .wish-generate-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(212, 175, 55, .2);
    }

    .wish-editor-note {
        color: #8994a4;
        font-size: 10px;
        text-align: center;
    }


    /* =========================================
   LIVE PREVIEW
========================================= */

    .wish-preview-area {
        padding: 22px;

        border: 1px solid rgba(212, 175, 55, .22);
        border-radius: 20px;

        background: rgba(255, 255, 255, .025);
    }

    .wish-preview-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 18px;
    }

    .preview-live-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #4ade80;
        box-shadow: 0 0 10px #4ade80;
    }


    /* CARD */

    .wish-card {
        position: relative;

        width: 100%;
        aspect-ratio: 4 / 5;

        overflow: hidden;

        display: flex;
        align-items: center;
        justify-content: center;

        padding: 22px;

        color: #fff;

        background:
            radial-gradient(circle at 50% 10%, rgba(212, 175, 55, .25), transparent 35%),
            linear-gradient(145deg, #071321, #1b263b);

        border: 1px solid rgba(212, 175, 55, .65);
        border-radius: 13px;
    }

    .wish-card-inner {
        position: relative;
        z-index: 2;

        width: 100%;

        text-align: center;
    }

    .wish-brand {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;

        color: #e6c65c;
        font-family: 'Cinzel', serif;
        font-size: 13px;
    }

    .wish-brand span {
        font-size: 23px;
    }

    .wish-card-small {
        margin-top: 28px;

        color: #e6c65c;

        font-size: clamp(7px, 1vw, 10px);
        letter-spacing: 2px;
    }

    .wish-card-title {
        margin-top: 15px;

        color: #fff;

        font-family: 'Cinzel', serif;
        font-size: clamp(25px, 4vw, 40px);
    }

    .wish-card-title span {
        display: block;

        color: #e6c65c;

        font-style: italic;
        font-size: clamp(30px, 5vw, 52px);
    }

    .wish-card-year {
        color: #d4af37;

        font-family: 'Cinzel', serif;
        font-size: clamp(65px, 9vw, 105px);
        font-weight: 700;

        line-height: 1.1;
    }

    .wish-card-line {
        width: 55%;
        height: 1px;

        margin: 15px auto;

        background: linear-gradient(90deg,
                transparent,
                #d4af37,
                transparent);
    }

    .wish-card-inner>p {
        max-width: 420px;

        margin: 15px auto;

        color: #f2f2f2;

        font-size: clamp(10px, 1.2vw, 13px);
        line-height: 1.8;

        overflow-wrap: anywhere;
    }

    .wish-card-signature {
        margin-top: 20px;

        color: #cbd1db;
        font-size: 11px;
    }

    .wish-card-signature strong {
        display: block;
        margin-top: 6px;

        color: #e6c65c;
        font-family: 'Cinzel', serif;
        font-size: 17px;
    }

    .wish-card-footer {
        margin-top: 30px;

        color: #e6c65c;
        font-size: clamp(7px, 1vw, 10px);
        letter-spacing: 1.5px;
    }

    .wish-card-number {
        margin-top: 14px;

        color: rgba(255, 255, 255, .55);
        font-size: 8px;
        letter-spacing: 1px;
    }


    /* CARD DECORATIONS */

    .wish-card-decoration {
        position: absolute;
        color: #e6c65c;
        opacity: .7;
        text-shadow: 0 0 20px #d4af37;
    }

    .decoration-one {
        top: 8%;
        left: 8%;
        font-size: 35px;
    }

    .decoration-two {
        top: 15%;
        right: 8%;
        font-size: 45px;
    }

    .decoration-three {
        bottom: 12%;
        left: 10%;
        font-size: 30px;
    }


    /* THEMES */

    .wish-card.purple {
        background:
            radial-gradient(circle at 50% 10%, #a15cdb66, transparent 40%),
            linear-gradient(145deg, #211038, #503075);
    }

    .wish-card.black {
        background:
            radial-gradient(circle at 50% 10%, #d4af3744, transparent 40%),
            linear-gradient(145deg, #080808, #282828);
    }

    .wish-card.gold {
        background:
            radial-gradient(circle, #e6c65c55, transparent 45%),
            linear-gradient(145deg, #50360d, #211707);
    }

    .wish-card.blue {
        background:
            radial-gradient(circle at 50% 10%, #38a8ff55, transparent 40%),
            linear-gradient(145deg, #071d3a, #164e83);
    }


    /* DESIGN VARIANTS */

    .wish-card.celebration .wish-card-title span {
        color: #ffda7a;
    }

    .wish-card.celebration .wish-card-year {
        text-shadow: 0 0 25px #e6c65c;
    }

    .wish-card.minimal {
        border: 3px double #d4af37;
    }

    .wish-card.minimal .wish-card-decoration {
        display: none;
    }

    .wish-card.neon {
        border-color: #bc83ff;
    }

    .wish-card.neon .wish-card-title span,
    .wish-card.neon .wish-card-year,
    .wish-card.neon .wish-brand {
        color: #d9b9ff;
        text-shadow: 0 0 18px #9b4dff;
    }

    .wish-preview-caption {
        margin-top: 16px;

        color: #aab4c1;
        text-align: center;
        font-size: 11px;
    }

    .wish-preview-caption span {
        color: #d4af37;
    }


    /* RESPONSIVE */

    @media(max-width:850px) {
        .wish-studio {
            grid-template-columns: 1fr;
            max-width: 600px;
        }

        .wish-editor {
            order: 1;
        }

        .wish-preview-area {
            order: 2;
        }

        .wish-card {
            max-width: 450px;
            margin: auto;
        }
    }

    @media(max-width:480px) {
        .wish-editor {
            padding: 20px 15px;
        }

        .wish-preview-area {
            padding: 13px;
        }

        .wish-designs {
            gap: 5px;
        }

        .design-preview {
            min-height: 60px;
            font-size: 15px;
        }

        .wish-design small {
            font-size: 8px;
        }

        .wish-card {
            padding: 15px;
        }

        .wish-card-small {
            margin-top: 18px;
        }

        .wish-card-footer {
            margin-top: 20px;
        }
    }



    /* =========================================
   RESPONSIVE
========================================= */

    @media(max-width: 768px) {

        .newyear-hero {
            min-height: 690px;
            padding: 125px 18px 90px;
        }

        .newyear-eyebrow {
            font-size: 9px;
            letter-spacing: 2px;
        }

        .newyear-script {
            letter-spacing: -2px;
        }

        .newyear-hero h1 {
            letter-spacing: 2px;
        }

        .newyear-hero h1 strong {
            letter-spacing: 3px;
        }

        .newyear-description {
            font-size: 12px;
            padding: 0 8px;
        }

        .newyear-hero h2 {
            line-height: 1.8;
            letter-spacing: 1.5px;
        }

        .newyear-bottom-text {
            gap: 10px;
            font-size: 8px;
            letter-spacing: 1px;
            margin-top: 45px;
        }

        .newyear-create-section {
            padding: 75px 16px;
        }

        .newyear-coming-soon {
            padding: 35px 18px;
        }
    }

    @media(max-width: 400px) {

        .newyear-primary-btn,
        .newyear-secondary-btn {
            width: 100%;
            padding: 0 12px;
            font-size: 12px;
        }

        .newyear-bottom-text {
            gap: 7px;
            font-size: 7px;
        }
    }

    @media(prefers-reduced-motion: reduce) {

        .newyear-particles span {
            animation: none;
        }

        .newyear-primary-btn,
        .newyear-secondary-btn {
            transition: none;
        }
    }
</style>


<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const nameInput = document.getElementById('wishName');
        const messageInput = document.getElementById('wishMessage');

        const previewName = document.getElementById('previewName');
        const previewMessage = document.getElementById('previewMessage');

        const card = document.getElementById('wishCard');

        // Live text preview

        nameInput.addEventListener('input', function() {
            previewName.textContent = this.value.trim() || 'Your Name';
        });

        messageInput.addEventListener('input', function() {
            previewMessage.textContent = this.value.trim();
        });


        // Design selection

        document.querySelectorAll('.wish-design').forEach(button => {

            button.addEventListener('click', function() {

                document.querySelectorAll('.wish-design')
                    .forEach(item => item.classList.remove('active'));

                this.classList.add('active');

                card.classList.remove(
                    'royal',
                    'celebration',
                    'minimal',
                    'neon'
                );

                card.classList.add(this.dataset.design);

            });

        });


        // Background selection

        document.querySelectorAll('.wish-color').forEach(button => {

            button.addEventListener('click', function() {

                document.querySelectorAll('.wish-color')
                    .forEach(item => item.classList.remove('active'));

                this.classList.add('active');

                card.classList.remove(
                    'navy',
                    'purple',
                    'black',
                    'gold',
                    'blue'
                );

                card.classList.add(this.dataset.theme);

            });

        });


        // Download card

        document.getElementById('wishDownload')
            .addEventListener('click', async function() {

                if (!window.html2canvas) {
                    alert('Card download library could not load. Please refresh.');
                    return;
                }

                const button = this;

                button.disabled = true;
                button.textContent = 'Preparing Your Card...';

                try {

                    const canvas = await html2canvas(card, {
                        scale: 3,
                        useCORS: true,
                        backgroundColor: null
                    });

                    const link = document.createElement('a');

                    const safeName = (nameInput.value.trim() || 'Team0001')
                        .replace(/[^a-z0-9]/gi, '_');

                    link.download = 'Team0001_NewYear_2027_' + safeName + '.png';

                    link.href = canvas.toDataURL('image/png');

                    link.click();

                } catch (error) {

                    console.error(error);
                    alert('Unable to download card. Please try again.');

                } finally {

                    button.disabled = false;
                    button.innerHTML = '<span>✦</span> Download My Wish Card <span>→</span>';

                }

            });

    });
</script>


@endsection