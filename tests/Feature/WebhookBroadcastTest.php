<?php

namespace Tests\Feature;

use App\Jobs\BroadcastEmployeeChange;
use App\Models\Employee;
use App\Models\SatelliteWebhook;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class WebhookBroadcastTest extends TestCase
{
    use RefreshDatabase;

    public function test_broadcasts_employee_creation()
    {
        Queue::fake();

        // This triggers the observer
        Employee::factory()->create();

        Queue::assertPushed(BroadcastEmployeeChange::class, function ($job) {
            return $job->action === 'created';
        });
    }

    public function test_job_hits_active_webhooks()
    {
        Queue::fake();
        Http::fake();

        SatelliteWebhook::create([
            'name' => 'Active System',
            'url' => 'https://active.test/api/webhook',
            'secret_token' => 'secret',
            'is_active' => true,
        ]);

        SatelliteWebhook::create([
            'name' => 'Inactive System',
            'url' => 'https://inactive.test/api/webhook',
            'is_active' => false,
        ]);

        $employee = Employee::factory()->create();
        
        $job = new BroadcastEmployeeChange($employee, 'created');
        $job->handle();

        Http::assertSentCount(1);
        Http::assertSent(function ($request) {
            return $request->url() === 'https://active.test/api/webhook'
                && $request->hasHeader('X-Signature');
        });
    }
}
