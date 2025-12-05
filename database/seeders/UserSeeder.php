<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->create([
            'username' => 'lingga',
            'email' => 'lingga@gmail.com',
            'role' => 'admin',
            'password' => bcrypt('lingga123'),
        ]);
    }
}
