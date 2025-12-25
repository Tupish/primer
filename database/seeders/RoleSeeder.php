<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                "key" => "admin",
                "name" => "Админ"
            ],
            [
                "key" => "user",
                "name" => "Пользователь"
            ],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
