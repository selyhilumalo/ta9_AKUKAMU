<?php

namespace App\Modules\Donation\Models;

use App\Modules\Campaign\Models\Campaign;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Donation extends Model
{
    public const MENUNGGU = 'menunggu';
    public const BERHASIL = 'berhasil';
    public const DITOLAK = 'ditolak';

    public const STATUSES = [
        self::MENUNGGU => 'Menunggu verifikasi',
        self::BERHASIL => 'Berhasil',
        self::DITOLAK  => 'Ditolak',
    ];

    protected $table = 'donations';

    protected $fillable = [
        'campaign_id', 'donor_name', 'donor_email', 'amount', 'message', 'bukti', 'status',
    ];

    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }

    public function getBuktiUrlAttribute(): ?string
    {
        return $this->bukti ? asset('storage/' . $this->bukti) : null;
    }

    /**
     * Sinkronkan dana_terkumpul campaign.
     * Hanya donasi berstatus "berhasil" yang dihitung. $sign: +1 menambah, -1 mengurangi.
     */
    public static function applyToCampaign(string $status, int $amount, int $campaignId, int $sign): void
    {
        if ($status !== self::BERHASIL) {
            return;
        }

        $delta = $sign * $amount;

        Campaign::whereKey($campaignId)->update([
            'dana_terkumpul' => DB::raw('GREATEST(CAST(dana_terkumpul AS SIGNED) + ' . (int) $delta . ', 0)'),
        ]);
    }
}
