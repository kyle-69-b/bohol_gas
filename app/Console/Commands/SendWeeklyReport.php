<?php
// app/Console/Commands/SendWeeklyReport.php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\BrevoMailService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class SendWeeklyReport extends Command
{
    protected $signature = 'boholgas:weekly-report';
    protected $description = 'Send weekly price report to all users';

    public function handle(BrevoMailService $mailService)
    {
        // Get cheapest prices for the week
        $cheapestPrices = DB::table('price_reports')
            ->join('stations', 'price_reports.station_id', '=', 'stations.id')
            ->select(
                'stations.municipality',
                'stations.name as station_name',
                'price_reports.fuel_type',
                'price_reports.price'
            )
            ->where('price_reports.status', 'approved')
            ->where('price_reports.created_at', '>', now()->subDays(7))
            ->orderBy('price_reports.price', 'asc')
            ->get()
            ->unique(function ($item) {
                return $item->municipality . '_' . $item->fuel_type;
            });

        // Get observer stats
        $observerStats = DB::table('observations')
            ->join('users', 'observations.observer_id', '=', 'users.id')
            ->select('users.name', DB::raw('COUNT(*) as verifications'))
            ->groupBy('users.id')
            ->get();

        // Send to all users
        $users = User::whereNotNull('email_verified_at')->get();

        foreach ($users as $user) {
            $mailService->sendWeeklyReport($user, $cheapestPrices, $observerStats);
            $this->info("Sent weekly report to {$user->email}");
        }

        $this->info('Weekly reports sent to ' . $users->count() . ' users');
    }
}
