<?php

namespace Tests\Feature;

use App\Models\Bab;
use App\Models\InstrumenPraktikalitas;
use App\Models\Kuis;
use App\Models\PercobaanKuis;
use App\Models\User;
use App\Services\BukaAksesService;
use Database\Seeders\PengaturanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PraktikalitasUrutanTest extends TestCase
{
    use RefreshDatabase;

    protected User $siswa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PengaturanSeeder::class);

        $this->siswa = User::factory()->create([
            'peran' => 'siswa',
            'aktif' => true,
        ]);
    }

    public function test_praktikalitas_terletak_di_bawah_posttest_dan_terkunci_sebelum_posttest_selesai(): void
    {
        $pretest = Kuis::create(['judul' => 'Pretest', 'tipe_kuis' => 'pretest']);
        $bab = Bab::create(['judul' => 'Bab 1 Sel', 'urutan' => 1, 'status_terbit' => true]);
        $posttest = Kuis::create(['judul' => 'Posttest', 'tipe_kuis' => 'posttest']);
        $instrumen = InstrumenPraktikalitas::create([
            'aspek' => 'Kemudahan',
            'pernyataan' => 'Website ini mudah digunakan.',
            'urutan' => 1,
        ]);

        // 1. Sebelum Posttest selesai -> di Beranda berada paling akhir (Langkah 4) dan berstatus terkunci
        $daftarLangkah = app(BukaAksesService::class)->daftarLangkahBelajar($this->siswa);
        $this->assertCount(4, $daftarLangkah);
        $this->assertEquals('posttest', $daftarLangkah[2]['tipe']);
        $this->assertEquals('praktikalitas', $daftarLangkah[3]['tipe']);
        $this->assertEquals('terkunci', $daftarLangkah[3]['status']);

        $resBeranda = $this->actingAs($this->siswa)->get(route('siswa.beranda'));
        $resBeranda->assertOk();
        $posisiPosttest = strpos($resBeranda->getContent(), 'Posttest');
        $posisiPraktikalitas = strpos($resBeranda->getContent(), 'Lembar Praktikalitas Media');
        $this->assertNotFalse($posisiPosttest);
        $this->assertNotFalse($posisiPraktikalitas);
        $this->assertGreaterThan($posisiPosttest, $posisiPraktikalitas);

        // Akses langsung ke halaman praktikalitas sebelum Posttest selesai -> tampil status terkunci
        $resTerkunci = $this->actingAs($this->siswa)->get(route('siswa.praktikalitas.index'));
        $resTerkunci->assertOk();
        $resTerkunci->assertSee('Lembar Praktikalitas Media Masih Terkunci');

        // Cegah bypass POST langsung
        $this->actingAs($this->siswa)->post(route('siswa.praktikalitas.store'), [
            'skor' => [$instrumen->id => 4],
        ])->assertRedirect(route('siswa.praktikalitas.index'))
            ->assertSessionHas('galat');

        // 2. Setelah Posttest selesai -> praktikalitas terbuka dan dapat diisi
        PercobaanKuis::create([
            'kuis_id' => $pretest->id,
            'user_id' => $this->siswa->id,
            'nomor_percobaan' => 1,
            'waktu_mulai' => now()->subMinutes(10),
            'waktu_selesai' => now()->subMinutes(9),
            'status_pengerjaan' => 'selesai',
            'dibatalkan' => false,
            'urutan_soal_teracak' => [],
        ]);
        PercobaanKuis::create([
            'kuis_id' => $posttest->id,
            'user_id' => $this->siswa->id,
            'nomor_percobaan' => 1,
            'waktu_mulai' => now()->subMinutes(5),
            'waktu_selesai' => now()->subMinutes(4),
            'status_pengerjaan' => 'selesai',
            'dibatalkan' => false,
            'urutan_soal_teracak' => [],
        ]);

        $daftarLangkahSesudah = app(BukaAksesService::class)->daftarLangkahBelajar($this->siswa);
        $this->assertEquals('terbuka', $daftarLangkahSesudah[3]['status']);

        $resTerbuka = $this->actingAs($this->siswa)->get(route('siswa.praktikalitas.index'));
        $resTerbuka->assertOk();
        $resTerbuka->assertSee('Website ini mudah digunakan.');

        // Kirim angket -> status menjadi selesai dan progres 100%
        $this->actingAs($this->siswa)->post(route('siswa.praktikalitas.store'), [
            'skor' => [$instrumen->id => 4],
            'saran' => 'Sangat membantu belajar.',
        ])->assertRedirect(route('siswa.praktikalitas.index'));

        $this->assertDatabaseHas('respon_praktikalitas', [
            'user_id' => $this->siswa->id,
            'instrumen_id' => $instrumen->id,
            'skor' => 4,
        ]);
    }
}
