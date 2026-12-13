<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class InitialAccountsSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'username' => config('seeders.admin.username'),
                'email' => config('seeders.admin.email'),
                'password' => config('seeders.admin.password'),
                'role' => 'admin',
            ],
            [
                'username' => config('seeders.newstator.username'),
                'email' => config('seeders.newstator.email'),
                'password' => config('seeders.newstator.password'),
                'role' => 'newstator',
            ],
        ];

        foreach ($accounts as $account) {
            if (
                empty($account['username']) ||
                empty($account['email']) ||
                empty($account['password'])
            ) {
                throw new RuntimeException(
                    'Konfigurasi akun awal belum lengkap. Periksa variabel SEED_ di .env.'
                );
            }

            User::firstOrCreate(
                ['email' => $account['email']],
                [
                    'username' => $account['username'],
                    'password' => Hash::make($account['password']),
                    'role' => $account['role'],
                ]
            );
        }
    }
}
