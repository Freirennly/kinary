<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Umkm;
use App\Http\Requests\StoreUmkmRequest;
use App\Http\Requests\UpdateUmkmRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Services\PhoneNumberNormalizer;

class UmkmController extends Controller
{
    public function index(Request $request)
    {
        $query = Umkm::query();
        
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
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

        $umkms = $query->latest()->paginate($perPage)->withQueryString();
        $categories = Umkm::select('category')->distinct()->pluck('category');

        return view('admin.umkm.index', compact('umkms', 'categories'));
    }

    public function create()
    {
        return view('admin.umkm.create');
    }

    public function store(StoreUmkmRequest $request)
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->has('is_active');
        $validated['slug'] = Str::slug($validated['name']);
        
        if (isset($validated['phone'])) {
            $validated['phone'] = PhoneNumberNormalizer::normalize($validated['phone']);
        }
        if (isset($validated['whatsapp'])) {
            $validated['whatsapp'] = PhoneNumberNormalizer::normalize($validated['whatsapp']);
        }
        
        // Ensure slug is unique
        $count = Umkm::where('slug', 'like', $validated['slug'] . '%')->count();
        if ($count > 0) {
            $validated['slug'] = $validated['slug'] . '-' . time();
        }

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('umkms', 'public');
        }

        $umkm = Umkm::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $file) {
                if ($index < 3) {
                    $path = $file->store('umkms', 'public');
                    $umkm->umkm_images()->create([
                        'path' => $path,
                        'sort_order' => $index
                    ]);
                    if ($index === 0) {
                        $umkm->update(['image' => $path]);
                    }
                }
            }
        } elseif ($request->hasFile('image')) {
            $umkm->umkm_images()->create([
                'path' => $validated['image'],
                'sort_order' => 0
            ]);
        }

        return redirect()->route('admin.umkm.index')->with('success', 'UMKM berhasil ditambahkan.');
    }

    public function edit(Umkm $umkm)
    {
        return view('admin.umkm.edit', compact('umkm'));
    }

    public function update(UpdateUmkmRequest $request, Umkm $umkm)
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->has('is_active');
        
        if (isset($validated['phone'])) {
            $validated['phone'] = PhoneNumberNormalizer::normalize($validated['phone']);
        }
        if (isset($validated['whatsapp'])) {
            $validated['whatsapp'] = PhoneNumberNormalizer::normalize($validated['whatsapp']);
        }
        
        if ($umkm->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name']);
            $count = Umkm::where('slug', 'like', $validated['slug'] . '%')->where('id', '!=', $umkm->id)->count();
            if ($count > 0) {
                $validated['slug'] = $validated['slug'] . '-' . time();
            }
        }

        if ($request->hasFile('image')) {
            if ($umkm->image) {
                Storage::disk('public')->delete($umkm->image);
            }
            $validated['image'] = $request->file('image')->store('umkms', 'public');
        }

        if ($request->hasFile('images')) {
            $existingCount = $umkm->umkm_images()->count();
            $newImages = $request->file('images');
            
            if ($existingCount + count($newImages) > 3) {
                return back()->withErrors(['images' => 'Total foto maksimal 3. Silakan hapus foto lama terlebih dahulu.'])->withInput();
            }

            foreach ($newImages as $index => $file) {
                $path = $file->store('umkms', 'public');
                $umkm->umkm_images()->create([
                    'path' => $path,
                    'sort_order' => $existingCount + $index
                ]);
            }
            
            // Sync old column if needed
            $firstImage = $umkm->umkm_images()->orderBy('sort_order')->first();
            if ($firstImage) {
                $validated['image'] = $firstImage->path;
            }
        }

        $umkm->update($validated);

        return redirect()->route('admin.umkm.index')->with('success', 'UMKM berhasil diperbarui.');
    }

    public function destroy(Umkm $umkm)
    {
        if ($umkm->image) {
            Storage::disk('public')->delete($umkm->image);
        }
        foreach ($umkm->umkm_images as $image) {
            Storage::disk('public')->delete($image->path);
        }
        $umkm->delete();

        return redirect()->route('admin.umkm.index')->with('success', 'UMKM berhasil dihapus.');
    }

    public function deleteImage(Umkm $umkm, \App\Models\UmkmImage $image)
    {
        if ($image->umkm_id !== $umkm->id) {
            abort(403, 'Unauthorized action.');
        }

        Storage::disk('public')->delete($image->path);
        $image->delete();
        
        // Update old column fallback
        $firstImage = $umkm->umkm_images()->orderBy('sort_order')->first();
        $umkm->update(['image' => $firstImage ? $firstImage->path : null]);

        return back()->with('success', 'Foto berhasil dihapus.');
    }
}
