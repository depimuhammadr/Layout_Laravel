<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\mahasiswa;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            [
                'nim' => '123456',
                'nama' => 'John Doe',
                'email' => 'john.doe@example.com',
                'id_jurusan' => 'JUR001'
            ],
            [
                'nim' => '789012',
                'nama' => 'Jane Smith',
                'email' => 'jane.smith@example.com',
                'id_jurusan' => 'JUR002'
            ],
        ];

        foreach ($data as $mhs) {
            mahasiswa::create($mhs);
        }
    }
}