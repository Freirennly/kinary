<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\User;
use App\Models\Umkm;
use App\Models\Product;
use Illuminate\Support\Str;

class Phase12AuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_requires_valid_umkm()
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Test Product',
            'umkm_id' => 99999, // Invalid UMKM
            'price' => 10000,
        ]);

        $response->assertSessionHasErrors('umkm_id');
        $this->assertDatabaseCount('products', 0);
    }

    public function test_null_price_accepted()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Product Tanpa Harga',
            'umkm_id' => $umkm->id,
            'price' => null,
            'description' => 'Test',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', [
            'name' => 'Product Tanpa Harga',
            'price' => null,
        ]);
    }

    public function test_slug_deterministic_and_unique()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['name' => 'Toko Maju', 'is_active' => true]);

        // First insert
        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Sate Ayam',
            'umkm_id' => $umkm->id,
        ]);

        $this->assertDatabaseHas('products', ['slug' => 'sate-ayam']);

        // Second insert (same product name)
        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Sate Ayam',
            'umkm_id' => $umkm->id,
        ]);

        $this->assertDatabaseHas('products', ['slug' => 'sate-ayam-toko-maju']);

        // Third insert
        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Sate Ayam',
            'umkm_id' => $umkm->id,
        ]);

        $this->assertDatabaseHas('products', ['slug' => 'sate-ayam-toko-maju-2']);
    }

    public function test_image_validation_prevents_large_or_invalid_files()
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);

        $largeFile = UploadedFile::fake()->create('large.jpg', 3000); // 3MB
        $invalidFile = UploadedFile::fake()->create('document.pdf', 100); 

        // Test large file
        $responseLarge = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Test',
            'umkm_id' => $umkm->id,
            'image' => $largeFile,
        ]);
        $responseLarge->assertSessionHasErrors('image');

        // Test invalid file type
        $responseInvalid = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Test',
            'umkm_id' => $umkm->id,
            'image' => $invalidFile,
        ]);
        $responseInvalid->assertSessionHasErrors('image');
    }
}
