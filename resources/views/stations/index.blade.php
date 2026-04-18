{{-- resources/views/stations/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Gas Stations — BoholGas')

@section('content')

<div class="page-header">
    <div class="page-header-inner">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap">
            <div>
                <h1 style="font-family:var(--font-display);font-size:28px;font-weight:400;margin:0 0 6px;letter-spacing:-.02em;color:var(--text-1)">Gas Stations</h1>
                <p style="font-size:14px;color:var(--text-3);margin:0">All active stations across Bohol province</p>
            </div>
            <a href="{{ route('prices.map') }}" class="btn btn-blue" style="flex-shrink:0">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>
                View Map
            </a>
        </div>
    </div>
</div>

<div class="container" style="padding-bottom:80px">

    {{-- Stats bar --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin-bottom:28px">
        <div class="card card-padded" style="text-align:center;padding:14px">
            <div style="font-family:var(--font-display);font-size:28px;color:var(--blue)">{{ $stations->count() }}</div>
            <div style="font-size:12px;color:var(--text-3);margin-top:2px">Active Stations</div>
        </div>
        <div class="card card-padded" style="text-align:center;padding:14px">
            <div style="font-family:var(--font-display);font-size:28px;color:var(--green)">{{ $stations->unique('municipality')->count() }}</div>
            <div style="font-size:12px;color:var(--text-3);margin-top:2px">Municipalities</div>
        </div>
        <div class="card card-padded" style="text-align:center;padding:14px">
            <div style="font-family:var(--font-display);font-size:28px;color:var(--amber)">{{ $stations->unique('brand')->count() }}</div>
            <div style="font-size:12px;color:var(--text-3);margin-top:2px">Brands</div>
        </div>
    </div>

    {{-- Station grid --}}
    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px">
        @foreach($stations as $station)
            @php
                $latestDiesel  = $station->latestApprovedPrice('Diesel');
                $latestRegular = $station->latestApprovedPrice('Regular');
                $latestPremium = $station->latestApprovedPrice('Premium');
                $hasPrices = $latestDiesel || $latestRegular || $latestPremium;
            @endphp
            <div class="card" style="display:flex;flex-direction:column;transition:box-shadow .15s">
                {{-- Card top --}}
                <div style="padding:16px 18px;border-bottom:1px solid var(--border)">
                    <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:10px">
                        <div style="min-width:0">
                            <div style="font-size:15px;font-weight:600;color:var(--text-1);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $station->name }}</div>
                            <div style="display:flex;align-items:center;gap:6px;margin-top:5px;flex-wrap:wrap">
                                <span style="background:var(--blue-light);color:var(--blue);font-size:11px;font-weight:600;padding:2px 8px;border-radius:100px">{{ $station->brand }}</span>
                                <span style="font-size:12px;color:var(--text-3);display:flex;align-items:center;gap:3px">
                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                                    {{ $station->municipality }}
                                </span>
                            </div>
                        </div>
                        {{-- Active dot --}}
                        <div style="width:8px;height:8px;background:var(--green);border-radius:50%;flex-shrink:0;margin-top:4px"></div>
                    </div>
                </div>

                {{-- Prices --}}
                <div style="padding:12px 18px;flex:1">
                    @if($hasPrices)
                        <div style="display:flex;gap:12px;flex-wrap:wrap">
                            @if($latestDiesel)
                                <div>
                                    <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--green);margin-bottom:2px">Diesel</div>
                                    <div style="font-family:var(--font-display);font-size:18px;color:var(--text-1)">₱{{ number_format($latestDiesel->price, 2) }}</div>
                                </div>
                            @endif
                            @if($latestRegular)
                                <div>
                                    <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--blue);margin-bottom:2px">Regular</div>
                                    <div style="font-family:var(--font-display);font-size:18px;color:var(--text-1)">₱{{ number_format($latestRegular->price, 2) }}</div>
                                </div>
                            @endif
                            @if($latestPremium)
                                <div>
                                    <div style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--purple);margin-bottom:2px">Premium</div>
                                    <div style="font-family:var(--font-display);font-size:18px;color:var(--text-1)">₱{{ number_format($latestPremium->price, 2) }}</div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div style="font-size:13px;color:var(--text-3);padding:4px 0">No verified prices yet</div>
                    @endif
                </div>

                {{-- Footer --}}
                <div style="padding:12px 18px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
                    <span style="font-size:12px;color:var(--text-3)">{{ $station->address }}</span>
                    <a href="{{ route('stations.show', $station->id) }}" style="font-size:12px;font-weight:600;color:var(--blue);text-decoration:none;white-space:nowrap;display:flex;align-items:center;gap:4px;flex-shrink:0">
                        Details
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
                    </a>
                </div>
            </div>
        @endforeach
    </div>

</div>
@endsection
