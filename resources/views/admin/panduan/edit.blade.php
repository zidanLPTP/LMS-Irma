<x-layouts.admin judul="Ubah Langkah Panduan">
    <div class="max-w-2xl mx-auto space-y-6">
        <div>
            <a href="{{ route('admin.panduan.index') }}" class="text-xs font-bold text-green-700 hover:underline mb-1 inline-block">
                &larr; Kembali ke Daftar Panduan
            </a>
            <h1 class="text-2xl font-extrabold text-ink">Ubah Langkah Panduan</h1>
            <p class="text-sm text-muted mt-1">Perbarui teks, gambar screenshot, atau video tutorial panduan.</p>
        </div>

        @if ($errors->any())
            <x-pita-info tipe="galat">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-pita-info>
        @endif

        <x-kartu class="p-6">
            <form method="POST" action="{{ route('admin.panduan.update', $panduan) }}" enctype="multipart/form-data" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="judul" class="block text-sm font-bold text-ink mb-1">Judul Langkah Panduan</label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul', $panduan->judul) }}" required
                        class="w-full rounded-xl border border-border px-3.5 py-2.5 text-ink bg-white focus:outline-none focus:ring-2 focus:ring-green-700 text-sm">
                </div>

                <div>
                    <label for="isi" class="block text-sm font-bold text-ink mb-1">Isi Penjelasan</label>
                    <textarea id="isi" name="isi" rows="4" required
                        class="w-full rounded-xl border border-border px-3.5 py-2.5 text-ink bg-white focus:outline-none focus:ring-2 focus:ring-green-700 text-sm">{{ old('isi', $panduan->isi) }}</textarea>
                </div>

                <div class="space-y-2">
                    <label for="gambar" class="block text-sm font-bold text-ink">Ganti Screenshot <span class="font-normal text-muted">(Opsional)</span></label>
                    @if ($panduan->gambar)
                        <div class="p-3 rounded-xl bg-surface border border-border space-y-2">
                            <img src="{{ asset($panduan->gambar) }}" alt="Screenshot {{ $panduan->judul }}" class="max-h-48 rounded-lg border border-border object-contain bg-white">
                            <label class="inline-flex items-center gap-2 text-xs font-bold text-danger cursor-pointer">
                                <input type="checkbox" name="hapus_gambar" value="1" class="rounded text-danger focus:ring-danger">
                                <span>Hapus screenshot saat ini</span>
                            </label>
                        </div>
                    @endif
                    <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp"
                        class="w-full text-sm text-muted file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-green-100 file:text-green-700 hover:file:bg-green-200 cursor-pointer">
                    <p class="text-xs text-muted">Format JPG, PNG, atau WEBP (maksimal 2 MB).</p>
                </div>

                <div>
                    <label for="url_youtube" class="block text-sm font-bold text-ink mb-1">Tautan Video Tutorial YouTube <span class="font-normal text-muted">(Opsional)</span></label>
                    <input type="url" id="url_youtube" name="url_youtube" value="{{ old('url_youtube', $panduan->url_youtube) }}" placeholder="https://www.youtube.com/watch?v=xxxxxx"
                        class="w-full rounded-xl border border-border px-3.5 py-2.5 text-ink bg-white focus:outline-none focus:ring-2 focus:ring-sky-700 text-sm">
                </div>

                <label class="inline-flex items-center gap-2 cursor-pointer pt-1">
                    <input type="checkbox" name="aktif" value="1" {{ old('aktif', $panduan->aktif) ? 'checked' : '' }} class="rounded text-green-700 focus:ring-green-700">
                    <span class="text-sm font-bold text-ink">Tampilkan ke Siswa</span>
                </label>

                <div class="pt-4 flex items-center justify-end gap-3 border-t border-border">
                    <x-tombol tipe="garis" href="{{ route('admin.panduan.index') }}">Batal</x-tombol>
                    <x-tombol tipe="utama" type="submit">Perbarui Panduan</x-tombol>
                </div>
            </form>
        </x-kartu>
    </div>
</x-layouts.admin>
