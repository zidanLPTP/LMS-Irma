<?php

namespace Tests\Feature;

use App\Models\Panduan;
use App\Models\User;
use Database\Seeders\PengaturanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class PanduanTest extends TestCase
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

    public function test_admin_dapat_menambah_mengubah_dan_menghapus_panduan_dengan_screenshot_dan_youtube(): void
    {
        $gambar = UploadedFile::fake()->image('langkah1.png', 800, 600);

        $this->actingAs($this->admin)->post(route('admin.panduan.store'), [
            'judul' => 'Cara Memulai Belajar',
            'isi' => 'Buka halaman Beranda lalu klik Mulai Belajar pada bab yang terbuka.',
            'gambar' => $gambar,
            'url_youtube' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'aktif' => '1',
        ])->assertRedirect(route('admin.panduan.index'));

        $panduan = Panduan::first();
        $this->assertNotNull($panduan);
        $this->assertEquals('Cara Memulai Belajar', $panduan->judul);
        $this->assertNotNull($panduan->gambar);
        $this->assertTrue(File::exists(public_path($panduan->gambar)));
        $this->assertEquals('https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ?rel=0', $panduan->url_youtube);
        $this->assertTrue($panduan->aktif);

        // Hapus panduan -> file screenshot ikut terhapus
        $pathGambar = public_path($panduan->gambar);
        $this->actingAs($this->admin)->delete(route('admin.panduan.destroy', $panduan))
            ->assertRedirect(route('admin.panduan.index'));

        $this->assertDatabaseCount('panduan', 0);
        $this->assertFalse(File::exists($pathGambar));
    }

    public function test_tamu_tidak_dapat_mengakses_panduan_dan_siswa_hanya_melihat_yang_aktif(): void
    {
        $this->get(route('siswa.panduan.index'))->assertRedirect(route('masuk'));

        Panduan::create([
            'judul' => 'Panduan Aktif',
            'isi' => 'Ini tampil untuk siswa.',
            'urutan' => 1,
            'aktif' => true,
        ]);

        Panduan::create([
            'judul' => 'Panduan Nonaktif',
            'isi' => 'Ini disembunyikan.',
            'urutan' => 2,
            'aktif' => false,
        ]);

        $res = $this->actingAs($this->siswa)->get(route('siswa.panduan.index'));
        $res->assertOk();
        $res->assertSee('Panduan Aktif');
        $res->assertDontSee('Panduan Nonaktif');
    }

    public function test_menu_dan_rute_pengumuman_sudah_dinonaktifkan(): void
    {
        $resBeranda = $this->actingAs($this->siswa)->get(route('siswa.beranda'));
        $resBeranda->assertOk();
        $resBeranda->assertSee('Panduan');
        $resBeranda->assertDontSee('/siswa/pengumuman');

        $this->actingAs($this->siswa)->get('/siswa/pengumuman')->assertNotFound();
        $this->actingAs($this->admin)->get('/admin/pengumuman')->assertNotFound();
    }
}
