<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Panduan extends Model
{
    protected $table = 'panduan';

    protected $fillable = [
        'judul',
        'isi',
        'gambar',
        'url_youtube',
        'urutan',
        'aktif',
    ];

    protected function casts(): array
    {
        return [
            'urutan' => 'integer',
            'aktif' => 'boolean',
        ];
    }

    /**
     * Scope untuk panduan yang aktif dan diurutkan.
     */
    public function scopeAktifTerurut(Builder $query): Builder
    {
        return $query->where('aktif', true)->orderBy('urutan');
    }
}
