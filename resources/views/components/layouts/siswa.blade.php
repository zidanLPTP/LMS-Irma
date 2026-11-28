<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-bg">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $judul ?? 'BioSTEMX' }} — Pembelajaran Biologi</title>

    <!-- Favicon & Icon Web BioSTEMX -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <!-- Font Nunito dari Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/detak-jantung.js'])
</head>
<body class="h-full font-sans text-ink antialiased bg-bg flex flex-col"
    data-url-detak="{{ route('siswa.detak') }}"
    data-interval-detak="{{ config('lms.interval_detak_detik', 45) }}"
    data-batas-diam="{{ config('lms.batas_diam_detik', 1800) }}">
    <!-- Bilah Atas Siswa: Bersih & Responsif (Laptop & Mobile) -->
    <header class="bg-white border-b border-border sticky top-0 z-30">
        <div class="max-w-[1100px] mx-auto px-4 h-16 flex items-center justify-between gap-3">
            @php
                $namaSitusApp = \App\Models\Pengaturan::ambil('nama_situs', config('app.name', 'BioSTEMX'));
                $logoSitusApp = \App\Models\Pengaturan::ambil('logo_situs', 'gambar/logo_biostemx.png');
                $jumlahNotifikasiBelumDibaca = auth()->user()->notifikasi()->whereNull('dibaca_pada')->count();
            @endphp

            <!-- Kiri: Logo + Navigasi Utama Laptop -->
            <div class="flex items-center gap-4 lg:gap-5 min-w-0">
                <a href="{{ route('siswa.beranda') }}" class="flex items-center gap-2 text-green-700 font-extrabold text-base sm:text-lg shrink-0">
                    @if ($logoSitusApp && file_exists(public_path($logoSitusApp)))
                        <img src="{{ asset($logoSitusApp) }}" alt="{{ $namaSitusApp }}" width="156" height="36" class="h-8 sm:h-9 w-auto max-w-[120px] sm:max-w-[144px] object-contain">
                    @else
                        <x-ikon nama="leaf" ukuran="22" kelas="text-green-700" />
                        <span>{{ $namaSitusApp }}</span>
                    @endif
                </a>

                <!-- Navigasi Desktop / Laptop (>= 1024px) -->
                <nav class="hidden lg:flex items-center gap-1">
                    <a href="{{ route('siswa.beranda') }}"
                        class="px-2.5 py-2 rounded-xl text-[13px] font-bold flex items-center gap-1.5 whitespace-nowrap transition-colors {{ request()->routeIs('siswa.beranda') ? 'bg-green-100 text-green-800' : 'text-muted hover:text-ink hover:bg-surface' }}">
                        <x-ikon nama="house" ukuran="16" />
                        <span>Beranda</span>
                    </a>
                    <a href="{{ route('siswa.game-edukasi.index') }}"
                        class="px-2.5 py-2 rounded-xl text-[13px] font-bold flex items-center gap-1.5 whitespace-nowrap transition-colors {{ request()->routeIs('siswa.game-edukasi.*') ? 'bg-green-100 text-green-800' : 'text-muted hover:text-ink hover:bg-surface' }}">
                        <x-ikon nama="gamepad-2" ukuran="16" />
                        <span>Game Edukasi</span>
                    </a>
                    <a href="{{ route('siswa.praktikalitas.index') }}"
                        class="px-2.5 py-2 rounded-xl text-[13px] font-bold flex items-center gap-1.5 whitespace-nowrap transition-colors {{ request()->routeIs('siswa.praktikalitas.*') ? 'bg-green-100 text-green-800' : 'text-muted hover:text-ink hover:bg-surface' }}">
                        <x-ikon nama="clipboard-check" ukuran="16" />
                        <span>Praktikalitas</span>
                    </a>
                    <a href="{{ route('siswa.nilai.index') }}"
                        class="px-2.5 py-2 rounded-xl text-[13px] font-bold flex items-center gap-1.5 whitespace-nowrap transition-colors {{ request()->routeIs('siswa.nilai.*') ? 'bg-green-100 text-green-800' : 'text-muted hover:text-ink hover:bg-surface' }}">
                        <x-ikon nama="award" ukuran="16" />
                        <span>Nilai Saya</span>
                    </a>
                    <a href="{{ route('siswa.pengumuman.index') }}"
                        class="px-2.5 py-2 rounded-xl text-[13px] font-bold flex items-center gap-1.5 whitespace-nowrap transition-colors {{ request()->routeIs('siswa.pengumuman.*') ? 'bg-green-100 text-green-800' : 'text-muted hover:text-ink hover:bg-surface' }}">
                        <x-ikon nama="megaphone" ukuran="16" />
                        <span>Pengumuman</span>
                    </a>
                </nav>
            </div>

            <!-- Kanan: Notifikasi, Profil Siswa & Tombol Keluar (Selalu muat tanpa scroll samping) -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <!-- Ikon Lonceng Notifikasi Lucide -->
                <a href="{{ route('siswa.notifikasi.index') }}" class="relative p-2 rounded-xl text-ink hover:bg-surface transition-colors" aria-label="Notifikasi">
                    <x-ikon nama="bell" ukuran="18" kelas="text-ink" />
                    @if ($jumlahNotifikasiBelumDibaca > 0)
                        <span class="absolute top-1 right-1 inline-flex items-center justify-center min-w-[16px] h-[16px] px-1 text-[9px] font-black leading-none text-white bg-rose-600 rounded-full">
                            {{ $jumlahNotifikasiBelumDibaca > 99 ? '99+' : $jumlahNotifikasiBelumDibaca }}
                        </span>
                    @endif
                </a>

                <!-- Info Siswa + Akses Profil di Laptop -->
                <a href="{{ route('siswa.profil.edit') }}"
                   class="hidden sm:flex items-center gap-2 px-2.5 py-1.5 rounded-xl transition-colors {{ request()->routeIs('siswa.profil.*') ? 'bg-green-100 text-green-800' : 'hover:bg-surface text-ink' }}"
                   title="Lihat & Ubah Profil">
                    <div class="text-right max-w-[150px]">
                        <span class="block text-xs font-extrabold leading-tight truncate">
                            {{ auth()->user()->nama_lengkap }}
                        </span>
                        <span class="block text-[11px] text-muted font-bold truncate">
                            Profil &bull; {{ auth()->user()->kelas ?? 'Siswa' }}
                        </span>
                    </div>
                </a>

                <form method="POST" action="{{ route('keluar') }}" class="inline">
                    @csrf
                    <x-tombol tipe="garis" class="!min-h-[34px] sm:!min-h-[36px] !px-2.5 sm:!px-3 !py-1 text-xs font-bold whitespace-nowrap">
                        <x-ikon nama="log-out" ukuran="14" />
                        <span>Keluar</span>
                    </x-tombol>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-[1100px] w-full mx-auto px-4 py-6 pb-24 lg:pb-6">
        @if (session('sukses'))
            <x-pita-info tipe="sukses" class="mb-5">
                {{ session('sukses') }}
            </x-pita-info>
        @endif

        @if (session('galat'))
            <x-pita-info tipe="galat" class="mb-5">
                {{ session('galat') }}
            </x-pita-info>
        @endif

        {{ $slot }}
    </main>

    <!-- Bilah Bawah Siswa di Layar HP & Tablet (< 1024px) -->
    <nav class="lg:hidden fixed bottom-0 left-0 right-0 bg-white border-t border-border z-30 px-1 py-1.5 flex items-center justify-around"
         style="padding-bottom: max(0.5rem, env(safe-area-inset-bottom));">
        <a href="{{ route('siswa.beranda') }}"
            class="flex flex-col items-center gap-1 text-[10px] font-bold py-1 px-1.5 rounded-xl {{ request()->routeIs('siswa.beranda') ? 'text-green-700' : 'text-muted hover:text-ink' }}">
            <x-ikon nama="house" ukuran="19" />
            <span>Beranda</span>
        </a>
        <a href="{{ route('siswa.game-edukasi.index') }}"
            class="flex flex-col items-center gap-1 text-[10px] font-bold py-1 px-1.5 rounded-xl {{ request()->routeIs('siswa.game-edukasi.*') ? 'text-green-700' : 'text-muted hover:text-ink' }}">
            <x-ikon nama="gamepad-2" ukuran="19" />
            <span>Game</span>
        </a>
        <a href="{{ route('siswa.praktikalitas.index') }}"
            class="flex flex-col items-center gap-1 text-[10px] font-bold py-1 px-1.5 rounded-xl {{ request()->routeIs('siswa.praktikalitas.*') ? 'text-green-700' : 'text-muted hover:text-ink' }}">
            <x-ikon nama="clipboard-check" ukuran="19" />
            <span>Praktikal</span>
        </a>
        <a href="{{ route('siswa.nilai.index') }}"
            class="flex flex-col items-center gap-1 text-[10px] font-bold py-1 px-1.5 rounded-xl {{ request()->routeIs('siswa.nilai.*') ? 'text-green-700' : 'text-muted hover:text-ink' }}">
            <x-ikon nama="award" ukuran="19" />
            <span>Nilai</span>
        </a>
        <a href="{{ route('siswa.profil.edit') }}"
            class="flex flex-col items-center gap-1 text-[10px] font-bold py-1 px-1.5 rounded-xl {{ request()->routeIs('siswa.profil.*') ? 'text-green-700' : 'text-muted hover:text-ink' }}">
            <x-ikon nama="user" ukuran="19" />
            <span>Profil</span>
        </a>
    </nav>

    <footer class="bg-white border-t border-border py-4 mt-auto hidden lg:block">
        <div class="max-w-[1100px] mx-auto px-4 text-center text-xs text-muted">
            &copy; {{ date('Y') }} {{ $namaSitusApp }}. Semua Hak Dilindungi.
        </div>
    </footer>
</body>
</html>
