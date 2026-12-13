<?php

namespace App\Modules\Donation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\Donation\Models\Donation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ManageDonationController extends Controller
{
    // Halaman utama (tabel dimuat lewat AJAX)
    public function index()
    {
        return view('donation::manage.index', [
            'campaigns' => Campaign::orderBy('judul')->get(['id', 'judul']),
            'statuses'  => Donation::STATUSES,
        ]);
    }

    // READ: data JSON untuk tabel
    public function list(): JsonResponse
    {
        $data = Donation::with('campaign:id,judul')
            ->latest()
            ->get()
            ->map(fn (Donation $d) => $this->row($d))
            ->values();

        return response()->json(['data' => $data]);
    }

    // READ satu data (untuk form edit)
    public function show(Donation $donation): JsonResponse
    {
        return response()->json(['data' => $this->row($donation->load('campaign:id,judul'))]);
    }

    // CREATE
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate($this->rules(), $this->messages());
        unset($data['bukti']);

        if ($request->hasFile('bukti')) {
            $data['bukti'] = $request->file('bukti')->store('donations', 'public');
        }

        $donation = DB::transaction(function () use ($data) {
            $donation = Donation::create($data);
            Donation::applyToCampaign($donation->status, (int) $donation->amount, (int) $donation->campaign_id, 1);

            return $donation;
        });

        return response()->json([
            'message' => 'Donasi berhasil ditambahkan.',
            'data'    => $this->row($donation->load('campaign:id,judul')),
        ], 201);
    }

    // UPDATE: file bukti lama dihapus saat diganti
    public function update(Request $request, Donation $donation): JsonResponse
    {
        $data = $request->validate($this->rules(), $this->messages());
        unset($data['bukti']);

        DB::transaction(function () use ($request, $donation, $data) {
            // Batalkan efek donasi lama, simpan perubahan, lalu terapkan efek yang baru
            Donation::applyToCampaign($donation->status, (int) $donation->amount, (int) $donation->campaign_id, -1);

            if ($request->hasFile('bukti')) {
                if ($donation->bukti) {
                    Storage::disk('public')->delete($donation->bukti);
                }
                $data['bukti'] = $request->file('bukti')->store('donations', 'public');
            }

            $donation->update($data);

            Donation::applyToCampaign($donation->status, (int) $donation->amount, (int) $donation->campaign_id, 1);
        });

        return response()->json([
            'message' => 'Donasi berhasil diperbarui.',
            'data'    => $this->row($donation->fresh('campaign:id,judul')),
        ]);
    }

    // DELETE: hanya admin, file bukti ikut dihapus
    public function destroy(Request $request, Donation $donation): JsonResponse
    {
        abort_unless($request->user()->isAdmin(), 403, 'Hanya admin yang boleh menghapus donasi.');

        DB::transaction(function () use ($donation) {
            Donation::applyToCampaign($donation->status, (int) $donation->amount, (int) $donation->campaign_id, -1);

            if ($donation->bukti) {
                Storage::disk('public')->delete($donation->bukti);
            }

            $donation->delete();
        });

        return response()->json(['message' => 'Donasi dan file buktinya berhasil dihapus.']);
    }

    private function rules(): array
    {
        return [
            'campaign_id' => 'required|exists:campaigns,id',
            'donor_name'  => 'required|string|max:100',
            'donor_email' => 'required|email|max:100',
            'amount'      => 'required|integer|min:10000',
            'status'      => 'required|in:menunggu,berhasil,ditolak',
            'message'     => 'nullable|string|max:300',
            'bukti'       => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:2048',
        ];
    }

    private function messages(): array
    {
        return [
            'campaign_id.required' => 'Pilih campaign.',
            'campaign_id.exists'   => 'Campaign tidak valid.',
            'donor_name.required'  => 'Nama donatur wajib diisi.',
            'donor_email.required' => 'Email donatur wajib diisi.',
            'donor_email.email'    => 'Format email tidak valid.',
            'amount.required'      => 'Nominal wajib diisi.',
            'amount.integer'       => 'Nominal harus berupa angka.',
            'amount.min'           => 'Nominal minimal Rp 10.000.',
            'bukti.mimes'          => 'Bukti harus berupa jpg, jpeg, png, webp, atau pdf.',
            'bukti.max'            => 'Ukuran bukti maksimal 2 MB.',
        ];
    }

    private function row(Donation $d): array
    {
        return [
            'id'          => $d->id,
            'donor_name'  => $d->donor_name,
            'donor_email' => $d->donor_email,
            'campaign_id' => $d->campaign_id,
            'campaign'    => $d->campaign?->judul ?? '-',
            'amount'      => (int) $d->amount,
            'status'      => $d->status,
            'message'     => $d->message,
            'bukti_url'   => $d->bukti_url,
            'created_at'  => $d->created_at?->format('d M Y H:i'),
        ];
    }
}
