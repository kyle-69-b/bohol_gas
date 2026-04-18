{{-- resources/views/prices/map.blade.php --}}
@extends('layouts.app')

@section('title', 'Fuel Price Map — Bohol')

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
            <div>
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px">
                    <div style="width:8px;height:8px;background:#34d399;border-radius:50%;box-shadow:0 0 6px #34d399;animation:pulse 2s infinite"></div>
                    <span style="font-size:13px;color:var(--text-3);font-weight:500">Live Map</span>
                </div>
                <h1 class="map-page-title">Fuel Price Map</h1>
                <p class="map-page-sub">All gas stations across Bohol province with latest verified prices</p>
            </div>
            <a href="{{ route('report.create') }}" class="btn btn-orange" style="flex-shrink:0">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                Report a Price
            </a>
        </div>
    </div>
</div>

<div class="container" style="padding-bottom:80px">
    <div class="map-layout">

        {{-- Map --}}
        <div class="map-wrap">
            <div id="map"></div>
        </div>

        {{-- Sidebar --}}
        <div class="map-sidebar">

            {{-- Cheapest prices card --}}
            <div class="sidebar-card">
                <h2>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--amber)"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    Cheapest Right Now
                </h2>

                @foreach([
                    ['type'=>'Diesel',  'class'=>'diesel'],
                    ['type'=>'Regular', 'class'=>'regular'],
                    ['type'=>'Premium', 'class'=>'premium'],
                ] as $fuel)
                    @php
                        $cheapest = $cheapestPrices->where('fuel_type', $fuel['type'])->first();
                    @endphp
                    <div class="fuel-price-item">
                        <div class="fuel-price-type {{ $fuel['class'] }}">{{ $fuel['type'] }}</div>
                        @if($cheapest)
                            <div class="fuel-price-amount">₱{{ number_format($cheapest->price, 2) }}<span style="font-size:14px;color:var(--text-3);font-family:var(--font-sans);font-weight:400">/L</span></div>
                            <div class="fuel-price-station">{{ $cheapest->station_name }}, {{ $cheapest->municipality }}</div>
                            <div class="fuel-price-time">
                                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:inline;vertical-align:middle"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                {{ $cheapest->reported_at->diffForHumans() }}
                            </div>
                        @else
                            <div style="font-size:14px;color:var(--text-3);padding:4px 0">No recent reports</div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Legend card --}}
            <div class="sidebar-card">
                <h2>
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--blue)"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Map Legend
                </h2>
                <div style="display:flex;flex-direction:column;gap:8px">
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:14px;height:14px;background:#1a9e5c;border-radius:50%;flex-shrink:0"></div>
                        <span style="font-size:13px;color:var(--text-2)">Station with recent price data</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:14px;height:14px;background:#6e6e73;border-radius:50%;flex-shrink:0"></div>
                        <span style="font-size:13px;color:var(--text-2)">Station — no recent data</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:14px;height:14px;background:#ff9500;border-radius:50%;flex-shrink:0"></div>
                        <span style="font-size:13px;color:var(--text-2)">Cheapest station for any fuel</span>
                    </div>
                </div>
            </div>

            {{-- PDF download --}}
            <div class="sidebar-card" style="padding:16px">
                <p style="font-size:13px;color:var(--text-2);margin:0 0 12px;line-height:1.5">Download a full PDF report of current prices across all Bohol stations.</p>
                <a href="{{ route('reports.pdf') }}" class="map-pdf-btn">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                    Download PDF Report
                </a>
            </div>

        </div>
    </div>
</div>

<style>
@keyframes pulse {
    0%,100% { opacity:1; }
    50% { opacity:.4; }
}
.custom-marker {
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    border: 2.5px solid white;
    box-shadow: 0 2px 8px rgba(0,0,0,.25);
    font-size: 10px;
    font-weight: 700;
    color: white;
    font-family: 'DM Sans', sans-serif;
    cursor: pointer;
    transition: transform .15s;
}
.custom-marker:hover { transform: scale(1.1); }
</style>

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Initialise map centred on Bohol ──────────────────────────────
    const map = L.map('map', {
        center: [9.8550, 124.1468],
        zoom: 10,
        zoomControl: false,
        attributionControl: true,
    });

    L.control.zoom({ position: 'topright' }).addTo(map);

    // Clean tile layer (CartoDB Positron — light & legible)
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors &copy; <a href="https://carto.com/attributions">CARTO</a>',
        subdomains: 'abcd',
        maxZoom: 19,
    }).addTo(map);

    // ── Build cheapest lookup (fuel_type → price) ────────────────────
    const cheapestMap = {};
    @foreach(['Diesel','Regular','Premium'] as $fuel)
        @php $c = $cheapestPrices->where('fuel_type', $fuel)->first(); @endphp
        @if($c)
        cheapestMap["{{ $fuel }}"] = {{ $c->price }};
        @endif
    @endforeach

    // ── Station data from Laravel ────────────────────────────────────
    const stations = @json($stations);

    // Track cheapest station IDs so we can highlight them
    const cheapestStationIds = new Set();
    @foreach(['Diesel','Regular','Premium'] as $fuel)
        @php $c = $cheapestPrices->where('fuel_type', $fuel)->first(); @endphp
        @if($c && isset($c->station_id))
        cheapestStationIds.add({{ $c->station_id }});
        @endif
    @endforeach

    // ── Place markers ────────────────────────────────────────────────
    stations.forEach(station => {
        if (!station.latitude || !station.longitude) return;

        const hasPrices = station.diesel_price || station.regular_price || station.premium_price;
        const isCheapest = cheapestStationIds.has(station.id);

        // Colour logic
        let colour = '#6e6e73';   // grey = no data
        if (hasPrices) colour = '#1a9e5c';    // green = has data
        if (isCheapest) colour = '#ff9500';   // amber = cheapest

        // Size based on data availability
        const size = hasPrices ? 36 : 28;

        // Custom divIcon
        const icon = L.divIcon({
            className: '',
            html: `<div class="custom-marker" style="width:${size}px;height:${size}px;background:${colour};">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 22V8l9-6 9 6v14"/><path d="M9 22V12h6v10"/>
                        </svg>
                   </div>`,
            iconSize:   [size, size],
            iconAnchor: [size/2, size/2],
            popupAnchor:[0, -(size/2 + 4)],
        });

        // Build popup rows
        const prices = [];
        if (station.diesel_price)  prices.push({ label: 'Diesel',  val: station.diesel_price });
        if (station.regular_price) prices.push({ label: 'Regular', val: station.regular_price });
        if (station.premium_price) prices.push({ label: 'Premium', val: station.premium_price });

        const priceRows = prices.length
            ? prices.map(p => `
                <div class="map-popup-price-row">
                    <span class="map-popup-price-label">${p.label}</span>
                    <span class="map-popup-price-val">₱${parseFloat(p.val).toFixed(2)}/L</span>
                </div>`).join('')
            : '<div style="font-size:13px;color:#aeaeb2;padding:4px 0">No recent price data</div>';

        const brandBadge = station.brand
            ? `<span class="map-popup-brand">${station.brand}</span><br>`
            : '';

        const reportLink = `<a href="/report/create?station=${station.id}" style="display:block;margin-top:10px;font-size:12px;color:var(--blue);text-decoration:none;font-weight:500">Report a price at this station →</a>`;

        const popupContent = `
            <div>
                ${brandBadge}
                <div class="map-popup-name">${station.name}</div>
                <div style="font-size:12px;color:#aeaeb2;margin-bottom:8px">
                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:middle;margin-right:3px"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    ${station.municipality || ''}${station.address ? ', ' + station.address : ''}
                </div>
                <div class="map-popup-prices">${priceRows}</div>
                ${reportLink}
            </div>`;

        L.marker([station.latitude, station.longitude], { icon })
            .addTo(map)
            .bindPopup(popupContent, {
                maxWidth: 220,
                minWidth: 180,
                className: 'boholgas-popup',
            });
    });

    // ── Bohol province boundary highlight (rough bounding box) ──────
    // A lightweight polygon to show the island outline
    const boholBounds = [
        [9.5160, 123.7920],
        [9.5160, 124.5800],
        [10.1950, 124.5800],
        [10.1950, 123.7920],
    ];
    // Light dashed border for the province area
    L.rectangle(boholBounds, {
        color: '#0071e3',
        weight: 1.5,
        opacity: 0.25,
        fill: false,
        dashArray: '6 4',
    }).addTo(map);

    // ── Stats overlay (top-left corner of map) ───────────────────────
    const statsControl = L.control({ position: 'topleft' });
    statsControl.onAdd = function () {
        const div = L.DomUtil.create('div');
        div.innerHTML = `
            <div style="background:white;border-radius:10px;padding:10px 14px;font-family:'DM Sans',sans-serif;font-size:12px;box-shadow:0 2px 10px rgba(0,0,0,.12);border:1px solid rgba(0,0,0,.08);min-width:120px">
                <div style="font-weight:600;color:#1d1d1f;margin-bottom:6px;display:flex;align-items:center;gap:6px">
                    <div style="width:7px;height:7px;background:#34d399;border-radius:50%"></div>
                    Bohol Stations
                </div>
                <div style="color:#6e6e73">${stations.length} total stations</div>
                <div style="color:#6e6e73">${stations.filter(s => s.diesel_price || s.regular_price).length} with live prices</div>
            </div>`;
        return div;
    };
    statsControl.addTo(map);

});
</script>
@endpush

@endsection
