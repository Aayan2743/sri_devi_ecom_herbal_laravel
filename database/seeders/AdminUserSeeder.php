<?php
namespace Database\Seeders;

use App\Models\User;
use Hash;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name'      => 'Sri Devi Admin',
                'password'  => Hash::make('123123'),
                'role'      => 'admin',
                'is_active' => true,
            ]
        );
    }
}
