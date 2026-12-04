<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PanduanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'isi' => ['required', 'string', 'max:10000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'url_youtube' => [
                'nullable',
                'string',
                'url',
                'regex:/^(https?:\/\/)?(www\.)?(youtube\.com\/(watch\?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/',
            ],
            'hapus_gambar' => ['nullable', 'boolean'],
            'aktif' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'gambar.image' => 'Berkas screenshot harus berupa gambar yang valid.',
            'gambar.mimes' => 'Format gambar screenshot yang diizinkan: JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar screenshot maksimal 2 MB.',
            'url_youtube.regex' => 'Tautan video harus berupa URL YouTube yang valid (youtube.com atau youtu.be).',
        ];
    }
}
