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
        // User::factory(10)->create();
        $this->call([
            ProductsSeeder::class,
            RoleSeeder::class,
            UsersSeeder::class,
//            GroupSeeder::class,
//            RoomSeeder::class,
//            SubjectSeeder::class,
//            StudentSeeder::class,
//            LessonSeeder::class,
//            RetakeSeeder::class,
        ]);
//        User::factory()->create([
//            'name' => 'Test User',
//            'email' => 'test@example.com',
//        ]);
    }
}
