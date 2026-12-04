<x-layouts.admin judul="Panduan Penggunaan Web">
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-ink">Panduan Penggunaan Web</h1>
                <p class="text-sm text-muted mt-1">Kelola langkah-langkah panduan, screenshot, dan video tutorial untuk membantu siswa belajar.</p>
            </div>
            <x-tombol tipe="utama" href="{{ route('admin.panduan.create') }}" class="w-full sm:w-auto">
                <x-ikon nama="plus" ukuran="18" />
                <span>Tambah Langkah Panduan</span>
            </x-tombol>
        </div>

        <x-kartu class="p-0 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-green-100 text-ink font-bold border-b border-border">
                        <tr>
                            <th class="px-4 py-3 text-center w-20">Urutan</th>
                            <th class="px-4 py-3">Judul &amp; Ringkasan</th>
                            <th class="px-4 py-3 text-center">Media</th>
                            <th class="px-4 py-3 text-center">Status</th>
                            <th class="px-4 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse ($daftarPanduan as $panduan)
                            <tr class="hover:bg-green-50 transition-colors">
                                <td class="px-4 py-3 text-center font-bold">
                                    <div class="flex items-center justify-center gap-1">
                                        <span>{{ $panduan->urutan }}</span>
                                        <div class="flex flex-col">
                                            @if ($panduan->urutan > 1)
                                                <form method="POST" action="{{ route('admin.panduan.naik', $panduan) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="p-0.5 text-muted hover:text-green-700 cursor-pointer" title="Naikkan Urutan">
                                                        <x-ikon nama="chevron-up" ukuran="14" />
                                                    </button>
                                                </form>
                                            @endif
                                            @if ($panduan->urutan < $daftarPanduan->count())
                                                <form method="POST" action="{{ route('admin.panduan.turun', $panduan) }}" class="inline">
                                                    @csrf
                                                    <button type="submit" class="p-0.5 text-muted hover:text-green-700 cursor-pointer" title="Turunkan Urutan">
                                                        <x-ikon nama="chevron-down" ukuran="14" />
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 max-w-md">
                                    <div class="font-bold text-ink">{{ $panduan->judul }}</div>
                                    <p class="text-xs text-muted line-clamp-2 mt-0.5">{{ $panduan->isi }}</p>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <div class="flex items-center justify-center gap-1.5 flex-wrap">
                                        @if ($panduan->gambar)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-green-100 text-green-800 border border-green-300">
                                                Screenshot
                                            </span>
                                        @endif
                                        @if ($panduan->url_youtube)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-sky-100 text-sky-700 border border-sky-300">
                                                Video YT
                                            </span>
                                        @endif
                                        @if (! $panduan->gambar && ! $panduan->url_youtube)
                                            <span class="text-xs text-muted">Teks saja</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <form method="POST" action="{{ route('admin.panduan.toggle', $panduan) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold cursor-pointer transition-colors {{ $panduan->aktif ? 'bg-green-100 text-green-800 hover:bg-green-200' : 'bg-surface text-muted border border-border hover:bg-gray-100' }}">
                                            <span>{{ $panduan->aktif ? 'Aktif' : 'Nonaktif' }}</span>
                                        </button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <x-tombol tipe="garis" href="{{ route('admin.panduan.edit', $panduan) }}" class="!min-h-[32px] !px-2.5 !py-1 text-xs">
                                            <x-ikon nama="pencil" ukuran="14" />
                                            <span>Ubah</span>
                                        </x-tombol>
                                        <form method="POST" action="{{ route('admin.panduan.destroy', $panduan) }}" data-konfirmasi="Apakah Anda yakin ingin menghapus langkah panduan ini?" data-konfirmasi-bahaya="true" data-konfirmasi-tombol="Ya, Hapus" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <x-tombol tipe="bahaya" class="!min-h-[32px] !px-2.5 !py-1 text-xs" type="submit">
                                                <x-ikon nama="trash-2" ukuran="14" />
                                                <span>Hapus</span>
                                            </x-tombol>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-8 text-center text-muted">
                                    Belum ada langkah panduan. Silakan tambahkan panduan teks, screenshot, atau video tutorial untuk siswa.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-kartu>
    </div>
</x-layouts.admin>
