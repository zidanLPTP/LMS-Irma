<?php

namespace Tests\Feature;

use App\Models\Bab;
use App\Models\JawabanSiswa;
use App\Models\Kuis;
use App\Models\PercobaanKuis;
use App\Models\PilihanJawaban;
use App\Models\Soal;
use App\Models\User;
use Database\Seeders\PengaturanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewHasilKuisTest extends TestCase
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

    public function test_halaman_hasil_menampilkan_hanya_daftar_soal_salah_tanpa_bocor_kunci(): void
    {
        $bab = Bab::create(['judul' => 'Bab 1 Sel', 'urutan' => 1, 'status_terbit' => true]);
        $kuis = Kuis::create(['bab_id' => $bab->id, 'judul' => 'Kuis Bab 1', 'tipe_kuis' => 'kuis_bab']);

        // Soal 1: PG (akan dijawab BENAR)
        $soalBenar = Soal::create([
            'kuis_id' => $kuis->id,
            'tipe_soal' => 'pilihan_ganda',
            'pertanyaan' => 'Organel penghasil energi sel?',
            'bobot_poin' => 10,
            'urutan' => 1,
        ]);
        $opsi1Benar = PilihanJawaban::create(['soal_id' => $soalBenar->id, 'teks_pilihan' => 'Mitokondria', 'apakah_benar' => true, 'urutan' => 1]);
        PilihanJawaban::create(['soal_id' => $soalBenar->id, 'teks_pilihan' => 'Lisosom', 'apakah_benar' => false, 'urutan' => 2]);

        // Soal 2: PG (akan dijawab SALAH, punya umpan balik dari Irma)
        $soalPgSalah = Soal::create([
            'kuis_id' => $kuis->id,
            'tipe_soal' => 'pilihan_ganda',
            'pertanyaan' => 'Organel tempat sintesis protein?',
            'umpan_balik_salah' => 'Ingat materi sintesis protein pada Bab 1.',
            'bobot_poin' => 10,
            'urutan' => 2,
        ]);
        PilihanJawaban::create(['soal_id' => $soalPgSalah->id, 'teks_pilihan' => 'Ribosom Kunci Rahasia', 'apakah_benar' => true, 'urutan' => 1]);
        $opsi2Salah = PilihanJawaban::create(['soal_id' => $soalPgSalah->id, 'teks_pilihan' => 'Vakuola', 'apakah_benar' => false, 'urutan' => 2]);

        // Soal 3: Isian (akan dijawab SALAH)
        $soalIsianSalah = Soal::create([
            'kuis_id' => $kuis->id,
            'tipe_soal' => 'isian',
            'pertanyaan' => 'Proses pembelahan sel tubuh disebut?',
            'bobot_poin' => 10,
            'urutan' => 3,
        ]);
        PilihanJawaban::create(['soal_id' => $soalIsianSalah->id, 'teks_pilihan' => 'Mitosis Kunci Rahasia', 'apakah_benar' => true, 'urutan' => 1]);

        // Soal 4: Esai (tidak boleh masuk daftar salah)
        $soalEsai = Soal::create([
            'kuis_id' => $kuis->id,
            'tipe_soal' => 'esai',
            'pertanyaan' => 'Jelaskan perbedaan sel hewan dan tumbuhan!',
            'bobot_poin' => 20,
            'urutan' => 4,
        ]);

        $percobaan = PercobaanKuis::create([
            'kuis_id' => $kuis->id,
            'user_id' => $this->siswa->id,
            'nomor_percobaan' => 1,
            'waktu_mulai' => now()->subMinutes(5),
            'waktu_selesai' => now(),
            'status_pengerjaan' => 'selesai',
            'status_kelulusan' => 'belum_lulus',
            'nilai_otomatis' => 33.33,
            'esai_menunggu_nilai' => true,
            'urutan_soal_teracak' => [$soalBenar->id, $soalPgSalah->id, $soalIsianSalah->id, $soalEsai->id],
        ]);

        JawabanSiswa::create([
            'percobaan_kuis_id' => $percobaan->id,
            'soal_id' => $soalBenar->id,
            'pilihan_jawaban_id' => $opsi1Benar->id,
            'waktu_mulai_soal' => now()->subMinutes(4),
            'waktu_jawab' => now()->subMinutes(3),
            'poin_diperoleh' => 10,
        ]);

        JawabanSiswa::create([
            'percobaan_kuis_id' => $percobaan->id,
            'soal_id' => $soalPgSalah->id,
            'pilihan_jawaban_id' => $opsi2Salah->id,
            'waktu_mulai_soal' => now()->subMinutes(3),
            'waktu_jawab' => now()->subMinutes(2),
            'poin_diperoleh' => 0,
        ]);

        JawabanSiswa::create([
            'percobaan_kuis_id' => $percobaan->id,
            'soal_id' => $soalIsianSalah->id,
            'jawaban_teks' => 'Meiosis',
            'waktu_mulai_soal' => now()->subMinutes(2),
            'waktu_jawab' => now()->subMinutes(1),
            'poin_diperoleh' => 0,
        ]);

        JawabanSiswa::create([
            'percobaan_kuis_id' => $percobaan->id,
            'soal_id' => $soalEsai->id,
            'jawaban_teks' => 'Sel tumbuhan memiliki dinding sel.',
            'waktu_mulai_soal' => now()->subMinute(),
            'waktu_jawab' => now(),
            'poin_diperoleh' => 0,
        ]);

        $response = $this->actingAs($this->siswa)->get(route('siswa.percobaan.hasil', $percobaan));
        $response->assertOk();

        // Menampilkan jumlah soal salah (2 dari 3)
        $response->assertSee('Soal yang Belum Tepat (2 dari 3)');

        // Soal yang salah tampil beserta jawaban siswa, tanda Salah, dan umpan balik Irma langsung (tanpa prefix)
        $response->assertSee('Soal #2');
        $response->assertSee('Organel tempat sintesis protein?');
        $response->assertSee('Vakuola');
        $response->assertSee('Ingat materi sintesis protein pada Bab 1.');
        $response->assertDontSee('Penjelasan Guru:');

        $response->assertSee('Soal #3');
        $response->assertSee('Proses pembelahan sel tubuh disebut?');
        $response->assertSee('Meiosis');

        // Soal yang benar & esai tidak muncul di daftar soal salah
        $response->assertDontSee('Organel penghasil energi sel?');
        $response->assertDontSee('Jelaskan perbedaan sel hewan dan tumbuhan!');

        // Kunci jawaban tidak bocor di HTML
        $response->assertDontSee('Ribosom Kunci Rahasia');
        $response->assertDontSee('Mitosis Kunci Rahasia');
    }

    public function test_pretest_dan_posttest_juga_menampilkan_daftar_soal_salah_atau_pesan_semua_benar(): void
    {
        $pretest = Kuis::create(['judul' => 'Pretest Biologi', 'tipe_kuis' => 'pretest']);
        $soal1 = Soal::create([
            'kuis_id' => $pretest->id,
            'tipe_soal' => 'pilihan_ganda',
            'pertanyaan' => 'Soal pretest benar?',
            'bobot_poin' => 10,
            'urutan' => 1,
        ]);
        $opsiBenar = PilihanJawaban::create(['soal_id' => $soal1->id, 'teks_pilihan' => 'Benar', 'apakah_benar' => true, 'urutan' => 1]);

        $percobaanPretest = PercobaanKuis::create([
            'kuis_id' => $pretest->id,
            'user_id' => $this->siswa->id,
            'nomor_percobaan' => 1,
            'waktu_mulai' => now()->subMinutes(2),
            'waktu_selesai' => now(),
            'status_pengerjaan' => 'selesai',
            'nilai_otomatis' => 100,
            'nilai_akhir' => 100,
            'urutan_soal_teracak' => [$soal1->id],
        ]);

        JawabanSiswa::create([
            'percobaan_kuis_id' => $percobaanPretest->id,
            'soal_id' => $soal1->id,
            'pilihan_jawaban_id' => $opsiBenar->id,
            'waktu_mulai_soal' => now()->subMinute(),
            'waktu_jawab' => now(),
            'poin_diperoleh' => 10,
        ]);

        $resPretest = $this->actingAs($this->siswa)->get(route('siswa.percobaan.hasil', $percobaanPretest));
        $resPretest->assertOk();
        $resPretest->assertSee('Semua jawaban Pilihan Ganda & Isian Singkatmu sudah benar.');

        // Posttest dengan 1 soal salah
        $posttest = Kuis::create(['judul' => 'Posttest Biologi', 'tipe_kuis' => 'posttest']);
        $soalPost = Soal::create([
            'kuis_id' => $posttest->id,
            'tipe_soal' => 'isian',
            'pertanyaan' => 'Pertanyaan posttest salah?',
            'bobot_poin' => 10,
            'urutan' => 1,
        ]);
        PilihanJawaban::create(['soal_id' => $soalPost->id, 'teks_pilihan' => 'Kloroplas', 'apakah_benar' => true, 'urutan' => 1]);

        $percobaanPost = PercobaanKuis::create([
            'kuis_id' => $posttest->id,
            'user_id' => $this->siswa->id,
            'nomor_percobaan' => 1,
            'waktu_mulai' => now()->subMinutes(2),
            'waktu_selesai' => now(),
            'status_pengerjaan' => 'selesai',
            'nilai_otomatis' => 0,
            'nilai_akhir' => 0,
            'urutan_soal_teracak' => [$soalPost->id],
        ]);

        JawabanSiswa::create([
            'percobaan_kuis_id' => $percobaanPost->id,
            'soal_id' => $soalPost->id,
            'jawaban_teks' => 'Nukleus',
            'waktu_mulai_soal' => now()->subMinute(),
            'waktu_jawab' => now(),
            'poin_diperoleh' => 0,
        ]);

        $resPost = $this->actingAs($this->siswa)->get(route('siswa.percobaan.hasil', $percobaanPost));
        $resPost->assertOk();
        $resPost->assertSee('Soal yang Belum Tepat (1 dari 1)');
        $resPost->assertSee('Pertanyaan posttest salah?');
        $resPost->assertSee('Nukleus');
        $resPost->assertDontSee('Kloroplas');
    }

    public function test_admin_dapat_mengisi_dan_mengubah_umpan_balik_salah_saat_membuat_soal(): void
    {
        $admin = User::factory()->create(['peran' => 'admin', 'aktif' => true]);
        $bab = Bab::create(['judul' => 'Bab Uji', 'urutan' => 1, 'status_terbit' => true]);
        $kuis = Kuis::create(['bab_id' => $bab->id, 'judul' => 'Kuis Uji', 'tipe_kuis' => 'kuis_bab']);

        $this->actingAs($admin)->post(route('admin.kuis.soal.store', $kuis), [
            'tipe_soal' => 'pilihan_ganda',
            'pertanyaan' => 'Fungsi kloroplas?',
            'umpan_balik_salah' => 'Kloroplas berperan dalam fotosintesis pada tumbuhan.',
            'bobot_poin' => 10,
            'kunci_benar' => '0',
            'pilihan' => [
                ['teks' => 'Fotosintesis'],
                ['teks' => 'Respirasi'],
            ],
        ])->assertRedirect(route('admin.kuis.soal.index', $kuis));

        $soal = Soal::where('pertanyaan', 'Fungsi kloroplas?')->first();
        $this->assertNotNull($soal);
        $this->assertEquals('Kloroplas berperan dalam fotosintesis pada tumbuhan.', $soal->umpan_balik_salah);
    }
}
