<?php

namespace App\Providers;

use App\Models\CompanyProfile;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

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
        // Paksa HTTPS jika APP_URL menggunakan https (misal via Cloudflare Tunnel) atau request header HTTPS
        if (str_starts_with((string) config('app.url'), 'https://') || request()->isSecure() || request()->header('X-Forwarded-Proto') === 'https') {
            URL::forceScheme('https');
        }

        // Bagikan profil perusahaan secara global ke seluruh view agar entitas brand/PT dinamis
        View::composer('*', function ($view) {
            static $companyProfile = null;
            static $resolved = false;

            if (!$resolved) {
                $resolved = true;
                try {
                    if (Schema::hasTable('company_profiles')) {
                        $companyProfile = CompanyProfile::getInstance();
                    }
                } catch (\Throwable $e) {
                    $companyProfile = null;
                }
            }

            if ($companyProfile !== null) {
                $view->with('companyProfile', $companyProfile);
            }
        });
    }
}
