<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        if (app()->environment('local') || app()->environment('testing')) {
            User::updateOrCreate(
                ['email' => 'admin@karanganyargis.com'],
                [
                    'name' => 'Admin',
                    'password' => bcrypt('password'),
                    'role' => 'admin',
                ]
            );

            $this->call([
                UmkmSeeder::class,
            ]);
        } else {
            // In production, only create admin if explicitly provided via env
            if (env('ADMIN_EMAIL') && env('ADMIN_PASSWORD')) {
                User::updateOrCreate(
                    ['email' => env('ADMIN_EMAIL')],
                    [
                        'name' => 'Administrator',
                        'password' => bcrypt(env('ADMIN_PASSWORD')),
                    ]
                );
            }
        }
    }
}
