<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        Admin::create([
            'name' => 'Super Admin',
            'username' => 'super_admin',
            'password' => Hash::make('password'),
            'role' => 'super_admin'
        ]);

        Admin::create([
            'name' => 'Admin 1',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        Admin::create([
            'name' => 'Admin 2',
            'username' => 'admin2',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        Admin::create([
            'name' => 'Admin 3',
            'username' => 'admin3',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);
        
        Admin::create([
            'name' => 'Admin 4',
            'username' => 'admin4',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);
    }
}
