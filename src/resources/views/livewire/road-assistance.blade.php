<div class="road-assistance-page">

    <style>
        /* =========================================================
           ROAD ASSISTANCE - SCOPED CSS
        ========================================================= */

        .road-assistance-page {
            --dc-dark: #242932;
            --dc-gold: #c58b16;
            --dc-gold-dark: #a8710d;
            --dc-cream: #f8f4ec;
            --dc-white: #ffffff;
            --dc-muted: #667085;
            --dc-border: rgba(197, 139, 22, 0.18);

            width: 100%;
            color: var(--dc-dark);
            background: var(--dc-cream);
            font-family: 'Inter', sans-serif;
        }

        .road-assistance-page *,
        .road-assistance-page *::before,
        .road-assistance-page *::after {
            box-sizing: border-box;
        }

        .road-container {
            width: min(1280px, calc(100% - 80px));
            margin: 0 auto;
        }

        .road-serif {
            font-family: 'Playfair Display', Georgia, serif;
        }


        /* =========================================================
           HERO
        ========================================================= */

        .road-hero {
            background: var(--dc-cream);
            padding: 76px 0 80px;
            border-bottom: 1px solid var(--dc-border);
        }

        .road-hero-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(420px, 0.95fr);
            align-items: center;
            gap: 72px;
        }

        .road-hero-content {
            min-width: 0;
        }

        .road-eyebrow {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }

        .road-eyebrow-text {
            color: var(--dc-gold-dark);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.25em;
            line-height: 1;
            text-transform: uppercase;
        }

        .road-eyebrow-line {
            width: 52px;
            height: 1px;
            background: rgba(197, 139, 22, 0.5);
        }

        .road-hero-title {
            margin: 0;
            color: var(--dc-dark);
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(48px, 5vw, 76px);
            font-weight: 400;
            line-height: 1.02;
            letter-spacing: -0.035em;
        }

        .road-hero-title span {
            display: block;
            margin-top: 8px;
            color: var(--dc-gold);
            font-style: italic;
        }

        .road-hero-description {
            max-width: 650px;
            margin: 28px 0 0;
            color: #526174;
            font-size: 18px;
            line-height: 1.8;
        }

        .road-hero-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 14px;
            margin-top: 34px;
        }

        .road-btn-gold,
        .road-btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 52px;
            padding: 0 26px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        .road-btn-gold {
            color: #ffffff !important;
            background: var(--dc-gold) !important;
            border: 1px solid var(--dc-gold);
            box-shadow: 0 8px 20px rgba(197, 139, 22, 0.18);
        }

        .road-btn-gold:hover {
            color: #ffffff !important;
            background: var(--dc-gold-dark) !important;
            transform: translateY(-1px);
        }

        .road-btn-outline {
            color: var(--dc-dark) !important;
            background: #ffffff !important;
            border: 1px solid rgba(197, 139, 22, 0.35);
        }

        .road-btn-outline:hover {
            color: var(--dc-gold-dark) !important;
            border-color: var(--dc-gold);
            background: #fffaf0 !important;
        }

        .road-btn-arrow {
            margin-left: 10px;
            font-size: 18px;
        }


        /* =========================================================
           EMERGENCY CARD
        ========================================================= */

        .road-emergency-card {
            overflow: hidden;
            background: #ffffff;
            border: 1px solid var(--dc-border);
            border-radius: 20px;
            box-shadow: 0 20px 55px rgba(36, 41, 50, 0.08);
        }

        .road-emergency-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 24px;
            padding: 32px 34px;
            border-bottom: 1px solid rgba(197, 139, 22, 0.12);
        }

        .road-emergency-label {
            margin: 0;
            color: var(--dc-gold-dark);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.22em;
            line-height: 1.4;
            text-transform: uppercase;
        }

        .road-emergency-title {
            margin: 10px 0 0;
            color: var(--dc-dark);
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 38px;
            font-weight: 400;
            line-height: 1.15;
        }

        .road-emergency-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #fff7e8;
            color: var(--dc-gold);
        }

        .road-emergency-icon svg {
            width: 24px;
            height: 24px;
        }

        .road-emergency-list {
            display: flex;
            flex-direction: column;
            gap: 0;
            padding: 10px 34px;
        }

        .road-emergency-item {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            padding: 22px 0;
        }

        .road-emergency-item + .road-emergency-item {
            border-top: 1px solid #f0ece4;
        }

        .road-feature-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 0 0 auto;
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--dc-cream);
            color: var(--dc-gold);
        }

        .road-feature-icon svg {
            width: 22px;
            height: 22px;
        }

        .road-feature-content {
            min-width: 0;
            padding-top: 2px;
        }

        .road-feature-title {
            margin: 0;
            color: var(--dc-dark);
            font-size: 16px;
            font-weight: 800;
            line-height: 1.5;
        }

        .road-feature-text {
            margin: 4px 0 0;
            color: var(--dc-muted);
            font-size: 14px;
            line-height: 1.65;
        }

        .road-emergency-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 20px 34px;
            background: var(--dc-dark);
        }

        .road-emergency-footer-label {
            margin: 0;
            color: rgba(255,255,255,0.72);
            font-size: 14px;
        }

        .road-emergency-phone {
            color: #d6a447 !important;
            font-size: 15px;
            font-weight: 800;
            text-decoration: none;
            white-space: nowrap;
        }

        .road-emergency-phone:hover {
            color: #ffffff !important;
        }


        /* =========================================================
           SERVICE SECTION
        ========================================================= */

        .road-services {
            padding: 90px 0;
            background: var(--dc-cream);
        }

        .road-section-heading {
            max-width: 760px;
            margin: 0 auto;
            text-align: center;
        }

        .road-section-eyebrow {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
        }

        .road-section-eyebrow-line {
            width: 40px;
            height: 1px;
            background: rgba(197, 139, 22, 0.5);
        }

        .road-section-eyebrow-text {
            color: var(--dc-gold-dark);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.22em;
            text-transform: uppercase;
        }

        .road-section-title {
            margin: 18px 0 0;
            color: var(--dc-dark);
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(38px, 4vw, 52px);
            font-weight: 400;
            line-height: 1.15;
        }

        .road-section-description {
            max-width: 680px;
            margin: 18px auto 0;
            color: #526174;
            font-size: 16px;
            line-height: 1.75;
        }

        .road-service-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
            margin-top: 48px;
        }

        .road-service-card {
            padding: 30px;
            background: #ffffff;
            border: 1px solid var(--dc-border);
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(36, 41, 50, 0.04);
        }

        .road-service-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: #fff7e8;
            color: var(--dc-gold);
        }

        .road-service-icon svg {
            width: 24px;
            height: 24px;
        }

        .road-service-title {
            margin: 22px 0 0;
            color: var(--dc-dark);
            font-size: 20px;
            font-weight: 800;
            line-height: 1.35;
        }

        .road-service-text {
            margin: 10px 0 0;
            color: var(--dc-muted);
            font-size: 14px;
            line-height: 1.8;
        }


        /* =========================================================
           REQUEST FORM
        ========================================================= */

        .road-request {
            padding: 90px 0;
            background: #ffffff;
            border-top: 1px solid var(--dc-border);
            border-bottom: 1px solid var(--dc-border);
        }

        .road-form {
            max-width: 1050px;
            margin: 48px auto 0;
            padding: 38px;
            background: var(--dc-cream);
            border: 1px solid var(--dc-border);
            border-radius: 18px;
        }

        .road-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }

        .road-field {
            min-width: 0;
        }

        .road-field-full {
            grid-column: 1 / -1;
        }

        .road-label {
            display: block;
            margin-bottom: 8px;
            color: var(--dc-dark);
            font-size: 14px;
            font-weight: 700;
        }

        .road-input,
        .road-select,
        .road-textarea {
            width: 100%;
            color: var(--dc-dark);
            background: #ffffff;
            border: 1px solid #aeb4bd;
            border-radius: 11px;
            outline: none;
            font-family: 'Inter', sans-serif;
            font-size: 15px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .road-input,
        .road-select {
            height: 52px;
            padding: 0 15px;
        }

        .road-textarea {
            min-height: 120px;
            padding: 14px 15px;
            resize: vertical;
        }

        .road-input::placeholder,
        .road-textarea::placeholder {
            color: #8b94a3;
        }

        .road-input:focus,
        .road-select:focus,
        .road-textarea:focus {
            border-color: var(--dc-gold);
            box-shadow: 0 0 0 3px rgba(197, 139, 22, 0.10);
        }

        .road-error {
            margin-top: 7px;
            color: #dc2626;
            font-size: 13px;
        }

        .road-form-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            margin-top: 30px;
            padding-top: 25px;
            border-top: 1px solid var(--dc-border);
        }

        .road-form-info-title {
            margin: 0;
            color: var(--dc-dark);
            font-size: 14px;
            font-weight: 800;
        }

        .road-form-info-text {
            margin: 5px 0 0;
            color: var(--dc-muted);
            font-size: 13px;
            line-height: 1.6;
        }

        .road-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 190px;
            height: 52px;
            padding: 0 25px;
            color: #ffffff !important;
            background: var(--dc-gold) !important;
            border: 1px solid var(--dc-gold);
            border-radius: 10px;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .road-submit:hover {
            background: var(--dc-gold-dark) !important;
        }

        .road-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .road-success {
            max-width: 1050px;
            margin: 30px auto 0;
            padding: 15px 18px;
            color: #166534;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 10px;
            font-size: 14px;
        }


        /* =========================================================
           CTA
        ========================================================= */

        .road-final-cta {
            padding: 80px 0;
            background: var(--dc-dark);
        }

        .road-final-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 70px;
            align-items: center;
        }

        .road-final-label {
            margin: 0;
            color: #d6a447;
            font-size: 11px;
            font-weight: 800;
            letter-spacing: 0.22em;
            text-transform: uppercase;
        }

        .road-final-title {
            margin: 14px 0 0;
            color: #ffffff;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: clamp(38px, 4vw, 52px);
            font-weight: 400;
            line-height: 1.15;
        }

        .road-final-title span {
            color: #d6a447;
            font-style: italic;
        }

        .road-final-text {
            margin: 0;
            color: rgba(255,255,255,0.75);
            font-size: 15px;
            line-height: 1.8;
        }

        .road-final-link {
            display: inline-flex;
            align-items: center;
            margin-top: 20px;
            color: #d6a447 !important;
            font-size: 14px;
            font-weight: 800;
            text-decoration: none;
        }

        .road-final-link:hover {
            color: #ffffff !important;
        }


        /* =========================================================
           RESPONSIVE
        ========================================================= */

        @media (max-width: 1050px) {

            .road-container {
                width: min(100% - 48px, 900px);
            }

            .road-hero-grid {
                grid-template-columns: 1fr;
                gap: 45px;
            }

            .road-emergency-card {
                max-width: 760px;
            }

            .road-service-grid {
                grid-template-columns: 1fr;
            }

            .road-final-grid {
                grid-template-columns: 1fr;
                gap: 35px;
            }
        }


        @media (max-width: 700px) {

            .road-container {
                width: calc(100% - 32px);
            }

            .road-hero {
                padding: 50px 0 55px;
            }

            .road-hero-title {
                font-size: 48px;
            }

            .road-hero-description {
                font-size: 16px;
                line-height: 1.7;
            }

            .road-hero-actions {
                align-items: stretch;
                flex-direction: column;
            }

            .road-btn-gold,
            .road-btn-outline {
                width: 100%;
            }

            .road-emergency-header {
                padding: 25px;
            }

            .road-emergency-title {
                font-size: 32px;
            }

            .road-emergency-list {
                padding: 8px 25px;
            }

            .road-emergency-footer {
                align-items: flex-start;
                flex-direction: column;
                padding: 18px 25px;
            }

            .road-services,
            .road-request {
                padding: 60px 0;
            }

            .road-form {
                padding: 22px;
            }

            .road-form-grid {
                grid-template-columns: 1fr;
            }

            .road-field-full {
                grid-column: auto;
            }

            .road-form-bottom {
                align-items: stretch;
                flex-direction: column;
            }

            .road-submit {
                width: 100%;
            }

            .road-final-cta {
                padding: 60px 0;
            }
        }
    </style>


    {{-- =========================================================
         HERO
    ========================================================== --}}

    <section class="road-hero">

        <div class="road-container">

            <div class="road-hero-grid">

                {{-- HERO LEFT --}}
                <div class="road-hero-content">

                    <div class="road-eyebrow">

                        <span class="road-eyebrow-text">
                            Road Assistance
                        </span>

                        <span class="road-eyebrow-line"></span>

                    </div>


                    <h1 class="road-hero-title">

                        Reliable Help

                        <span>
                            When You Need It.
                        </span>

                    </h1>


                    <p class="road-hero-description">
                        Bantuan kendaraan profesional untuk situasi darurat,
                        kendaraan mogok, kecelakaan, hingga kebutuhan
                        pemindahan kendaraan premium Anda.
                    </p>


                    <div class="road-hero-actions">

                        <a
                            href="#request-towing"
                            class="road-btn-gold"
                        >
                            Request Towing
                            <span class="road-btn-arrow">→</span>
                        </a>


                        <a
                            href="tel:+6281234567890"
                            class="road-btn-outline"
                        >
                            Call Assistance
                        </a>

                    </div>

                </div>


                {{-- HERO RIGHT --}}
                <div>

                    <div class="road-emergency-card">

                        <div class="road-emergency-header">

                            <div>

                                <p class="road-emergency-label">
                                    Emergency Support
                                </p>

                                <h2 class="road-emergency-title">
                                    We're Here For You.
                                </h2>

                            </div>


                            <div class="road-emergency-icon">

                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="M3 13h11l3-4h4v8H3v-4Z"
                                    />

                                    <circle cx="7" cy="18" r="1.5"/>

                                    <circle cx="18" cy="18" r="1.5"/>
                                </svg>

                            </div>

                        </div>


                        <div class="road-emergency-list">

                            {{-- FAST RESPONSE --}}
                            <div class="road-emergency-item">

                                <div class="road-feature-icon">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    >
                                        <circle
                                            cx="12"
                                            cy="12"
                                            r="9"
                                        />

                                        <path
                                            stroke-linecap="round"
                                            d="M12 7v5l3 2"
                                        />
                                    </svg>

                                </div>


                                <div class="road-feature-content">

                                    <h3 class="road-feature-title">
                                        Fast Response
                                    </h3>

                                    <p class="road-feature-text">
                                        Tim siap menerima request Anda.
                                    </p>

                                </div>

                            </div>


                            {{-- PROFESSIONAL --}}
                            <div class="road-emergency-item">

                                <div class="road-feature-icon">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="m5 12 4 4L19 6"
                                        />
                                    </svg>

                                </div>


                                <div class="road-feature-content">

                                    <h3 class="road-feature-title">
                                        Professional Service
                                    </h3>

                                    <p class="road-feature-text">
                                        Penanganan kendaraan secara profesional.
                                    </p>

                                </div>

                            </div>


                            {{-- PROTECTION --}}
                            <div class="road-emergency-item">

                                <div class="road-feature-icon">

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            d="M12 3 20 7v5c0 4.5-3.2 7.7-8 9-4.8-1.3-8-4.5-8-9V7l8-4Z"
                                        />
                                    </svg>

                                </div>


                                <div class="road-feature-content">

                                    <h3 class="road-feature-title">
                                        Vehicle Protection
                                    </h3>

                                    <p class="road-feature-text">
                                        Prioritas pada keamanan kendaraan.
                                    </p>

                                </div>

                            </div>

                        </div>


<div
    class="road-emergency-footer"
    style="
        background-color: #f8f4ec !important;
        border-top: 1px solid rgba(197,139,22,0.20);
    "
>

    <p
        class="road-emergency-footer-label"
        style="color: #242932 !important;"
    >
        Need immediate assistance?
    </p>

    <a
        href="tel:+6289612733775"
        class="road-emergency-phone"
        style="color: #c58b16 !important;"
    >
        0896-1273-3775
    </a>

</div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         SERVICES
    ========================================================== --}}

    <section class="road-services">

        <div class="road-container">

            <div class="road-section-heading">

                <div class="road-section-eyebrow">

                    <span class="road-section-eyebrow-line"></span>

                    <span class="road-section-eyebrow-text">
                        Our Assistance
                    </span>

                    <span class="road-section-eyebrow-line"></span>

                </div>


                <h2 class="road-section-title">
                    Assistance For Every Journey
                </h2>


                <p class="road-section-description">
                    Pilih layanan yang sesuai dengan kebutuhan kendaraan
                    Anda dan kirimkan request kepada tim Dream Culture.
                </p>

            </div>


            <div class="road-service-grid">

                <div class="road-service-card">

                    <div class="road-service-icon">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.7"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M3 13h18M5 13l2-5h10l2 5M6 18h.01M18 18h.01"
                            />
                        </svg>

                    </div>

                    <h3 class="road-service-title">
                        Emergency Towing
                    </h3>

                    <p class="road-service-text">
                        Bantuan pemindahan kendaraan ketika mengalami
                        mogok atau kondisi darurat di perjalanan.
                    </p>

                </div>


                <div class="road-service-card">

                    <div class="road-service-icon">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.7"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M4 17h16M6 17V9h12v8M8 9V6h8v3"
                            />
                        </svg>

                    </div>

                    <h3 class="road-service-title">
                        Vehicle Transport
                    </h3>

                    <p class="road-service-text">
                        Pemindahan kendaraan dengan kebutuhan khusus
                        dari satu lokasi menuju lokasi tujuan.
                    </p>

                </div>


                <div class="road-service-card">

                    <div class="road-service-icon">

                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.7"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 3l7 4v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V7l7-4Z"
                            />

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="m9 12 2 2 4-4"
                            />
                        </svg>

                    </div>

                    <h3 class="road-service-title">
                        Premium Vehicle Care
                    </h3>

                    <p class="road-service-text">
                        Penanganan kendaraan premium dengan perhatian
                        terhadap keamanan dan kondisi kendaraan.
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- =========================================================
         REQUEST FORM
    ========================================================== --}}

    <section
        id="request-towing"
        class="road-request"
    >

        <div class="road-container">

            <div class="road-section-heading">

                <div class="road-section-eyebrow">

                    <span class="road-section-eyebrow-line"></span>

                    <span class="road-section-eyebrow-text">
                        Request Assistance
                    </span>

                    <span class="road-section-eyebrow-line"></span>

                </div>


                <h2 class="road-section-title">
                    Request Towing
                </h2>


                <p class="road-section-description">
                    Isi informasi berikut agar tim kami dapat
                    memproses permintaan bantuan Anda.
                </p>

            </div>


            @if (session()->has('success'))

                <div class="road-success">
                    {{ session('success') }}
                </div>

            @endif


            <form
                wire:submit.prevent="submit"
                class="road-form"
            >

                <div class="road-form-grid">

                    {{-- NAME --}}
                    <div class="road-field">

                        <label class="road-label">
                            Nama Lengkap
                        </label>

                        <input
                            type="text"
                            wire:model="customer_name"
                            class="road-input"
                            placeholder="Masukkan nama lengkap"
                        >

                        @error('customer_name')
                            <div class="road-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- PHONE --}}
                    <div class="road-field">

                        <label class="road-label">
                            Nomor HP
                        </label>

                        <input
                            type="text"
                            wire:model="phone"
                            class="road-input"
                            placeholder="Contoh: 081234567890"
                        >

                        @error('phone')
                            <div class="road-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                  {{-- CAR / KENDARAAN CUSTOMER --}}
<div class="road-field">

    <label class="road-label">
        Kendaraan
    </label>

    <input
        type="text"
        wire:model="vehicle_name"
        class="road-select"
        placeholder="Contoh: Toyota Avanza 2020"
        autocomplete="off"
    >

    @error('vehicle_name')
        <div class="road-error">
            {{ $message }}
        </div>
    @enderror

</div>

                    {{-- SERVICE --}}
                    <div class="road-field">

                        <label class="road-label">
                            Jenis Layanan
                        </label>

                        <select
                            wire:model="towing_service_id"
                            class="road-select"
                        >

                            <option value="">
                                Pilih layanan
                            </option>

                            @foreach ($services as $service)

                                <option value="{{ $service->id }}">
                                    {{ $service->name }}

                                    @if ($service->price !== null)
                                        — Rp {{ number_format($service->price, 0, ',', '.') }}
                                    @endif
                                </option>

                            @endforeach

                        </select>

                        @error('towing_service_id')
                            <div class="road-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- LOCATION --}}
                    <div class="road-field road-field-full">

                        <label class="road-label">
                            Lokasi Pickup
                        </label>

                        <textarea
                            wire:model="location"
                            class="road-textarea"
                            placeholder="Masukkan lokasi kendaraan saat ini"
                        ></textarea>

                        @error('location')
                            <div class="road-error">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- DESTINATION --}}
                    <div class="road-field road-field-full">

                        <label class="road-label">
                            Tujuan
                        </label>

                        <textarea
                            wire:model="destination"
                            class="road-textarea"
                            placeholder="Contoh: Dream Culture Service Center"
                        ></textarea>

                    </div>


                    {{-- DESCRIPTION --}}
                    <div class="road-field road-field-full">

                        <label class="road-label">
                            Keluhan Kendaraan
                        </label>

                        <textarea
                            wire:model="description"
                            class="road-textarea"
                            placeholder="Jelaskan kondisi atau masalah kendaraan..."
                        ></textarea>

                    </div>

                </div>


                <div class="road-form-bottom">

                    <div>

                        <p class="road-form-info-title">
                            Need immediate assistance?
                        </p>

                        <p class="road-form-info-text">
                            Tim kami akan menghubungi Anda setelah request diterima.
                        </p>

                    </div>


                    <button
                        type="submit"
                        class="road-submit"
                        wire:loading.attr="disabled"
                    >

                        <span wire:loading.remove>
                            Request Towing →
                        </span>

                        <span wire:loading>
                            Processing...
                        </span>

                    </button>

                </div>

            </form>

        </div>

    </section>


    {{-- =========================================================
         FINAL CTA
    ========================================================== --}}

  <section
    class="road-final-cta"
    style="
        background-color: #f8f4ec;
        border-top: 1px solid rgba(197,139,22,0.20);
        border-bottom: 1px solid rgba(197,139,22,0.20);
    "
>

    <div class="road-container">

        <div class="road-final-grid">

            {{-- LEFT CONTENT --}}
            <div>

                <p
                    class="road-final-label"
                    style="color: #c58b16;"
                >
                    DREAM CULTURE
                </p>

                <h2
                    class="road-final-title"
                    style="color: #242932;"
                >
                    Your vehicle deserves

                    <span style="color: #c58b16;">
                        better care.
                    </span>
                </h2>

            </div>

            {{-- RIGHT CONTENT --}}
            <div>

                <p
                    class="road-final-text"
                    style="color: #4b5563;"
                >
                    Road Assistance Dream Culture dirancang untuk
                    memberikan bantuan kendaraan dengan standar
                    layanan yang profesional, cepat, dan nyaman.
                </p>

                <a
                    href="tel:+6281234567890"
                    class="road-final-link"
                    style="color: #c58b16;"
                >
                    Contact our team

                    <span style="margin-left: 10px;">
                        →
                    </span>
                </a>

            </div>

        </div>

    </div>

</section>
</div>