<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;

class MateriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    /**
     * Ekstrak URL aman bila admin menempelkan kode <iframe> H5P utuh,
     * dan normalisasi tautan h5p.org/node/{id} menjadi tautan embed.
     */
    protected function prepareForValidation(): void
    {
        if ($this->input('tipe') === 'h5p' && $this->filled('url_h5p')) {
            $input = trim((string) $this->input('url_h5p'));

            if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $input, $cocok)) {
                $input = trim($cocok[1]);
            }

            if (preg_match('/^https?:\/\/(www\.)?h5p\.org\/node\/(\d+)/i', $input, $node)) {
                $input = 'https://h5p.org/h5p/embed/'.$node[2];
            } elseif (str_starts_with($input, 'http://h5p.org/')) {
                $input = 'https://'.substr($input, 7);
            }

            $this->merge(['url_h5p' => $input]);
        }
    }

    public function rules(): array
    {
        $batasUkuranKb = (int) config('lms.batas_maksimal_pdf_kb', 20480);
        $materiId = $this->route('materi') ? $this->route('materi')->id : null;

        $validasiHeaderPdf = function (string $attribute, mixed $value, \Closure $fail) {
            if ($value instanceof UploadedFile && $value->isValid()) {
                $realPath = $value->getRealPath();
                if ($realPath && file_exists($realPath)) {
                    $handle = fopen($realPath, 'rb');
                    if ($handle) {
                        $header = fread($handle, 5);
                        fclose($handle);
                        // Jika berkas memiliki isi dan tanda awalnya bukan %PDF-, tolak!
                        if ($header !== '%PDF-') {
                            $fail('Berkas yang diunggah bukan dokumen PDF yang valid (tanda awal berkas tidak sesuai).');
                        }
                    }
                }
            }
        };

        $aturanPdf = ['nullable', 'file', 'mimetypes:application/pdf', "max:{$batasUkuranKb}", $validasiHeaderPdf];
        if ($this->input('tipe') === 'pdf' && ! $materiId) {
            $aturanPdf = ['required', 'file', 'mimetypes:application/pdf', "max:{$batasUkuranKb}", $validasiHeaderPdf];
        }

        $aturanYoutube = ['nullable', 'string', 'url'];
        if ($this->input('tipe') === 'youtube') {
            $aturanYoutube = [
                'required',
                'string',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?(youtube\.com\/(watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/',
            ];
        }

        $aturanH5p = ['nullable', 'string', 'url', 'max:500'];
        if ($this->input('tipe') === 'h5p') {
            $aturanH5p = [
                'required',
                'string',
                'url',
                'max:500',
                'regex:/^https:\/\/([a-z0-9-]+\.)*h5p\.org\//i',
            ];
        }

        return [
            'judul' => ['required', 'string', 'max:255'],
            'tipe' => ['required', 'in:pdf,youtube,h5p'],
            'berkas_pdf' => $aturanPdf,
            'url_youtube' => $aturanYoutube,
            'url_h5p' => $aturanH5p,
        ];
    }

    public function messages(): array
    {
        return [
            'url_h5p.required' => 'Tautan atau kode embed H5P wajib diisi.',
            'url_h5p.url' => 'Tautan H5P tidak valid. Pastikan Anda menempelkan link atau kode <iframe> dari h5p.org.',
            'url_h5p.regex' => 'Tautan H5P harus berasal dari domain aman https://h5p.org/.',
        ];
    }
}
