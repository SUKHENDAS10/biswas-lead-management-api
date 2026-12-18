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
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendHighPriorityLeadAlert implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [10, 30, 60];

    public function __construct(public Lead $lead)
    {
    }

    public function handle(): void
    {
        // Send Email Alert
        $email = config('services.lead_alert.email_to');

        if ($email) {
            try {
                Mail::raw(
                    $this->emailMessage(),
                    function ($message) use ($email) {
                        $message->to($email)
                            ->subject(
                                'URGENT: New High-Priority Lead Received'
                            );
                    }
                );

                Log::info('Lead email alert sent.', [
                    'lead_id' => $this->lead->id,
                ]);

            } catch (Throwable $e) {
                Log::error('Lead email alert failed.', [
                    'lead_id' => $this->lead->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        // Send Slack Alert
        $webhook = config('services.lead_alert.slack_webhook');

        if ($webhook) {
            try {
                $response = Http::timeout(10)->post($webhook, [
                    'text' => $this->slackMessage(),
                ]);

                $response->throw();

                Log::info('Lead Slack alert sent.', [
                    'lead_id' => $this->lead->id,
                ]);

            } catch (Throwable $e) {
                Log::error('Lead Slack alert failed.', [
                    'lead_id' => $this->lead->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }
    }

    private function emailMessage(): string
    {
        return
            "A new high-priority lead has been received.\n\n" .
            "Lead ID: {$this->lead->id}\n" .
            "Name: {$this->lead->name}\n" .
            "Email: {$this->lead->email}\n" .
            "Phone: {$this->lead->phone}\n" .
            "Priority: HIGH\n" .
            "Message: {$this->lead->message}\n\n" .
            "Please contact this customer as soon as possible.";
    }

    private function slackMessage(): string
    {
        return
            "*NEW HIGH-PRIORITY LEAD*\n" .
            "*Lead ID:* {$this->lead->id}\n" .
            "*Name:* {$this->lead->name}\n" .
            "*Email:* {$this->lead->email}\n" .
            "*Phone:* {$this->lead->phone}\n" .
            "*Priority:* HIGH\n" .
            "*Message:* {$this->lead->message}";
    }
}
