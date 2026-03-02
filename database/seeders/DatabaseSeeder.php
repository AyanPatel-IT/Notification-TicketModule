<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(2)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::insert([
            ['name'=>'Ayan Patel', 'email'=>'ayan@gmail.com','password'=>bcrypt('Admin@123'), 'role'=>'admin'],

             ['name'=>'John Doe', 'email'=>'john@gmail.com','password'=>bcrypt('User@123'), 'role'=>'user'],

             ['name'=>'Steve Rogers', 'email'=>'steve@gmail.com','password'=>bcrypt('User@123'), 'role'=>'user']
        ]);
    }
}
