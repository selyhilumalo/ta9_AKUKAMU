<?php

namespace App\Modules\Donation\Controllers;

use App\Modules\Campaign\Models\Campaign;
use App\Modules\Donation\Models\Donation;

// Widget yang dipanggil dari modul lain (HMVC): mengembalikan HTML siap tampil
class DonationWidgetController
{
    public function recentDonors(Campaign $campaign): string
    {
        $donors = $campaign->donations()
            ->where('status', Donation::BERHASIL)
            ->latest()
            ->take(8)
            ->get();

        return view('donation::partials.recent-donors', compact('campaign', 'donors'))->render();
    }

    public function form(Campaign $campaign): string
    {
        return view('donation::partials.donation-form', compact('campaign'))->render();
    }
}
