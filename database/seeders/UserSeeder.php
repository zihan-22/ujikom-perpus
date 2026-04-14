<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Member;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // ADMIN
    $admin = User::create([
        'name' => 'admin',
        'email' => 'admin@gmail.com',
        'password' => Hash::make('12345678'),
        'role' => 'admin'
    ]);

    // SISWA
    $siswa = User::create([
        'name' => 'Dava',
        'email' => 'the_avatar@gmail.com',
        'password' => Hash::make('vava123'),
        'role' => 'siswa'
    ]);

    // MEMBER SISWA
    Member::create([
        'user_id' => 4,
        'nama' => 'Dava',
        'nis' => '123445566789',
        'kelas' => 'XI IPA 3',
        'no_hp' => null
    ]);
    }
}
