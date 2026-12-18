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
        User::updateOrCreate(['email' => 'admin@jobfinder.test'], [
            'name' => 'Admin JobFinder',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::updateOrCreate(['email' => 'pelamar@jobfinder.test'], [
            'name' => 'Pelamar JobFinder',
            'password' => 'password',
            'role' => 'pelamar',
        ]);
    }
}
