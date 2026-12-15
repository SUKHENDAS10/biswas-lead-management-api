<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminLeadController;
use App\Http\Middleware\VerifyWebhookSignature;

// Public Lead Form API
Route::view('/lead', 'lead.create')
    ->name('lead.create');

Route::post('/leads', [LeadController::class, 'store'])
    ->middleware('throttle:10,1');

// Public Login API
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

// Protected Admin APIs
Route::middleware(['auth:sanctum', 'admin'])
    ->prefix('admin')
    ->group(function () {

        // Get all leads with optional status/date filters
        Route::get('/leads', [AdminLeadController::class, 'index']);

        // Search and filter leads
        Route::get('/leads/search', [AdminLeadController::class, 'search']);

        // Export filtered leads as CSV
        Route::get('/leads/export', [AdminLeadController::class, 'export']);

        // Update lead status
        Route::patch('/leads/{id}/status', [AdminLeadController::class, 'updateStatus']);

    });
 Route::post('/automation/webhook', [LeadController::class, 'automationWebhook'])
    ->middleware(VerifyWebhookSignature::class);

// Protected Logout API
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');
