<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        User::factory()->create([
            'name' =>'superadmin',
             'email' =>'superadmin@gmail.com',
             'email_verified_at' => now(),
             'password' => Hash::make('admin123'),
             'role'=>'superadmin',
             'remember_token' => Str::random(10),
         ]);
         User::factory()->create([
            'name' =>'admin',
             'email' =>'admin@gmail.com',
             'email_verified_at' => now(),
             'password' => Hash::make('admin123'),
             'role'=>'admin',
             'remember_token' => Str::random(10),
         ]);
         User::factory()->create([
            'name' =>'user',
             'email' => 'user@gmail.com',
             'email_verified_at' => now(),
             'password' => Hash::make('admin123'),
             'role'=>'user',
             'remember_token' => Str::random(10),
         ]);
    }
}
