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
use RuntimeException;
use Throwable;

class SendLeadWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [10, 30];

    public function __construct(public Lead $lead)
    {
    }

    public function handle(): void
    {
        $url = config('services.lead_webhook.url');
        $secret = config('services.lead_webhook.secret');

        if (!$url || !$secret) {
            throw new RuntimeException('Webhook URL or secret is missing.');
        }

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

        // Encode payload once. Sign and send the exact same body.
        $body = json_encode(
            $payload,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
        );

        if ($body === false) {
            throw new RuntimeException('Could not encode webhook payload.');
        }

        $timestamp = (string) time();

        // HMAC SHA-256 signature
        $signature = hash_hmac(
            'sha256',
            $timestamp . '.' . $body,
            $secret
        );

        $response = Http::timeout(10)
            ->withBody($body, 'application/json')
            ->withHeaders([
                'Accept' => 'application/json',
                'X-Webhook-Timestamp' => $timestamp,
                'X-Webhook-Signature' => 'sha256=' . $signature,
            ])
            ->post($url);

        $response->throw();

        Log::info('Signed lead webhook delivered.', [
            'lead_id' => $this->lead->id,
            'response_status' => $response->status(),
        ]);
    }

    public function failed(Throwable $exception): void
    {
        Log::error('Signed lead webhook permanently failed.', [
            'lead_id' => $this->lead->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
