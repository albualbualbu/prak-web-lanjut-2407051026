<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name'     => 'Fikri',
                'npm'      => '2317051061',
                'kelas_id' => Kelas::where('nama_kelas', 'X RPL 1')->first()->id,
                'jurusan'  => 'Ilmu Komputer',
                'prodi'    => 'Teknik Informatika',
            ]
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['npm' => $user['npm']], // ← cari berdasarkan npm
                $user                    // ← update semua data
            );
        }
    }
}