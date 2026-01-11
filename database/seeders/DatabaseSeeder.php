<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['IT & Jaringan', 'Kebersihan', 'Fasilitas Kelas'];
        foreach ($categories as $cat) {
            Category::create(['name' => $cat]);
        }

        User::create([
            'name' => 'Admin Lapor Pak',
            'email' => 'admin@lapor.com',
            'password' => bcrypt('password123'),
            'is_admin' => 1,
        ]);

    }
}