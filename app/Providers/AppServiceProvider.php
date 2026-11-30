<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $isHttpsProxy =
            request()->isSecure() ||
            request()->header('x-forwarded-proto') === 'https' ||
            str_contains((string) request()->getHost(), 'ngrok');

        if ($isHttpsProxy) {
            URL::forceScheme('https');
            config([
                'session.secure'    => true,
                'session.same_site' => 'lax',
            ]);
        }
    }
}