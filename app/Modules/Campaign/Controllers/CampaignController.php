<?php

namespace App\Modules\Campaign\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Campaign\Models\Campaign;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::with('kategori')
            ->where('status', 'aktif')
            ->latest()
            ->get();

        return view('campaign::public.index', compact('campaigns'));
    }

    public function show(Campaign $campaign)
    {
        abort_unless($campaign->status === 'aktif', 404);

        $campaign->load('kategori');

        return view('campaign::public.show', compact('campaign'));
    }
}
