<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Umkm;
use App\Models\Product;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;

class ProductImportTest extends TestCase
{
    use RefreshDatabase;

    protected $csvPath = 'storage/app/test_products.csv';

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create test CSV
        $csvData = "umkm_name,product_name,price,description,image,is_active\n" .
                   "Toko Baju Maju,Kemeja Flanel,Rp 150.000,Kemeja flanel berkualitas,,1\n" .
                   "Toko Baju Maju,Celana Jeans,200000,,,1\n" .
                   "Warung Sembako Kita,Beras 5kg,65000,Beras pulen,,true\n" .
                   "Warung Sembako Kita,Beras 5kg,65000,Duplicate test,,true\n" .
                   "Toko Tidak Ada,Produk Hantu,10000,,,1\n" .
                   "Ambiguous Shop,Produk A,5000,,,1\n" .
                   "Warung Sembako Kita,,10000,,,1\n" .
                   "Toko Baju Maju,Jaket Kulit,,,,0\n";
        
        File::put(base_path($this->csvPath), $csvData);
    }

    protected function tearDown(): void
    {
        if (File::exists(base_path($this->csvPath))) {
            File::delete(base_path($this->csvPath));
        }
        parent::tearDown();
    }

    public function test_import_command_logic()
    {
        Umkm::factory()->create(['name' => 'Toko Baju Maju']);
        Umkm::factory()->create(['name' => 'Warung Sembako Kita']);
        Umkm::factory()->create(['name' => 'Ambiguous Shop']);
        Umkm::factory()->create(['name' => 'Ambiguous Shop']); // Duplicate to cause ambiguity

        // Test TAHAP 1 (Audit Only)
        $this->artisan('app:import-products', ['file' => base_path($this->csvPath)])
            ->assertExitCode(0);

        // Make sure no data inserted
        $this->assertDatabaseCount('products', 0);

        // Test TAHAP 2 (Commit)
        $this->artisan('app:import-products', ['file' => base_path($this->csvPath), '--commit' => true])
            ->assertExitCode(0);

        // Verify data
        $this->assertDatabaseCount('products', 4);
        
        // Price normalization check
        $this->assertDatabaseHas('products', [
            'name' => 'Kemeja Flanel',
            'price' => 150000
        ]);

        $this->assertDatabaseHas('products', [
            'name' => 'Celana Jeans',
            'price' => 200000
        ]);
        
        $this->assertDatabaseHas('products', [
            'name' => 'Beras 5kg',
            'price' => 65000
        ]);

        $this->assertDatabaseHas('products', [
            'name' => 'Jaket Kulit',
            'price' => null,
            'is_active' => false
        ]);
    }
}
