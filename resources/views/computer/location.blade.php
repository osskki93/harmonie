<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    @include('components.seo-head')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&display=swap');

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

        .about-main {
            min-height: 100svh;
            padding: calc(16px + env(safe-area-inset-top)) 16px calc(20px + env(safe-area-inset-bottom));
            display: flex;
            flex-direction: column;
        }

        .about-topbar {
            display: grid;
            grid-template-columns: 48px 1fr 48px;
            align-items: start;
            gap: 12px;
        }

        .brand-logo {
            width: 48px;
            height: auto;
            display: block;
        }

        .about-title-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 48px;
        }

        .about-title {
            margin: 0;
            font-size: 38px;
            line-height: 1;
            letter-spacing: 0.02em;
            font-weight: 600;
            text-align: center;
        }

        .menu-toggle {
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

        .menu-toggle span {
            display: block;
            width: 16px;
            height: 1.8px;
            border-radius: 999px;
            background: currentColor;
        }

        .mobile-menu {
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

        .mobile-menu.is-open {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        .mobile-menu a {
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

        .mobile-menu a + a {
            margin-top: 4px;
        }

        .mobile-menu a:hover,
        .mobile-menu a:focus-visible {
            background: rgba(83, 37, 20, 0.06);
            outline: none;
        }

        .about-card-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 18px 0 8px;
        }

        .about-card {
            width: min(100%, 460px);
            border-radius: 26px;
            padding: 20px 18px;
            background: rgba(255, 250, 243, 0.84);
            box-shadow:
                0 14px 34px rgba(83, 37, 20, 0.10),
                inset 0 0 0 1px rgba(255, 250, 243, 0.24);
            text-align: center;
        }

        .about-photo {
            width: 104px;
            height: 104px;
            border-radius: 999px;
            object-fit: cover;
            object-position: center 26%;
            display: block;
            margin: 0 auto 12px;
            border: 2px solid rgba(83, 37, 20, 0.08);
        }

        .about-name {
            margin: 0;
            font-size: 34px;
            font-weight: 600;
            line-height: 1;
        }

        .about-text {
            margin: 10px 0 0;
            font-size: 24px;
            line-height: 1.24;
        }

        .location-address {
            font-weight: 600;
        }

        .location-map-link {
            display: inline-block;
            color: #532514;
            text-decoration: underline;
            text-underline-offset: 4px;
        }

        .contact-actions {
            width: min(60vw, 280px);
            margin: 4px auto 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .contact-icon-btn {
            width: 56px;
            height: 56px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #532514;
            background: #faf4e8;
        }

        .contact-icon {
            width: 24px;
            height: 24px;
            stroke: currentColor;
            overflow: visible;
        }

        .contact-icon-fill {
            width: 24px;
            height: 24px;
            fill: currentColor;
            overflow: visible;
        }

        @media (min-width: 1024px) and (orientation: landscape) {
            body {
                overflow: hidden;
            }

            .about-main {
                width: min(100% - 88px, 1180px);
                margin: 0 auto;
                min-height: 100svh;
                padding: 24px 0;
            }

            .about-card-wrap {
                min-height: calc(100svh - 96px);
                padding: 20px 0;
            }

            .about-card {
                width: min(760px, 72vw);
                padding: 34px 48px;
            }

            .about-photo {
                width: 132px;
                height: 132px;
            }

            .about-topbar {
                position: relative;
            }

            .about-card-wrap {
                min-height: calc(100svh - 96px);
                padding: 30px 0;
            }

            .about-card {
                width: min(900px, 100%);
                padding: 64px 88px;
                text-align: center;
                border-radius: 30px;
                box-shadow: 0 20px 48px rgba(83, 37, 20, 0.13);
            }

            .about-name {
                font-size: 56px;
            }

            .about-text {
                max-width: 680px;
                margin-left: auto;
                margin-right: auto;
                font-size: 28px;
                line-height: 1.3;
            }

            .location-address {
                margin-top: 28px;
                font-size: 36px;
            }

            .location-map-link {
                margin-top: 28px;
                font-size: 22px;
            }

            .about-title {
                font-size: clamp(44px, 5vw, 68px);
            }

            .about-topbar .brand-logo {
                width: 58px;
            }
        }
    </style>
</head>
<body>
    @php
        $currentPage = 'location';
    @endphp

    <main class="about-main">
        @include('components.mobile.topbar-menu', [
            'currentPage' => $currentPage,
            'menuId' => 'mobile-menu',
            'topbarClass' => 'about-topbar',
            'menuClass' => 'mobile-menu',
            'toggleClass' => 'menu-toggle',
            'languageOnly' => true,
            'title' => __('site.nav.location'),
            'titleWrapClass' => 'about-title-wrap',
            'titleClass' => 'about-title',
        ])

        @include('components.computer.page-tabs', ['currentPage' => $currentPage])

        <section class="about-card-wrap">
            <article class="about-card" aria-label="{{ __('site.location.card_label') }}">
                <h2 class="about-name">{{ __('site.location.heading') }}</h2>
                <p class="about-text location-address">{{ __('site.location.address') }}</p>
                <p class="about-text">{{ __('site.location.appointment_text') }}</p>
                <a class="about-text location-map-link" href="{{ __('site.location.map_url') }}" target="_blank" rel="noopener noreferrer">{{ __('site.location.map_label') }}</a>
            </article>
        </section>

        @include('components.mobile.contact-links', [
            'wrapperClass' => 'contact-actions',
        ])
    </main>

    <script>
        (() => {
            const toggle = document.querySelector('[data-menu-toggle]');
            const menu = document.querySelector('[data-mobile-menu]');
            const menuLinks = document.querySelectorAll('[data-menu-link]');
            const currentPage = @json($currentPage);

            if (!toggle || !menu) {
                return;
            }

            const setOpen = (open) => {
                menu.classList.toggle('is-open', open);
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            };

            toggle.addEventListener('click', () => {
                setOpen(!menu.classList.contains('is-open'));
            });

            const navigateAfterClose = (url) => {
                setOpen(false);
                window.setTimeout(() => {
                    window.location.href = url;
                }, 220);
            };

            menuLinks.forEach((link) => {
                link.addEventListener('click', (event) => {
                    event.preventDefault();

                    const target = link.dataset.menuTarget || '';

                    if (target === currentPage) {
                        setOpen(false);
                        return;
                    }

                    navigateAfterClose(link.href);
                });
            });

            document.addEventListener('click', (event) => {
                if (!menu.classList.contains('is-open')) {
                    return;
                }

                if (menu.contains(event.target) || toggle.contains(event.target)) {
                    return;
                }

                setOpen(false);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    setOpen(false);
                }
            });
        })();
    </script>
</body>
</html>
