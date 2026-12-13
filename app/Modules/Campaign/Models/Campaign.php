<?php

namespace App\Modules\Campaign\Models;

use App\Modules\Donation\Models\Donation;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    protected $table = 'campaigns';

    protected $fillable = [
        'kategori_id', 'judul', 'slug', 'deskripsi', 'target_dana', 'dana_terkumpul',
        'tanggal_mulai', 'tanggal_selesai', 'status', 'image',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Relasi lintas modul: Campaign punya banyak Donation
    public function donations()
    {
        return $this->hasMany(Donation::class, 'campaign_id');
    }

    public function getProgressAttribute(): int
    {
        return $this->target_dana > 0
            ? (int) min(100, round($this->dana_terkumpul / $this->target_dana * 100))
            : 0;
    }
}
