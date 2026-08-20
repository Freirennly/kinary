<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Umkm;

class UmkmPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_loads_correctly()
    {
        Umkm::factory()->count(3)->create(['is_active' => true]);
        
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Temukan cerita dan potensi Karanganyar');
    }

    public function test_umkm_catalog_loads_and_filters_correctly()
    {
        $activeUmkm = Umkm::factory()->create(['name' => 'Kopi Lokal', 'category' => 'Kuliner', 'is_active' => true]);
        $inactiveUmkm = Umkm::factory()->create(['name' => 'Baju Rajut', 'is_active' => false]);
        
        $response = $this->get(route('umkm.index'));
        $response->assertStatus(200);
        $response->assertSee('Kopi Lokal');
        $response->assertDontSee('Baju Rajut');

        // Test search
        $searchResponse = $this->get(route('umkm.index', ['search' => 'Kopi']));
        $searchResponse->assertSee('Kopi Lokal');

        // Test category filter
        $catResponse = $this->get(route('umkm.index', ['category' => 'Kuliner']));
        $catResponse->assertSee('Kopi Lokal');

        // Test search by description
        $activeUmkm2 = Umkm::factory()->create(['name' => 'Toko A', 'category' => 'Kuliner', 'description' => 'Jual baju unik', 'is_active' => true]);
        $descResponse = $this->get(route('umkm.index', ['search' => 'baju unik']));
        $descResponse->assertSee('Toko A');
        $descResponse->assertDontSee('Kopi Lokal');

        // Test combination search + category
        $activeUmkm3 = Umkm::factory()->create(['name' => 'Toko B', 'category' => 'Fashion', 'description' => 'Baju keren', 'is_active' => true]);
        $comboResponse = $this->get(route('umkm.index', ['search' => 'Baju', 'category' => 'Fashion']));
        $comboResponse->assertSee('Toko B');
        $comboResponse->assertDontSee('Toko A'); // Toko A has different category (from factory)
        
        // Test empty state
        $emptyResponse = $this->get(route('umkm.index', ['search' => 'ProdukTidakAda123']));
        $emptyResponse->assertSee('UMKM tidak ditemukan');
        $emptyResponse->assertSee('Coba gunakan kata kunci atau kategori lain');
    }

    public function test_catalog_shows_featured_umkms()
    {
        // Create 4 active umkms with image and coords
        Umkm::factory()->count(4)->create([
            'is_active' => true,
            'image' => 'dummy.jpg',
            'latitude' => '-7.0',
            'longitude' => '109.0'
        ]);

        $response = $this->get(route('umkm.index'));
        $featured = $response->viewData('featuredUmkms');
        
        $this->assertCount(3, $featured); // Max 3
    }

    public function test_umkm_detail_page_loads_active_only()
    {
        $activeUmkm = Umkm::factory()->create(['name' => 'Kopi Lokal', 'is_active' => true]);
        $inactiveUmkm = Umkm::factory()->create(['name' => 'Baju Rajut', 'is_active' => false]);

        $response = $this->get(route('umkm.show', $activeUmkm));
        $response->assertStatus(200);
        $response->assertSee('Kopi Lokal');

        $inactiveResponse = $this->get(route('umkm.show', $inactiveUmkm));
        $inactiveResponse->assertStatus(404);
    }

    public function test_peta_page_loads_and_filters_correctly()
    {
        $activeWithCoord = Umkm::factory()->create([
            'name' => 'Kopi Peta', 
            'category' => 'Kuliner', 
            'is_active' => true,
            'latitude' => '10.0',
            'longitude' => '20.0'
        ]);

        $activeWithoutCoord = Umkm::factory()->create([
            'name' => 'Kopi Tanpa Peta', 
            'is_active' => true,
            'latitude' => null,
            'longitude' => null
        ]);

        $inactiveWithCoord = Umkm::factory()->create([
            'name' => 'Kopi Inaktif', 
            'is_active' => false,
            'latitude' => '10.0',
            'longitude' => '20.0'
        ]);

        $response = $this->get(route('peta.index'));
        $response->assertStatus(200);
        
        // Assert view gets only active with coords
        $umkms = $response->viewData('umkms');
        
        $this->assertTrue($umkms->contains('name', 'Kopi Peta'));
        $this->assertFalse($umkms->contains('name', 'Kopi Tanpa Peta'));
        $this->assertFalse($umkms->contains('name', 'Kopi Inaktif'));

        // Test filter
        $filterResponse = $this->get(route('peta.index', ['category' => 'Kuliner']));
        $filterResponse->assertSee('Kopi Peta');
    }

    public function test_peta_cetak_loads_and_filters_correctly()
    {
        $activeWithCoord = Umkm::factory()->create([
            'name' => 'Kopi Peta Cetak', 
            'category' => 'Kuliner', 
            'is_active' => true,
            'latitude' => '10.0',
            'longitude' => '20.0'
        ]);

        $activeWithoutCoord = Umkm::factory()->create([
            'name' => 'Kopi Tanpa Peta Cetak', 
            'is_active' => true,
            'latitude' => null,
            'longitude' => null
        ]);

        $inactiveWithCoord = Umkm::factory()->create([
            'name' => 'Kopi Inaktif Cetak', 
            'is_active' => false,
            'latitude' => '10.0',
            'longitude' => '20.0'
        ]);

        $response = $this->get(route('peta.cetak'));
        $response->assertStatus(200);
        
        $umkms = $response->viewData('umkms');
        
        $this->assertTrue($umkms->contains('name', 'Kopi Peta Cetak'));
        $this->assertFalse($umkms->contains('name', 'Kopi Tanpa Peta Cetak'));
        $this->assertFalse($umkms->contains('name', 'Kopi Inaktif Cetak'));

        // Test filter
        $filterResponse = $this->get(route('peta.cetak', ['category' => 'Kuliner']));
        $filterResponse->assertSee('Kopi Peta Cetak');
        
        $filterResponse2 = $this->get(route('peta.cetak', ['search' => 'Peta Cetak']));
        $filterResponse2->assertSee('Kopi Peta Cetak');
    }
}
