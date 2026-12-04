<?php

namespace Tests\Feature;

use App\Models\Bab;
use App\Models\Materi;
use App\Models\User;
use Database\Seeders\PengaturanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MateriH5pTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected User $siswa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PengaturanSeeder::class);

        $this->admin = User::factory()->create([
            'peran' => 'admin',
            'aktif' => true,
        ]);

        $this->siswa = User::factory()->create([
            'peran' => 'siswa',
            'aktif' => true,
        ]);
    }

    public function test_admin_dapat_menambah_materi_h5p_dari_url_dan_kode_iframe(): void
    {
        $bab = Bab::create(['judul' => 'Bab 1 Sel', 'urutan' => 1, 'status_terbit' => true]);

        // 1. Input berupa kode iframe utuh dari h5p.org
        $this->actingAs($this->admin)->post(route('admin.bab.materi.store', $bab), [
            'judul' => 'Simulasi Sel H5P',
            'tipe' => 'h5p',
            'url_h5p' => '<iframe src="https://h5p.org/h5p/embed/617" width="1090" height="698" frameborder="0" allowfullscreen="allowfullscreen"></iframe>',
        ])->assertRedirect(route('admin.bab.materi.index', $bab));

        $materi1 = Materi::where('judul', 'Simulasi Sel H5P')->first();
        $this->assertNotNull($materi1);
        $this->assertEquals('h5p', $materi1->tipe);
        $this->assertEquals('https://h5p.org/h5p/embed/617', $materi1->url_h5p);

        // 2. Input berupa URL halaman node h5p.org -> dinormalisasi ke /h5p/embed/{id}
        $this->actingAs($this->admin)->post(route('admin.bab.materi.store', $bab), [
            'judul' => 'Kuis Interaktif H5P',
            'tipe' => 'h5p',
            'url_h5p' => 'https://h5p.org/node/9988',
        ])->assertRedirect(route('admin.bab.materi.index', $bab));

        $materi2 = Materi::where('judul', 'Kuis Interaktif H5P')->first();
        $this->assertNotNull($materi2);
        $this->assertEquals('https://h5p.org/h5p/embed/9988', $materi2->url_h5p);
    }

    public function test_validasi_menolak_domain_non_h5p_dan_skrip_berbahaya(): void
    {
        $bab = Bab::create(['judul' => 'Bab 1 Sel', 'urutan' => 1, 'status_terbit' => true]);

        $this->actingAs($this->admin)->post(route('admin.bab.materi.store', $bab), [
            'judul' => 'Link Asing',
            'tipe' => 'h5p',
            'url_h5p' => 'https://situs-asing.example.com/embed/123',
        ])->assertSessionHasErrors('url_h5p');

        $this->actingAs($this->admin)->post(route('admin.bab.materi.store', $bab), [
            'judul' => 'Link XSS',
            'tipe' => 'h5p',
            'url_h5p' => '<iframe src="javascript:alert(1)"></iframe>',
        ])->assertSessionHasErrors('url_h5p');
    }

    public function test_siswa_dapat_melihat_embed_h5p_di_halaman_bab_dan_materi(): void
    {
        $bab = Bab::create(['judul' => 'Bab 1 Sel', 'urutan' => 1, 'status_terbit' => true]);
        $materi = Materi::create([
            'bab_id' => $bab->id,
            'judul' => 'Kartu Memori Organel',
            'tipe' => 'h5p',
            'url_h5p' => 'https://h5p.org/h5p/embed/617',
            'urutan' => 1,
        ]);

        // Cek daftar materi pada halaman bab siswa
        $resBab = $this->actingAs($this->siswa)->get(route('siswa.bab.show', $bab));
        $resBab->assertOk();
        $resBab->assertSee('Interaktif H5P');
        $resBab->assertSee('Kartu Memori Organel');

        // Cek halaman materi siswa & header CSP
        $resMateri = $this->actingAs($this->siswa)->get(route('siswa.bab.materi.show', [$bab, $materi]));
        $resMateri->assertOk();
        $resMateri->assertSee('https://h5p.org/h5p/embed/617');
        $resMateri->assertSee('Buka di Tab Baru');

        $csp = $resMateri->headers->get('Content-Security-Policy-Report-Only');
        $this->assertStringContainsString('https://h5p.org', (string) $csp);
    }
}
