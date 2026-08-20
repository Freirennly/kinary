<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\User;
use App\Models\Umkm;
use App\Models\Product;

class Phase11ProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_image_validation_and_upload()
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);

        $file = UploadedFile::fake()->image('product.jpg');

        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Produk Test',
            'umkm_id' => $umkm->id,
            'price' => 50000,
            'description' => 'Test Desc',
            'image' => $file,
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.products.index'));
        $product = Product::first();
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_product_slug_uniqueness()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Produk Kembar',
            'umkm_id' => $umkm->id,
            'price' => 10000,
        ]);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'name' => 'Produk Kembar',
            'umkm_id' => $umkm->id,
            'price' => 20000,
        ]);

        $products = Product::where('name', 'Produk Kembar')->get();
        $this->assertCount(2, $products);
        $this->assertNotEquals($products[0]->slug, $products[1]->slug);
    }

    public function test_product_deletion_removes_image()
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);
        
        $file = UploadedFile::fake()->image('product.jpg');
        $imagePath = $file->store('products', 'public');
        
        $product = Product::factory()->create([
            'umkm_id' => $umkm->id,
            'image' => $imagePath
        ]);

        Storage::disk('public')->assertExists($imagePath);

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product->id));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }
}
