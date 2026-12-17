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

    public function test_admin_can_log_in_through_layanan_portal_and_access_protected_pages(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Layanan',
            'email' => 'admin@unsil.ac.id',
            'role' => User::ROLE_ADMIN,
            'password' => 'admin12345',
            'is_active' => true,
        ]);

        $this->post(route('layanan.login'), [
            'login' => 'admin@unsil.ac.id',
            'password' => 'admin12345',
        ])->assertRedirect('https://s.id/Tugas-akhir-TSipil');

        $this->assertAuthenticatedAs($admin, 'layanan');

        $this->get('/jadwal-sidang-skripsi')
            ->assertOk()
            ->assertSee('Admin Layanan');
        $this->get('/seminar-proposal')
            ->assertOk()
            ->assertSee('Admin Layanan');
    }

    public function test_kp_and_skripsi_submenus_require_layanan_login_and_redirect_back(): void
    {
        // Alur Pengurusan KP, Dokumentasi KP & Alur Pengurusan Skripsi stay publicly accessible without login.
        $this->get('/alur-pengurusan-kerja-praktik')->assertOk();
        $this->get('/dokumentasi-kerja-praktik')->assertOk()->assertSee('Dokumentasi Kerja Praktik');
        $this->get('/alur-pengurusan-skripsi')->assertOk();

        $this->get('/daftar-kerja-praktik')->assertRedirect(route('administrasi', ['tab' => 'kp']));

        $protectedRoutes = [
            '/jadwal-sidang-skripsi' => 'Jadwal Sidang Skripsi',
            '/seminar-proposal' => 'Seminar Proposal',
            '/seminar-hasil' => 'Seminar Hasil',
            '/sidang-akhir' => 'Sidang Akhir',
        ];

        foreach ($protectedRoutes as $path => $expectedTitle) {
            $this->followingRedirects()
                ->get($path)
                ->assertOk()
                ->assertSee($expectedTitle)
                ->assertSee("Silakan masuk untuk mengakses {$expectedTitle}.")
                ->assertDontSee('Layanan Terpadu Teknik Sipil');
        }

        // Navigating away to home clears stale intended target so direct portal login shows Layanan Terpadu.
        $this->get('/')->assertOk();
        $this->get(route('layanan'))
            ->assertOk()
            ->assertSee('Layanan Terpadu Teknik Sipil');

        $mahasiswa = User::factory()->create([
            'name'        => 'Budi Santoso',
            'npm'         => '217002111',
            'email'       => 'budi@student.unsil.ac.id',
            'role'        => User::ROLE_MAHASISWA,
            'password'    => 'rahasia123',
            'is_active'   => true,
            'is_verified' => true,
        ]);

        // Request a protected page as guest, then log in with the Layanan Terpadu account.
        $this->get('/jadwal-sidang-skripsi')
            ->assertRedirect(route('layanan'));

        $this->post(route('layanan.login'), [
            'login' => '217002111',
            'password' => 'rahasia123',
        ])->assertRedirect(url('/jadwal-sidang-skripsi'));

        // Session stays active while browsing across all protected KP & Skripsi pages.
        foreach (array_keys($protectedRoutes) as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('Budi Santoso')
                ->assertSee('NPM 217002111');
        }

        $this->assertAuthenticatedAs($mahasiswa, 'layanan');

        // Logging out from a protected page keeps that page's context on the login screen.
        $this->followingRedirects()
            ->post(route('layanan.logout'), [
                'redirect_to' => url('/jadwal-sidang-skripsi'),
            ])
            ->assertOk()
            ->assertSee('Jadwal Sidang Skripsi')
            ->assertSee('Anda telah keluar dari sesi Jadwal Sidang Skripsi.')
            ->assertDontSee('Layanan Terpadu Teknik Sipil');

        $this->assertGuest('layanan');

        $this->post(route('layanan.login'), [
            'login' => '217002111',
            'password' => 'rahasia123',
        ])->assertRedirect(url('/jadwal-sidang-skripsi'));

        // Leaving KP/Skripsi pages to a public route logs out only the layanan guard.
        $this->get('/')->assertOk();
        $this->assertGuest('layanan');
    }

    public function test_unverified_or_inactive_accounts_cannot_bypass_guard_while_web_admin_can_access(): void
    {
        $unverified = User::factory()->create([
            'npm' => '217002112',
            'role' => User::ROLE_MAHASISWA,
            'is_active' => true,
            'is_verified' => false,
        ]);

        $inactive = User::factory()->create([
            'npm' => '217002113',
            'role' => User::ROLE_MAHASISWA,
            'is_active' => false,
            'is_verified' => true,
        ]);

        $admin = User::factory()->create([
            'name' => 'Kaprodi Web',
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->actingAs($unverified, 'layanan')
            ->get('/jadwal-sidang-skripsi')
            ->assertRedirect(route('layanan'));
        $this->assertGuest('layanan');

        $this->actingAs($inactive, 'layanan')
            ->get('/jadwal-sidang-skripsi')
            ->assertRedirect(route('layanan'));
        $this->assertGuest('layanan');

        $this->actingAs($admin, 'web')
            ->get('/seminar-proposal')
            ->assertOk()
            ->assertSee('Kaprodi Web');
        $this->assertAuthenticatedAs($admin, 'web');
    }

    public function test_administrasi_requires_admin_login_and_isolates_mahasiswa(): void
    {
        $mahasiswa = User::factory()->create([
            'email' => 'mhs-adm@student.unsil.ac.id',
            'npm' => '217002199',
            'role' => User::ROLE_MAHASISWA,
            'password' => 'rahasia123',
            'is_active' => true,
            'is_verified' => true,
        ]);

        $admin = User::factory()->create([
            'email' => 'admin-adm@unsil.ac.id',
            'role' => User::ROLE_ADMIN,
            'password' => 'admin12345',
            'is_active' => true,
        ]);

        $this->get('/administrasi')->assertRedirect(route('administrasi.login'));

        $this->post(route('administrasi.login.submit'), [
            'login' => 'mhs-adm@student.unsil.ac.id',
            'password' => 'rahasia123',
        ])->assertRedirect();
        $this->assertGuest('web');

        $this->actingAs($mahasiswa, 'layanan')
            ->get('/administrasi')
            ->assertRedirect(route('administrasi.login'));
        $this->assertGuest('web');

        $this->post(route('administrasi.login.submit'), [
            'login' => 'admin-adm@unsil.ac.id',
            'password' => 'admin12345',
        ])->assertRedirect(route('administrasi'));
        $this->assertAuthenticatedAs($admin, 'web');

        $this->get('/administrasi')->assertOk()->assertSee('Monitoring Skripsi');

        $this->post(route('administrasi.logout'))->assertRedirect(route('administrasi.login'));
        $this->assertGuest('web');
    }
}
