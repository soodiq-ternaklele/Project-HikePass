<?php

namespace Database\Seeders;

use App\Models\Ticket;
use Illuminate\Database\Seeder;

/**
 * Data awal tiket pendakian HikePass.
 */
class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $tickets = [
            [
                'kode' => 'HKP-2290',
                'nama_pendaki' => 'Aris Setiawan',
                'gunung' => 'Gunung Semeru',
                'jalur' => 'Ranu Pane',
                'tanggal' => '2026-11-14',
                'jumlah_pendaki' => 1,
                'harga' => 25000,
                'status' => 'Selesai',
            ],
            [
                'kode' => 'HKP-3184',
                'nama_pendaki' => 'Aris Setiawan',
                'gunung' => 'Gunung Prau',
                'jalur' => 'Patak Banteng',
                'tanggal' => '2026-12-05',
                'jumlah_pendaki' => 1,
                'harga' => 20000,
                'status' => 'Aktif',
            ],
            [
                'kode' => 'HKP-5507',
                'nama_pendaki' => 'Aris Setiawan',
                'gunung' => 'Gunung Rinjani',
                'jalur' => 'Sembalun',
                'tanggal' => '2027-01-18',
                'jumlah_pendaki' => 1,
                'harga' => 50000,
                'status' => 'Aktif',
            ],
        ];

        foreach ($tickets as $ticket) {
            Ticket::updateOrCreate(
                ['kode' => $ticket['kode']],
                $ticket,
            );
        }
    }
}
