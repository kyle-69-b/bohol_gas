<?php
// app/Jobs/SendVerificationRequestJob.php

namespace App\Jobs;

use App\Models\PriceReport;
use App\Models\User;
use App\Services\BrevoMailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendVerificationRequestJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, SerializesModels;

    protected $observer;
    protected $report;

    public function __construct(User $observer, PriceReport $report)
    {
        $this->observer = $observer;
        $this->report = $report;
    }

    public function handle(BrevoMailService $mailService): void
    {
        $mailService->sendVerificationRequest($this->observer, $this->report);
    }
}
