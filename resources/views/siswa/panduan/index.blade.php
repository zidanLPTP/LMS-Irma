<x-layouts.siswa judul="Panduan Penggunaan Web">
    <div class="space-y-6">
        <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl border border-green-200/80 p-6 sm:p-8 space-y-2">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-ink tracking-tight">
                Panduan Penggunaan Website
            </h1>
            <p class="text-sm text-muted max-w-2xl leading-relaxed">
                Ikuti panduan singkat di bawah ini untuk memahami cara mempelajari materi, mengerjakan kuis, dan menuntaskan seluruh tahapan belajar.
            </p>
        </div>

        @if ($daftarPanduan->isEmpty())
            <x-kartu class="p-10 text-center space-y-3">
                <div class="w-14 h-14 rounded-full bg-green-50 text-green-700 flex items-center justify-center mx-auto">
                    <x-ikon nama="book-open" ukuran="28" />
                </div>
                <h3 class="text-base font-bold text-ink">Panduan Belum Tersedia</h3>
                <p class="text-xs text-muted max-w-md mx-auto">
                    Guru belum menambahkan langkah panduan penggunaan website saat ini.
                </p>
                <div class="pt-2">
                    <x-tombol tipe="garis" href="{{ route('siswa.beranda') }}" class="text-xs">
                        Kembali ke Beranda
                    </x-tombol>
                </div>
            </x-kartu>
        @else
            <div class="space-y-5">
                @foreach ($daftarPanduan as $index => $panduan)
                    <x-kartu class="p-5 sm:p-6 bg-white border border-border space-y-4">
                        <div class="flex items-start gap-3.5">
                            <div class="w-9 h-9 rounded-xl bg-green-100 text-green-800 font-extrabold text-sm flex items-center justify-center shrink-0">
                                {{ $index + 1 }}
                            </div>
                            <div class="space-y-1.5 flex-1 min-w-0">
                                <h2 class="text-base sm:text-lg font-extrabold text-ink leading-snug">
                                    {{ $panduan->judul }}
                                </h2>
                                <p class="text-sm text-muted leading-relaxed whitespace-pre-line">
                                    {{ $panduan->isi }}
                                </p>
                            </div>
                        </div>

                        @if ($panduan->gambar)
                            <div class="rounded-xl overflow-hidden border border-border bg-surface/40 p-2 sm:p-3">
                                <img src="{{ asset($panduan->gambar) }}"
                                     alt="Panduan: {{ $panduan->judul }}"
                                     loading="lazy"
                                     class="w-full max-h-[480px] object-contain rounded-lg bg-white mx-auto">
                            </div>
                        @endif

                        @if ($panduan->url_youtube)
                            <div class="overflow-hidden bg-black rounded-xl border border-border">
                                <div class="relative w-full pb-[56.25%] h-0">
                                    <iframe
                                        src="{{ $panduan->url_youtube }}"
                                        title="Video Tutorial: {{ $panduan->judul }}"
                                        loading="lazy"
                                        class="absolute top-0 left-0 w-full h-full border-0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen>
                                    </iframe>
                                </div>
                            </div>
                        @endif
                    </x-kartu>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.siswa>
