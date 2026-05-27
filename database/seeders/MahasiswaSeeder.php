<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswas')->insert([
            [
                'nim'      => '2411531001',
                'nama'     => 'Habibi Putra Rizqullah',
                'email'    => 'habibi@example.com',
                'jurusan'  => 'Informatika',
                'angkatan' => '2024',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nim'      => '2411531002',
                'nama'     => 'Daffa Aira Adrin',
                'email'    => 'daffa@example.com',
                'jurusan'  => 'Sistem Informasi',
                'angkatan' => '2024',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nim'      => '2411531003',
                'nama'     => 'Budi Santoso',
                'email'    => 'budi@example.com',
                'jurusan'  => 'Informatika',
                'angkatan' => '2024',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}