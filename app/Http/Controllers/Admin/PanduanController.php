<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PanduanRequest;
use App\Models\Panduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PanduanController extends Controller
{
    public function index(): View
    {
        $daftarPanduan = Panduan::orderBy('urutan')->get();

        return view('admin.panduan.index', compact('daftarPanduan'));
    }

    public function create(): View
    {
        return view('admin.panduan.create');
    }

    public function store(PanduanRequest $request): RedirectResponse
    {
        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $this->simpanGambar($request->file('gambar'));
        }

        $urlYoutube = $request->filled('url_youtube')
            ? $this->bersihkanUrlYoutube($request->validated('url_youtube'))
            : null;

        $urutanMaksimal = (int) Panduan::max('urutan');

        Panduan::create([
            'judul' => $request->validated('judul'),
            'isi' => $request->validated('isi'),
            'gambar' => $gambarPath,
            'url_youtube' => $urlYoutube,
            'urutan' => $urutanMaksimal + 1,
            'aktif' => $request->boolean('aktif', true),
        ]);

        return redirect()->route('admin.panduan.index')->with('sukses', 'Langkah panduan berhasil ditambahkan.');
    }

    public function edit(Panduan $panduan): View
    {
        return view('admin.panduan.edit', compact('panduan'));
    }

    public function update(PanduanRequest $request, Panduan $panduan): RedirectResponse
    {
        $gambarPath = $panduan->gambar;

        if ($request->boolean('hapus_gambar') && ! $request->hasFile('gambar')) {
            $this->hapusGambarLama($panduan->gambar);
            $gambarPath = null;
        }

        if ($request->hasFile('gambar')) {
            $this->hapusGambarLama($panduan->gambar);
            $gambarPath = $this->simpanGambar($request->file('gambar'));
        }

        $urlYoutube = $request->filled('url_youtube')
            ? $this->bersihkanUrlYoutube($request->validated('url_youtube'))
            : null;

        $panduan->update([
            'judul' => $request->validated('judul'),
            'isi' => $request->validated('isi'),
            'gambar' => $gambarPath,
            'url_youtube' => $urlYoutube,
            'aktif' => $request->boolean('aktif'),
        ]);

        return redirect()->route('admin.panduan.index')->with('sukses', 'Langkah panduan berhasil diperbarui.');
    }

    public function destroy(Panduan $panduan): RedirectResponse
    {
        $this->hapusGambarLama($panduan->gambar);

        $urutanDihapus = $panduan->urutan;
        $panduan->delete();

        Panduan::where('urutan', '>', $urutanDihapus)->decrement('urutan');

        return redirect()->route('admin.panduan.index')->with('sukses', 'Langkah panduan berhasil dihapus.');
    }

    public function toggle(Panduan $panduan): RedirectResponse
    {
        $panduan->update(['aktif' => ! $panduan->aktif]);

        return back()->with('sukses', 'Status tayang panduan diperbarui.');
    }

    public function naikkanUrutan(Panduan $panduan): RedirectResponse
    {
        if ($panduan->urutan <= 1) {
            return back();
        }

        $sebelumnya = Panduan::where('urutan', $panduan->urutan - 1)->first();
        if ($sebelumnya) {
            DB::transaction(function () use ($panduan, $sebelumnya) {
                $targetUrutan = $panduan->urutan - 1;
                $urutanAsal = $panduan->urutan;
                $panduan->update(['urutan' => $targetUrutan]);
                $sebelumnya->update(['urutan' => $urutanAsal]);
            });
        }

        return back()->with('sukses', 'Urutan panduan dinaikkan.');
    }

    public function turunkanUrutan(Panduan $panduan): RedirectResponse
    {
        $maksimal = (int) Panduan::max('urutan');
        if ($panduan->urutan >= $maksimal) {
            return back();
        }

        $sesudahnya = Panduan::where('urutan', $panduan->urutan + 1)->first();
        if ($sesudahnya) {
            DB::transaction(function () use ($panduan, $sesudahnya) {
                $targetUrutan = $panduan->urutan + 1;
                $urutanAsal = $panduan->urutan;
                $panduan->update(['urutan' => $targetUrutan]);
                $sesudahnya->update(['urutan' => $urutanAsal]);
            });
        }

        return back()->with('sukses', 'Urutan panduan diturunkan.');
    }

    /**
     * Simpan screenshot ke public/unggahan/ dengan nama acak aman.
     */
    protected function simpanGambar(UploadedFile $berkas): string
    {
        $folder = public_path('unggahan');
        if (! File::isDirectory($folder)) {
            File::makeDirectory($folder, 0755, true);
        }

        $ekstensi = $berkas->getClientOriginalExtension() ?: 'png';
        $namaBerkas = 'panduan_'.Str::random(20).'.'.$ekstensi;
        $berkas->move($folder, $namaBerkas);

        return 'unggahan/'.$namaBerkas;
    }

    protected function hapusGambarLama(?string $path): void
    {
        if ($path && File::exists(public_path($path))) {
            File::delete(public_path($path));
        }
    }

    protected function bersihkanUrlYoutube(string $url): string
    {
        if (preg_match('/^(https?:\/\/)?(www\.)?(youtube\.com\/(watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $url, $cocok)) {
            $videoId = $cocok[5];

            return "https://www.youtube-nocookie.com/embed/{$videoId}?rel=0";
        }

        return $url;
    }
}
