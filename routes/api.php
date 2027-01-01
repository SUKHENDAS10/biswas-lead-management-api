<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminLeadController;
use App\Http\Controllers\Api\ClientAuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\AdminProjectController;
use App\Http\Controllers\Api\AdminMilestoneController;
use App\Http\Controllers\Api\ClientFileController;
use App\Http\Controllers\Api\MilestoneCommentController;
use App\Http\Controllers\Api\AdminActivityLogController;
use App\Http\Middleware\VerifyWebhookSignature;


// Lead Form
Route::view('/lead', 'lead.create')
    ->name('lead.create');

// Submit Lead
Route::post('/leads', [LeadController::class, 'store'])
    ->middleware('throttle:10,1');

// Admin Login
Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

// Automation Webhook
Route::post('/automation/webhook', [
    LeadController::class,
    'automationWebhook'
])->middleware(VerifyWebhookSignature::class);


// Client Routes
Route::prefix('client')->group(function () {

    // Public Client Routes
    Route::post('/register', [ClientAuthController::class, 'register'])
        ->middleware('throttle:5,1');

    Route::post('/login', [ClientAuthController::class, 'login'])
        ->middleware('throttle:5,1');

    // Protected Client Routes
    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [ClientAuthController::class, 'logout']);

        Route::get('/me', [ClientAuthController::class, 'me']);

        // Client Feedback API
        Route::get(
            '/milestones/{milestone}/comments',
            [MilestoneCommentController::class, 'index']
        );

        Route::post(
            '/milestones/{milestone}/comments',
            [MilestoneCommentController::class, 'store']
        );

        // Client can view own files
        Route::get('/files', [
            ClientFileController::class,
            'index'
        ]);

        // Client can download own files
        Route::get('/files/{file}/download', [
            ClientFileController::class,
            'download'
        ])->name('client.files.download');

    });

});


// Admin Protected Routes
Route::middleware(['auth:sanctum', 'admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/leads', [
            AdminLeadController::class,
            'index'
        ]);

        Route::get('/leads/search', [
            AdminLeadController::class,
            'search'
        ]);

        Route::get('/leads/export', [
            AdminLeadController::class,
            'export'
        ]);

        Route::patch('/leads/{id}/status', [
            AdminLeadController::class,
            'updateStatus'
        ]);

        // Admin Project Management
        Route::post('/projects', [
            AdminProjectController::class,
            'store'
        ]);

        Route::put('/projects/{project}', [
            AdminProjectController::class,
            'update'
        ]);

        Route::patch('/projects/{project}', [
            AdminProjectController::class,
            'update'
        ]);

        Route::delete('/projects/{project}', [
            AdminProjectController::class,
            'destroy'
        ]);

        // Admin Milestone Management
        Route::post('/projects/{project}/milestones', [
            AdminMilestoneController::class,
            'store'
        ]);

        Route::put('/milestones/{milestone}', [
            AdminMilestoneController::class,
            'update'
        ]);

        Route::patch('/milestones/{milestone}', [
            AdminMilestoneController::class,
            'update'
        ]);

        // Admin Upload Client Files
        Route::post('/clients/{client}/files', [
            ClientFileController::class,
            'store'
        ]);

    });


// General Authenticated Project Routes
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/projects', [
        ProjectController::class,
        'index'
    ]);

    Route::get('/projects/{project}', [
        ProjectController::class,
        'show'
    ]);

});


// Admin Activity Log API
Route::middleware(['auth:sanctum', 'admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/activity-logs', [
            AdminActivityLogController::class,
            'index'
        ])->name('admin.activity-logs.index');

    });

// General Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');
