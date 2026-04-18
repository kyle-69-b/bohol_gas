<?php
// app/Jobs/SendPriceAlertJob.php

namespace App\Jobs;

use App\Models\User;
use App\Services\BrevoMailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendPriceAlertJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, SerializesModels;

    protected $user;
    protected $stationName;
    protected $fuelType;
    protected $price;
    protected $oldPrice;

    public $tries = 3;
    public $backoff = [60, 300, 600];

    public function __construct(User $user, $stationName, $fuelType, $price, $oldPrice = null)
    {
        $this->user = $user;
        $this->stationName = $stationName;
        $this->fuelType = $fuelType;
        $this->price = $price;
        $this->oldPrice = $oldPrice;
    }

    public function handle(BrevoMailService $mailService): void
    {
        $mailService->sendPriceAlert(
            $this->user,
            $this->stationName,
            $this->fuelType,
            $this->price,
            $this->oldPrice
        );
    }

    public function failed(\Throwable $exception): void
    {
        \Illuminate\Support\Facades\Log::error('Price alert email failed permanently', [
            'user_id' => $this->user->id,
            'error' => $exception->getMessage()
        ]);
    }
}
