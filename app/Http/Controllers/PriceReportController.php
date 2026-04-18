<?php
// app/Http/Controllers/PriceReportController.php

namespace App\Http\Controllers;

use App\Models\PriceReport;
use App\Models\Station;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PriceReportController extends Controller
{
    public function create()
    {
        $stations = Station::where('is_active', true)->orderBy('name')->get();
        return view('reports.create', compact('stations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'station_id' => 'required|exists:stations,id',
            'fuel_type'  => 'required|in:Regular,Premium,Diesel',
            'price'      => 'required|numeric|min:0|max:200',
            'photo'      => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $photoPath = $request->file('photo')->store('price-photos', 'public');

        PriceReport::create([
            'station_id' => $request->station_id,
            'user_id'    => Auth::id(),
            'fuel_type'  => $request->fuel_type,
            'price'      => $request->price,
            'photo_path' => $photoPath,
            'status'     => 'pending',
        ]);

        return redirect()->route('home')->with('success', 'Price reported! An observer will verify it soon.');
    }

   public function map()
{
    $stations = Station::with(['priceReports' => function ($query) {
        $query->where('status', 'approved')
              ->where('created_at', '>', now()->subDays(3))
              ->orderBy('created_at', 'desc');
    }])->where('is_active', true)->get();

    foreach ($stations as $station) {
        $station->diesel_price  = optional($station->priceReports->where('fuel_type', 'Diesel')->first())->price;
        $station->regular_price = optional($station->priceReports->where('fuel_type', 'Regular')->first())->price;
        $station->premium_price = optional($station->priceReports->where('fuel_type', 'Premium')->first())->price;
    }

    $cheapestPrices = DB::table('price_reports')
        ->join('stations', 'price_reports.station_id', '=', 'stations.id')
        ->select(
            'stations.id as station_id',
            'stations.name as station_name',
            'stations.municipality',
            'price_reports.fuel_type',
            'price_reports.price',
            'price_reports.created_at as reported_at'
        )
        ->where('price_reports.status', 'approved')
        ->where('price_reports.created_at', '>', now()->subDays(3))
        ->orderBy('price_reports.price', 'asc')
        ->get()
        ->unique('fuel_type')
        ->map(function ($row) {
            $row->reported_at = \Carbon\Carbon::parse($row->reported_at);
            return $row;
        });

    return view('prices.map', compact('stations', 'cheapestPrices'));
}

    // ── PDF Report ────────────────────────────────────────────────────
    public function generatePdf()
    {
        // Cheapest price per fuel type per municipality
        $cheapestPrices = DB::table('price_reports')
            ->join('stations', 'price_reports.station_id', '=', 'stations.id')
            ->select(
                'stations.name as station_name',
                'stations.municipality',
                'price_reports.brand as brand',
                'price_reports.fuel_type',
                DB::raw('MIN(price_reports.price) as price'),
                DB::raw('MAX(price_reports.created_at) as reported_at')
            )
            ->where('price_reports.status', 'approved')
            ->where('price_reports.created_at', '>', now()->subDays(7))
            ->groupBy('stations.municipality', 'price_reports.fuel_type', 'stations.name', 'price_reports.brand')
            ->orderBy('stations.municipality')
            ->orderBy('price_reports.fuel_type')
            ->orderBy('price')
            ->get();

        // Observer performance stats
        $observerStats = DB::table('observations')
            ->join('users', 'observations.observer_id', '=', 'users.id')
            ->select(
                'users.name',
                DB::raw('COUNT(*) as verifications_count'),
                DB::raw('SUM(CASE WHEN observations.action = "approved" THEN 1 ELSE 0 END) as approved_count'),
                DB::raw('ROUND(SUM(CASE WHEN observations.action = "approved" THEN 1 ELSE 0 END) * 100.0 / COUNT(*), 1) as accuracy')
            )
            ->groupBy('observations.observer_id', 'users.name')
            ->orderByDesc('verifications_count')
            ->limit(10)
            ->get();

        // Summary stats
        $summary = [
            'total_reports'   => PriceReport::where('status', 'approved')->count(),
            'total_stations'  => Station::where('is_active', true)->count(),
            'reports_week'    => PriceReport::where('status', 'approved')->where('created_at', '>', now()->subDays(7))->count(),
            'avg_diesel'      => DB::table('price_reports')
                                    ->where('status', 'approved')
                                    ->where('fuel_type', 'Diesel')
                                    ->where('created_at', '>', now()->subDays(3))
                                    ->avg('price'),
            'avg_regular'     => DB::table('price_reports')
                                    ->where('status', 'approved')
                                    ->where('fuel_type', 'Regular')
                                    ->where('created_at', '>', now()->subDays(3))
                                    ->avg('price'),
            'avg_premium'     => DB::table('price_reports')
                                    ->where('status', 'approved')
                                    ->where('fuel_type', 'Premium')
                                    ->where('created_at', '>', now()->subDays(3))
                                    ->avg('price'),
        ];

        $pdf = Pdf::loadView('pdfs.price-report', [
            'cheapestPrices' => $cheapestPrices,
            'observerStats'  => $observerStats,
            'summary'        => $summary,
            'generatedAt'    => now(),
            'reportType'     => 'Weekly Summary',
        ])->setPaper('a4', 'portrait');

        return $pdf->download('boholgas-price-report-' . now()->format('Y-m-d') . '.pdf');
    }
}
