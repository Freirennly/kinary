<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Umkm;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('umkm')->where('is_active', true)
            ->whereHas('umkm', function($q) {
                $q->where('is_active', true);
            });

        if ($request->filled('search')) {
            $searchTerm = '%' . $request->search . '%';
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', $searchTerm)
                  ->orWhere('description', 'like', $searchTerm);
            });
        }

        if ($request->filled('umkm')) {
            $query->whereHas('umkm', function($q) use ($request) {
                $q->where('slug', $request->umkm);
            });
        }

        $perPage = $request->input('per_page', 15);
        if ($perPage === 'all') {
            $totalCount = (clone $query)->count();
            $perPage = $totalCount > 100 ? 100 : ($totalCount ?: 1);
        } elseif (!in_array($perPage, [15, 20, 50, 100])) {
            $perPage = 15;
        }

        $products = $query->latest()->paginate($perPage)->withQueryString();
        $umkms = Umkm::where('is_active', true)->orderBy('name')->get(['name', 'slug']);

        return view('pages.product.index', compact('products', 'umkms'));
    }

    public function show($slug)
    {
        $product = Product::with('umkm')->where('slug', $slug)->firstOrFail();
        abort_if(!$product->is_active || !$product->umkm->is_active, 404);
        
        return view('pages.product.show', compact('product'));
    }
}
