<?php

namespace Tests\Feature;

use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Phase16MultiImageTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create();
    }

    public function test_create_umkm_with_1_image()
    {
        Storage::fake('public');
        $image = UploadedFile::fake()->image('foto1.jpg');

        $response = $this->actingAs($this->admin)->post(route('admin.umkm.store'), [
            'name' => 'Test UMKM',
            'category' => 'Kuliner',
            'is_active' => true,
            'images' => [$image],
        ]);

        $response->assertRedirect(route('admin.umkm.index'));
        $this->assertDatabaseCount('umkms', 1);
        $this->assertDatabaseCount('umkm_images', 1);
        $this->assertNotNull(Umkm::first()->image);
    }

    public function test_create_umkm_with_3_images()
    {
        Storage::fake('public');
        $images = [
            UploadedFile::fake()->image('foto1.jpg'),
            UploadedFile::fake()->image('foto2.jpg'),
            UploadedFile::fake()->image('foto3.jpg'),
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.umkm.store'), [
            'name' => 'Test UMKM 3 Images',
            'category' => 'Kuliner',
            'is_active' => true,
            'images' => $images,
        ]);

        $response->assertRedirect(route('admin.umkm.index'));
        $this->assertDatabaseCount('umkm_images', 3);
    }

    public function test_create_umkm_with_4_images_fails_validation()
    {
        Storage::fake('public');
        $images = [
            UploadedFile::fake()->image('foto1.jpg'),
            UploadedFile::fake()->image('foto2.jpg'),
            UploadedFile::fake()->image('foto3.jpg'),
            UploadedFile::fake()->image('foto4.jpg'),
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.umkm.store'), [
            'name' => 'Test UMKM 4 Images',
            'category' => 'Kuliner',
            'is_active' => true,
            'images' => $images,
        ]);

        $response->assertSessionHasErrors('images');
        $this->assertDatabaseCount('umkms', 0);
    }

    public function test_edit_umkm_exceeding_3_images_fails()
    {
        Storage::fake('public');
        
        // Create UMKM with 2 images
        $umkm = Umkm::factory()->create();
        $umkm->umkm_images()->create(['path' => 'path1.jpg', 'sort_order' => 0]);
        $umkm->umkm_images()->create(['path' => 'path2.jpg', 'sort_order' => 1]);

        $images = [
            UploadedFile::fake()->image('new1.jpg'),
            UploadedFile::fake()->image('new2.jpg'), // Total 4
        ];

        $response = $this->actingAs($this->admin)->put(route('admin.umkm.update', $umkm), [
            'name' => 'Test Edit',
            'category' => 'Kuliner',
            'images' => $images,
        ]);

        $response->assertSessionHasErrors('images');
        $this->assertDatabaseCount('umkm_images', 2);
    }

    public function test_delete_existing_image()
    {
        Storage::fake('public');
        
        $umkm = Umkm::factory()->create();
        $file = UploadedFile::fake()->image('foto.jpg');
        $path = $file->store('umkms', 'public');
        
        $image = $umkm->umkm_images()->create(['path' => $path, 'sort_order' => 0]);

        $response = $this->actingAs($this->admin)->delete(route('admin.umkm.image.destroy', [$umkm, $image]));
        
        $response->assertSessionHas('success');
        $this->assertDatabaseCount('umkm_images', 0);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_delete_umkm_cascades_images()
    {
        Storage::fake('public');
        
        $umkm = Umkm::factory()->create();
        $path = UploadedFile::fake()->image('foto.jpg')->store('umkms', 'public');
        
        $umkm->umkm_images()->create(['path' => $path, 'sort_order' => 0]);

        $this->actingAs($this->admin)->delete(route('admin.umkm.destroy', $umkm));
        
        $this->assertDatabaseCount('umkms', 0);
        $this->assertDatabaseCount('umkm_images', 0);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_phone_number_normalizer()
    {
        $cases = [
            '081234567890' => '+6281234567890',
            '6281234567890' => '+6281234567890',
            '+6281234567890' => '+6281234567890',
            '0812-3456-7890' => '+6281234567890',
            '0812 3456 7890' => '+6281234567890',
            '+62 812 3456 7890' => '+6281234567890',
        ];

        foreach ($cases as $input => $expected) {
            $response = $this->actingAs($this->admin)->post(route('admin.umkm.store'), [
                'name' => 'UMKM',
                'category' => 'Kat',
                'phone' => $input,
                'whatsapp' => $input,
                'is_active' => true,
            ]);
            
            $umkm = Umkm::latest('id')->first();
            $this->assertEquals($expected, $umkm->phone, "Failed for $input");
            $this->assertEquals($expected, $umkm->whatsapp, "Failed for $input");
        }
    }
}
