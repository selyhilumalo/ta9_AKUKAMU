<?php

namespace App\Modules\Campaign\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategoris';

    protected $guarded = [];

    // Label diambil dari kolom nama yang tersedia di tabel kategoris
    public function getLabelAttribute(): string
    {
        foreach (['nama', 'name', 'nama_kategori', 'judul'] as $kolom) {
            if (! empty($this->attributes[$kolom])) {
                return $this->attributes[$kolom];
            }
        }

        return 'Kategori #' . $this->id;
    }
}
