<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\User;
use App\Models\Umkm;
use App\Models\Product;

class Phase15ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_guest_cannot_access_products()
    {
        $response = $this->get(route('admin.products.index'));
        $response->assertRedirect(route('login'));
        
        $response = $this->get(route('admin.products.create'));
        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_access_products()
    {
        $admin = User::factory()->create();
        $response = $this->actingAs($admin)->get(route('admin.products.index'));
        $response->assertStatus(200);
    }

    public function test_admin_can_open_create_form()
    {
        $admin = User::factory()->create();
        $response = $this->actingAs($admin)->get(route('admin.products.create'));
        $response->assertStatus(200);
    }

    public function test_product_requires_name()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);
        
        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'umkm_id' => $umkm->id,
            'name' => '',
        ]);
        
        $response->assertSessionHasErrors('name');
    }

    public function test_product_requires_valid_umkm()
    {
        $admin = User::factory()->create();
        
        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'umkm_id' => 999,
            'name' => 'Test',
        ]);
        
        $response->assertSessionHasErrors('umkm_id');
    }

    public function test_inactive_umkm_cannot_be_selected_in_create_form()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['name' => 'Toko A', 'is_active' => false]);
        
        $response = $this->actingAs($admin)->get(route('admin.products.create'));
        $response->assertDontSee('<option value="'.$umkm->id.'"', false);
    }

    public function test_price_nullable()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);
        
        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'umkm_id' => $umkm->id,
            'name' => 'Test',
            'price' => '',
        ]);
        
        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('products', [
            'name' => 'Test',
            'price' => null
        ]);
    }

    public function test_negative_price_rejected()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);
        
        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'umkm_id' => $umkm->id,
            'name' => 'Test',
            'price' => -5000,
        ]);
        
        $response->assertSessionHasErrors('price');
    }

    public function test_valid_image_accepted()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);
        $file = UploadedFile::fake()->image('photo.jpg');
        
        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'umkm_id' => $umkm->id,
            'name' => 'Test',
            'image' => $file,
        ]);
        
        $response->assertSessionHasNoErrors();
        $product = Product::first();
        $this->assertNotNull($product->image);
        $this->assertTrue(Storage::disk('public')->exists($product->image));
    }

    public function test_invalid_image_rejected()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);
        $file = UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf');
        
        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'umkm_id' => $umkm->id,
            'name' => 'Test',
            'image' => $file,
        ]);
        
        $response->assertSessionHasErrors('image');
    }

    public function test_image_greater_than_2mb_rejected()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);
        $file = UploadedFile::fake()->image('big.jpg')->size(2049);
        
        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'umkm_id' => $umkm->id,
            'name' => 'Test',
            'image' => $file,
        ]);
        
        $response->assertSessionHasErrors('image');
    }

    public function test_admin_can_create_product()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);
        
        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'umkm_id' => $umkm->id,
            'name' => 'Baju',
            'price' => 10000,
            'is_active' => 1,
        ]);
        
        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', ['name' => 'Baju', 'price' => 10000, 'is_active' => true]);
    }

    public function test_admin_can_edit_product()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['umkm_id' => $umkm->id, 'name' => 'Baju']);
        
        $response = $this->actingAs($admin)->put(route('admin.products.update', $product->id), [
            'umkm_id' => $umkm->id,
            'name' => 'Celana',
            'price' => 15000,
            // is_active omitted to simulate unchecked checkbox
        ]);
        
        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Celana', 'price' => 15000, 'is_active' => false]);
    }

    public function test_admin_can_delete_product()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['umkm_id' => $umkm->id, 'name' => 'Baju']);
        
        $response = $this->actingAs($admin)->delete(route('admin.products.destroy', $product->id));
        
        $response->assertRedirect(route('admin.products.index'));
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_old_image_preserved_when_new_upload_fails()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);
        
        $oldFile = UploadedFile::fake()->image('old.jpg');
        $path = $oldFile->store('products', 'public');
        
        $product = Product::factory()->create(['umkm_id' => $umkm->id, 'image' => $path]);
        
        $newFile = UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'); // Invalid file
        
        $response = $this->actingAs($admin)->put(route('admin.products.update', $product->id), [
            'umkm_id' => $umkm->id,
            'name' => 'Test',
            'image' => $newFile,
        ]);
        
        $response->assertSessionHasErrors('image');
        $this->assertTrue(Storage::disk('public')->exists($path)); // Old image preserved
    }

    public function test_old_image_deleted_after_successful_replacement()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);
        
        $oldFile = UploadedFile::fake()->image('old.jpg');
        $path = $oldFile->store('products', 'public');
        
        $product = Product::factory()->create(['umkm_id' => $umkm->id, 'image' => $path]);
        
        $newFile = UploadedFile::fake()->image('new.jpg');
        
        $response = $this->actingAs($admin)->put(route('admin.products.update', $product->id), [
            'umkm_id' => $umkm->id,
            'name' => 'Test',
            'image' => $newFile,
        ]);
        
        $response->assertSessionHasNoErrors();
        $this->assertFalse(Storage::disk('public')->exists($path)); // Old image deleted
        
        $product->refresh();
        $this->assertNotNull($product->image);
        $this->assertTrue(Storage::disk('public')->exists($product->image));
    }

    public function test_remove_image_works()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);
        
        $oldFile = UploadedFile::fake()->image('old.jpg');
        $path = $oldFile->store('products', 'public');
        
        $product = Product::factory()->create(['umkm_id' => $umkm->id, 'image' => $path]);
        
        $response = $this->actingAs($admin)->put(route('admin.products.update', $product->id), [
            'umkm_id' => $umkm->id,
            'name' => 'Test',
            'remove_image' => 1,
        ]);
        
        $product->refresh();
        $this->assertNull($product->image);
        $this->assertFalse(Storage::disk('public')->exists($path));
    }

    public function test_inactive_product_hidden_publicly()
    {
        $umkm = Umkm::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['umkm_id' => $umkm->id, 'is_active' => false, 'name' => 'Hidden Product']);
        
        $response = $this->get(route('product.index'));
        $response->assertDontSee('Hidden Product');
        
        $response = $this->get(route('product.show', $product->slug));
        $response->assertStatus(404);
        
        $response = $this->get(route('umkm.show', $umkm->slug));
        $response->assertDontSee('Hidden Product');
    }

    public function test_inactive_umkm_hides_products()
    {
        $umkm = Umkm::factory()->create(['is_active' => false]);
        $product = Product::factory()->create(['umkm_id' => $umkm->id, 'is_active' => true, 'name' => 'Hidden Product']);
        
        $response = $this->get(route('product.index'));
        $response->assertDontSee('Hidden Product');
        
        $response = $this->get(route('product.show', $product->slug));
        $response->assertStatus(404);
        
        $response = $this->get(route('home'));
        $response->assertDontSee('Hidden Product');
    }

    public function test_product_appears_in_catalog()
    {
        $umkm = Umkm::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['umkm_id' => $umkm->id, 'is_active' => true, 'name' => 'Visible Product']);
        
        $response = $this->get(route('product.index'));
        $response->assertSee('Visible Product');
    }

    public function test_product_appears_on_umkm_detail()
    {
        $umkm = Umkm::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['umkm_id' => $umkm->id, 'is_active' => true, 'name' => 'Visible Product']);
        
        $response = $this->get(route('umkm.show', $umkm->slug));
        $response->assertSee('Visible Product');
    }

    public function test_product_appears_on_homepage()
    {
        $umkm = Umkm::factory()->create(['is_active' => true]);
        $product = Product::factory()->create(['umkm_id' => $umkm->id, 'is_active' => true, 'name' => 'Visible Product']);
        
        $response = $this->get(route('home'));
        $response->assertSee('Visible Product');
    }

    public function test_product_slug_deterministic()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true, 'name' => 'Toko A']);
        
        $this->actingAs($admin)->post(route('admin.products.store'), [
            'umkm_id' => $umkm->id,
            'name' => 'Baju',
        ]);
        
        $this->assertDatabaseHas('products', ['slug' => 'baju']);
        
        $this->actingAs($admin)->post(route('admin.products.store'), [
            'umkm_id' => $umkm->id,
            'name' => 'Baju',
        ]);
        
        $this->assertDatabaseHas('products', ['slug' => 'baju-toko-a']);
    }

    public function test_duplicate_slug_handled()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true, 'name' => 'Toko A']);
        
        Product::factory()->create(['umkm_id' => $umkm->id, 'name' => 'Baju', 'slug' => 'baju']);
        Product::factory()->create(['umkm_id' => $umkm->id, 'name' => 'Baju', 'slug' => 'baju-toko-a']);
        
        $this->actingAs($admin)->post(route('admin.products.store'), [
            'umkm_id' => $umkm->id,
            'name' => 'Baju',
        ]);
        
        $this->assertDatabaseHas('products', ['slug' => 'baju-toko-a-2']);
    }

    public function test_guest_cannot_import()
    {
        $response = $this->get(route('admin.products.import.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_import_preview_does_not_insert()
    {
        $admin = User::factory()->create();
        Umkm::factory()->create(['name' => 'Toko A']);
        
        $csvContent = "umkm_name,product_name\nToko A,Produk Test";
        $file = UploadedFile::fake()->createWithContent('data.csv', $csvContent);
        
        $this->actingAs($admin)->post(route('admin.products.import.upload'), [
            'file' => $file
        ]);
        
        $this->assertDatabaseCount('products', 0);
        
        $this->actingAs($admin)->get(route('admin.products.import.preview'));
        $this->assertDatabaseCount('products', 0);
    }

    public function test_no_double_flash_notification()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['is_active' => true]);
        
        $response = $this->actingAs($admin)->post(route('admin.products.store'), [
            'umkm_id' => $umkm->id,
            'name' => 'Produk Flash',
            'price' => 10000,
            'is_active' => 1,
        ]);
        
        // Follow redirect to index page
        $response = $this->followingRedirects()->get(route('admin.products.index'));
        
        $response->assertStatus(200);
        $response->assertSee('Produk berhasil ditambahkan.');
        
        // Assert the success message appears only once in the raw HTML content
        $content = $response->getContent();
        $successMessageCount = substr_count($content, 'Produk berhasil ditambahkan.');
        $this->assertEquals(1, $successMessageCount, 'The success flash notification should be rendered exactly once.');
    }
}
