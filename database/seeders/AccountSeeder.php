<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AccountSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $accounts = [
            [
                'username' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => 'admin',
            ],
            [
                'username' => 'Admin Dua',
                'email' => 'admin2@beasiswa.test',
                'password' => 'BeasiswaDua26!',
            ],
            [
                'username' => 'Admin Tiga',
                'email' => 'admin3@beasiswa.test',
                'password' => 'BeasiswaTiga26!',
            ],
        ];

        foreach ($accounts as $account) {
            User::firstOrCreate(
                ['email' => $account['email']],
                $account + ['role' => 'admin'],
            );
        }
    }
}
