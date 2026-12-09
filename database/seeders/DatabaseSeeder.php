<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // how to use: php artisan db:seed
        $accounts = [
            ['Admin',           'admin@gmail.com',    'admin123',    User::ROLE_ADMIN],
            ['Project Manager', 'manager@gmail.com',  'manager123',  User::ROLE_PROJECT_MANAGER],
            ['Kent',       'Kent@gmail.com',     'kentanagon123',   User::ROLE_USER],
        ];

        foreach ($accounts as [$name, $email, $password, $role]) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => $password, 'role' => $role]
            );
        }
        $this->call(PanaboProjectSeeder::class);

    }
}
