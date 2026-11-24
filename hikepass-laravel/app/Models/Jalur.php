<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Jalur pendakian beserta kuota harian dan harga tiketnya.
 */
class Jalur extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'gunung',
        'kuota',
        'terpakai',
        'harga',
        'status',
        'deskripsi',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'kuota' => 'integer',
            'terpakai' => 'integer',
            'harga' => 'integer',
        ];
    }
}
