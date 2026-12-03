<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <meta
        name="description"
        content="GoodEarth - Discover, buy, rent and advertise properties across Sri Lanka."
    >

    <meta name="theme-color" content="#174c3a">

    <title>@yield('title', 'Find Your Place') | GoodEarth</title>

    {{-- ==========================================
         Apply saved theme before CSS loads
         ========================================== --}}
    <script>
        (function () {
            let theme = 'light';

            try {
                const savedTheme = localStorage.getItem(
                    'goodearth-theme'
                );

                if (
                    savedTheme === 'light' ||
                    savedTheme === 'dark'
                ) {
                    theme = savedTheme;
                } else if (
                    window.matchMedia &&
                    window.matchMedia(
                        '(prefers-color-scheme: dark)'
                    ).matches
                ) {
                    theme = 'dark';
                }
            } catch (error) {
                theme = 'light';
            }

            document.documentElement.setAttribute(
                'data-bs-theme',
                theme
            );
        })();
    </script>

    {{-- Bootstrap CSS --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    {{-- Existing GoodEarth CSS --}}
    <link
        href="{{ asset('css/goodearth.css') }}?v=4"
        rel="stylesheet"
    >

    {{-- Theme CSS - Must load after existing CSS --}}
    <link
        href="{{ asset('css/goodearth-theme.css') }}?v=9"
        rel="stylesheet"
    >

    {{-- Layout-specific responsive refinements --}}
    <style>
        /* =========================================
           GOODEARTH GLOBAL LAYOUT
           ========================================= */

        :root {
            --ge-layout-width: 1240px;
            --ge-brand-green: #174c3a;
            --ge-brand-gold: #dfbd7d;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-size: 16px;
            line-height: 1.6;
            overflow-x: clip;
        }

        a,
        button {
            transition:
                background-color .18s ease,
                border-color .18s ease,
                color .18s ease;
        }

        a:focus-visible,
        button:focus-visible {
            outline: 3px solid #d6b16e;
            outline-offset: 3px;
        }

        /* =========================================
           NAVIGATION
           ========================================= */

        .ge-main-navbar {
            background: #144b37 !important;
            border-bottom:
                1px solid rgba(255, 255, 255, .09);

            position: relative;
            z-index: 1030;
        }

        .ge-main-navbar > .container {
            max-width: var(--ge-layout-width);
        }

        .ge-main-navbar .navbar-brand {
            display: inline-flex;
            align-items: center;
            min-height: 48px;
            margin-right: 28px;
            flex-shrink: 0;
            text-decoration: none;
        }

        .ge-brand-logo {
            display: block;
            width: auto;
            height: 48px;
            max-width: 190px;
            object-fit: contain;
        }

        .ge-brand-fallback {
            font-size: 1.5rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -.04em;
        }

        .ge-brand-fallback span {
            color: var(--ge-brand-gold);
        }

        .ge-main-navbar .navbar-nav {
            gap: 5px;
        }

        .ge-main-navbar .nav-link {
            color: rgba(255, 255, 255, .84) !important;
            font-size: .91rem;
            font-weight: 600;
            padding: 9px 12px;
            white-space: nowrap;
            border-radius: 7px;
        }

        .ge-main-navbar .nav-link:hover,
        .ge-main-navbar .nav-link.active {
            color: #ffffff !important;
            background: rgba(255, 255, 255, .10);
        }

        .ge-nav-list-property {
            background: #e3c38b;
            border: 1px solid #e3c38b;
            color: #173b2b;
            border-radius: 7px;
            padding: 9px 15px;
            font-size: .88rem;
            font-weight: 750;
            text-decoration: none;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .ge-nav-list-property:hover {
            background: #f0d8a8;
            color: #173b2b;
        }

        .ge-theme-toggle {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: 1px solid rgba(255,255,255,.3);
            background: rgba(255,255,255,.09);
            color: #ffffff;
            border-radius: 8px;
            padding: 9px 13px;
            min-height: 39px;
            font-size: .85rem;
            font-weight: 650;
            white-space: nowrap;
            cursor: pointer;
        }

        .ge-theme-toggle:hover {
            color: #ffffff;
            background: rgba(255,255,255,.18);
        }

        .ge-theme-toggle:focus-visible {
            outline: 3px solid #e3c38b;
            outline-offset: 3px;
        }

        .ge-account-dropdown {
            background: transparent;
            color: #ffffff;
            border: 1px solid rgba(255,255,255,.3);
            border-radius: 8px;
            padding: 9px 12px;
            font-size: .85rem;
            font-weight: 650;
            white-space: nowrap;
            max-width: 185px;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .ge-account-dropdown:hover,
        .ge-account-dropdown:focus {
            color: #ffffff;
            background: rgba(255,255,255,.12);
            border-color: rgba(255,255,255,.5);
        }

        .ge-account-dropdown::after {
            margin-left: 9px;
        }

        .ge-account-menu {
            min-width: 210px;
            padding: 8px;
            border-radius: 12px;
            border: 1px solid var(--bs-border-color);
            background: var(--bs-body-bg);
            box-shadow: 0 12px 35px rgba(0,0,0,.16);
        }

        .ge-account-menu .dropdown-item {
            color: var(--bs-body-color);
            border-radius: 7px;
            font-size: .91rem;
            padding: 10px 12px;
        }

        .ge-account-menu .dropdown-item:hover {
            color: var(--bs-body-color);
            background: var(--bs-tertiary-bg);
        }

        .ge-account-menu .dropdown-item.text-danger {
            color: var(--bs-danger-text-emphasis) !important;
        }

        .ge-account-menu .dropdown-header {
            color: var(--bs-secondary-color);
            font-size: .76rem;
            font-weight: 700;
        }

        /* =========================================
           MAIN PAGE LAYOUT
           ========================================= */

        .ge-main-content {
            width: 100%;
            max-width: var(--ge-layout-width);
            flex: 1;
        }

        /* =========================================
           FOOTER
           ========================================= */

        .ge-footer {
            background: var(--bs-tertiary-bg) !important;
            color: var(--bs-body-color) !important;
            border-top: 1px solid var(--bs-border-color);
        }

        .ge-footer .container {
            max-width: var(--ge-layout-width);
        }

        .ge-footer-brand {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            color: var(--bs-body-color) !important;
            font-weight: 800;
            font-size: 1.25rem;
        }

        .ge-footer-logo {
            width: auto;
            height: 43px;
            max-width: 170px;
            object-fit: contain;
        }

        .ge-footer-fallback span {
            color: #c39a50;
        }

        .ge-footer-link {
            color: var(--bs-secondary-color) !important;
            font-size: .89rem;
            text-decoration: none;
        }

        .ge-footer-link:hover {
            color: #48a879 !important;
        }

        .ge-footer-description,
        .ge-footer-bottom {
            color: var(--bs-secondary-color) !important;
            font-size: .85rem;
        }

        .ge-footer-divider {
            border-color: var(--bs-border-color);
            opacity: 1;
        }

        /* =========================================
           DARK THEME
           ========================================= */

        [data-bs-theme="dark"] .ge-footer {
            background: #14221b !important;
            border-color: #2d4537;
        }

        [data-bs-theme="dark"] .ge-footer-brand {
            color: #f0f5f1 !important;
        }

        [data-bs-theme="dark"] .ge-footer-description,
        [data-bs-theme="dark"] .ge-footer-bottom,
        [data-bs-theme="dark"] .ge-footer-link {
            color: #b7c7bd !important;
        }

        [data-bs-theme="dark"] .ge-account-menu {
            background: #1b2923;
            border-color: #34463d;
        }

        /* =========================================
           RESPONSIVE NAVIGATION
           ========================================= */

        @media (max-width: 1199.98px) {
            .ge-main-navbar .navbar-collapse {
                padding-top: 17px;
                padding-bottom: 8px;
            }

            .ge-main-navbar .navbar-nav {
                align-items: stretch !important;
                gap: 5px;
            }

            .ge-main-navbar .nav-link {
                padding: 12px;
            }

            .ge-main-navbar .ge-nav-list-property,
            .ge-main-navbar .ge-theme-toggle,
            .ge-main-navbar .ge-account-dropdown {
                width: 100%;
                justify-content: center;
                max-width: none;
            }

            .ge-main-navbar .dropdown-menu {
                width: 100%;
            }
        }

        @media (max-width: 767.98px) {
            .ge-brand-logo {
                height: 42px;
                max-width: 155px;
            }

            .ge-brand-fallback {
                font-size: 1.3rem;
            }

            .ge-main-content {
                padding-top: 24px !important;
            }

            .ge-footer {
                text-align: center;
            }

            .ge-footer-logo {
                height: 38px;
            }

            .ge-footer-links {
                justify-content: center;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }

            a,
            button {
                transition: none;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<a href="#main-content" class="ge-skip-link">
    Skip to main content
</a>


    {{-- ==========================================
         ACCESSIBILITY
         ========================================== --}}

    <a
        href="#main-content"
        class="visually-hidden-focusable position-absolute
               bg-white text-dark p-2"
        style="z-index: 2000;"
    >
        Skip to main content
    </a>

    {{-- ==========================================
         MAIN NAVIGATION
         ========================================== --}}

    <nav
        class="navbar navbar-expand-xl navbar-dark
               py-3 ge-main-navbar"
        aria-label="Main navigation"
    >

        <div class="container">

            {{-- GoodEarth Brand --}}
            <a
                class="navbar-brand ge-brand"
                href="{{ route('home') }}"
                aria-label="GoodEarth homepage"
            >

                {{-- Custom Logo --}}
                <img
                    src="{{ asset('images/goodearth-logo.png') }}"
                    alt="GoodEarth"
                    class="ge-brand-logo"
                    onerror="this.style.display='none';this.nextElementSibling.style.display='inline';"
                >

                {{-- Fallback when logo file is unavailable --}}
                <span
                    class="ge-brand-fallback"
                    style="display:none;"
                >
                    Good<span>Earth</span> ✦
                </span>

            </a>

            {{-- Mobile / Tablet Menu Toggle --}}
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavbar"
                aria-controls="mainNavbar"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Navigation Links --}}
            <div
                class="collapse navbar-collapse"
                id="mainNavbar"
            >

                <div
                    class="navbar-nav ms-auto align-items-xl-center
                           gap-xl-1"
                >

                    {{-- Home --}}
                    <a
                        href="{{ route('home') }}"
                        class="nav-link
                            {{ request()->routeIs('home') ? 'active' : '' }}"
                        @if(request()->routeIs('home'))
                            aria-current="page"
                        @endif
                    >
                        Home
                    </a>

                    {{-- Explore Properties --}}
                    <a
                        href="{{ route('properties.index') }}"
                        class="nav-link
                            {{ request()->routeIs('properties.index', 'properties.show') ? 'active' : '' }}"
                        @if(request()->routeIs('properties.index', 'properties.show'))
                            aria-current="page"
                        @endif
                    >
                        Explore
                    </a>

                    @auth

                        {{-- Dashboard --}}
                        <a
                            href="{{ route('dashboard') }}"
                            class="nav-link
                                {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                            @if(request()->routeIs('dashboard'))
                                aria-current="page"
                            @endif
                        >
                            Dashboard
                        </a>

                        {{-- My Listings --}}
                        <a
                            href="{{ route('properties.mine') }}"
                            class="nav-link
                                {{ request()->routeIs('properties.mine', 'properties.edit', 'properties.create') ? 'active' : '' }}"
                            @if(request()->routeIs('properties.mine', 'properties.edit', 'properties.create'))
                                aria-current="page"
                            @endif
                        >
                            My Listings
                        </a>

                        {{-- Wishlist --}}
                        <a
                            href="{{ route('wishlist.index') }}"
                            class="nav-link
                                {{ request()->routeIs('wishlist.*') ? 'active' : '' }}"
                            @if(request()->routeIs('wishlist.*'))
                                aria-current="page"
                            @endif
                        >
                            Wishlist
                        </a>

                        {{-- Add Property --}}
                        <div class="ms-xl-2 my-2 my-xl-0">
                            <a
                                href="{{ route('properties.create') }}"
                                class="ge-nav-list-property"
                            >
                                + Add Property
                            </a>
                        </div>

                    @endauth

                    {{-- =================================
                         LIGHT / DARK MODE TOGGLE
                         ================================= --}}

                    <div class="ms-xl-2 my-2 my-xl-0">

                        <button
                            type="button"
                            id="geThemeToggle"
                            class="ge-theme-toggle"
                            aria-label="Switch color theme"
                            aria-pressed="false"
                            title="Switch between light and dark mode"
                        >
                            <span
                                id="geThemeIcon"
                                aria-hidden="true"
                            >
                                ☾
                            </span>

                            <span id="geThemeLabel">
                                Dark mode
                            </span>
                        </button>

                    </div>

                    @auth

                        {{-- =================================
                             ACCOUNT DROPDOWN
                             ================================= --}}

                        <div class="dropdown ms-xl-2 my-2 my-xl-0">

                            <button
                                type="button"
                                class="btn dropdown-toggle
                                       ge-account-dropdown"
                                id="geAccountMenu"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                {{ Auth::user()->name }}
                            </button>

                            <ul
                                class="dropdown-menu dropdown-menu-end
                                       ge-account-menu"
                                aria-labelledby="geAccountMenu"
                            >

                                <li>
                                    <h6 class="dropdown-header">
                                        My GoodEarth Account
                                    </h6>
                                </li>

                                <li>
                                    <a
                                        class="dropdown-item"
                                        href="{{ route('dashboard') }}"
                                    >
                                        Dashboard
                                    </a>
                                </li>

                                <li>
                                    <a
                                        class="dropdown-item"
                                        href="{{ route('properties.mine') }}"
                                    >
                                        My Listings
                                    </a>
                                </li>

                                <li>
                                    <a
                                        class="dropdown-item"
                                        href="{{ route('wishlist.index') }}"
                                    >
                                        My Wishlist
                                    </a>
                                </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                <li>
                                    <form
                                        method="POST"
                                        action="{{ route('logout') }}"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="dropdown-item text-danger"
                                        >
                                            Logout
                                        </button>
                                    </form>
                                </li>

                            </ul>

                        </div>

                    @else

                        {{-- Guest Links --}}
                        <a
                            href="{{ route('login') }}"
                            class="nav-link
                                {{ request()->routeIs('login') ? 'active' : '' }}"
                        >
                            Log In
                        </a>

                        <div class="ms-xl-2 my-2 my-xl-0">
                            <a
                                href="{{ route('register') }}"
                                class="ge-nav-list-property"
                            >
                                Register
                            </a>
                        </div>

                    @endauth

                </div>

            </div>

        </div>

    </nav>

    {{-- ==========================================
         MAIN CONTENT
         ========================================== --}}

    <main
        class="container ge-main-content py-4 py-md-5"
        id="main-content"
        tabindex="-1"
    >

        {{-- Success Message --}}
        @if(session('success'))

            <div
                class="alert alert-success alert-dismissible
                       fade show mb-4"
                role="alert"
            >
                {{ session('success') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"
                ></button>
            </div>

        @endif

        {{-- Error Message --}}
        @if(session('error'))

            <div
                class="alert alert-danger alert-dismissible
                       fade show mb-4"
                role="alert"
            >
                {{ session('error') }}

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="alert"
                    aria-label="Close"
                ></button>
            </div>

        @endif

        {{-- Page Content --}}
        @yield('content')

    </main>

    {{-- ==========================================
         FOOTER
         ========================================== --}}

    <footer class="footer ge-footer mt-5 py-5">

        <div class="container">

            <div class="row g-4 align-items-start">

                {{-- Brand Column --}}
                <div class="col-lg-5">

                    <a
                        href="{{ route('home') }}"
                        class="ge-footer-brand"
                        aria-label="GoodEarth homepage"
                    >

                        <img
                            src="{{ asset('images/goodearth-logo.png') }}"
                            alt="GoodEarth"
                            class="ge-footer-logo"
                            onerror="this.style.display='none';this.nextElementSibling.style.display='inline';"
                        >

                        <span
                            class="ge-footer-fallback"
                            style="display:none;"
                        >
                            Good<span>Earth</span> ✦
                        </span>

                    </a>

                    <p
                        class="ge-footer-description mt-3 mb-0"
                        style="max-width:420px;"
                    >
                        Find Your Place. Feel at Home.

                        Discover homes, lands, apartments,
                        and commercial properties across Sri Lanka.
                    </p>

                </div>

                {{-- Navigation Column --}}
                <div class="col-6 col-lg-3">

                    <h2 class="h6 fw-bold mb-3">
                        Explore
                    </h2>

                    <div class="d-flex flex-column gap-2">

                        <a
                            href="{{ route('home') }}"
                            class="ge-footer-link"
                        >
                            Home
                        </a>

                        <a
                            href="{{ route('properties.index') }}"
                            class="ge-footer-link"
                        >
                            All Properties
                        </a>

                        <a
                            href="{{ route('properties.index', ['category' => 'house']) }}"
                            class="ge-footer-link"
                        >
                            Houses
                        </a>

                        <a
                            href="{{ route('properties.index', ['category' => 'land']) }}"
                            class="ge-footer-link"
                        >
                            Lands
                        </a>

                        <a
                            href="{{ route('properties.index', ['category' => 'apartment']) }}"
                            class="ge-footer-link"
                        >
                            Apartments
                        </a>

                    </div>

                </div>

                {{-- Account Column --}}
                <div class="col-6 col-lg-4">

                    <h2 class="h6 fw-bold mb-3">
                        My GoodEarth
                    </h2>

                    <div class="d-flex flex-column gap-2">

                        @auth

                            <a
                                href="{{ route('dashboard') }}"
                                class="ge-footer-link"
                            >
                                Dashboard
                            </a>

                            <a
                                href="{{ route('properties.mine') }}"
                                class="ge-footer-link"
                            >
                                My Listings
                            </a>

                            <a
                                href="{{ route('wishlist.index') }}"
                                class="ge-footer-link"
                            >
                                Wishlist
                            </a>

                            <a
                                href="{{ route('properties.create') }}"
                                class="ge-footer-link"
                            >
                                Add Property
                            </a>

                        @else

                            <a
                                href="{{ route('login') }}"
                                class="ge-footer-link"
                            >
                                Log In
                            </a>

                            <a
                                href="{{ route('register') }}"
                                class="ge-footer-link"
                            >
                                Create Account
                            </a>

                        @endauth

                    </div>

                </div>

            </div>

            <hr class="ge-footer-divider my-4">

            {{-- Footer Bottom --}}
            <div
                class="d-flex justify-content-between
                       align-items-center flex-wrap gap-2"
            >

                <p class="ge-footer-bottom mb-0">
                    &copy; {{ date('Y') }} GoodEarth.
                    Find Your Place. Feel at Home.
                </p>

                <p class="ge-footer-bottom mb-0">
                    Built for Sri Lankan Property Discovery
                </p>

            </div>

        </div>

    </footer>

    {{-- ==========================================
         JAVASCRIPT
         ========================================== --}}

    {{-- Bootstrap Bundle (including dropdowns and modals) --}}
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    ></script>

    {{-- GoodEarth Theme Toggle --}}
    <script
        src="{{ asset('js/goodearth-theme.js') }}?v=4"
        defer
    ></script>

    {{-- Page-specific scripts (property gallery, etc.) --}}
    @stack('scripts')


<script
    src="{{ asset('js/goodearth-form-enhancements.js') }}?v=1"
    defer>
</script>


</body>
</html>
