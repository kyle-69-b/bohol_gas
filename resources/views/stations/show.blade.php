{{-- resources/views/stations/show.blade.php --}}
@extends('layouts.app')

@section('title', $station->name . ' — BoholGas')

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <a href="{{ route('stations.index') }}" style="display:inline-flex;align-items:center;gap:6px;font-size:13px;color:var(--blue);text-decoration:none;font-weight:500;margin-bottom:14px">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
            Back to Stations
        </a>
        <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap">
            <div style="display:flex;align-items:center;gap:14px">
                <div style="width:52px;height:52px;background:var(--blue);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <svg width="22" height="24" viewBox="0 0 20 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10 1C10 1 2 10 2 15.5C2 19.6 5.6 23 10 23C14.4 23 18 19.6 18 15.5C18 10 10 1 10 1Z" fill="white" opacity=".9"/>
                        <circle cx="10" cy="16" r="3" fill="#0071e3"/>
                    </svg>
                </div>
                <div>
                    <h1 style="font-family:var(--font-display);font-size:26px;font-weight:400;margin:0 0 6px;letter-spacing:-.02em;color:var(--text-1)">{{ $station->name }}</h1>
                    <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
                        <span style="background:var(--blue-light);color:var(--blue);font-size:12px;font-weight:600;padding:3px 10px;border-radius:100px">{{ $station->brand }}</span>
                        <span style="font-size:13px;color:var(--text-3);display:flex;align-items:center;gap:4px">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                            {{ $station->municipality }}, Bohol
                        </span>
                        @if($station->is_active)
                            <span style="display:flex;align-items:center;gap:4px;background:var(--green-light);color:var(--green);font-size:12px;font-weight:600;padding:3px 10px;border-radius:100px">
                                <span style="width:6px;height:6px;background:var(--green);border-radius:50%"></span>
                                Active
                            </span>
                        @endif
                    </div>
                </div>
            </div>
            <a href="{{ route('report.create') }}?station={{ $station->id }}" class="btn btn-orange" style="flex-shrink:0">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                Report Price Here
            </a>
        </div>
    </div>
</div>

<div class="container" style="padding-bottom:80px">
    <div class="station-layout">

        {{-- ── Left column ─────────────────────────────────────────── --}}
        <div style="display:flex;flex-direction:column;gap:20px;min-width:0">

            {{-- Station info --}}
            <div class="card card-padded">
                <h2 style="font-size:14px;font-weight:600;margin:0 0 16px;color:var(--text-1);display:flex;align-items:center;gap:8px">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--blue)"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    Station Details
                </h2>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px">
                    <div>
                        <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--text-3);margin-bottom:6px">Address</div>
                        <div style="font-size:14px;color:var(--text-1);line-height:1.5">{{ $station->address }}</div>
                    </div>
                    <div>
                        <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--text-3);margin-bottom:6px">Municipality</div>
                        <div style="font-size:14px;color:var(--text-1)">{{ $station->municipality }}, Bohol</div>
                    </div>
                    <div>
                        <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--text-3);margin-bottom:6px">Brand</div>
                        <div style="font-size:14px;color:var(--text-1)">{{ $station->brand }}</div>
                    </div>
                    <div>
                        <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--text-3);margin-bottom:6px">Hours</div>
                        <div style="font-size:14px;color:var(--text-1);display:flex;align-items:center;gap:5px">
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--green);flex-shrink:0"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            Open daily · 24/7
                        </div>
                    </div>
                </div>
            </div>

            {{-- Current prices — full width on left --}}
            <div class="card card-padded">
                <h2 style="font-size:14px;font-weight:600;margin:0 0 16px;color:var(--text-1);display:flex;align-items:center;gap:8px">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--amber)"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                    Current Prices
                </h2>
                @php
                    $latestDiesel  = $station->latestApprovedPrice('Diesel');
                    $latestRegular = $station->latestApprovedPrice('Regular');
                    $latestPremium = $station->latestApprovedPrice('Premium');
                    $hasPrices = $latestDiesel || $latestRegular || $latestPremium;
                @endphp
                @if($hasPrices)
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px">
                        @foreach([
                            ['label'=>'Diesel',  'report'=>$latestDiesel,  'color'=>'var(--green)',  'bg'=>'var(--green-light)'],
                            ['label'=>'Regular', 'report'=>$latestRegular, 'color'=>'var(--blue)',   'bg'=>'var(--blue-light)'],
                            ['label'=>'Premium', 'report'=>$latestPremium, 'color'=>'var(--purple)', 'bg'=>'var(--purple-light)'],
                        ] as $f)
                            @if($f['report'])
                            <div style="background:{{ $f['bg'] }};border-radius:var(--radius);padding:16px 18px">
                                <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:{{ $f['color'] }};margin-bottom:8px">{{ $f['label'] }}</div>
                                <div style="font-family:var(--font-display);font-size:28px;color:{{ $f['color'] }};line-height:1">₱{{ number_format($f['report']->price, 2) }}</div>
                                <div style="font-size:11px;color:{{ $f['color'] }};opacity:.7;margin-top:4px">per litre</div>
                            </div>
                            @endif
                        @endforeach
                    </div>
                    <div style="font-size:11px;color:var(--text-3);margin-top:12px;display:flex;align-items:center;gap:4px">
                        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        Based on latest verified reports
                    </div>
                @else
                    <div style="font-size:13px;color:var(--text-3);padding:12px 0">No verified prices yet</div>
                @endif
            </div>

            {{-- Price history --}}
            <div class="card">
                <div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid var(--border)">
                    <h2 style="font-size:14px;font-weight:600;margin:0;color:var(--text-1);display:flex;align-items:center;gap:8px">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--blue)"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                        Recent Price History
                    </h2>
                    <span style="font-size:12px;color:var(--text-3)">Last 10 verified</span>
                </div>

                @if($station->priceReports->count() > 0)
                    <div style="padding:0 20px">
                        @foreach($station->priceReports as $report)
                            @php
                                $colors = [
                                    'Diesel'  => ['bg'=>'var(--green-light)',  'color'=>'var(--green)'],
                                    'Regular' => ['bg'=>'var(--blue-light)',   'color'=>'var(--blue)'],
                                    'Premium' => ['bg'=>'var(--purple-light)', 'color'=>'var(--purple)'],
                                ];
                                $c = $colors[$report->fuel_type] ?? ['bg'=>'var(--bg)','color'=>'var(--text-2)'];
                            @endphp
                            <div style="display:flex;align-items:center;justify-content:space-between;padding:12px 0;border-bottom:1px solid var(--border);gap:12px">
                                <div style="display:flex;align-items:center;gap:10px">
                                    <span style="background:{{ $c['bg'] }};color:{{ $c['color'] }};font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;padding:3px 10px;border-radius:100px;white-space:nowrap">
                                        {{ $report->fuel_type }}
                                    </span>
                                    <span style="font-size:13px;color:var(--text-3)">{{ $report->created_at->format('M d, Y') }}</span>
                                </div>
                                <div style="flex-shrink:0">
                                    <span style="font-family:var(--font-display);font-size:20px;color:{{ $c['color'] }}">₱{{ number_format($report->price, 2) }}</span>
                                    <span style="font-size:12px;color:var(--text-3)">/L</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align:center;padding:48px 24px">
                        <div style="width:48px;height:48px;background:var(--bg);border-radius:var(--radius);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;color:var(--text-3)">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                        </div>
                        <p style="font-size:14px;color:var(--text-2);margin:0 0 16px">No price reports yet for this station.</p>
                        <a href="{{ route('report.create') }}?station={{ $station->id }}" class="btn btn-blue" style="font-size:13px;padding:9px 18px">Be the first to report</a>
                    </div>
                @endif
            </div>

        </div>

        {{-- ── Right column ────────────────────────────────────────── --}}
        <div style="display:flex;flex-direction:column;gap:16px">

            {{-- QR Code card --}}
            <div class="card card-padded" style="text-align:center">
                <h2 style="font-size:14px;font-weight:600;margin:0 0 4px;color:var(--text-1);display:flex;align-items:center;justify-content:center;gap:8px">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color:var(--blue)"><rect x="3" y="3" width="5" height="5"/><rect x="16" y="3" width="5" height="5"/><rect x="3" y="16" width="5" height="5"/><path d="M21 16h-3a2 2 0 0 0-2 2v3"/><path d="M21 21v.01"/><path d="M12 7v3a2 2 0 0 1-2 2H7"/><path d="M3 12h.01"/><path d="M12 3h.01"/><path d="M12 16v.01"/><path d="M16 12h1"/><path d="M21 12v.01"/><path d="M12 21v-1"/></svg>
                    Station QR Code
                </h2>
                <p style="font-size:12px;color:var(--text-3);margin:0 0 14px">Scan to report a price here</p>

                @if($station->qr_code)
                    <div style="background:white;border:1px solid var(--border);border-radius:var(--radius);padding:10px;display:inline-flex;align-items:center;justify-content:center;margin-bottom:10px">
                        <img
                            src="{{ asset('storage/' . $station->qr_code) }}"
                            alt="QR Code for {{ $station->name }}"
                            style="width:120px;height:120px;display:block"
                        />
                    </div>
                    <p style="font-size:11px;color:var(--text-3);margin:0 0 12px">Points to this station's report page</p>
                    <a href="{{ route('stations.qr', $station->id) }}" class="btn btn-orange" style="font-size:12px;padding:8px 16px;width:100%;justify-content:center;box-sizing:border-box">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        Download QR
                    </a>
                @else
                    <div style="background:var(--bg);border-radius:var(--radius);padding:28px 16px;color:var(--text-3)">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" style="margin:0 auto 8px;display:block;opacity:.25"><rect x="3" y="3" width="5" height="5"/><rect x="16" y="3" width="5" height="5"/><rect x="3" y="16" width="5" height="5"/></svg>
                        <div style="font-size:12px">QR code not generated yet</div>
                    </div>
                @endif
            </div>

            {{-- Report count --}}
            <div class="card card-padded" style="text-align:center">
                <div style="font-family:var(--font-display);font-size:40px;color:var(--blue);line-height:1">{{ $station->priceReports->count() }}</div>
                <div style="font-size:13px;font-weight:600;color:var(--text-1);margin:6px 0 2px">Verified Reports</div>
                <div style="font-size:12px;color:var(--text-3)">submitted for this station</div>
            </div>

        </div>
    </div>
</div>

<style>
.station-layout {
    display: grid;
    grid-template-columns: 1fr 220px;
    gap: 24px;
    align-items: start;
    max-width: 900px;
    margin: 0 auto;
}
@media (max-width: 700px) {
    .station-layout { grid-template-columns: 1fr; }
}
</style>

@endsection
