<?php

namespace Database\Seeders;
 use App\Models\User;
 use Illuminate\Database\Seeder;
 use Illuminate\Support\Facades\Hash;
 class AdminSeeder extends Seeder {
     public function run(): void {
         $account = User::firstOrNew(['email' => 'admin@example.com']);
         $account->forceFill(['name' => 'Admin', 'role' => 'admin', 'password' => Hash::make('Admin@123')])->save();
     }
 }
