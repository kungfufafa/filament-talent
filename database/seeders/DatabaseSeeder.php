<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Group::query()->firstOrCreate(
            ['name' => 'Complete Selular'],
            ['code' => 'CS-GROUP'],
        );

        User::factory()->create([
            'name' => 'HR Admin',
            'email' => 'hr@example.com',
            'role' => UserRole::Hr,
        ]);

        User::factory()->bod()->create([
            'name' => 'BOD User',
            'email' => 'bod@example.com',
        ]);

        User::factory()->supervisor()->create([
            'name' => 'Supervisor User',
            'email' => 'supervisor@example.com',
        ]);

        $this->call(ChecklistTemplateSeeder::class);
    }
}
