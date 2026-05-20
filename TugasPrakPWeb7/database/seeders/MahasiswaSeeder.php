<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder {
    public function run() {
        Mahasiswa::create([
            'nim' => '2411533003',
            'nama' => 'Jiyad Rifqi Pasaribu',
            'jurusan' => 'Informatika'
        ]);
    }
}