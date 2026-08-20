<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Phase17UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function test_admin_can_login()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);
        
        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect('/admin');
    }

    public function test_umkm_can_login()
    {
        $umkm = User::factory()->create(['role' => 'umkm']);
        
        $response = $this->post('/login', [
            'email' => $umkm->email,
            'password' => 'password',
        ]);
        
        $this->assertAuthenticatedAs($umkm);
        $response->assertRedirect('/admin');
    }

    public function test_admin_can_access_user_management()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($admin)->get(route('admin.users.index'));
        $response->assertStatus(200);
    }

    public function test_umkm_cannot_access_user_management()
    {
        $umkm = User::factory()->create(['role' => 'umkm']);
        
        $response = $this->actingAs($umkm)->get(route('admin.users.index'));
        $response->assertStatus(403);
    }

    public function test_admin_can_create_user()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'New UMKM',
            'email' => 'umkm@kinarya.id',
            'role' => 'umkm',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        
        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'umkm@kinarya.id', 'role' => 'umkm']);
    }

    public function test_admin_cannot_create_user_with_external_domain()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'New UMKM',
            'email' => 'umkm@gmail.com',
            'role' => 'umkm',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        
        $response->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users', ['email' => 'umkm@gmail.com']);
    }

    public function test_admin_cannot_create_user_with_subdomain_spoofing()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'New UMKM',
            'email' => 'umkm@kinarya.id.evil.com',
            'role' => 'umkm',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        
        $response->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users', ['email' => 'umkm@kinarya.id.evil.com']);
    }

    public function test_case_normalization()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'New Admin',
            'email' => 'ADMIN@KINARYA.ID',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        
        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'admin@kinarya.id']);
    }

    public function test_whitespace_normalization()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        
        $response = $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Whitespace',
            'email' => '  space@kinarya.id  ',
            'role' => 'umkm',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        
        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['email' => 'space@kinarya.id']);
    }

    public function test_admin_can_edit_user()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $umkm = User::factory()->create(['role' => 'umkm']);
        
        $response = $this->actingAs($admin)->put(route('admin.users.update', $umkm), [
            'name' => 'Updated UMKM',
            'email' => $umkm->email,
            'role' => 'umkm',
        ]);
        
        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', ['id' => $umkm->id, 'name' => 'Updated UMKM']);
    }

    public function test_admin_cannot_downgrade_last_admin()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        // No other admins exist
        
        $response = $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => 'Admin Updated',
            'email' => $admin->email,
            'role' => 'umkm', // Try to downgrade
        ]);
        
        $response->assertSessionHasErrors('role');
        $this->assertEquals('admin', $admin->fresh()->role);
    }

    public function test_admin_cannot_delete_last_admin()
    {
        $admin = User::factory()->create(['role' => 'admin']);
        // No other admins exist
        
        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin));
        
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
