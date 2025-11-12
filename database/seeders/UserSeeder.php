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
         // 2 admins
        User::factory()->create(
            ['email'=>'admin1@test.com','role'=>'admin','password'=>Hash::make('12345678')]);
        User::factory()->create(
            ['email'=>'admin2@test.com','role'=>'admin','password'=>Hash::make('12345678')]);

        // 3 organizers
        User::factory()->count(3)->state(fn() => 
        ['role' => 'organizer','password'=>Hash::make('12345678')])->create();

        // 10 customers
        User::factory()->count(10)->state(fn() => 
        ['role' => 'customer','password'=>Hash::make('12345678')])->create();
    }
}
