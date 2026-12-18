<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Jobs\SendHighPriorityLeadAlert;
use Throwable;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        try {

            // Step 1: Input Sanitization
            $sanitizedData = [
                'name' => trim(strip_tags($request->input('name', ''))),
                'email' => trim($request->input('email', '')),
                'phone' => trim(strip_tags($request->input('phone', ''))),
                'message' => trim(strip_tags($request->input('message', ''))),
                'priority' => trim($request->input('priority', 'medium')),
            ];

            // Step 2: Validation
            $validator = Validator::make($sanitizedData, [
                'name' => 'required|string|max:100',
                'email' => 'required|email|max:150',
                'phone' => [
                    'required',
                    'string',
                    'regex:/^01[3-9][0-9]{8}$/',
                ],
                'message' => 'required|string|max:2000',
                'priority' => 'required|in:low,medium,high',
            ], [
                'name.required' => 'Name is required.',
                'email.required' => 'Email address is required.',
                'email.email' => 'Invalid email address.',
                'phone.regex' => 'Please provide a valid 11-digit Bangladesh phone number.',
                'message.required' => 'Message is required.',
                'priority.in' => 'Priority must be low, medium, or high.',
            ]);

            // Step 3: Validation Error
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $validator->errors(),
                ], 422);
            }

            $validatedData = $validator->validated();

            // Step 4: Save Lead in MySQL
            $lead = Lead::create([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'phone' => $validatedData['phone'],
                'message' => $validatedData['message'],
                'priority' => $validatedData['priority'],
                'status' => 'pending',
            ]);

            // Step 5: Send High Priority Alert
            if ($lead->priority === 'high') {

                SendHighPriorityLeadAlert::dispatch($lead)
                    ->afterCommit();

                Log::info('High priority lead alert dispatched', [
                    'lead_id' => $lead->id,
                ]);
            }

            // Step 6: Send Data to n8n Webhook
            try {

                $webhookUrl = config('services.n8n.lead_webhook');

                if ($webhookUrl) {

                    $response = Http::timeout(20)->post(
                        $webhookUrl,
                        [
                            'lead_id' => $lead->id,
                            'name' => $lead->name,
                            'email' => $lead->email,
                            'phone' => $lead->phone,
                            'message' => $lead->message,
                            'priority' => $lead->priority,
                            'status' => $lead->status,
                        ]
                    );

                    $response->throw();

                    Log::info('Lead sent to n8n successfully', [
                        'lead_id' => $lead->id,
                    ]);
                }

            } catch (Throwable $e) {

                Log::error('n8n webhook failed', [
                    'lead_id' => $lead->id,
                    'error' => $e->getMessage(),
                ]);
            }

            // Step 7: Success Response
            return response()->json([
                'success' => true,
                'message' => 'Lead submitted successfully.',
                'data' => $lead,
            ], 201);

        } catch (Throwable $e) {

            Log::error('Lead submission failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again later.',
            ], 500);
        }
    }
}
