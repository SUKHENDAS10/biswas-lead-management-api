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

class SendLeadWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tries = 3;

    public $backoff = 10;

    public function __construct(
        public Lead $lead
    ) {}

    public function handle(): void
    {
        $response = Http::timeout(20)->post(
            config('services.n8n.lead_webhook'),
            [
                'lead_id' => $this->lead->id,
                'name' => $this->lead->name,
                'email' => $this->lead->email,
                'phone' => $this->lead->phone,
                'message' => $this->lead->message,
                'status' => $this->lead->status,
            ]
        );

        $response->throw();

        Log::info('Lead successfully sent to n8n', [
            'lead_id' => $this->lead->id,
        ]);
    }

    public function failed(Throwable $exception): void
    {
        Log::error('Lead webhook job failed', [
            'lead_id' => $this->lead->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
