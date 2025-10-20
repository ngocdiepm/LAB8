<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        $this->call(StudentCourseSeeder::class);
        \App\Models\Category::factory()
            ->count(5)
            ->hasProducts(10)
            ->create();
        // User::factory(10)->create();
        User::factory()->count(10)->create();
        // Ensure profiles are created for users
        $this->call(ProfileSeeder::class);
    }
}
