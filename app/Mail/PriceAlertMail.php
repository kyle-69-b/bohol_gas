<?php
// app/Mail/PriceAlertMail.php

namespace App\Mail;

use App\Services\BrevoMailService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PriceAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public $stationName;
    public $fuelType;
    public $price;
    public $oldPrice;

    public function __construct($stationName, $fuelType, $price, $oldPrice = null)
    {
        $this->stationName = $stationName;
        $this->fuelType = $fuelType;
        $this->price = $price;
        $this->oldPrice = $oldPrice;
    }

    /**
     * Send email using Brevo instead of Laravel's default mail
     */
    public function send($mailer)
    {
        $brevoService = app(BrevoMailService::class);

        $subject = "⛽ Price Alert: {$this->stationName} - ₱{$this->price}/L";

        $changeText = '';
        if ($this->oldPrice) {
            $savings = $this->oldPrice - $this->price;
            if ($savings > 0) {
                $changeText = "<p style='color:green;'>🎉 You save ₱{$savings} per liter!</p>";
            }
        }

        $html = "
        <html>
        <body style='font-family:Arial;'>
            <h2>Price Update at {$this->stationName}</h2>
            <p><strong>Fuel:</strong> {$this->fuelType}</p>
            <p><strong>New Price:</strong> <span style='font-size:24px;color:green;'>₱{$this->price}/L</span></p>
            {$changeText}
            <p><a href='https://boholgas.com/prices' style='background:#2563eb;color:white;padding:10px;text-decoration:none;'>View Map →</a></p>
        </body>
        </html>
        ";

        return $brevoService->send(
            $this->to[0]['address'],
            $this->to[0]['name'],
            $subject,
            $html
        );
    }
}
