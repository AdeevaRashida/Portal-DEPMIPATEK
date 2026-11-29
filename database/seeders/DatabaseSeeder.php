<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = env('SEED_SUPERADMIN_PASSWORD') ?: Str::random(16);

        $superAdmin = User::firstOrCreate(
            ['username' => 'superadmin'],
            ['password' => $password, 'role' => UserRole::SuperAdmin],
        );

        if ($superAdmin->wasRecentlyCreated && ! env('SEED_SUPERADMIN_PASSWORD')) {
            $this->command?->warn("Superadmin dibuat. Password (hanya tampil sekali): {$password}");
        }
    }
}

