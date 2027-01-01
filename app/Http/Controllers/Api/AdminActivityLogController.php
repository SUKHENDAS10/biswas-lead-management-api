<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AdminActivityLogController extends Controller
{
    /**
     * Display all user activity logs for admin.
     */
    public function index(Request $request): JsonResponse
    {
        // Validate optional filters
        $validated = $request->validate([
            'user_id' => ['nullable', 'integer'],
            'action' => ['nullable', 'string', 'max:100'],
            'start_date' => ['nullable', 'date_format:Y-m-d'],
            'end_date' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:start_date'
            ],
        ]);

        // Build activity log query
        $query = ActivityLog::with('user:id,name');

        // Filter by user
        if (!empty($validated['user_id'])) {
            $query->where('user_id', $validated['user_id']);
        }

        // Filter by action
        if (!empty($validated['action'])) {
            $query->where('action', $validated['action']);
        }

        // Filter by start date
        if (!empty($validated['start_date'])) {
            $query->where(
                'created_at',
                '>=',
                $validated['start_date'] . ' 00:00:00'
            );
        }

        // Filter by end date
        if (!empty($validated['end_date'])) {
            $query->where(
                'created_at',
                '<=',
                $validated['end_date'] . ' 23:59:59'
            );
        }

        // Retrieve paginated activity logs
        $logs = $query
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return response()->json([
            'message' => 'Activity logs retrieved successfully.',
            'data' => $logs,
        ], 200);
    }
}
