<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\Request;

class UmkmController extends Controller
{
    public function index(Request $request)
    {
        $query = Umkm::active();

        if ($request->filled('search')) {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', $searchTerm)
                  ->orWhere('description', 'like', $searchTerm)
                  ->orWhere('category', 'like', $searchTerm);
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $perPage = $request->input('per_page', 15);
        if ($perPage === 'all') {
            $totalCount = (clone $query)->count();
            $perPage = $totalCount > 100 ? 100 : ($totalCount ?: 1);
        } elseif (!in_array($perPage, [15, 20, 50, 100])) {
            $perPage = 15;
        }

        $umkms = $query->with('umkm_images')->latest()->paginate($perPage)->withQueryString();
        
        $categories = Umkm::active()->select('category')->distinct()->pluck('category');
        
        $totalUmkms = Umkm::active()->count();
        $totalCategories = $categories->count();
        
        $featuredUmkms = collect();
        if ($umkms->currentPage() === 1 && !$request->filled('search') && !$request->filled('category')) {
            $featuredUmkms = Umkm::with('umkm_images')->active()
                ->whereNotNull('image')
                ->whereNotNull('latitude')
                ->whereNotNull('longitude')
                ->latest()
                ->take(3)
                ->get();
        }

        return view('pages.umkm.index', compact('umkms', 'categories', 'totalUmkms', 'totalCategories', 'featuredUmkms'));
    }

    public function show($slug)
    {
        $umkm = Umkm::with('umkm_images')->where('slug', $slug)->firstOrFail();
        abort_if(!$umkm->is_active, 404);
        
        $products = $umkm->products()->where('is_active', true)->latest()->take(6)->get();
        
        return view('pages.umkm.show', compact('umkm', 'products'));
    }

    public function map(Request $request)
    {
        $query = Umkm::active()->whereNotNull('latitude')->whereNotNull('longitude');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $umkms = $query->get(['id', 'name', 'slug', 'category', 'latitude', 'longitude', 'address']);
        $categories = Umkm::active()->select('category')->distinct()->pluck('category');

        return view('pages.peta', compact('umkms', 'categories'));
    }
    public function printMap(Request $request)
    {
        $query = Umkm::active()->whereNotNull('latitude')->whereNotNull('longitude');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $umkms = $query->orderBy('name')->get(['id', 'name', 'category', 'latitude', 'longitude']);
        $categories = Umkm::active()->select('category')->distinct()->pluck('category');
        $total = $umkms->count();

        return view('pages.peta-cetak', compact('umkms', 'categories', 'total'));
    }
}
