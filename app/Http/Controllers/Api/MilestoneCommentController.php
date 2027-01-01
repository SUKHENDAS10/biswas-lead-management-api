<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Milestone;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MilestoneCommentController extends Controller
{
    /**
     * Check whether the logged-in client owns this milestone.
     */
    private function checkOwnership(
        Request $request,
        Milestone $milestone
    ): void {
        $milestone->loadMissing('project');

        abort_unless(
            $milestone->project &&
            (int) $milestone->project->client_id ===
            (int) $request->user()->id,
            403,
            'You are not authorized to access this milestone.'
        );
    }

    /**
     * Store client feedback and create an activity log.
     */
    public function store(
        Request $request,
        Milestone $milestone,
        ActivityLogService $activityLogService
    ): JsonResponse {

        // Authorization check
        $this->checkOwnership($request, $milestone);

        // Validate feedback
        $validated = $request->validate([
            'comment' => [
                'required',
                'string',
                'min:2',
                'max:5000'
            ],
        ]);

        // Save feedback
        $comment = $milestone->comments()->create([
            'user_id' => $request->user()->id,
            'comment' => $validated['comment'],
        ]);

        $comment->load('user:id,name');

        // Save activity log
        $activityLogService->log(
            'comment_created',
            'Client created a milestone comment.',
            $comment,
            $request
        );

        return response()->json([
            'message' => 'Feedback submitted successfully.',
            'data' => [
                'id' => $comment->id,
                'milestone_id' => $comment->milestone_id,
                'comment' => $comment->comment,
                'user' => [
                    'id' => $comment->user->id,
                    'name' => $comment->user->name,
                ],
                'created_at' => $comment->created_at,
            ],
        ], 201);
    }

    /**
     * Get all feedback for a milestone.
     */
    public function index(
        Request $request,
        Milestone $milestone
    ): JsonResponse {

        // Authorization check
        $this->checkOwnership($request, $milestone);

        $comments = $milestone->comments()
            ->with('user:id,name')
            ->latest()
            ->paginate(20);

        return response()->json([
            'message' => 'Feedback retrieved successfully.',
            'data' => $comments,
        ], 200);
    }
}
