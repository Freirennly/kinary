<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\User;
use App\Models\Umkm;
use App\Models\Product;

class Phase13ImageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_guest_cannot_access_image_management()
    {
        $product = Product::factory()->create();
        $response = $this->get(route('admin.products.edit', $product->id));
        $response->assertRedirect(route('login'));
    }

    public function test_valid_image_accepted()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create();
        
        $file = UploadedFile::fake()->image('photo.jpg', 600, 600);
        
        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'umkm_id' => $umkm->id,
            'name' => 'Produk Test',
            'price' => 10000,
            'image' => $file
        ]);
        
        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', ['name' => 'Produk Test']);
        
        $product = Product::where('name', 'Produk Test')->first();
        $this->assertNotNull($product->image);
        $this->assertTrue(Storage::disk('public')->exists($product->image));
    }

    public function test_invalid_extension_rejected()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create();
        
        // e.g. a pdf
        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');
        
        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'umkm_id' => $umkm->id,
            'name' => 'Produk Test 2',
            'image' => $file
        ]);
        
        $response->assertSessionHasErrors('image');
        $this->assertDatabaseMissing('products', ['name' => 'Produk Test 2']);
    }

    public function test_image_greater_than_2mb_rejected()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create();
        
        $file = UploadedFile::fake()->image('big.jpg')->size(2049); // > 2MB
        
        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'umkm_id' => $umkm->id,
            'name' => 'Produk Besar',
            'image' => $file
        ]);
        
        $response->assertSessionHasErrors('image');
    }

    public function test_replacing_image_removes_old_image()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create();
        
        $oldFile = UploadedFile::fake()->image('old.jpg');
        $path = $oldFile->store('products', 'public');
        
        $product = Product::factory()->create([
            'umkm_id' => $umkm->id,
            'image' => $path
        ]);
        
        $this->assertTrue(Storage::disk('public')->exists($path));
        
        $newFile = UploadedFile::fake()->image('new.jpg');
        
        $response = $this->actingAs($admin)->put(route('admin.products.update', $product->id), [
            'umkm_id' => $umkm->id,
            'name' => $product->name,
            'image' => $newFile
        ]);
        
        $product->refresh();
        $this->assertFalse(Storage::disk('public')->exists($path));
        $this->assertTrue(Storage::disk('public')->exists($product->image));
    }

    public function test_remove_image_sets_image_null()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create();
        
        $file = UploadedFile::fake()->image('photo.jpg');
        $path = $file->store('products', 'public');
        
        $product = Product::factory()->create([
            'umkm_id' => $umkm->id,
            'image' => $path
        ]);
        
        $response = $this->actingAs($admin)->put(route('admin.products.update', $product->id), [
            'umkm_id' => $umkm->id,
            'name' => $product->name,
            'remove_image' => 1
        ]);
        
        $product->refresh();
        $this->assertNull($product->image);
        $this->assertFalse(Storage::disk('public')->exists($path));
    }

    public function test_deleting_product_removes_image()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create();
        
        $file = UploadedFile::fake()->image('photo.jpg');
        $path = $file->store('products', 'public');
        
        $product = Product::factory()->create([
            'umkm_id' => $umkm->id,
            'image' => $path
        ]);
        
        $response = $this->actingAs($admin)->delete(route('admin.products.destroy', $product->id));
        
        $this->assertFalse(Storage::disk('public')->exists($path));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_import_image_url_is_not_downloaded_and_marked_as_not_imported()
    {
        $admin = User::factory()->create();
        
        Umkm::factory()->create(['name' => 'Toko A']);

        $csvContent = "umkm_name,product_name,price,description,image\n" .
                      "Toko A,Kemeja,Rp 100.000,Bagus,https://example.com/img.jpg\n" .
                      "Toko A,Celana,200000,, \n";
                      
        $file = UploadedFile::fake()->createWithContent('data.csv', $csvContent);

        // Upload
        $response = $this->actingAs($admin)->post(route('admin.products.import.upload'), [
            'file' => $file
        ]);
        
        $response->assertRedirect(route('admin.products.import.preview'));
        
        $previewResponse = $this->actingAs($admin)->get(route('admin.products.import.preview'));
        $previewResponse->assertSee('IMAGE_NOT_IMPORTED');
        $previewResponse->assertSee('IMAGE_EMPTY');
        
        // commit
        $this->actingAs($admin)->post(route('admin.products.import.commit'));
        
        $this->assertDatabaseHas('products', [
            'name' => 'Kemeja',
            'image' => null // Ensure image is null, not the URL
        ]);
        
        $this->assertDatabaseHas('products', [
            'name' => 'Celana',
            'image' => null
        ]);
    }
}
