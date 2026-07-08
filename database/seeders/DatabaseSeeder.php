<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::statement(
            'insert into users (name, email, email_verified_at, password, role, created_at, updated_at)
             select ?, ?, ?, ?, ?, ?, ?
             where not exists (select 1 from users where email = ?)',
            [
                'Super Admin',
                'superadmin@example.com',
                now(),
                Hash::make('password'),
                'SuperAdmin',
                now(),
                now(),
                'superadmin@example.com',
            ],
        );
    }
}
