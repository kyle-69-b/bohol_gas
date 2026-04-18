<?php
// app/Providers/BrevoMailServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Brevo\Client\Configuration;
use Brevo\Client\Api\TransactionalEmailsApi;
use GuzzleHttp\Client;

class BrevoMailServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(TransactionalEmailsApi::class, function ($app) {
            $config = Configuration::getDefaultConfiguration()
                ->setApiKey('api-key', env('BREVO_API_KEY'));

            return new TransactionalEmailsApi(
                new Client(),
                $config
            );
        });
    }
}
