<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\User;
use App\Models\Umkm;
use App\Models\Product;

class Phase13ImportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
    }

    public function test_guest_cannot_access_import_page()
    {
        $response = $this->get(route('admin.products.import.index'));
        $response->assertRedirect(route('login'));
        
        $this->get(route('admin.products.import.template'))->assertRedirect(route('login'));
        $this->get(route('admin.products.import.umkm_reference'))->assertRedirect(route('login'));
    }

    public function test_admin_can_access_import_page_and_download_template()
    {
        $admin = User::factory()->create();
        $response = $this->actingAs($admin)->get(route('admin.products.import.index'));
        $response->assertStatus(200);
        $response->assertSee('Import Produk');
        
        // Download template
        $templateResponse = $this->actingAs($admin)->get(route('admin.products.import.template'));
        $templateResponse->assertStatus(200);
        $templateResponse->assertHeader('Content-Disposition', 'attachment; filename=product_import_template.csv');
        $templateContent = $templateResponse->streamedContent();
        $this->assertStringContainsString('umkm_name,product_name,description,price,image,is_active', $templateContent);
    }
    
    public function test_admin_can_download_umkm_reference()
    {
        $admin = User::factory()->create();
        Umkm::factory()->create(['name' => 'Toko A', 'owner_name' => 'Budi', 'category' => 'Retail']);
        
        $response = $this->actingAs($admin)->get(route('admin.products.import.umkm_reference'));
        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition', 'attachment; filename=referensi_umkm.csv');
        $content = $response->streamedContent();
        $this->assertStringContainsString('No,"Nama UMKM",Pemilik,Kategori', $content);
        $this->assertStringContainsString('Toko A', $content);
    }

    public function test_invalid_file_rejected()
    {
        $admin = User::factory()->create();
        
        $file = UploadedFile::fake()->create('document.pdf', 100);
        
        $response = $this->actingAs($admin)->post(route('admin.products.import.upload'), [
            'file' => $file
        ]);
        
        $response->assertSessionHasErrors('file');
    }

    public function test_import_workflow_and_matching()
    {
        $admin = User::factory()->create();
        
        Umkm::factory()->create(['name' => 'Toko A']);
        Umkm::factory()->create(['name' => 'Toko B']);
        Umkm::factory()->create(['name' => 'Ambigu']);
        Umkm::factory()->create(['name' => 'Ambigu']);

        $csvContent = "umkm_name,product_name,price,description,is_active\n" .
                      "Toko A,Kemeja,Rp 100.000,Bagus,1\n" .
                      " toko b ,Celana,200000,,true\n" .
                      "Toko C,Sepatu,50000,,\n" . // Unmatched
                      "Ambigu,Tas,10000,,\n" . // Ambiguous
                      "Toko A,,10000,,\n" . // Invalid
                      "Toko A,Kemeja,200000,,\n"; // Duplicate because same umkm and product name
                      
        $file = UploadedFile::fake()->createWithContent('data.csv', $csvContent);

        // Upload
        $response = $this->actingAs($admin)->post(route('admin.products.import.upload'), [
            'file' => $file
        ]);
        
        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('admin.products.import.preview'));
        
        // Preview
        $previewResponse = $this->actingAs($admin)->get(route('admin.products.import.preview'));
        $previewResponse->assertStatus(200);
        $previewResponse->assertSee('2'); // Ready items
        
        // Commit
        $commitResponse = $this->actingAs($admin)->post(route('admin.products.import.commit'));
        $commitResponse->assertStatus(200);
        $commitResponse->assertSee('IMPORT BERHASIL');
        
        // DB checks
        $this->assertDatabaseCount('products', 2);
        
        $this->assertDatabaseHas('products', [
            'name' => 'Kemeja',
            'price' => 100000, // Normalized
        ]);
        
        $this->assertDatabaseHas('products', [
            'name' => 'Celana',
            'price' => 200000,
        ]);
        
        $this->assertEquals(4, Umkm::count()); // Umkm untouched
    }
}
