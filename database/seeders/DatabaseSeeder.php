<?php

namespace Database\Seeders;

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

        $hr = User::factory()->create([
            'name' => 'HR Admin',
            'email' => 'hr@example.com',
        ]);
        $hr->assignRole('super_admin');

        User::factory()->create([
            'name' => 'BOD User',
            'email' => 'bod@example.com',
        ]);

        User::factory()->create([
            'name' => 'Supervisor User',
            'email' => 'supervisor@example.com',
        ]);

        $this->call(ChecklistTemplateSeeder::class);
        \App\Models\SatelliteWebhook::updateOrCreate(
            ['name' => 'Shelf Inventory'],
            [
                'url' => env('SHELF_WEBHOOK_URL', 'http://127.0.0.1:8201/api/webhooks/employees'),
                'secret_token' => 'talent-secret-token',
                'is_active' => true,
            ]
        );

        \App\Models\SatelliteWebhook::updateOrCreate(
            ['name' => 'Helpdesk'],
            [
                'url' => env('HELPDESK_WEBHOOK_URL', 'http://127.0.0.1:8202/api/webhooks/employees'),
                'secret_token' => 'talent-secret-token',
                'is_active' => true,
            ]
        );
    }
}
