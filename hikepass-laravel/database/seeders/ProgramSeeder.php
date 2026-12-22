<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

/**
 * Data awal program PresidentKu (Week 9-12).
 */
class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $programs = [
            [
                'nama' => 'Pendidikan',
                'deskripsi' => 'Program pendidikan dengan kurikulum modern untuk meningkatkan literasi digital.',
            ],
            [
                'nama' => 'Kesehatan',
                'deskripsi' => 'Pelayanan kesehatan dasar dan penyuluhan hidup sehat untuk masyarakat.',
            ],
            [
                'nama' => 'Lingkungan',
                'deskripsi' => 'Gerakan penghijauan dan pengelolaan sampah berkelanjutan di lingkungan sekitar.',
            ],
            [
                'nama' => 'Infrastruktur',
                'deskripsi' => 'Perbaikan fasilitas umum dan akses jalan untuk mendukung mobilitas warga.',
            ],
        ];

        foreach ($programs as $program) {
            Program::updateOrCreate(
                ['nama' => $program['nama']],
                $program,
            );
        }
    }
}
