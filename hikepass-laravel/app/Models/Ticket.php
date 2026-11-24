<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Tiket pendakian HikePass.
 */
class Ticket extends Model
{
    /**
     * @var list<string>
     */
    protected $fillable = [
        'kode',
        'nama_pendaki',
        'gunung',
        'jalur',
        'tanggal',
        'jumlah_pendaki',
        'harga',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'jumlah_pendaki' => 'integer',
            'harga' => 'integer',
        ];
    }
}
