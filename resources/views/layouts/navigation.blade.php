{{--
  resources/views/layouts/navigation.blade.php
  This file is used by Laravel Breeze's authenticated layouts.
  The main public-facing nav is in layouts/app.blade.php.
  This file mirrors the same Apple-like design for consistency.
--}}
<nav x-data="{ open: false }" style="position:sticky;top:0;z-index:100;height:64px;background:rgba(255,255,255,.82);backdrop-filter:saturate(180%) blur(20px);-webkit-backdrop-filter:saturate(180%) blur(20px);border-bottom:1px solid rgba(0,0,0,.08)">
    <div style="max-width:1200px;margin:0 auto;padding:0 24px;height:100%;display:flex;align-items:center;gap:32px">

        <!-- Logo -->
        <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:10px;text-decoration:none;color:#1d1d1f;flex-shrink:0">
            <div style="width:34px;height:34px;background:#0071e3;color:white;border-radius:8px;display:flex;align-items:center;justify-content:center">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 22V8l9-6 9 6v14"/><path d="M9 22V12h6v10"/></svg>
            </div>
            <span style="font-size:17px;font-weight:600;letter-spacing:-.3px">BoholGas</span>
        </a>

        <!-- Nav links -->
        <div style="display:flex;align-items:center;gap:2px;flex:1">
            <a href="{{ route('home') }}" style="padding:6px 14px;border-radius:8px;font-size:15px;color:{{ request()->routeIs('home') ? '#0071e3' : '#6e6e73' }};text-decoration:none;font-weight:{{ request()->routeIs('home') ? '500' : '400' }}">Home</a>
            <a href="{{ route('stations.index') }}" style="padding:6px 14px;border-radius:8px;font-size:15px;color:{{ request()->routeIs('stations.index') ? '#0071e3' : '#6e6e73' }};text-decoration:none">Stations</a>
            <a href="{{ route('prices.map') }}" style="padding:6px 14px;border-radius:8px;font-size:15px;color:{{ request()->routeIs('prices.map') ? '#0071e3' : '#6e6e73' }};text-decoration:none">Price Map</a>

            @can('verify price report')
                <a href="{{ route('observer.pending') }}" style="position:relative;padding:6px 14px;border-radius:8px;font-size:15px;color:#6e6e73;text-decoration:none;display:flex;align-items:center;gap:6px">
                    Verify
                    @php $pendingCount = App\Models\PriceReport::where('status', 'pending')->count(); @endphp
                    @if($pendingCount > 0)
                        <span style="background:#d93025;color:white;font-size:11px;font-weight:600;border-radius:100px;padding:1px 6px">{{ $pendingCount }}</span>
                    @endif
                </a>
            @endcan
        </div>

        <!-- Actions -->
        <div style="display:flex;align-items:center;gap:8px;margin-left:auto">
            <a href="{{ route('report.create') }}" style="display:flex;align-items:center;gap:7px;padding:7px 16px;background:#ff9500;color:white;border-radius:8px;font-size:14px;font-weight:500;text-decoration:none">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                Report Price
            </a>

            <!-- Dropdown -->
            <div x-data="{ open: false }" style="position:relative">
                <button @click="open = !open" style="width:34px;height:34px;background:#0071e3;color:white;border-radius:50%;border:none;cursor:pointer;font-size:14px;font-weight:600;display:flex;align-items:center;justify-content:center;font-family:inherit">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </button>
                <div x-show="open" @click.away="open = false" x-transition style="position:absolute;top:calc(100% + 10px);right:0;width:220px;background:white;border:1px solid rgba(0,0,0,.12);border-radius:12px;box-shadow:0 12px 32px rgba(0,0,0,.10);overflow:hidden;z-index:200">
                    <div style="padding:14px 16px;border-bottom:1px solid rgba(0,0,0,.08)">
                        <div style="font-size:14px;font-weight:500;color:#1d1d1f">{{ Auth::user()->name }}</div>
                        <div style="font-size:12px;color:#aeaeb2;margin-top:2px">{{ Auth::user()->email }}</div>
                    </div>
                    <a href="{{ route('profile.edit') }}" style="display:flex;align-items:center;gap:8px;padding:10px 16px;font-size:14px;color:#6e6e73;text-decoration:none">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Profile
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" style="display:flex;align-items:center;gap:8px;width:100%;padding:10px 16px;font-size:14px;color:#6e6e73;background:none;border:none;cursor:pointer;font-family:inherit">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            Sign out
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</nav>
