<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    public function run()
    {
        // Menyiapkan beberapa data dummy
        $data = [
            [
                'nama'  => 'Andi Wijaya',
                'prodi' => 'Teknik Informatika'
            ],
            [
                'nama'  => 'Budi Santoso',
                'prodi' => 'Sistem Informasi'
            ],
            [
                'nama'  => 'Citra Lestari',
                'prodi' => 'Ilmu Komputer'
            ],
            [
                'nama'  => 'Dewi Ayu',
                'prodi' => 'Manajemen Bisnis'
            ]
        ];

        // Memasukkan banyak data sekaligus (Batch Insert) ke tabel mahasiswa
        $this->db->table('mahasiswa')->insertBatch($data);
    }
}