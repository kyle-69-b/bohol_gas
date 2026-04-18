{{-- resources/views/pdfs/price-report.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>BoholGas Price Report</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; color: #1d1d1f; background: #fff; }

        /* Header */
        .header { background: #001233; color: white; padding: 24px 28px; margin-bottom: 24px; }
        .header-inner { display: flex; justify-content: space-between; align-items: flex-start; }
        .logo { font-size: 20px; font-weight: 700; color: white; letter-spacing: -.3px; }
        .logo span { color: #ffd60a; }
        .header-meta { text-align: right; font-size: 10px; color: rgba(255,255,255,.6); line-height: 1.7; }
        .header-title { font-size: 13px; color: rgba(255,255,255,.8); margin-top: 4px; }

        /* Summary boxes */
        .summary-row { display: flex; gap: 10px; margin: 0 28px 20px; }
        .summary-box { flex: 1; background: #f5f5f7; border-radius: 8px; padding: 12px 14px; border-left: 3px solid #0071e3; }
        .summary-box.green  { border-left-color: #1a9e5c; }
        .summary-box.blue   { border-left-color: #0071e3; }
        .summary-box.purple { border-left-color: #7c3aed; }
        .summary-box.gray   { border-left-color: #6e6e73; }
        .summary-num   { font-size: 20px; font-weight: 700; color: #1d1d1f; line-height: 1; }
        .summary-label { font-size: 9px; text-transform: uppercase; letter-spacing: .07em; color: #6e6e73; margin-top: 3px; }

        /* Sections */
        .section { margin: 0 28px 24px; }
        .section-title {
            font-size: 11px; font-weight: 700; text-transform: uppercase;
            letter-spacing: .08em; color: #0071e3;
            border-bottom: 1px solid #e5e5ea; padding-bottom: 6px; margin-bottom: 12px;
        }

        /* Tables */
        table { width: 100%; border-collapse: collapse; font-size: 10px; }
        th {
            background: #f5f5f7; color: #6e6e73;
            font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: .07em;
            padding: 7px 10px; text-align: left; border-bottom: 1px solid #e5e5ea;
        }
        td { padding: 8px 10px; border-bottom: 1px solid #f0f0f0; color: #1d1d1f; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr.cheapest td { background: #e6f6ee; }
        tr:nth-child(even) td { background: #fafafa; }
        tr:nth-child(even).cheapest td { background: #d1f0e0; }

        /* Fuel type badges */
        .fuel-badge { display: inline-block; font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: .06em; padding: 2px 6px; border-radius: 100px; }
        .fuel-diesel  { background: #e6f6ee; color: #1a9e5c; }
        .fuel-regular { background: #e8f1fc; color: #0071e3; }
        .fuel-premium { background: #f3eefe; color: #7c3aed; }

        /* Price */
        .price-val { font-size: 13px; font-weight: 700; color: #1a9e5c; }

        /* Accuracy bar */
        .acc-bar-bg { background: #e5e5ea; border-radius: 100px; height: 5px; width: 80px; display: inline-block; vertical-align: middle; }
        .acc-bar-fill { background: #0071e3; border-radius: 100px; height: 5px; display: inline-block; }

        /* Footer */
        .footer { margin: 0 28px; padding-top: 16px; border-top: 1px solid #e5e5ea; display: flex; justify-content: space-between; align-items: center; }
        .footer-left { font-size: 9px; color: #aeaeb2; line-height: 1.6; }
        .footer-right { font-size: 9px; color: #aeaeb2; text-align: right; }

        /* Page number */
        .page-num { position: fixed; bottom: 16px; right: 28px; font-size: 9px; color: #aeaeb2; }
    </style>
</head>
<body>

    {{-- ── Header ──────────────────────────────────────────────────── --}}
    <div class="header">
        <div class="header-inner">
            <div>
                <div class="logo">Bohol<span>Gas</span></div>
                <div class="header-title">Fuel Price Intelligence Report</div>
            </div>
            <div class="header-meta">
                <div>{{ $reportType ?? 'Weekly Summary' }}</div>
                <div>Generated: {{ $generatedAt->format('F d, Y \a\t h:i A') }}</div>
                <div>Coverage: Past 7 days</div>
            </div>
        </div>
    </div>

    {{-- ── Summary Stats ────────────────────────────────────────────── --}}
    <div class="summary-row">
        <div class="summary-box gray">
            <div class="summary-num">{{ number_format($summary['total_reports']) }}</div>
            <div class="summary-label">Total Verified Reports</div>
        </div>
        <div class="summary-box gray">
            <div class="summary-num">{{ $summary['total_stations'] }}</div>
            <div class="summary-label">Active Stations</div>
        </div>
        <div class="summary-box green">
            <div class="summary-num">₱{{ number_format($summary['avg_diesel'] ?? 0, 2) }}</div>
            <div class="summary-label">Avg Diesel / L</div>
        </div>
        <div class="summary-box blue">
            <div class="summary-num">₱{{ number_format($summary['avg_regular'] ?? 0, 2) }}</div>
            <div class="summary-label">Avg Regular / L</div>
        </div>
        <div class="summary-box purple">
            <div class="summary-num">₱{{ number_format($summary['avg_premium'] ?? 0, 2) }}</div>
            <div class="summary-label">Avg Premium / L</div>
        </div>
    </div>

    {{-- ── Cheapest Prices ──────────────────────────────────────────── --}}
    <div class="section">
        <div class="section-title">Cheapest Fuel Prices by Municipality (Past 7 Days)</div>
        @if($cheapestPrices->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Municipality</th>
                    <th>Station</th>
                    <th>Fuel Type</th>
                    <th>Price (₱/L)</th>
                    <th>Reported</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cheapestPrices as $price)
                <tr class="{{ $loop->first ? 'cheapest' : '' }}">
                    <td>{{ $price->municipality }}</td>
                    <td>{{ $price->station_name }}</td>
                    <td>
                        <span class="fuel-badge fuel-{{ strtolower($price->fuel_type) }}">
                            {{ $price->fuel_type }}
                        </span>
                    </td>
                    <td><span class="price-val">₱{{ number_format($price->price, 2) }}</span></td>
                    <td>{{ \Carbon\Carbon::parse($price->reported_at)->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
            <p style="color:#aeaeb2;font-size:11px;padding:12px 0">No price reports found for the past 7 days.</p>
        @endif
    </div>

    {{-- ── Observer Performance ─────────────────────────────────────── --}}
    <div class="section">
        <div class="section-title">Observer Performance — Top 10 by Verifications</div>
        @if($observerStats->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Observer Name</th>
                    <th>Total Verifications</th>
                    <th>Approved</th>
                    <th>Accuracy</th>
                </tr>
            </thead>
            <tbody>
                @foreach($observerStats as $observer)
                <tr>
                    <td style="color:#aeaeb2">{{ $loop->iteration }}</td>
                    <td style="font-weight:600">{{ $observer->name }}</td>
                    <td>{{ $observer->verifications_count }}</td>
                    <td>{{ $observer->approved_count }}</td>
                    <td>
                        <span style="font-weight:600;color:#0071e3">{{ number_format($observer->accuracy, 1) }}%</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
            <p style="color:#aeaeb2;font-size:11px;padding:12px 0">No observer activity yet.</p>
        @endif
    </div>

    {{-- ── Footer ───────────────────────────────────────────────────── --}}
    <div class="footer">
        <div class="footer-left">
            <div style="font-weight:700;color:#1d1d1f;font-size:10px;margin-bottom:2px">BoholGas</div>
            <div>Fuel price intelligence for Bohol province, Philippines</div>
            <div>Data sourced from community-verified price reports</div>
        </div>
        <div class="footer-right">
            <div>{{ url('/') }}</div>
            <div>Prices verified by trained observers</div>
            <div>Report valid as of {{ $generatedAt->format('M d, Y') }}</div>
        </div>
    </div>

</body>
</html>
