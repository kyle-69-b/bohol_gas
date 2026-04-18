<?php
// app/Services/BrevoMailService.php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BrevoMailService
{
    protected $apiKey;
    protected $smtpLogin;
    protected $smtpPassword;

    public function __construct()
    {
        $this->smtpLogin = env('MAIL_USERNAME');
        $this->smtpPassword = env('MAIL_PASSWORD');
    }

    /**
     * Send email using Brevo SMTP via Laravel Mail
     */
   public function send($toEmail, $toName, $subject, $htmlContent, $plainTextContent = null)
{
    try {
        \Illuminate\Support\Facades\Mail::send([], [], function ($message) use ($toEmail, $toName, $subject, $htmlContent, $plainTextContent) {
            $message->to($toEmail, $toName)
                    ->subject($subject)
                    ->html($htmlContent);

            if ($plainTextContent) {
                $message->text($plainTextContent);
            }

            $message->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'));
        });

        Log::info('Email sent via Brevo SMTP', ['to' => $toEmail, 'subject' => $subject]);
        return true;

    } catch (\Exception $e) {
        Log::error('Brevo SMTP failed', [
            'error' => $e->getMessage(),
            'to' => $toEmail
        ]);
        throw $e;
    }
}

    /**
     * Send price alert email
     */
    public function sendPriceAlert($user, $stationName, $fuelType, $price, $oldPrice = null)
    {
        $subject = "⛽ Price Alert: {$stationName} - ₱{$price}/L";

        $changeText = '';
        if ($oldPrice && $oldPrice > $price) {
            $savings = $oldPrice - $price;
            $changeText = "<p style='color: green; background: #d1fae5; padding: 12px; border-radius: 8px;'>🎉 You save ₱{$savings} per liter compared to previous price!</p>";
        }

        $htmlContent = "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>BoholGas Price Alert</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background-color: #f3f4f6; }
                .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
                .header { background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%); color: white; padding: 32px 24px; text-align: center; }
                .header h1 { margin: 0; font-size: 28px; }
                .content { padding: 32px 24px; }
                .price-box { background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: white; text-align: center; padding: 24px; border-radius: 12px; margin: 20px 0; }
                .price { font-size: 48px; font-weight: bold; margin: 0; }
                .station-name { font-size: 24px; font-weight: bold; margin: 0 0 8px; }
                .button { display: inline-block; background-color: #2563eb; color: white; padding: 12px 28px; text-decoration: none; border-radius: 8px; font-weight: bold; margin-top: 16px; }
                .footer { background-color: #f9fafb; padding: 24px; text-align: center; font-size: 12px; color: #6b7280; }
            </style>
        </head>
        <body style='margin: 0; padding: 20px; background-color: #f3f4f6;'>
            <div class='container'>
                <div class='header'>
                    <h1>⛽ BoholGas</h1>
                    <p>Real-time Fuel Price Intelligence for Bohol</p>
                </div>
                <div class='content'>
                    <h2 style='margin-top: 0;'>Price Update Alert</h2>
                    <div class='price-box'>
                        <div class='station-name'>{$stationName}</div>
                        <div style='font-size: 16px;'>{$fuelType}</div>
                        <div class='price'>₱{$price}/L</div>
                    </div>
                    {$changeText}
                    <div style='text-align: center;'>
                        <a href='" . url('/prices') . "' class='button'>View All Prices on Map →</a>
                    </div>
                    <hr style='margin: 24px 0;'>
                    <p style='font-size: 14px; color: #666; text-align: center;'>
                        This price was verified by a BoholGas observer.<br>
                        Help others by reporting prices you see at the pump!
                    </p>
                </div>
                <div class='footer'>
                    <p>© " . date('Y') . " BoholGas. Empowering Boholano drivers with transparent fuel prices.</p>
                    <p><a href='" . url('/unsubscribe/' . $user->id) . "' style='color: #3b82f6;'>Unsubscribe</a> from price alerts</p>
                </div>
            </div>
        </body>
        </html>
        ";

        $plainTextContent = "Price Alert: {$stationName} - {$fuelType} is now ₱{$price}/L. View all prices at " . url('/prices');

        return $this->send($user->email, $user->name, $subject, $htmlContent, $plainTextContent);
    }
}
