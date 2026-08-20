<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    /** @use HasFactory<\Database\Factories\UmkmFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'owner_name',
        'slug',
        'category',
        'description',
        'address',
        'latitude',
        'longitude',
        'phone',
        'whatsapp',
        'instagram',
        'opening_hours',
        'image',
        'google_maps_url',
        'is_active',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function umkm_images()
    {
        return $this->hasMany(UmkmImage::class)->orderBy('sort_order');
    }

    protected $casts = [
        'is_active' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
