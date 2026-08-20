<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Umkm;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('umkm');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('umkm_id')) {
            $query->where('umkm_id', $request->umkm_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        if ($request->filled('image_status')) {
            if ($request->image_status === 'with_image') {
                $query->whereNotNull('image');
            } elseif ($request->image_status === 'without_image') {
                $query->whereNull('image');
            }
        }

        $perPage = $request->input('per_page', 15);
        if ($perPage === 'all') {
            $totalCount = (clone $query)->count();
            $perPage = $totalCount > 100 ? 100 : ($totalCount ?: 1);
        } elseif (!in_array($perPage, [15, 20, 50, 100])) {
            $perPage = 15;
        }

        $products = $query->latest()->paginate($perPage)->withQueryString();
        $umkms = Umkm::orderBy('name')->get(['id', 'name']);

        return view('admin.products.index', compact('products', 'umkms'));
    }

    public function create()
    {
        $umkms = Umkm::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        return view('admin.products.create', compact('umkms'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $umkm = Umkm::find($data['umkm_id']);
        $data['slug'] = $this->generateUniqueSlug($data['name'], $umkm->name);
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $umkms = Umkm::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        return view('admin.products.edit', compact('product', 'umkms'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['is_active'] = $request->has('is_active');

        if ($data['name'] !== $product->name || $data['umkm_id'] != $product->umkm_id) {
            $umkm = Umkm::find($data['umkm_id']);
            $data['slug'] = $this->generateUniqueSlug($data['name'], $umkm->name, $product->id);
        }

        if ($request->has('remove_image') && $request->remove_image == 1) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = null;
        } elseif ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('products', 'public');
            
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            
            $data['image'] = $newImage;
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function generateUniqueSlug($productName, $umkmName, $ignoreId = null)
    {
        $baseSlug = Str::slug($productName);
        $slug = $baseSlug;

        if (!Product::where('slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            return $slug;
        }

        $slug = Str::slug($productName . '-' . $umkmName);
        if (!Product::where('slug', $slug)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            return $slug;
        }

        $counter = 2;
        while (Product::where('slug', $slug . '-' . $counter)->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $counter++;
        }

        return $slug . '-' . $counter;
    }
}
