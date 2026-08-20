<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Umkm;

class HomeController extends Controller
{
    public function index()
    {
        $featuredUmkms = Umkm::with('umkm_images')->active()->latest()->take(6)->get();
        $mapUmkms = Umkm::active()->whereNotNull('latitude')->whereNotNull('longitude')->take(8)->get(['id', 'name', 'slug', 'category', 'latitude', 'longitude', 'address']);
        $totalUmkm = Umkm::active()->count();
        $totalCategory = Umkm::active()->distinct('category')->count('category');
        
        $latestProducts = \App\Models\Product::with('umkm')->where('is_active', true)
            ->whereHas('umkm', function($q) {
                $q->where('is_active', true);
            })->latest()->take(6)->get();
        
        return view('pages.home', compact('featuredUmkms', 'mapUmkms', 'totalUmkm', 'totalCategory', 'latestProducts'));
    }
}
