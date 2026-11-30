<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayananAuthIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_mahasiswa_login_uses_layanan_guard_and_does_not_block_admin_panel(): void
    {
        $mahasiswa = User::factory()->create([
            'npm'         => '217002099',
            'email'       => 'mhs@student.unsil.ac.id',
            'role'        => User::ROLE_MAHASISWA,
            'password'    => 'rahasia123',
            'is_active'   => true,
            'is_verified' => true,
        ]);

        $response = $this->post(route('layanan.login'), [
            'login' => '217002099',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect('https://s.id/Tugas-akhir-TSipil');
        $this->assertAuthenticatedAs($mahasiswa, 'layanan');
        $this->assertGuest('web');

        // Admin panel login and panel redirect must stay accessible (never 403).
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public function test_exiting_layanan_auto_logs_out_layanan_without_touching_admin_session(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@unsil.ac.id',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $mahasiswa = User::factory()->create([
            'npm'         => '217002088',
            'email'       => 'mhs2@student.unsil.ac.id',
            'role'        => User::ROLE_MAHASISWA,
            'password'    => 'rahasia123',
            'is_active'   => true,
            'is_verified' => true,
        ]);

        $this->actingAs($admin, 'web');

        $this->post(route('layanan.login'), [
            'login' => '217002088',
            'password' => 'rahasia123',
        ])->assertRedirect('https://s.id/Tugas-akhir-TSipil');

        $this->assertAuthenticatedAs($admin, 'web');
        $this->assertAuthenticatedAs($mahasiswa, 'layanan');

        // Returning to public website triggers auto-logout ONLY on layanan guard.
        $this->get('/')->assertOk();

        $this->assertGuest('layanan');
        $this->assertAuthenticatedAs($admin, 'web');

        // Admin panel stays accessible.
        $this->get('/admin')->assertOk();
    }

    public function test_manual_layanan_logout_keeps_admin_session_and_stale_mahasiswa_on_web_guard_is_cleared(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'is_active' => true,
        ]);

        $mahasiswa = User::factory()->create([
            'npm' => '217002077',
            'role' => User::ROLE_MAHASISWA,
            'password' => 'rahasia123',
            'is_active' => true,
        ]);

        $this->actingAs($admin, 'web')
            ->actingAs($mahasiswa, 'layanan');

        $this->post(route('layanan.logout'))
            ->assertRedirect(route('layanan'));

        $this->assertGuest('layanan');
        $this->assertAuthenticatedAs($admin, 'web');

        // Simulate legacy stale mahasiswa user stuck on 'web' guard.
        $this->actingAs($mahasiswa, 'web');

        $this->get('/admin')->assertRedirect('/admin/login');
        $this->assertGuest('web');
        $this->get('/admin/login')->assertOk();
    }

    public function test_admin_cannot_log_in_through_student_layanan_portal(): void
    {
        User::factory()->create([
            'email' => 'admin@unsil.ac.id',
            'role' => User::ROLE_ADMIN,
            'password' => 'admin12345',
            'is_active' => true,
        ]);

        $this->post(route('layanan.login'), [
            'login' => 'admin@unsil.ac.id',
            'password' => 'admin12345',
        ])->assertRedirect();

        $this->assertGuest('layanan');
    }
}
