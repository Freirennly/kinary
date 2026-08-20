<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'umkm_id', 
        'name', 
        'slug', 
        'description', 
        'price', 
        'image', 
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'integer',
    ];

    public function umkm()
    {
        return $this->belongsTo(Umkm::class);
    }
}
