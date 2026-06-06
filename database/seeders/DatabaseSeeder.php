<?php

namespace Database\Seeders;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin default ──
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Administrator',
                'username' => 'admin',
                'email'    => 'admin@smansa-bdl.sch.id',
                'password' => Hash::make('smansa2025'), // GANTI setelah login pertama!
                'role'     => 'superadmin',
            ]
        );

        // ── Data contoh siswa ──
        $contoh = [
            ['0012345678','2024001','Ahmad Rizki Pratama',   'L','Bandar Lampung','2008-04-15','XII-1','MIPA',2022,'Aktif',  '+62812-0001','rizki@email.com', 'Jl. Sudirman No.10, BDL',    'Budi Pratama',  'Dewi Lestari',  '+62811-0001'],
            ['0023456789','2024002','Siti Nurhaliza',        'P','Lampung Selatan','2008-07-22','XII-2','MIPA',2022,'Aktif', '+62812-0002','siti@email.com',  'Jl. Ahmad Yani No.5, BDL',   'Hasan Nurdin',  'Aminah',        '+62811-0002'],
            ['0034567890','2024003','Bagas Dwi Santoso',     'L','Metro',          '2008-01-10','XI-3','IPS', 2023,'Aktif', '+62812-0003','bagas@email.com', 'Jl. Kartini No.8, BDL',      'Dwi Santoso',   'Sri Wahyuni',   '+62811-0003'],
            ['0045678901','2024004','Putri Meliana Sari',    'P','Bandar Lampung', '2008-11-30','XI-1','MIPA',2023,'Aktif', '+62812-0004','putri@email.com', 'Jl. Diponegoro No.3, BDL',   'Irwan Sari',    'Meliana',       '+62811-0004'],
            ['0056789012','2024005','Farhan Aditya Nugraha', 'L','Bandar Lampung', '2007-09-14','XII-4','IPS',2022,'Aktif', '+62812-0005','farhan@email.com','Jl. Supratman No.7, BDL',    'Aditya Nugraha','Ratna',         '+62811-0005'],
            ['0067890123','2024006','Dinda Aulia Rahmawati', 'P','Pringsewu',      '2009-02-18','X-2', 'MIPA',2024,'Aktif', '+62812-0006','dinda@email.com', 'Jl. Ki Hajar No.12, BDL',    'Rahmad',        'Wati',          '+62811-0006'],
            ['0078901234','2024007','Rizky Bima Saputra',    'L','Tanggamus',      '2009-05-25','X-3', 'IPS', 2024,'Aktif', '+62812-0007','bima@email.com',  'Jl. Urip No.4, BDL',         'Bima Sr',       'Sumiati',       '+62811-0007'],
            ['0089012345','2024008','Anisa Wahyuni',         'P','Bandar Lampung', '2009-08-09','X-1', 'Bahasa',2024,'Aktif','+62812-0008','anisa@email.com','Jl. Hayam Wuruk No.6, BDL', 'Wahyu',         'Yunita',        '+62811-0008'],
            ['0090123456','2023001','Kevin Alvareza',        'L','Bandar Lampung', '2007-12-01','XII-5','Bahasa',2022,'Alumni','+62812-0009','kevin@email.com','Jl. Gatot Subroto No.9',   'Alvarez Sr',    'Linda',         '+62811-0009'],
            ['0001234567','2023002','Laila Nur Fazriah',     'P','Bandar Lampung', '2007-03-17','XII-3','MIPA',2022,'Alumni','+62812-0010','laila@email.com','Jl. Antasari No.11, BDL',   'Fauzan',        'Fazriah',       '+62811-0010'],
        ];

        foreach ($contoh as $d) {
            Siswa::updateOrCreate(
                ['nisn' => $d[0]],
                [
                    'nis'           => $d[1],
                    'nama'          => $d[2],
                    'jenis_kelamin' => $d[3],
                    'ttl_kota'      => $d[4],
                    'ttl_tgl'       => $d[5],
                    'kelas'         => $d[6],
                    'jurusan'       => $d[7],
                    'tahun_masuk'   => $d[8],
                    'status'        => $d[9],
                    'hp'            => $d[10],
                    'email'         => $d[11],
                    'alamat'        => $d[12],
                    'nama_ayah'     => $d[13],
                    'nama_ibu'      => $d[14],
                    'hp_ortu'       => $d[15],
                ]
            );
        }

        $this->command->info('✓ Admin dan data contoh berhasil dibuat.');
        $this->command->warn('  Login: admin / smansa2025 — Segera ganti password!');
    }
}
