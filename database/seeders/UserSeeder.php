<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\buku;
use App\Models\Role;
use App\Models\StokBuku;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roleUser = Role::where('nama_role', 'user')->first();
        $roleAdmin = Role::where('nama_role', 'admin')->first();

        $adit = User::create([
            'name' => 'aditya Nugraha',
            'email' => 'adityanugrahakawali2@gmail.com',
            'role_id' => $roleUser->id,
            'password' => Hash::make('123456'),
        ]);


        //====================================

        $dwi = User::create([
            'name' => 'Dwikirani Febiyanti',
            'email' => 'dwikirani@gmail.com',
            'role_id' => $roleAdmin->id,
            'password' => Hash::make('123456'),
        ]);
}
};
