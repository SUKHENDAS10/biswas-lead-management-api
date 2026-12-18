
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AdminLeadController;
use App\Http\Controllers\Api\ClientAuthController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\AdminProjectController;
use App\Http\Controllers\Api\AdminMilestoneController;
use App\Http\Middleware\VerifyWebhookSignature;

Route::view('/lead', 'lead.create')
    ->name('lead.create');

Route::post('/leads', [LeadController::class, 'store'])
    ->middleware('throttle:10,1');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

Route::post('/automation/webhook', [LeadController::class, 'automationWebhook'])
    ->middleware(VerifyWebhookSignature::class);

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

    });

});


Route::middleware(['auth:sanctum', 'admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/leads', [AdminLeadController::class, 'index']);

        Route::get('/leads/search', [AdminLeadController::class, 'search']);

        Route::get('/leads/export', [AdminLeadController::class, 'export']);

        Route::patch('/leads/{id}/status', [AdminLeadController::class, 'updateStatus']);

        // Create Project
        Route::post('/projects', [AdminProjectController::class, 'store']);

        // Update Project
        Route::put('/projects/{project}', [AdminProjectController::class, 'update']);

        Route::patch('/projects/{project}', [AdminProjectController::class, 'update']);

        // Delete Project
        Route::delete('/projects/{project}', [AdminProjectController::class, 'destroy']);

        // Create Milestone
        Route::post('/projects/{project}/milestones', [AdminMilestoneController::class, 'store']);

        // Update Milestone
        Route::put('/milestones/{milestone}', [AdminMilestoneController::class, 'update']);

        Route::patch('/milestones/{milestone}', [AdminMilestoneController::class, 'update']);

    });

Route::middleware('auth:sanctum')->group(function () {

    // View All Own Projects (Client)
    // Admin can view all projects
    Route::get('/projects', [ProjectController::class, 'index']);

    // View Single Project
    Route::get('/projects/{project}', [ProjectController::class, 'show']);

});



Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth:sanctum');
