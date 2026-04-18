<?php
// app/Http/Controllers/ReportController.php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Spatie\LaravelPdf\Facades\Pdf;

class ReportController extends Controller
{
    public function generatePriceReport()
    {
        // Complex Query 1: Cheapest prices by municipality
        $cheapestPrices = DB::table('price_reports')
            ->join('stations', 'price_reports.station_id', '=', 'stations.id')
            ->select(
                'stations.municipality',
                'stations.name as station_name',
                'price_reports.fuel_type',
                'price_reports.price',
                'price_reports.created_at as reported_at'
            )
            ->where('price_reports.status', 'approved')
            ->where('price_reports.created_at', '>', now()->subDays(3))
            ->orderBy('stations.municipality')
            ->orderBy('price_reports.price', 'asc')
            ->get()
            ->unique(function ($item) {
                return $item->municipality . '_' . $item->fuel_type;
            });

        // Complex Query 2: Observer accuracy ranking
        $observerStats = DB::table('observations')
            ->join('users', 'observations.observer_id', '=', 'users.id')
            ->select(
                'users.name',
                DB::raw('COUNT(*) as verifications_count'),
                DB::raw('ROUND(100 * SUM(CASE WHEN observations.action = "approved" THEN 1 ELSE 0 END) / COUNT(*), 1) as accuracy')
            )
            ->groupBy('users.id', 'users.name')
            ->having('verifications_count', '>=', 5)
            ->orderBy('accuracy', 'desc')
            ->get();

        $pdf = Pdf::view('pdfs.price-report', [
            'cheapestPrices' => $cheapestPrices,
            'observerStats' => $observerStats,
            'reportType' => 'Weekly Summary',
            'generatedAt' => now()
        ])
        ->format('a4')
        ->margins(20, 20, 20, 20);

        $filename = 'boholgas_report_' . now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }
}
