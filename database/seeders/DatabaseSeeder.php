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
        // 1. 10 user daftar HARI INI
        User::factory(10)->create([
            'created_at' => now(),
        ]);

        // 2. 15 user daftar 3-5 HARI LALU (masuk 7 hari terakhir)
        User::factory(15)->create([
            'created_at' => fn() => now()->subDays(rand(2, 6)),
        ]);

        // 3. 20 user daftar 10-25 HARI LALU (masuk 30 hari terakhir)
        User::factory(20)->create([
            'created_at' => fn() => now()->subDays(rand(10, 25)),
        ]);

        // 4. 20 user lama (2-4 BULAN LALU) + sebagian belum verifikasi email
        User::factory(20)->create([
            'created_at' => fn() => now()->subDays(rand(40, 120)),
            'email_verified_at' => fn() => rand(0, 1) ? now()->subDays(rand(1, 30)) : null,
        ]);
    }
}
