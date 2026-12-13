<?php

namespace Tests\Feature;

use App\Models\RekamMedis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RekamMedisWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Test',
            'username' => 'admin-test',
            'email' => 'admin-test@example.test',
            'password' => Hash::make('test-password-123'),
        ]);
    }

    private function loginAsAdmin(): User
    {
        $admin = $this->createAdmin();

        $this->post(route('admin.login.store'), [
            'username' => 'admin-test',
            'password' => 'test-password-123',
        ])->assertRedirect(route('admin.dashboard'));

        return $admin;
    }

    public function test_admin_routes_redirect_guest_to_backend_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/rekam-medis')->assertRedirect(route('admin.login'));
        $this->get('/admin/rekam-medis/create')->assertRedirect(route('admin.login'));
        $this->get('/admin/rekam-medis/export-pdf')->assertRedirect(route('admin.login'));
        $this->get('/login')->assertNotFound();
    }

    public function test_admin_can_login_and_logout_within_backend(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Backend Admin Login')
            ->assertSee('Medika Hospital')
            ->assertDontSee('Ingat sesi saya');

        $admin = $this->loginAsAdmin();

        $this->assertAuthenticatedAs($admin);
        $this->get('/admin')->assertOk()->assertSee('Dashboard');

        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_public_frontend_displays_data_without_exposing_admin_login(): void
    {
        $record = RekamMedis::create([
            'id_pasien' => 'PSN-101',
            'gambar' => 'images/pasien/psn-001.png',
            'nama_pasien' => 'Budi Santoso',
            'diagnosa' => 'Infeksi Saluran Pernapasan Akut',
            'dokter' => 'dr. Andi Pratama, Sp.PD',
            'tanggal_kunjungan' => now()->toDateString(),
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('PSN-101')
            ->assertSee('Budi Santoso')
            ->assertSee('dr. Andi Pratama, Sp.PD')
            ->assertDontSee('Login Admin')
            ->assertDontSee('/admin/login');

        $this->get(route('public.rekam-medis.show', $record))
            ->assertOk()
            ->assertSee('PSN-101')
            ->assertSee('Infeksi Saluran Pernapasan Akut')
            ->assertDontSee('Login Admin')
            ->assertDontSee('/admin/login');
    }

    public function test_admin_can_perform_full_crud_and_export_pdf(): void
    {
        $this->loginAsAdmin();
        Storage::fake('public');

        // Create form menampilkan dropdown dokter yang tersedia
        $this->get(route('admin.rekam-medis.create'))
            ->assertOk()
            ->assertSee('<select name="dokter" id="dokter"', false)
            ->assertSee('dr. Andi Pratama, Sp.PD')
            ->assertSee('dr. Hendra Kusuma, Sp.JP')
            ->assertSee('dr. Maya Sari, Sp.KK')
            ->assertSee('dr. Rina Kartika');

        // Create
        $this->post(route('admin.rekam-medis.store'), [
            'id_pasien' => 'PSN-TEST-01',
            'nama_pasien' => 'Pasien Uji',
            'diagnosa' => 'Pemeriksaan kesehatan umum',
            'dokter' => 'dr. Andi Pratama, Sp.PD',
            'tanggal_kunjungan' => now()->toDateString(),
            'gambar' => UploadedFile::fake()->image('pasien.jpg'),
        ])->assertRedirect(route('admin.rekam-medis.index'));

        $record = RekamMedis::where('id_pasien', 'PSN-TEST-01')->firstOrFail();
        $this->assertDatabaseHas('rekam_medis', ['nama_pasien' => 'Pasien Uji']);
        Storage::disk('public')->assertExists($record->gambar);

        // Read (index & show)
        $this->get(route('admin.rekam-medis.index'))
            ->assertOk()
            ->assertSee('PSN-TEST-01')
            ->assertSee('Pasien Uji');

        $this->get(route('admin.rekam-medis.show', $record))
            ->assertOk()
            ->assertSee('PSN-TEST-01')
            ->assertSee('Pemeriksaan kesehatan umum');

        // Edit form menampilkan dropdown dokter dengan dokter saat ini terpilih
        $this->get(route('admin.rekam-medis.edit', $record))
            ->assertOk()
            ->assertSee('<select name="dokter" id="dokter"', false)
            ->assertSee('dr. Andi Pratama, Sp.PD');

        // Update (menjaga gambar lama jika tidak upload gambar baru)
        $oldImagePath = $record->gambar;
        $this->put(route('admin.rekam-medis.update', $record), [
            'id_pasien' => 'PSN-TEST-01',
            'nama_pasien' => 'Pasien Uji Diperbarui',
            'diagnosa' => 'Kontrol lanjutan',
            'dokter' => 'dr. Hendra Kusuma, Sp.JP',
            'tanggal_kunjungan' => now()->toDateString(),
        ])->assertRedirect(route('admin.rekam-medis.index'));

        $record->refresh();
        $this->assertSame('Pasien Uji Diperbarui', $record->nama_pasien);
        $this->assertSame('dr. Hendra Kusuma, Sp.JP', $record->dokter);
        $this->assertSame($oldImagePath, $record->gambar);

        // Export PDF
        $this->get(route('admin.rekam-medis.pdf'))
            ->assertDownload('laporan-rekam-medis-pasien.pdf');

        // Export Excel/CSV sudah dihapus
        $this->get('/admin/rekam-medis/export-excel')
            ->assertNotFound();

        // Delete
        $this->delete(route('admin.rekam-medis.destroy', $record))
            ->assertRedirect(route('admin.rekam-medis.index'));

        $this->assertDatabaseMissing('rekam_medis', ['id_pasien' => 'PSN-TEST-01']);
        Storage::disk('public')->assertMissing($oldImagePath);
    }

    public function test_validation_rejects_empty_form_and_future_visit_date(): void
    {
        $this->loginAsAdmin();

        // Form kosong
        $this->from(route('admin.rekam-medis.create'))
            ->post(route('admin.rekam-medis.store'), [])
            ->assertRedirect(route('admin.rekam-medis.create'))
            ->assertSessionHasErrors([
                'id_pasien',
                'nama_pasien',
                'diagnosa',
                'dokter',
                'tanggal_kunjungan',
            ])
            ->assertSessionDoesntHaveErrors(['gambar']);

        // Tanggal kunjungan masa depan
        $this->from(route('admin.rekam-medis.create'))
            ->post(route('admin.rekam-medis.store'), [
                'id_pasien' => 'PSN-FUTURE',
                'nama_pasien' => 'Pasien Masa Depan',
                'diagnosa' => 'Cek kesehatan',
                'dokter' => 'dr. Andi Pratama, Sp.PD',
                'tanggal_kunjungan' => now()->addDay()->toDateString(),
            ])
            ->assertSessionHasErrors(['tanggal_kunjungan']);

        // Dokter di luar daftar pilihan yang tersedia ditolak
        Storage::fake('public');
        $this->from(route('admin.rekam-medis.create'))
            ->post(route('admin.rekam-medis.store'), [
                'id_pasien' => 'PSN-INVALID-DOC',
                'nama_pasien' => 'Pasien Uji',
                'diagnosa' => 'Cek kesehatan',
                'dokter' => 'dr. Tidak Terdaftar',
                'tanggal_kunjungan' => now()->toDateString(),
                'gambar' => UploadedFile::fake()->image('pasien.jpg'),
            ])
            ->assertSessionHasErrors(['dokter']);

        $this->assertDatabaseMissing('rekam_medis', ['id_pasien' => 'PSN-FUTURE']);
        $this->assertDatabaseMissing('rekam_medis', ['id_pasien' => 'PSN-INVALID-DOC']);
    }

    public function test_existing_doctors_in_database_are_included_in_dropdown_options(): void
    {
        $this->loginAsAdmin();

        RekamMedis::create([
            'id_pasien' => 'PSN-DOC-01',
            'gambar' => 'images/pasien/psn-001.png',
            'nama_pasien' => 'Pasien Lama',
            'diagnosa' => 'Pemeriksaan gigi',
            'dokter' => 'drg. Sinta Dewi',
            'tanggal_kunjungan' => now()->toDateString(),
        ]);

        $this->get(route('admin.rekam-medis.create'))
            ->assertOk()
            ->assertSee('drg. Sinta Dewi');
    }

    public function test_admin_can_create_patient_without_image_using_default_template_image(): void
    {
        $this->loginAsAdmin();

        $this->post(route('admin.rekam-medis.store'), [
            'id_pasien' => 'PSN-NOIMG-01',
            'nama_pasien' => 'Pasien Tanpa Foto',
            'diagnosa' => 'Kontrol rutin',
            'dokter' => 'dr. Rina Kartika',
            'tanggal_kunjungan' => now()->toDateString(),
        ])->assertRedirect(route('admin.rekam-medis.index'));

        $record = RekamMedis::where('id_pasien', 'PSN-NOIMG-01')->firstOrFail();
        $this->assertSame(RekamMedis::DEFAULT_GAMBAR, $record->gambar);

        // Pastikan hapus data pasien tidak menghapus file template gambar default
        $this->delete(route('admin.rekam-medis.destroy', $record))
            ->assertRedirect(route('admin.rekam-medis.index'));

        $this->assertFileExists(public_path(RekamMedis::DEFAULT_GAMBAR));
    }
}
