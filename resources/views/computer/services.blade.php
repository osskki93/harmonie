<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    @include('components.seo-head')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap');

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            width: 100%;
            min-height: 100%;
        }

        body {
            font-family: "Cormorant Garamond", Georgia, serif;
            color: #532514;
            min-height: 100svh;
            position: relative;
            background: #f6efe2;
            overflow-x: hidden;
            overflow-y: auto;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(to bottom, #f6efe2 0%, rgba(246, 239, 226, 0.64) 18%, rgba(246, 239, 226, 0) 34%, rgba(246, 239, 226, 0) 62%, rgba(246, 239, 226, 0.64) 78%, #f6efe2 100%),
                url("{{ asset('images/background_image.jpg') }}");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: -1;
        }

        .services-main {
            min-height: 100svh;
            padding: calc(16px + env(safe-area-inset-top) + 72px) 16px calc(16px + env(safe-area-inset-bottom));
        }

        .services-intro {
            max-width: 900px;
            margin: 0 auto 20px;
            font-size: 20px;
            line-height: 1.4;
            text-align: center;
        }

        .services-topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 30;
            overflow: visible;
            padding: calc(16px + env(safe-area-inset-top)) 16px 0;
            display: grid;
            grid-template-columns: 48px 1fr 48px;
            align-items: start;
            gap: 12px;
            margin-bottom: 16px;
            background: linear-gradient(180deg, rgba(246, 239, 226, 0.95), rgba(246, 239, 226, 0.86));
            backdrop-filter: blur(10px);
        }

        .services-topbar::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -28px;
            height: 28px;
            background: linear-gradient(180deg, rgba(246, 239, 226, 0.82) 0%, rgba(246, 239, 226, 0) 100%);
            pointer-events: none;
        }

        .services-topbar .brand-logo {
            width: 48px;
            height: auto;
            display: block;
        }

        .services-title-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
        }

        .services-head {
            margin-bottom: 16px;
        }

        .services-title {
            margin: 0;
            font-size: 40px;
            font-weight: 600;
            text-align: center;
            letter-spacing: 0.02em;
        }

        .services-menu-toggle {
            width: 48px;
            height: 48px;
            border: 0;
            border-radius: 999px;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            padding: 0;
            background: rgba(250, 244, 232, 0.88);
            color: #532514;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(83, 37, 20, 0.05);
        }

        .services-menu-toggle span {
            display: block;
            width: 16px;
            height: 1.8px;
            border-radius: 999px;
            background: currentColor;
        }

        .services-mobile-menu {
            position: fixed;
            top: calc(16px + env(safe-area-inset-top) + 56px);
            right: 16px;
            z-index: 20;
            min-width: 168px;
            padding: 10px;
            border-radius: 20px;
            background: rgba(255, 250, 243, 0.96);
            box-shadow: 0 18px 40px rgba(83, 37, 20, 0.18);
            opacity: 0;
            transform: translateY(-8px) scale(0.98);
            pointer-events: none;
            transition: opacity 220ms ease, transform 220ms ease;
        }

        .services-mobile-menu.is-open {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        .services-mobile-menu a {
            display: block;
            padding: 12px 14px;
            border-radius: 14px;
            color: #532514;
            text-decoration: none;
            font-size: 22px;
            line-height: 1;
            font-weight: 600;
            cursor: pointer;
        }

        .services-mobile-menu a + a {
            margin-top: 4px;
        }

        .services-mobile-menu a:hover,
        .services-mobile-menu a:focus-visible {
            background: rgba(83, 37, 20, 0.06);
            outline: none;
        }

        .services-stack {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding-bottom: 6px;
        }

        .service-tile {
            appearance: none;
            -webkit-appearance: none;
            border: 0;
            position: relative;
            display: block;
            width: 100%;
            min-height: 34svh;
            border-radius: 20px;
            overflow: hidden;
            padding: 0;
            text-decoration: none;
            color: #532514;
            background: #faf4e8;
            box-shadow:
                0 14px 34px rgba(83, 37, 20, 0.12),
                inset 0 0 0 1px rgba(255, 250, 243, 0.22);
            --entry-shift: -30px;
            --tap-scale: 1;
            opacity: 0;
            transform: translate3d(var(--entry-shift), 0, 0) scale(var(--tap-scale));
            transition:
                transform 920ms cubic-bezier(0.22, 1, 0.36, 1),
                opacity 760ms ease,
                box-shadow 180ms ease;
            cursor: pointer;
            will-change: transform, opacity;
        }

        .service-tile:nth-child(even) {
            --entry-shift: 30px;
        }

        .service-tile:nth-child(1) {
            transition-delay: 0ms;
        }

        .service-tile:nth-child(2) {
            transition-delay: 120ms;
        }

        .service-tile:nth-child(3) {
            transition-delay: 240ms;
        }

        .service-tile:nth-child(4) {
            transition-delay: 360ms;
        }

        .service-tile:nth-child(5) {
            transition-delay: 480ms;
        }

        .service-tile.is-visible {
            opacity: 1;
            --entry-shift: 0px;
        }

        .service-tile:active {
            --tap-scale: 0.985;
            box-shadow:
                0 10px 22px rgba(83, 37, 20, 0.10),
                inset 0 0 0 1px rgba(255, 250, 243, 0.20);
        }

        .service-tile::before {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 0;
            background:
                linear-gradient(110deg, rgba(250, 244, 232, 0.22) 8%, rgba(255, 250, 243, 0.72) 18%, rgba(250, 244, 232, 0.22) 33%),
                linear-gradient(180deg, rgba(246, 239, 226, 0.84), rgba(246, 239, 226, 0.48));
            background-size: 220% 100%, 100% 100%;
            animation: shimmer 1.35s linear infinite;
            transition: opacity 240ms ease;
        }

        .service-tile.is-loaded::before {
            opacity: 0;
            animation: none;
        }

        .service-tile img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(1.02);
            filter: saturate(0.96) contrast(1.02);
            opacity: 0;
            transition: opacity 420ms ease, transform 420ms ease;
        }

        .service-tile.is-loaded img {
            opacity: 1;
        }

        .service-tile::after {
            content: "";
            position: absolute;
            inset: 0;
            z-index: 2;
            background:
                linear-gradient(to top, rgba(246, 239, 226, 0.38) 0%, rgba(246, 239, 226, 0.08) 35%, rgba(246, 239, 226, 0) 60%),
                linear-gradient(to bottom, rgba(83, 37, 20, 0.08), rgba(83, 37, 20, 0.02) 42%, rgba(83, 37, 20, 0.08));
        }

        .service-name {
            position: absolute;
            z-index: 1;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 12px;
            font-family: 'Playfair Display', Georgia, serif;
            font-size: 28px;
            font-weight: 600;
            letter-spacing: 0.02em;
            line-height: 1;
            color: #532514;
            text-shadow: 0 1px 8px rgba(250, 244, 232, 0.6);
        }

        .service-name.bottom-left {
            align-items: flex-end;
            justify-content: flex-start;
            text-align: left;
            padding: 12px 14px 14px;
        }

        .service-name.top-left {
            align-items: flex-start;
            justify-content: flex-start;
            text-align: left;
            padding: 14px 14px 12px;
        }

        .service-dialog {
            width: min(92vw, 420px);
            max-height: calc(100svh - env(safe-area-inset-top) - env(safe-area-inset-bottom) - 28px);
            border: 0;
            border-radius: 24px;
            padding: 0;
            overflow: hidden;
            background: rgba(255, 250, 243, 0.96);
            color: #532514;
            box-shadow: 0 18px 50px rgba(83, 37, 20, 0.25);
            opacity: 0;
            transform: translateY(24px) scale(0.965);
            transition: opacity 320ms ease, transform 320ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .service-dialog.is-open {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .service-dialog::backdrop {
            background: rgba(34, 18, 10, 0.44);
            backdrop-filter: blur(4px);
            opacity: 0;
            transition: opacity 320ms ease;
        }

        .service-dialog.is-open::backdrop {
            opacity: 1;
        }

        .service-dialog-inner {
            padding: 18px;
            max-height: calc(100svh - env(safe-area-inset-top) - env(safe-area-inset-bottom) - 28px);
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        .service-dialog-title {
            margin: 0;
            font-size: 34px;
            line-height: 1;
            font-weight: 600;
            font-family: 'Playfair Display', Georgia, serif;
            letter-spacing: 0.01em;
        }

        .service-dialog-price {
            margin: 8px 0 0;
            font-size: 22px;
            font-weight: 600;
        }

        .service-dialog-price:empty {
            display: none;
        }

        .service-dialog-text {
            margin: 12px 0 0;
            font-size: 22px;
            line-height: 1.35;
            white-space: pre-line;
            text-align: justify;
            text-justify: inter-word;
        }

        .service-dialog-close {
            margin-top: 16px;
            width: fit-content;
            display: block;
            margin-left: auto;
            margin-right: auto;
            border: 0;
            border-radius: 999px;
            padding: 8px 14px;
            background: transparent;
            color: #532514;
            font-family: inherit;
            font-size: 20px;
            font-weight: 600;
            text-decoration: underline;
            text-decoration-thickness: 1px;
            text-underline-offset: 4px;
            outline: none;
            box-shadow: none;
            -webkit-tap-highlight-color: transparent;
        }

        .service-dialog-close:focus,
        .service-dialog-close:focus-visible,
        .service-dialog-close:active {
            outline: none;
            box-shadow: none;
        }

        @keyframes shimmer {
            0% {
                background-position: -220% 0, 0 0;
            }

            100% {
                background-position: 220% 0, 0 0;
            }
        }

        @media (min-width: 1024px) and (orientation: landscape) {
            body {
                overflow: hidden;
            }

            .services-main {
                min-height: 100svh;
                padding: 92px clamp(44px, 6vw, 110px) 24px;
            }

            .services-stack {
                width: min(100%, 1180px);
                margin: 0 auto;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 14px;
            }

            .service-tile {
                min-height: clamp(130px, 22vh, 190px);
            }

            .service-tile:last-child {
                grid-column: 1 / -1;
                min-height: clamp(100px, 16vh, 140px);
            }

            .service-name {
                font-size: clamp(28px, 2.5vw, 42px);
            }

            .services-main {
                width: min(100% - 96px, 1440px);
                margin: 0 auto;
                padding: 28px 0 36px;
            }

            .services-topbar {
                position: relative;
                padding: 0;
                background: transparent;
                backdrop-filter: none;
            }

            .services-topbar::after {
                display: none;
            }

            .services-stack {
                width: 100%;
                margin-top: 52px;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 22px;
            }

            .services-stack .service-tile:nth-child(4) {
                grid-column: 1 / 2;
                margin-left: 50%;
                width: 100%;
            }

            .services-stack .service-tile:nth-child(5) {
                grid-column: 3 / 4;
                margin-right: 50%;
                width: 100%;
            }

            .computer-page-tabs {
                display: flex;
                justify-content: center;
                gap: 10px;
                margin-top: 30px;
            }

            .computer-page-tab {
                padding: 10px 18px;
                border-radius: 999px;
                color: #532514;
                font-size: 20px;
                font-weight: 600;
                text-decoration: none;
                background: rgba(255, 250, 243, 0.66);
            }

            .computer-page-tab.is-active,
            .computer-page-tab:hover,
            .computer-page-tab:focus-visible {
                background: #faf4e8;
                outline: none;
            }

            .service-tile,
            .service-tile:last-child {
                min-height: clamp(240px, 34vh, 380px);
                border-radius: 26px;
                box-shadow: 0 18px 38px rgba(83, 37, 20, 0.13);
            }

            .service-tile:last-child {
                grid-column: auto;
            }

            .service-name {
                padding: 20px 22px !important;
                font-size: clamp(28px, 2.2vw, 40px);
            }

            .services-title {
                font-size: clamp(44px, 5vw, 68px);
                letter-spacing: 0.04em;
            }

            .services-topbar .brand-logo {
                width: 58px;
            }

            .service-dialog {
                width: min(700px, 80vw);
            }

            .service-dialog-inner {
                padding: 34px 42px;
            }

            .manicure-dialog-container {
                display: flex;
                flex-direction: column;
                height: 100%;
            }

            .manicure-dialog-view {
                display: none;
                flex: 1;
                overflow-y: auto;
            }

            .manicure-dialog-view.active {
                display: flex;
                flex-direction: column;
            }

            .manicure-view-description {
                padding-right: 8px;
            }

            .manicure-prices-grid {
                display: grid;
                gap: 16px;
                margin-top: 16px;
            }

            .manicure-price-category {
                border-top: 1px solid #d4c5b9;
                padding-top: 12px;
            }

            .manicure-price-category:first-child {
                border-top: none;
                padding-top: 0;
            }

            .manicure-category-title {
                font-weight: 600;
                font-size: 18px;
                margin: 0 0 8px 0;
                color: #532514;
            }

            .manicure-price-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 6px 0;
                font-size: 18px;
                line-height: 1.3;
            }

            .manicure-price-label {
                flex: 1;
                text-align: left;
            }

            .manicure-price-value {
                font-weight: 600;
                white-space: nowrap;
                margin-left: 12px;
            }

            .manicure-btn-prices {
                margin-top: 16px;
                width: fit-content;
                display: block;
                margin-left: auto;
                margin-right: auto;
                border: 0;
                border-radius: 999px;
                padding: 8px 14px;
                background: transparent;
                color: #532514;
                font-family: inherit;
                font-size: 18px;
                font-weight: 600;
                text-decoration: underline;
                text-decoration-thickness: 1px;
                text-underline-offset: 4px;
                outline: none;
                box-shadow: none;
                -webkit-tap-highlight-color: transparent;
                cursor: pointer;
            }

            .manicure-btn-prices:active {
                opacity: 0.7;
            }

            .manicure-btn-back {
                align-self: center;
                margin-top: auto;
                margin-bottom: 8px;
                border: 0;
                border-radius: 999px;
                padding: 8px 14px;
                background: transparent;
                color: #532514;
                font-family: inherit;
                font-size: 18px;
                font-weight: 600;
                text-decoration: underline;
                text-decoration-thickness: 1px;
                text-underline-offset: 4px;
                outline: none;
                box-shadow: none;
                -webkit-tap-highlight-color: transparent;
                cursor: pointer;
            }

            .manicure-btn-back:active {
                opacity: 0.7;
            }
        }
    </style>
</head>
<body>
    @php
        $services = __('site.services.list');
        $currentPage = 'services';
    @endphp

    <main class="services-main">
        @include('components.mobile.topbar-menu', [
            'currentPage' => $currentPage,
            'menuId' => 'services-mobile-menu',
            'topbarClass' => 'services-topbar',
            'menuClass' => 'services-mobile-menu',
            'toggleClass' => 'services-menu-toggle',
            'languageOnly' => true,
            'title' => __('site.nav.services'),
            'titleWrapClass' => 'services-title-wrap',
            'titleClass' => 'services-title',
        ])
        @include('components.computer.page-tabs', ['currentPage' => $currentPage])

        <p class="services-intro">{{ __('seo.services_intro') }}</p>
        <section class="services-stack" aria-label="Services list">
            <button type="button" class="service-tile" aria-label="{{ $services[0]['aria_label'] }}" data-service-name="{{ $services[0]['name'] }}" data-service-price="{{ $services[0]['price'] }}" data-service-text="{{ $services[0]['text'] }}" data-service-image="{{ asset('images/hairstrokes_after.png') }}" data-service-image-alt="{{ $services[0]['alt'] }}">
                <img src="{{ asset('images/hairstrokes_after.png') }}" alt="{{ $services[0]['alt'] }}" loading="lazy">
                <div class="service-name bottom-left">{{ $services[0]['name'] }}</div>
            </button>

            <button type="button" class="service-tile" aria-label="{{ $services[1]['aria_label'] }}" data-service-name="{{ $services[1]['name'] }}" data-service-price="{{ $services[1]['price'] }}" data-service-text="{{ $services[1]['text'] }}" data-service-image="{{ asset('images/magic_shading_after.png') }}" data-service-image-alt="{{ $services[1]['alt'] }}" data-service-image-position="center 28%">
                <img src="{{ asset('images/magic_shading_after.png') }}" alt="{{ $services[1]['alt'] }}" loading="lazy" style="object-position: center 28%;">
                <div class="service-name top-left">{{ $services[1]['name'] }}</div>
            </button>

            <button type="button" class="service-tile" aria-label="{{ $services[2]['aria_label'] }}" data-service-name="{{ $services[2]['name'] }}" data-service-price="{{ $services[2]['price'] }}" data-service-text="{{ $services[2]['text'] }}" data-service-image="{{ asset('images/soft_liner_1.png') }}" data-service-image-alt="{{ $services[2]['alt'] }}">
                <img src="{{ asset('images/soft_liner_1.png') }}" alt="{{ $services[2]['alt'] }}" loading="lazy">
                <div class="service-name bottom-left">{{ $services[2]['name'] }}</div>
            </button>

            <button type="button" class="service-tile" aria-label="{{ $services[3]['aria_label'] }}" data-service-name="{{ $services[3]['name'] }}" data-service-price="{{ $services[3]['price'] }}" data-service-text="{{ $services[3]['text'] }}" data-service-image="{{ asset('images/eyeliner_classic_1.png') }}" data-service-image-alt="{{ $services[3]['alt'] }}">
                <img src="{{ asset('images/eyeliner_classic_1.png') }}" alt="{{ $services[3]['alt'] }}" loading="lazy">
                <div class="service-name top-left">{{ $services[3]['name'] }}</div>
            </button>

            <button type="button" class="service-tile" aria-label="{{ $services[4]['aria_label'] }}" data-service-name="{{ $services[4]['name'] }}" data-service-price="{{ $services[4]['price'] }}" data-service-text="{{ $services[4]['text'] }}" data-service-image="{{ asset('images/manicure.jpeg') }}" data-service-image-alt="{{ $services[4]['alt'] }}">
                <img src="{{ asset('images/manicure.jpeg') }}" alt="{{ $services[4]['alt'] }}" loading="lazy">
                <div class="service-name bottom-left">{{ $services[4]['name'] }}</div>
            </button>

            <button type="button" class="service-tile" aria-label="{{ __('site.services.consultation.aria_label') }}" data-service-name="{{ __('site.services.consultation.title') }}" data-service-price="30CHF" data-service-text="{{ __('site.services.consultation.text') }}" data-service-image="{{ asset('images/consultation_and_design.jpg') }}" data-service-image-alt="{{ __('site.services.consultation.alt') }}">
                <img src="{{ asset('images/consultation_and_design.jpg') }}" alt="{{ __('site.services.consultation.alt') }}" loading="lazy">
                <div class="service-name bottom-left">{{ __('site.services.consultation.title') }}</div>
            </button>
        </section>
    </main>

    <dialog class="service-dialog" data-service-dialog>
        <div class="service-dialog-inner">
            <h2 class="service-dialog-title" data-dialog-title></h2>
            <p class="service-dialog-price" data-dialog-price></p>
            <p class="service-dialog-text" data-dialog-text></p>
            <button type="button" class="service-dialog-close" data-dialog-close>{{ __('site.mobile.close') }}</button>
        </div>
    </dialog>

    <dialog class="service-dialog" data-manicure-dialog>
        <div class="service-dialog-inner">
            <div class="manicure-dialog-container">
                <!-- Description View -->
                <div class="manicure-dialog-view active" data-manicure-view="description">
                    <div class="manicure-view-description">
                        <h2 class="service-dialog-title" data-manicure-title></h2>
                        <p class="service-dialog-text" data-manicure-description></p>
                    </div>
                    <button type="button" class="manicure-btn-prices" data-manicure-btn-prices>{{ __('site.services.consultation.title') === 'Consultation & Design' ? 'View Prices' : (app()->getLocale() === 'es' ? 'Ver precios' : (app()->getLocale() === 'de' ? 'Preise anzeigen' : 'Visualizza prezzi')) }}</button>
                </div>

                <!-- Prices View -->
                <div class="manicure-dialog-view" data-manicure-view="prices">
                    <div class="manicure-prices-grid" data-manicure-prices-container></div>
                    <button type="button" class="manicure-btn-back" data-manicure-btn-back>{{ __('site.mobile.close') }}</button>
                </div>
            </div>
        </div>
    </dialog>

    <script>
        (() => {
            const dialog = document.querySelector('[data-service-dialog]');
            const dialogInner = document.querySelector('.service-dialog-inner');
            const dialogTitle = document.querySelector('[data-dialog-title]');
            const dialogPrice = document.querySelector('[data-dialog-price]');
            const dialogText = document.querySelector('[data-dialog-text]');
            const closeButton = document.querySelector('[data-dialog-close]');
            const serviceTiles = document.querySelectorAll('.service-tile');
            let dialogClosing = false;
            const menuToggle = document.querySelector('[data-menu-toggle]');
            const mobileMenu = document.querySelector('[data-mobile-menu]');
            const menuLinks = document.querySelectorAll('[data-menu-link]');
            const currentPage = @json($currentPage);

            const revealObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        revealObserver.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.28,
            });

            const markImageLoaded = (tile) => {
                tile.classList.add('is-loaded');
            };

            // Manicure and Pedicure prices data
            const manicurePricesData = {
                en: {
                    "MANICURE": [
                        { label: "Basic manicure", price: "40 CHF" },
                        { label: "Manicure with Shellac", price: "55 CHF" },
                        { label: "Manicure with removal (Shellac) and Shellac", price: "60 CHF" }
                    ],
                    "PEDICURE": [
                        { label: "Basic pedicure", price: "50 CHF" },
                        { label: "Pedicure with Shellac", price: "65 CHF" },
                        { label: "Pedicure with removal (Shellac) and Shellac", price: "70 CHF" }
                    ],
                    "ADDITIONAL SERVICES": [
                        { label: "Other types of semipermanent", price: "+ 10 CHF" },
                        { label: "Gel removal", price: "20 CHF" }
                    ]
                },
                es: {
                    "MANICURA": [
                        { label: "Manicura básica", price: "40 CHF" },
                        { label: "Manicura con Shellac", price: "55 CHF" },
                        { label: "Manicura con remover (Shellac) y Shellac", price: "60 CHF" }
                    ],
                    "PEDICURA": [
                        { label: "Pedicura básica", price: "50 CHF" },
                        { label: "Pedicura con Shellac", price: "65 CHF" },
                        { label: "Pedicura con remover (Shellac) y Shellac", price: "70 CHF" }
                    ],
                    "SERVICIOS ADICIONALES": [
                        { label: "Otros tipos de semipermanente", price: "+ 10 CHF" },
                        { label: "Remover gel", price: "20 CHF" }
                    ]
                },
                de: {
                    "MANIKÜRE": [
                        { label: "Basis-Maniküre", price: "40 CHF" },
                        { label: "Maniküre mit Shellac", price: "55 CHF" },
                        { label: "Maniküre mit Remover (Shellac) und Shellac", price: "60 CHF" }
                    ],
                    "PEDIKUERE": [
                        { label: "Basis-Pedikuere", price: "50 CHF" },
                        { label: "Pedikuere mit Shellac", price: "65 CHF" },
                        { label: "Pedikuere mit Remover (Shellac) und Shellac", price: "70 CHF" }
                    ],
                    "ZUSÄTZLICHE SERVICES": [
                        { label: "Andere Arten von Semipermanent", price: "+ 10 CHF" },
                        { label: "Gel-Remover", price: "20 CHF" }
                    ]
                },
                it: {
                    "MANICURE": [
                        { label: "Manicure base", price: "40 CHF" },
                        { label: "Manicure con Shellac", price: "55 CHF" },
                        { label: "Manicure con remover (Shellac) e Shellac", price: "60 CHF" }
                    ],
                    "PEDICURE": [
                        { label: "Pedicure base", price: "50 CHF" },
                        { label: "Pedicure con Shellac", price: "65 CHF" },
                        { label: "Pedicure con remover (Shellac) e Shellac", price: "70 CHF" }
                    ],
                    "SERVIZI AGGIUNTIVI": [
                        { label: "Altri tipi di semipermanente", price: "+ 10 CHF" },
                        { label: "Rimozione gel", price: "20 CHF" }
                    ]
                }
            };

            const manicureDialog = document.querySelector('[data-manicure-dialog]');
            const manicureTitle = document.querySelector('[data-manicure-title]');
            const manicureDescription = document.querySelector('[data-manicure-description]');
            const manicurePricesContainer = document.querySelector('[data-manicure-prices-container]');
            const manicureBtnPrices = document.querySelector('[data-manicure-btn-prices]');
            const manicureBtnBack = document.querySelector('[data-manicure-btn-back]');

            const renderPrices = (lang) => {
                const prices = manicurePricesData[lang] || manicurePricesData.en;
                manicurePricesContainer.innerHTML = '';
                
                Object.entries(prices).forEach(([category, items]) => {
                    const categoryDiv = document.createElement('div');
                    categoryDiv.className = 'manicure-price-category';
                    
                    const categoryTitle = document.createElement('h3');
                    categoryTitle.className = 'manicure-category-title';
                    categoryTitle.textContent = category;
                    categoryDiv.appendChild(categoryTitle);
                    
                    items.forEach(item => {
                        const itemDiv = document.createElement('div');
                        itemDiv.className = 'manicure-price-item';
                        itemDiv.innerHTML = `
                            <span class="manicure-price-label">${item.label}</span>
                            <span class="manicure-price-value">${item.price}</span>
                        `;
                        categoryDiv.appendChild(itemDiv);
                    });
                    
                    manicurePricesContainer.appendChild(categoryDiv);
                });
            };

            const switchManicureView = (view) => {
                document.querySelectorAll('[data-manicure-view]').forEach(el => {
                    el.classList.remove('active');
                });
                document.querySelector(`[data-manicure-view="${view}"]`).classList.add('active');
            };

            const openManicureDialog = (tile) => {
                dialogClosing = false;
                const lang = document.documentElement.lang || 'en';
                
                manicureTitle.textContent = tile.dataset.serviceName || '';
                manicureDescription.textContent = tile.dataset.serviceText || '';
                renderPrices(lang);
                switchManicureView('description');

                if (manicureDialog.showModal) {
                    manicureDialog.showModal();
                    requestAnimationFrame(() => {
                        manicureDialog.classList.add('is-open');
                    });
                }
            };

            const closeManicureDialog = () => {
                if (!manicureDialog.open) {
                    return;
                }

                manicureDialog.classList.remove('is-open');
                window.setTimeout(() => {
                    if (manicureDialog.open) {
                        manicureDialog.close();
                    }
                }, 260);
            };

            const openDialog = (tile) => {
                // Check if this is the Manicure and Pedicure service (index 4)
                if (tile.dataset.serviceName && tile.dataset.serviceName.includes('Manicure') || tile.dataset.serviceName.includes('Manicura') || tile.dataset.serviceName.includes('Maniküre')) {
                    openManicureDialog(tile);
                    return;
                }

                dialogClosing = false;
                dialogTitle.textContent = tile.dataset.serviceName || '';
                dialogPrice.textContent = tile.dataset.servicePrice || '';
                dialogText.textContent = tile.dataset.serviceText || '';

                if (dialogInner) {
                    dialogInner.scrollTop = 0;
                }

                if (typeof dialog.showModal === 'function') {
                    dialog.showModal();
                    requestAnimationFrame(() => {
                        dialog.classList.add('is-open');
                    });
                }
            };

            const setMenuOpen = (open) => {
                if (!menuToggle || !mobileMenu) {
                    return;
                }

                mobileMenu.classList.toggle('is-open', open);
                menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            };

            const navigateAfterClose = (url) => {
                setMenuOpen(false);
                window.setTimeout(() => {
                    window.location.href = url;
                }, 220);
            };

            const closeDialog = () => {
                if (!dialog.open || dialogClosing) {
                    return;
                }

                dialogClosing = true;
                dialog.classList.remove('is-open');

                window.setTimeout(() => {
                    if (dialog.open) {
                        dialog.close();
                    }
                    dialogClosing = false;
                }, 260);
            };

            serviceTiles.forEach((tile) => {
                revealObserver.observe(tile);

                const image = tile.querySelector('img');
                if (image) {
                    if (image.complete && image.naturalWidth > 0) {
                        window.setTimeout(() => markImageLoaded(tile), 1200);
                    } else {
                        image.addEventListener('load', () => window.setTimeout(() => markImageLoaded(tile), 1200), { once: true });
                        image.addEventListener('error', () => window.setTimeout(() => markImageLoaded(tile), 1200), { once: true });
                    }
                }

                tile.addEventListener('click', () => openDialog(tile));
            });

            if (menuToggle && mobileMenu) {
                menuToggle.addEventListener('click', () => {
                    setMenuOpen(!mobileMenu.classList.contains('is-open'));
                });

                menuLinks.forEach((link) => {
                    link.addEventListener('click', (event) => {
                        event.preventDefault();

                        const target = link.dataset.menuTarget || '';

                        if (target === currentPage) {
                            setMenuOpen(false);
                            return;
                        }

                        navigateAfterClose(link.href);
                    });
                });

                document.addEventListener('click', (event) => {
                    if (!mobileMenu.classList.contains('is-open')) {
                        return;
                    }

                    if (mobileMenu.contains(event.target) || menuToggle.contains(event.target)) {
                        return;
                    }

                    setMenuOpen(false);
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        setMenuOpen(false);
                    }
                });
            }

            closeButton.addEventListener('click', () => closeDialog());
            dialog.addEventListener('click', (event) => {
                if (event.target === dialog) {
                    closeDialog();
                }
            });

            // Manicure dialog event listeners
            if (manicureBtnPrices) {
                manicureBtnPrices.addEventListener('click', () => switchManicureView('prices'));
            }

            if (manicureBtnBack) {
                manicureBtnBack.addEventListener('click', () => closeManicureDialog());
            }

            if (manicureDialog) {
                manicureDialog.addEventListener('click', (event) => {
                    if (event.target === manicureDialog) {
                        closeManicureDialog();
                    }
                });
            }
        })();
    </script>
</body>
</html>