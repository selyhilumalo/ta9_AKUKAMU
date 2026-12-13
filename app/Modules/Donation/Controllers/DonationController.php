<?php

namespace App\Modules\Donation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\Donation\Models\Donation;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    // Daftar donasi untuk publik
    public function index()
    {
        $donations = Donation::with('campaign')->latest()->take(50)->get();

        return view('donation::public.index', compact('donations'));
    }

    // Donasi dari halaman campaign, menunggu verifikasi petugas
    public function store(Request $request, Campaign $campaign)
    {
        abort_unless($campaign->status === 'aktif', 404);

        $data = $request->validate([
            'donor_name'  => 'required|string|max:100',
            'donor_email' => 'required|email|max:100',
            'amount'      => 'required|integer|min:10000',
            'message'     => 'nullable|string|max:300',
        ], [
            'amount.min' => 'Nominal donasi minimal Rp 10.000.',
        ]);

        $campaign->donations()->create($data + ['status' => Donation::MENUNGGU]);

        return redirect()->route('donations.index')
            ->with('success', 'Terima kasih! Donasi Anda tercatat dan menunggu verifikasi petugas.');
    }
}
