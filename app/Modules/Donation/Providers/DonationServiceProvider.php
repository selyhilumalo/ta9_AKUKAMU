<?php

namespace App\Modules\Donation\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class DonationServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // View modul dipanggil dengan namespace: view('donation::public.index')
        $this->loadViewsFrom(__DIR__ . '/../Views', 'donation');

        Route::middleware('web')->group(__DIR__ . '/../Routes/web.php');
    }
}
