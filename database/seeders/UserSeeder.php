<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Sample staff accounts (the same users used since TFA1).
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['username' => 'admin', 'full_name' => 'System Administrator'],
            ['username' => 'cashier1', 'full_name' => 'Bea Lopez'],
            ['username' => 'cashier2', 'full_name' => 'Mark Villanueva'],
            ['username' => 'manager', 'full_name' => 'Grace Tan'],
            ['username' => 'inventory', 'full_name' => 'Paulo Mendoza'],
            ['username' => 'support', 'full_name' => 'Nina Ramos'],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
