<?php
namespace App\Jobs;
use App\Models\Lead;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;
use RuntimeException;

class SendLeadWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $tries = 3;

    public $backoff = [10, 30, 60];

    public $timeout = 15;

    protected Lead $lead;

    public function __construct(Lead $lead)
    {
        $this->lead = $lead;
    }

    public function handle(): void
    {
        $webhookUrl = config('services.lead_webhook.url');
        $webhookSecret = config('services.lead_webhook.secret');

        if (!$webhookUrl) {
            throw new RuntimeException('Webhook URL is not configured.');
        }

        // Webhook Payload
        $payload = [
            'event' => 'lead.created',
            'timestamp' => now()->toISOString(),

            'data' => [
                'id' => $this->lead->id,
                'name' => $this->lead->name,
                'email' => $this->lead->email,
                'phone' => $this->lead->phone,
                'message' => $this->lead->message,
                'status' => $this->lead->status,
            ],
        ];

        // Send HTTP POST Request
        $response = Http::timeout(10)
            ->withHeaders([
                'X-Webhook-Secret' => $webhookSecret,
                'Accept' => 'application/json',
            ])
            ->post($webhookUrl, $payload);

        $response->throw();

        Log::info('Lead webhook sent successfully', [
            'lead_id' => $this->lead->id,
            'http_status' => $response->status(),
        ]);
    }
    public function failed(Throwable $exception): void
    {
        Log::error('Lead webhook delivery failed permanently', [
            'lead_id' => $this->lead->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
