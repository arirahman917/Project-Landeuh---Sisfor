<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Bridge\Brevo\Transport\BrevoTransportFactory;
use Symfony\Component\Mailer\Transport\Dsn;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('app.env') !== 'local' || isset($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Hostinger deployment fix: output Vite asset URLs without /build/ directory
        if (str_contains(public_path(), 'public_html') || config('app.env') === 'production') {
            \Illuminate\Support\Facades\Vite::useBuildDirectory('');
        }

        // Register Brevo (Sendinblue) as custom mail transport
        Mail::extend('brevo', function (array $config) {
            $factory = new BrevoTransportFactory();
            $key = $config['key'] ?? config('services.brevo.key');

            return $factory->create(new Dsn(
                'brevo+api',
                'default',
                $key
            ));
        });
        // Auto-expire pending bookings older than 30 minutes without needing a Cron job.
        // Defer cleanup until after response on the public landing page so TTFB is never blocked.
        if (!$this->app->runningInConsole()) {
            $runCleanup = function (): void {
                try {
                    if (!\Illuminate\Support\Facades\Cache::has('booking_cleanup')) {
                        \App\Models\Booking::where('status', 'pending')
                            ->where('created_at', '<', now()->subMinutes(30))
                            ->update(['status' => 'failed']);
                        \Illuminate\Support\Facades\Cache::put('booking_cleanup', true, 60);
                    }
                } catch (\Throwable $e) {
                    // Ignore DB/Cache errors safely (e.g. during initial setup/migration or if DB connection drops)
                }
            };

            $requestUri = $_SERVER['REQUEST_URI'] ?? '';
            $requestPath = parse_url($requestUri, PHP_URL_PATH) ?: '/';
            if ($requestPath === '/' || $requestPath === '') {
                $this->app->terminating($runCleanup);
            } else {
                $runCleanup();
            }
        }
    }
}
