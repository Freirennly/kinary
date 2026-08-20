<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Umkm;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUmkm = Umkm::count();
        $activeUmkm = Umkm::where('is_active', true)->count();
        $totalCategory = Umkm::distinct('category')->count('category');
        $withCoord = Umkm::whereNotNull('latitude')->whereNotNull('longitude')->count();
        $withoutCoord = Umkm::whereNull('latitude')->orWhereNull('longitude')->count();
        $totalProducts = \App\Models\Product::count();
        $products_with_image = \App\Models\Product::whereNotNull('image')->count();
        $products_without_image = \App\Models\Product::whereNull('image')->count();

        return view('admin.dashboard', compact(
            'totalUmkm', 'activeUmkm', 'totalCategory', 'withCoord', 'withoutCoord', 
            'totalProducts', 'products_with_image', 'products_without_image'
        ));
    }
}
