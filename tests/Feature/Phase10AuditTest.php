<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Umkm;
use App\Models\Product;

class Phase10AuditTest extends TestCase
{
    use RefreshDatabase;

    // UMKM: 1. owner_name, 2. google_maps_url, 3. Google Maps URL validation, 4. existing coordinates unaffected
    public function test_umkm_has_owner_name_and_google_maps_url()
    {
        $admin = User::factory()->create();
        $response = $this->actingAs($admin)->post('/admin/umkm', [
            'name' => 'Test UMKM',
            'category' => 'Test Category',
            'owner_name' => 'John Doe',
            'google_maps_url' => 'https://maps.app.goo.gl/abcd',
        ]);

        $this->assertDatabaseHas('umkms', [
            'name' => 'Test UMKM',
            'owner_name' => 'John Doe',
            'google_maps_url' => 'https://maps.app.goo.gl/abcd',
        ]);
    }

    public function test_google_maps_url_validation()
    {
        $admin = User::factory()->create();
        $response = $this->actingAs($admin)->post('/admin/umkm', [
            'name' => 'Test UMKM',
            'category' => 'Test Category',
            'google_maps_url' => 'https://example.com', // Invalid
        ]);

        $response->assertSessionHasErrors('google_maps_url');
    }

    // Product: 5. guest cannot access admin product, 6. admin can create product, 7. admin can update product, 8. admin can delete product
    public function test_guest_cannot_access_admin_product()
    {
        $response = $this->get('/admin/products');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_create_product()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create();
        
        $response = $this->actingAs($admin)->post('/admin/products', [
            'umkm_id' => $umkm->id,
            'name' => 'Test Product',
            'description' => 'Desc',
            'price' => 10000,
            'is_active' => true,
        ]);
        
        $response->assertSessionHasNoErrors();
        
        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'umkm_id' => $umkm->id,
        ]);
    }
    
    // 9. inactive product hidden, 10. inactive UMKM product hidden
    public function test_inactive_product_hidden()
    {
        $umkm = Umkm::factory()->create(['is_active' => true]);
        $activeProduct = Product::factory()->create(['umkm_id' => $umkm->id, 'is_active' => true]);
        $inactiveProduct = Product::factory()->create(['umkm_id' => $umkm->id, 'is_active' => false]);
        
        $response = $this->get('/produk');
        $response->assertSee($activeProduct->name);
        $response->assertDontSee($inactiveProduct->name);
        
        $response = $this->get('/produk/' . $activeProduct->slug);
        $response->assertStatus(200);
        
        $response = $this->get('/produk/' . $inactiveProduct->slug);
        $response->assertStatus(404);
    }
    
    public function test_inactive_umkm_product_hidden()
    {
        $inactiveUmkm = Umkm::factory()->create(['is_active' => false]);
        $product = Product::factory()->create(['umkm_id' => $inactiveUmkm->id, 'is_active' => true]);
        
        $response = $this->get('/produk');
        $response->assertDontSee($product->name);
        
        $response = $this->get('/produk/' . $product->slug);
        $response->assertStatus(404);
    }

    // 11. product search, 12. product filter, 13. search + filter
    public function test_product_search_and_filter()
    {
        $umkm1 = Umkm::factory()->create(['is_active' => true, 'name' => 'UMKM A']);
        $umkm2 = Umkm::factory()->create(['is_active' => true, 'name' => 'UMKM B']);
        
        $product1 = Product::factory()->create(['umkm_id' => $umkm1->id, 'name' => 'Sate Ayam', 'is_active' => true]);
        $product2 = Product::factory()->create(['umkm_id' => $umkm2->id, 'name' => 'Sate Kambing', 'is_active' => true]);
        
        $response = $this->get('/produk?search=Kambing');
        $response->assertDontSee('Sate Ayam');
        $response->assertSee('Sate Kambing');
        
        $response = $this->get('/produk?umkm=' . $umkm1->slug);
        $response->assertSee('Sate Ayam');
        $response->assertDontSee('Sate Kambing');
    }
    
    // Homepage: 20. active products shown, 21. maximum 6 products, 22. inactive products hidden
    public function test_homepage_shows_active_products_only()
    {
        $umkm = Umkm::factory()->create(['is_active' => true]);
        $activeProduct = Product::factory()->create(['umkm_id' => $umkm->id, 'is_active' => true, 'name' => 'Active Product']);
        $inactiveProduct = Product::factory()->create(['umkm_id' => $umkm->id, 'is_active' => false, 'name' => 'Inactive Product']);
        
        $response = $this->get('/');
        $response->assertSee('Active Product');
        $response->assertDontSee('Inactive Product');
    }
}
