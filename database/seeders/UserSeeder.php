<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder {
    public function run(){
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password123'), // đổi password sau khi cài
                'role' => 'admin',
                'status' => true,
                'budget' => 0
            ]
        );

        // Example normal user
        User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User Demo',
                'password' => Hash::make('password123'),
                'role' => 'user',
                'status' => true,
                'budget' => 0
            ]
        );
    }
}
