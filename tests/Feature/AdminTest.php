<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Umkm;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_dashboard()
    {
        $response = $this->get(route('admin.dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_guest_cannot_access_admin_umkm()
    {
        $response = $this->get(route('admin.umkm.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_admin_can_login_and_access_dashboard()
    {
        $admin = User::factory()->create(['password' => bcrypt('password')]);
        
        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);
        
        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
        
        $dashboardResponse = $this->actingAs($admin)->get(route('admin.dashboard'));
        $dashboardResponse->assertStatus(200);
    }

    public function test_admin_can_create_umkm()
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.umkm.store'), [
            'name' => 'Kopi Admin',
            'category' => 'Kuliner',
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.umkm.index'));
        $this->assertDatabaseHas('umkms', ['name' => 'Kopi Admin', 'category' => 'Kuliner']);
    }
    public function test_guest_can_access_login()
    {
        $response = $this->get(route('login'));
        $response->assertStatus(200);
    }

    public function test_admin_can_edit_umkm()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create(['name' => 'Old Name']);

        $response = $this->actingAs($admin)->put(route('admin.umkm.update', $umkm), [
            'name' => 'New Name',
            'category' => 'Kuliner',
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.umkm.index'));
        $this->assertDatabaseHas('umkms', ['id' => $umkm->id, 'name' => 'New Name']);
    }

    public function test_admin_can_delete_umkm()
    {
        $admin = User::factory()->create();
        $umkm = Umkm::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.umkm.destroy', $umkm));

        $response->assertRedirect(route('admin.umkm.index'));
        $this->assertDatabaseMissing('umkms', ['id' => $umkm->id]);
    }

    public function test_coordinates_can_be_saved()
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.umkm.store'), [
            'name' => 'Test UMKM',
            'category' => 'Kuliner',
            'latitude' => -7.39,
            'longitude' => 109.76,
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('umkms', [
            'name' => 'Test UMKM',
            'latitude' => -7.39,
            'longitude' => 109.76,
        ]);
    }

    public function test_latitude_without_longitude_is_rejected()
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.umkm.store'), [
            'name' => 'Test UMKM',
            'category' => 'Kuliner',
            'latitude' => -7.39,
            'longitude' => '',
        ]);

        $response->assertSessionHasErrors(['longitude']);
    }

    public function test_longitude_without_latitude_is_rejected()
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post(route('admin.umkm.store'), [
            'name' => 'Test UMKM',
            'category' => 'Kuliner',
            'latitude' => '',
            'longitude' => 109.76,
        ]);

        $response->assertSessionHasErrors(['latitude']);
    }
}
