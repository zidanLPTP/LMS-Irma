<x-layouts.admin judul="Tambah Langkah Panduan">
    <div class="max-w-2xl mx-auto space-y-6">
        <div>
            <a href="{{ route('admin.panduan.index') }}" class="text-xs font-bold text-green-700 hover:underline mb-1 inline-block">
                &larr; Kembali ke Daftar Panduan
            </a>
            <h1 class="text-2xl font-extrabold text-ink">Tambah Langkah Panduan</h1>
            <p class="text-sm text-muted mt-1">Tuliskan petunjuk penggunaan website, dan tambahkan screenshot atau video tutorial YouTube bila ada.</p>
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
            <form method="POST" action="{{ route('admin.panduan.store') }}" enctype="multipart/form-data" class="space-y-4">
                @csrf

                <div>
                    <label for="judul" class="block text-sm font-bold text-ink mb-1">Judul Langkah Panduan</label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul') }}" required placeholder="Contoh: Cara Membuka Materi & Mengerjakan Kuis"
                        class="w-full rounded-xl border border-border px-3.5 py-2.5 text-ink bg-white focus:outline-none focus:ring-2 focus:ring-green-700 text-sm">
                </div>

                <div>
                    <label for="isi" class="block text-sm font-bold text-ink mb-1">Isi Penjelasan</label>
                    <textarea id="isi" name="isi" rows="4" required placeholder="Tuliskan langkah-langkah singkat yang mudah dipahami siswa..."
                        class="w-full rounded-xl border border-border px-3.5 py-2.5 text-ink bg-white focus:outline-none focus:ring-2 focus:ring-green-700 text-sm">{{ old('isi') }}</textarea>
                </div>

                <div>
                    <label for="gambar" class="block text-sm font-bold text-ink mb-1">Screenshot / Gambar Pendukung <span class="font-normal text-muted">(Opsional)</span></label>
                    <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg,image/webp"
                        class="w-full text-sm text-muted file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-green-100 file:text-green-700 hover:file:bg-green-200 cursor-pointer">
                    <p class="text-xs text-muted mt-1">Format JPG, PNG, atau WEBP (maksimal 2 MB).</p>
                </div>

                <div>
                    <label for="url_youtube" class="block text-sm font-bold text-ink mb-1">Tautan Video Tutorial YouTube <span class="font-normal text-muted">(Opsional)</span></label>
                    <input type="url" id="url_youtube" name="url_youtube" value="{{ old('url_youtube') }}" placeholder="https://www.youtube.com/watch?v=xxxxxx atau youtu.be/xxxxxx"
                        class="w-full rounded-xl border border-border px-3.5 py-2.5 text-ink bg-white focus:outline-none focus:ring-2 focus:ring-sky-700 text-sm">
                    <p class="text-xs text-muted mt-1">Kosongkan bila tidak menyertakan video tutorial.</p>
                </div>

                <label class="inline-flex items-center gap-2 cursor-pointer pt-1">
                    <input type="checkbox" name="aktif" value="1" {{ old('aktif', '1') ? 'checked' : '' }} class="rounded text-green-700 focus:ring-green-700">
                    <span class="text-sm font-bold text-ink">Tampilkan ke Siswa</span>
                </label>

                <div class="pt-4 flex items-center justify-end gap-3 border-t border-border">
                    <x-tombol tipe="garis" href="{{ route('admin.panduan.index') }}">Batal</x-tombol>
                    <x-tombol tipe="utama" type="submit">Simpan Panduan</x-tombol>
                </div>
            </form>
        </x-kartu>
    </div>
</x-layouts.admin>
