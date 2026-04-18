<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use App\Models\PriceReport;
use App\Models\Station;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        // Complex Query: Get cheapest prices for homepage display
        $cheapestPrices = DB::table('price_reports')
            ->join('stations', 'price_reports.station_id', '=', 'stations.id')
            ->select(
                'stations.name as station_name',
                'stations.brand',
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
            ->take(6);

        // Get total verified reports count
        $totalReports = PriceReport::where('status', 'approved')->count();

        // Get active stations with recent reports
        $activeStations = DB::table('price_reports')
            ->join('stations', 'price_reports.station_id', '=', 'stations.id')
            ->where('price_reports.status', 'approved')
            ->where('price_reports.created_at', '>', now()->subDays(7))
            ->distinct('stations.id')
            ->count('stations.id');

        // Get average price by fuel type
        $averagePrices = DB::table('price_reports')
            ->select('fuel_type', DB::raw('ROUND(AVG(price), 2) as avg_price'))
            ->where('status', 'approved')
            ->where('created_at', '>', now()->subDays(3))
            ->groupBy('fuel_type')
            ->get()
            ->keyBy('fuel_type');

        // Get recent price reports
        $recentReports = PriceReport::with(['station', 'user'])
            ->where('status', 'approved')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Get municipalities with stations
        $municipalities = Station::select('municipality')
            ->distinct()
            ->orderBy('municipality')
            ->pluck('municipality');

        return view('home', compact(
            'cheapestPrices',
            'totalReports',
            'activeStations',
            'averagePrices',
            'recentReports',
            'municipalities'
        ));
    }
}
