<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UmkmImage extends Model
{
    protected $fillable = ['umkm_id', 'path', 'sort_order'];

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }
}
