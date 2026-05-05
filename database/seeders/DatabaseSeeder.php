<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Mengisi database dengan data awal untuk Admin dan Pengguna.
     */
    public function run(): void
    {
        // Data yang akan dimasukkan ke dalam database
        $users = [
            [
                'name'     => 'Administrator',
                'email'    => 'admin@trikarya.sch.id',
                'password' => Hash::make('123456'), // Enkripsi password menggunakan Bcrypt
            ],
            [
                'name'     => 'Pengguna Umum',
                'email'    => 'pengguna@trikarya.sch.id',
                'password' => Hash::make('123456'), // Selalu gunakan enkripsi untuk keamanan
            ],
        ];

        // Iterasi data menggunakan Eloquent untuk performa yang optimal dan kemudahan pembacaan
        foreach ($users as $userData) {
            // updateOrCreate mencegah duplikasi data jika seeder dijalankan ulang
            User::updateOrCreate(
                ['email' => $userData['email']], // Uniqueness check berdasarkan email
                $userData
            );
        }
    }
}
