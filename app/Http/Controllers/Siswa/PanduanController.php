<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Panduan;
use Illuminate\View\View;

class PanduanController extends Controller
{
    /**
     * Tampilkan daftar panduan penggunaan website untuk siswa.
     */
    public function index(): View
    {
        $daftarPanduan = Panduan::aktifTerurut()->get();

        return view('siswa.panduan.index', compact('daftarPanduan'));
    }
}
