{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('title', 'Find Cheapest Fuel in Bohol')

@section('content')

{{-- ── Hero ─────────────────────────────────────────────────────────── --}}
<section class="hero" style="position:relative;overflow:hidden;background:#0a1628">
    <div style="position:absolute;inset:0;z-index:0;background-image:url('{{ asset('images/bohol.jpg') }}');background-size:cover;background-position:center 40%"></div>
    <div style="position:absolute;inset:0;z-index:1;background:linear-gradient(to bottom,rgba(5,15,35,0.55) 0%,rgba(5,15,35,0.75) 70%,rgba(245,245,247,1) 100%)"></div>

    <div class="hero-container" style="position:relative;z-index:2">


        <div class="hero-eyebrow">
            <span class="hero-eyebrow-dot"></span>
            Real-time Fuel Prices · Bohol, Philippines
        </div>

        <h1>
            Find the cheapest fuel<br>
            <em>in Bohol</em>
        </h1>

        <p class="hero-subtitle">
            Community-driven price tracking. Real photos. Real data. Real savings for every Boholano driver.
        </p>

        <div class="hero-actions">
            @auth
                <a href="{{ route('report.create') }}" class="btn btn-lg btn-orange">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                    Report a Price
                </a>
            @else
                <a href="{{ route('register') }}" class="btn btn-lg btn-orange">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                    Start Saving Now
                </a>
            @endauth
            <a href="{{ route('prices.map') }}" class="btn btn-lg hero-btn-ghost">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>
                View Price Map
            </a>
        </div>
    </div>

    <div class="hero-wave" style="position:relative;z-index:2">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 80" preserveAspectRatio="none">
            <path fill="#f5f5f7" d="M0,40 C360,80 1080,0 1440,40 L1440,80 L0,80 Z"/>
        </svg>
        {{-- ── Municipality ticker ─────────────────────────────────────────── --}}
<section style="background:var(--surface);border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:20px 0;overflow:hidden">
    <div style="text-align:center;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.1em;color:var(--text-3);margin-bottom:14px">
        Covering all municipalities across Bohol
    </div>
    <div style="overflow:hidden;width:100%">
        <div class="ticker-track" id="municipalityTicker"></div>
    </div>
</section>

<style>
.ticker-track {
    display: flex;
    width: max-content;
    animation: municipalTicker 100s linear infinite;
}
.ticker-track:hover { animation-play-state: paused; }
.ticker-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 28px;
    border-right: 1px solid var(--border);
    white-space: nowrap;
}
.ticker-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--green);
    flex-shrink: 0;
}
@keyframes municipalTicker {
    0%   { transform: translateX(0); }
    100% { transform: translateX(-50%); }
}
</style>
    </div>

</section>


{{-- ── Stats ────────────────────────────────────────────────────────── --}}
<section class="section-sm" style="background:#f5f5f7">
    <div class="container">
        <div class="stats-row">
            <div class="stat-card">
                <div class="stat-icon stat-icon-blue">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                </div>
                <div class="stat-num" style="color:var(--blue)">{{ number_format($totalReports) }}</div>
                <div class="stat-label">Verified Reports</div>
                <div class="stat-sub">From drivers like you</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-icon-green">
                    <svg width="18" height="20" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 1C10 1 2 10 2 15.5C2 19.6 5.6 23 10 23C14.4 23 18 19.6 18 15.5C18 10 10 1 10 1Z" fill="currentColor" opacity=".35"/>
                        <path d="M10 1C10 1 2 10 2 15.5C2 19.6 5.6 23 10 23C14.4 23 18 19.6 18 15.5C18 10 10 1 10 1Z" stroke="currentColor" stroke-width="1.5" fill="none"/>
                        <circle cx="10" cy="16" r="2.8" fill="currentColor"/>
                    </svg>
                </div>
                <div class="stat-num" style="color:var(--green)">{{ number_format($activeStations) }}</div>
                <div class="stat-label">Active Stations</div>
                <div class="stat-sub">Across Bohol province</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon stat-icon-amber">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <div class="stat-num" style="color:var(--amber)">₱{{ number_format($averagePrices['Diesel']->avg_price ?? 0, 2) }}</div>
                <div class="stat-label">Avg Diesel Price</div>
                <div class="stat-sub">Past 3 days</div>
            </div>
        </div>
    </div>
</section>



{{-- ── Cheapest prices ──────────────────────────────────────────────── --}}
<section class="section" style="background:var(--surface)">
    <div class="container">
        <div class="section-header">
            <div class="section-eyebrow">Live Prices</div>
            <h2 class="section-title">Cheapest Fuel Right Now</h2>
            <p class="section-subtitle">Real-time prices reported and verified by the Boholano community</p>
        </div>

        @if($cheapestPrices->count() > 0)
        <div class="price-grid">
            @foreach([
                ['type'=>'Diesel',  'class'=>'price-card-green',  'svg'=>'<path d="M1 3h15v13H1z"/><path d="M16 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>'],
                ['type'=>'Regular', 'class'=>'price-card-blue',   'svg'=>'<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>'],
                ['type'=>'Premium', 'class'=>'price-card-purple', 'svg'=>'<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>'],
            ] as $fuel)
                @php $cheapest = $cheapestPrices->where('fuel_type', $fuel['type'])->first(); @endphp
                <div class="price-card {{ $fuel['class'] }}">
                    <div class="price-card-icon">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $fuel['svg'] !!}</svg>
                    </div>
                    <div class="price-card-type">{{ $fuel['type'] }}</div>
                    @if($cheapest)
                        <div class="price-card-price">₱{{ number_format($cheapest->price, 2) }}</div>
                        <div class="price-card-station">{{ $cheapest->station_name }}</div>
                        <div class="price-card-location">{{ $cheapest->municipality }}</div>
                        <div class="price-card-meta">
                            <span class="price-card-tag">{{ $cheapest->brand }}</span>
                        </div>
                        <div class="price-card-time">Updated {{ \Carbon\Carbon::parse($cheapest->reported_at)->diffForHumans() }}</div>
                    @else
                        <div class="price-card-empty">No recent reports</div>
                    @endif
                </div>
            @endforeach
        </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5 19.79 19.79 0 0 1 1.61 4.9 2 2 0 0 1 3.6 2.7h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 10.1a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                </div>
                <p>No price reports yet. Be the first to help the community!</p>
                <a href="{{ route('report.create') }}" class="btn btn-blue" style="margin-top:16px">Report a Price</a>
            </div>
        @endif
    </div>
</section>

{{-- ── How it works ─────────────────────────────────────────────────── --}}
<section class="section" style="background:#f5f5f7">
    <div class="container">
        <div class="section-header">
            <div class="section-eyebrow">How It Works</div>
            <h2 class="section-title">Three steps to save on fuel</h2>
        </div>
        <div class="steps-grid">
            <div class="step">
                <div class="step-icon step-icon-blue">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                </div>
                <div>
                    <div class="step-title">1. Take a Photo</div>
                    <p class="step-desc">At the pump, snap a clear photo showing the price display at any Bohol station.</p>
                </div>
            </div>
            <div class="step">
                <div class="step-icon step-icon-green">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                </div>
                <div>
                    <div class="step-title">2. Get Verified</div>
                    <p class="step-desc">Our trained observer team checks each photo to ensure the price data is authentic.</p>
                </div>
            </div>
            <div class="step">
                <div class="step-icon step-icon-amber">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                </div>
                <div>
                    <div class="step-title">3. Everyone Saves</div>
                    <p class="step-desc">Live prices help every Boholano driver find the cheapest fuel and save money.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ── Recent activity ──────────────────────────────────────────────── --}}
<section class="section" style="background:var(--surface)">
    <div class="container">
        <div class="card" style="max-width:760px;margin:0 auto">
            <div style="display:flex;justify-content:space-between;align-items:center;padding:20px 24px 16px;border-bottom:1px solid var(--border)">
                <div style="display:flex;align-items:center;gap:10px">
                    <div style="width:8px;height:8px;background:#34d399;border-radius:50%;box-shadow:0 0 6px #34d399;animation:livePulse 2s ease-in-out infinite"></div>
                    <h2 style="font-size:17px;font-weight:600;margin:0;color:var(--text-1)">Recent Price Updates</h2>
                </div>
                <a href="{{ route('prices.map') }}" style="font-size:13px;color:var(--blue);text-decoration:none;font-weight:500">View all →</a>
            </div>
            <div style="padding:0 24px">
                @if($recentReports->count() > 0)
                    <div class="activity-list">
                        @foreach($recentReports as $report)
                            <div class="activity-item">
                                <div class="activity-icon">
                                    <svg width="16" height="18" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10 1C10 1 2 10 2 15.5C2 19.6 5.6 23 10 23C14.4 23 18 19.6 18 15.5C18 10 10 1 10 1Z" fill="var(--blue)" opacity=".3"/>
                                        <path d="M10 1C10 1 2 10 2 15.5C2 19.6 5.6 23 10 23C14.4 23 18 19.6 18 15.5C18 10 10 1 10 1Z" stroke="var(--blue)" stroke-width="1.5" fill="none"/>
                                        <circle cx="10" cy="16" r="2.5" fill="var(--blue)"/>
                                    </svg>
                                </div>
                                <div class="activity-meta">
                                    <div class="activity-name">{{ $report->station->name }}</div>
                                    <div class="activity-sub">{{ $report->station->municipality }} &middot; {{ $report->fuel_type }}</div>
                                </div>
                                <div class="activity-price">
                                    <div class="activity-price-num">₱{{ number_format($report->price, 2) }}</div>
                                    <div class="activity-price-time">{{ $report->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align:center;padding:48px;color:var(--text-3)">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto 12px;display:block;opacity:.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5 19.79 19.79 0 0 1 1.61 4.9 2 2 0 0 1 3.6 2.7h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 10.1a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        No recent updates yet. Be the first to report!
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ── CTA Banner ───────────────────────────────────────────────────── --}}
<section class="section" style="background:#f5f5f7">
    <div class="container">
        <div class="cta-banner">
            <div class="cta-drop" aria-hidden="true">
                <svg viewBox="0 0 100 110" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M50 3C50 3 8 50 8 78C8 101 27 120 50 120C73 120 92 101 92 78C92 50 50 3 50 3Z" fill="rgba(255,255,255,0.06)" stroke="rgba(255,255,255,0.12)" stroke-width="2"/>
                </svg>
            </div>
            <h2>Help Fellow Boholano Drivers</h2>
            <p>Every price report helps someone save money on fuel. Share what you see at the pump today.</p>
            @auth
                <a href="{{ route('report.create') }}" class="btn btn-lg btn-white">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                    Report a Price Now
                </a>
            @else
                <a href="{{ route('register') }}" class="btn btn-lg btn-white">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                    Create Free Account
                </a>
            @endauth
        </div>
    </div>
</section>

@push('scripts')
<script>
(function () {
    const municipalities = [
        { name: 'Tagbilaran City', sub: 'Capital City' },
        { name: 'Alburquerque', sub: 'Municipality' },
        { name: 'Alicia', sub: 'Municipality' },
        { name: 'Anda', sub: 'Municipality' },
        { name: 'Antequera', sub: 'Municipality' },
        { name: 'Baclayon', sub: 'Municipality' },
        { name: 'Balilihan', sub: 'Municipality' },
        { name: 'Batuan', sub: 'Municipality' },
        { name: 'Bien Unido', sub: 'Municipality' },
        { name: 'Bilar', sub: 'Municipality' },
        { name: 'Buenavista', sub: 'Municipality' },
        { name: 'Calape', sub: 'Municipality' },
        { name: 'Candijay', sub: 'Municipality' },
        { name: 'Carmen', sub: 'Municipality' },
        { name: 'Catigbian', sub: 'Municipality' },
        { name: 'Clarin', sub: 'Municipality' },
        { name: 'Corella', sub: 'Municipality' },
        { name: 'Cortes', sub: 'Municipality' },
        { name: 'Dagohoy', sub: 'Municipality' },
        { name: 'Danao', sub: 'Municipality' },
        { name: 'Dauis', sub: 'Municipality' },
        { name: 'Dimiao', sub: 'Municipality' },
        { name: 'Duero', sub: 'Municipality' },
        { name: 'Garcia Hernandez', sub: 'Municipality' },
        { name: 'Getafe', sub: 'Municipality' },
        { name: 'Guindulman', sub: 'Municipality' },
        { name: 'Inabanga', sub: 'Municipality' },
        { name: 'Jagna', sub: 'Municipality' },
        { name: 'Lila', sub: 'Municipality' },
        { name: 'Loay', sub: 'Municipality' },
        { name: 'Loboc', sub: 'Municipality' },
        { name: 'Loon', sub: 'Municipality' },
        { name: 'Mabini', sub: 'Municipality' },
        { name: 'Maribojoc', sub: 'Municipality' },
        { name: 'Pilar', sub: 'Municipality' },
        { name: 'Pitogo', sub: 'Municipality' },
        { name: 'Presidente Carlos P. Garcia', sub: 'Municipality' },
        { name: 'Sagbayan', sub: 'Municipality' },
        { name: 'San Isidro', sub: 'Municipality' },
        { name: 'San Miguel', sub: 'Municipality' },
        { name: 'Sevilla', sub: 'Municipality' },
        { name: 'Sierra Bullones', sub: 'Municipality' },
        { name: 'Sikatuna', sub: 'Municipality' },
        { name: 'Talibon', sub: 'Municipality' },
        { name: 'Trinidad', sub: 'Municipality' },
        { name: 'Tubigon', sub: 'Municipality' },
        { name: 'Ubay', sub: 'Municipality' },
        { name: 'Valencia', sub: 'Municipality' },
    ];

    const track = document.getElementById('municipalityTicker');
    if (!track) return;

    [...municipalities, ...municipalities].forEach(m => {
        const el = document.createElement('div');
        el.className = 'ticker-item';
        el.innerHTML = `
            <div class="ticker-dot"></div>
            <span style="font-size:14px;font-weight:500;color:var(--text-1)">${m.name}</span>
            <span style="font-size:12px;color:var(--text-3)">${m.sub}</span>`;
        track.appendChild(el);
    });
})();
</script>
@endpush

@endsection
