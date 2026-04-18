{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BoholGas — @yield('title', 'Find Cheapest Fuel in Bohol')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">

    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">

            <!-- ── Petrol Drop Logo ── -->
            <a href="{{ route('home') }}" class="nav-logo">
                <div class="nav-logo-icon">
                    <svg width="20" height="22" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Outer drop shape -->
                        <path d="M10 0.5C10 0.5 1.5 9.8 1.5 15.5C1.5 20.1944 5.3056 24 10 24C14.6944 24 18.5 20.1944 18.5 15.5C18.5 9.8 10 0.5 10 0.5Z" fill="white"/>
                        <!-- Inner shine highlight -->
                        <path d="M7 8.5C7 8.5 4.5 12 4.5 14.5" stroke="rgba(255,255,255,0.5)" stroke-width="1.2" stroke-linecap="round"/>
                        <!-- Inner circle (fuel color) -->
                        <circle cx="10" cy="16" r="3.2" fill="#0071e3"/>
                    </svg>
                </div>
                <div class="nav-logo-text">
                    <span class="nav-logo-brand">BoholGas</span>
                    <span class="nav-logo-tld">.ph</span>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <div class="nav-links">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <a href="{{ route('stations.index') }}" class="nav-link {{ request()->routeIs('stations.index') ? 'active' : '' }}">Stations</a>
                <a href="{{ route('prices.map') }}" class="nav-link {{ request()->routeIs('prices.map') ? 'active' : '' }}">Price Map</a>

                @auth
                    @can('verify price report')
                        <a href="{{ route('observer.pending') }}" class="nav-link nav-link-badge {{ request()->routeIs('observer.pending') ? 'active' : '' }}">
                            Verify
                            @php $pendingCount = App\Models\PriceReport::where('status', 'pending')->count(); @endphp
                            @if($pendingCount > 0)
                                <span class="badge-dot">{{ $pendingCount }}</span>
                            @endif
                        </a>
                    @endcan
                @endauth
            </div>

            <!-- Desktop Actions -->
            <div class="nav-actions">
                @auth
                    <a href="{{ route('report.create') }}" class="btn-report">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                        Report Price
                    </a>
                    <div class="nav-user-menu">
                        <button class="nav-avatar" id="userMenuBtn">{{ substr(Auth::user()->name, 0, 1) }}</button>
                        <div class="user-dropdown" id="userDropdown">
                            <div class="user-dropdown-header">
                                <div class="user-dropdown-name">{{ Auth::user()->name }}</div>
                                <div class="user-dropdown-email">{{ Auth::user()->email }}</div>
                            </div>
                            <div class="user-dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="user-dropdown-item">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                    Sign out
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost">Sign in</a>
                    <a href="{{ route('register') }}" class="btn-primary-nav">Get Started</a>
                @endauth
            </div>

            <button class="nav-hamburger" id="mobileMenuBtn" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <!-- Mobile Drawer -->
    <div class="mobile-overlay" id="mobileOverlay"></div>
    <div class="mobile-drawer" id="mobileDrawer">
        <div class="mobile-drawer-header">
            <div class="nav-logo">
                <div class="nav-logo-icon" style="width:30px;height:30px">
                    <svg width="16" height="18" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 0.5C10 0.5 1.5 9.8 1.5 15.5C1.5 20.1944 5.3056 24 10 24C14.6944 24 18.5 20.1944 18.5 15.5C18.5 9.8 10 0.5 10 0.5Z" fill="white"/>
                        <circle cx="10" cy="16" r="3.2" fill="#0071e3"/>
                    </svg>
                </div>
                <span class="nav-logo-brand">BoholGas</span>
            </div>
            <button class="drawer-close" id="mobileCloseBtn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <nav class="mobile-nav">
            <a href="{{ route('home') }}" class="mobile-nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                Home
            </a>
            <a href="{{ route('stations.index') }}" class="mobile-nav-link {{ request()->routeIs('stations.index') ? 'active' : '' }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                Stations
            </a>
            <a href="{{ route('prices.map') }}" class="mobile-nav-link {{ request()->routeIs('prices.map') ? 'active' : '' }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>
                Price Map
            </a>
            @auth
                @can('verify price report')
                <a href="{{ route('observer.pending') }}" class="mobile-nav-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    Verify
                </a>
                @endcan
                <a href="{{ route('report.create') }}" class="mobile-nav-link mobile-nav-cta">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                    Report a Price
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="mobile-nav-link mobile-nav-logout">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Sign out
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="mobile-nav-link">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
                    Sign in
                </a>
                <a href="{{ route('register') }}" class="mobile-nav-link mobile-nav-cta">Sign up free</a>
            @endauth
        </nav>
    </div>

    @if(session('success'))
        <div class="toast toast-success" id="toast">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="toast toast-error" id="toast">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            {{ session('error') }}
        </div>
    @endif

    <main>@yield('content')</main>

    <!-- Footer -->
    <footer class="site-footer">
        <div class="footer-container">
            <div class="footer-top">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <div class="nav-logo-icon" style="width:32px;height:32px">
                            <svg width="16" height="18" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M10 0.5C10 0.5 1.5 9.8 1.5 15.5C1.5 20.1944 5.3056 24 10 24C14.6944 24 18.5 20.1944 18.5 15.5C18.5 9.8 10 0.5 10 0.5Z" fill="white"/>
                                <circle cx="10" cy="16" r="3.2" fill="#0071e3"/>
                            </svg>
                        </div>
                        <span class="nav-logo-brand">BoholGas</span>
                    </div>
                    <p class="footer-tagline">Fuel price intelligence for Bohol province. Community-powered, community-trusted.</p>
                    <div class="footer-social">
                        <a href="#" class="social-link" aria-label="Facebook">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        </a>
                        <a href="#" class="social-link" aria-label="Twitter">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/></svg>
                        </a>
                    </div>
                </div>
                <div class="footer-links-grid">
                    <div class="footer-links-col">
                        <h4>Navigate</h4>
                        <a href="{{ route('home') }}">Home</a>
                        <a href="{{ route('stations.index') }}">Gas Stations</a>
                        <a href="{{ route('prices.map') }}">Price Map</a>
                    </div>
                    <div class="footer-links-col">
                        <h4>Community</h4>
                        <a href="{{ route('report.create') }}">Report a Price</a>
                        @guest<a href="{{ route('register') }}">Join Free</a>@endguest
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} BoholGas. Fuel price intelligence for Bohol province.</p>
            </div>
        </div>
    </footer>

    <script>
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => navbar.classList.toggle('scrolled', window.scrollY > 20), { passive: true });

        const mobileMenuBtn  = document.getElementById('mobileMenuBtn');
        const mobileDrawer   = document.getElementById('mobileDrawer');
        const mobileOverlay  = document.getElementById('mobileOverlay');
        const mobileCloseBtn = document.getElementById('mobileCloseBtn');
        const openDrawer  = () => { mobileDrawer.classList.add('open'); mobileOverlay.classList.add('open'); document.body.style.overflow = 'hidden'; };
        const closeDrawer = () => { mobileDrawer.classList.remove('open'); mobileOverlay.classList.remove('open'); document.body.style.overflow = ''; };
        mobileMenuBtn?.addEventListener('click', openDrawer);
        mobileCloseBtn?.addEventListener('click', closeDrawer);
        mobileOverlay?.addEventListener('click', closeDrawer);

        const userMenuBtn  = document.getElementById('userMenuBtn');
        const userDropdown = document.getElementById('userDropdown');
        userMenuBtn?.addEventListener('click', e => { e.stopPropagation(); userDropdown.classList.toggle('open'); });
        document.addEventListener('click', () => userDropdown?.classList.remove('open'));

        const toast = document.getElementById('toast');
        if (toast) setTimeout(() => { toast.style.opacity = '0'; toast.style.transform = 'translateY(-10px)'; setTimeout(() => toast.remove(), 400); }, 4500);
    </script>

    @stack('scripts')
</body>
</html>
