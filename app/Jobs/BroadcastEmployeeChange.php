<?php

namespace App\Jobs;

use App\Models\Employee;
use App\Models\SatelliteWebhook;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BroadcastEmployeeChange implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;
    public $backoff = 3;

    public function __construct(
        public Employee $employee,
        public string $action
    ) {}

    public function handle(): void
    {
        $webhooks = SatelliteWebhook::where('is_active', true)->get();

        $payload = [
            'action' => $this->action,
            'employee' => $this->employee->toArray(),
            'timestamp' => now()->toIso8601String(),
        ];

        foreach ($webhooks as $webhook) {
            try {
                $response = Http::timeout(10)
                    ->withHeaders([
                        'X-Signature' => hash_hmac('sha256', json_encode($payload), $webhook->secret_token ?? ''),
                    ])
                    ->post($webhook->url, $payload);

                if ($response->failed()) {
                    Log::warning("Failed to broadcast employee change to {$webhook->url}. HTTP {$response->status()}", [
                        'response' => $response->body(),
                    ]);
                }
            } catch (\Throwable $e) {
                Log::error("Exception broadcasting employee change to {$webhook->url}: " . $e->getMessage());
            }
        }
    }
}
