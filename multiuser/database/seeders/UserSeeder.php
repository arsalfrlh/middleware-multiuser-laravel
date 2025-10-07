<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => "Kwanzaa",
            'email' => 'kwanza@gmail.com',
            'password' => Hash::make(123),
            'level' => "admin"
        ]);

        User::create([
            'name' => "Arsal",
            'email' => 'arsal@gmail.com',
            'password' => Hash::make(123),
            'level' => 'petugas'
        ]);

        User::create([
            'name' => "Fahrulloh",
            'email' => 'fahrulloh@gmail.com',
            'password' => Hash::make(123),
            'level' => 'user',
        ]);
    }
}
