<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyWebhookSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        $secret = config('services.lead_webhook.secret');

        if (!$secret) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook secret is not configured.',
            ], 500);
        }

        $timestamp = $request->header('X-Webhook-Timestamp');
        $receivedSignature = $request->header('X-Webhook-Signature');

        // Reject missing headers
        if (!$timestamp || !$receivedSignature) {
            return response()->json([
                'success' => false,
                'message' => 'Missing webhook signature headers.',
            ], 401);
        }

        // Validate timestamp format
        if (!ctype_digit($timestamp)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid webhook timestamp.',
            ], 401);
        }

        // Prevent old/replayed requests
        $tolerance = (int) config(
            'services.lead_webhook.tolerance',
            300
        );

        if (abs(time() - (int) $timestamp) > $tolerance) {
            return response()->json([
                'success' => false,
                'message' => 'Webhook timestamp expired.',
            ], 401);
        }

        // Get the exact raw request body
        $body = $request->getContent();

        // Generate expected signature
        $expectedSignature = 'sha256=' . hash_hmac(
            'sha256',
            $timestamp . '.' . $body,
            $secret
        );

        // Secure comparison
        if (!hash_equals($expectedSignature, $receivedSignature)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid webhook signature.',
            ], 403);
        }

        // Signature is valid
        return $next($request);
    }
}
