<?php

namespace Database\Seeders;

use App\Models\Mahasiswa;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nim'=>'2021001001','nama'=>'Budi Santoso',    'jurusan'=>'Teknik Informatika','angkatan'=>2021,'email'=>'budi@student.ac.id',    'no_hp'=>'081234567890'],
            ['nim'=>'2021001002','nama'=>'Siti Rahayu',     'jurusan'=>'Sistem Informasi',  'angkatan'=>2021,'email'=>'siti@student.ac.id',    'no_hp'=>'082345678901'],
            ['nim'=>'2022001001','nama'=>'Ahmad Fauzi',     'jurusan'=>'Teknik Informatika','angkatan'=>2022,'email'=>'ahmad@student.ac.id',   'no_hp'=>'083456789012'],
            ['nim'=>'2022001002','nama'=>'Dewi Anggraini',  'jurusan'=>'Manajemen Informatika','angkatan'=>2022,'email'=>'dewi@student.ac.id','no_hp'=>'084567890123'],
            ['nim'=>'2023001001','nama'=>'Rizki Pratama',   'jurusan'=>'Teknik Informatika','angkatan'=>2023,'email'=>'rizki@student.ac.id',   'no_hp'=>'085678901234'],
            ['nim'=>'2023001002','nama'=>'Maya Putri',      'jurusan'=>'Sistem Informasi',  'angkatan'=>2023,'email'=>'maya@student.ac.id',    'no_hp'=>'086789012345'],
            ['nim'=>'2023001003','nama'=>'Eko Wahyudi',     'jurusan'=>'Manajemen Informatika','angkatan'=>2023,'email'=>'eko@student.ac.id', 'no_hp'=>null],
            ['nim'=>'2024001001','nama'=>'Fitri Handayani', 'jurusan'=>'Teknik Informatika','angkatan'=>2024,'email'=>'fitri@student.ac.id',  'no_hp'=>'087890123456'],
        ];

        foreach ($data as $d) {
            Mahasiswa::create($d);
        }
    }
}
