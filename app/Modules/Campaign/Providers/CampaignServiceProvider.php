<?php

namespace App\Modules\Campaign\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class CampaignServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // View modul dipanggil dengan namespace: view('campaign::public.index')
        $this->loadViewsFrom(__DIR__ . '/../Views', 'campaign');

        // Route modul dimuat dengan middleware group "web" (session, CSRF, auth)
        Route::middleware('web')->group(__DIR__ . '/../Routes/web.php');
    }
}
