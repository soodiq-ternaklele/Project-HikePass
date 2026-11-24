<?php

namespace Database\Seeders;

use App\Models\Jalur;
use Illuminate\Database\Seeder;

/**
 * Data awal jalur pendakian HikePass.
 */
class JalurSeeder extends Seeder
{
    public function run(): void
    {
        $jalurs = [
            [
                'nama' => 'Ranu Pane',
                'gunung' => 'Gunung Semeru',
                'kuota' => 60,
                'terpakai' => 41,
                'harga' => 35000,
                'status' => 'Open',
                'deskripsi' => 'Pendakian via Ranu Pane dengan titik pendaftaran di Pos Ranu Pane. Wajib membawa surat keterangan sehat dan mengikuti briefing sebelum naik.',
            ],
            [
                'nama' => 'Patak Banteng',
                'gunung' => 'Gunung Prau',
                'kuota' => 80,
                'terpakai' => 52,
                'harga' => 25000,
                'status' => 'Open',
                'deskripsi' => 'Jalur favorit untuk pendakian singkat menuju puncak Prau. Kuota dibuka setiap hari dengan pendaftaran di basecamp Patak Banteng.',
            ],
            [
                'nama' => 'Sembalun',
                'gunung' => 'Gunung Rinjani',
                'kuota' => 40,
                'terpakai' => 38,
                'harga' => 75000,
                'status' => 'Open',
                'deskripsi' => 'Jalur Sembalun menuju Plawangan Sembalun dan Danau Segara Anak. Pendaki wajib didampingi guide terdaftar.',
            ],
            [
                'nama' => 'Cibodas',
                'gunung' => 'Gunung Gede',
                'kuota' => 50,
                'terpakai' => 50,
                'harga' => 30000,
                'status' => 'Closed',
                'deskripsi' => 'Jalur Cibodas ditutup sementara untuk pemulihan vegetasi. Pembukaan kembali diumumkan melalui halaman ini.',
            ],
        ];

        foreach ($jalurs as $jalur) {
            Jalur::updateOrCreate(
                ['nama' => $jalur['nama'], 'gunung' => $jalur['gunung']],
                $jalur,
            );
        }
    }
}
