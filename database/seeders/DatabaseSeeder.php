<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Example: create a user with a factory
        // \App\Models\User::factory(10)->create();

        // Example: call another seeder class
        $this->call(SettingsAppSeeder::class);
        $this->call(OrganisationSeeder::class);
        DB::table('landing_posts')->truncate();
        $path1 = database_path('seeders/seeder.sql');
        // Run each SQL file
        DB::unprepared(File::get($path1));

        $this->command->info('✅ SQL files have been successfully imported.');
    }
}
