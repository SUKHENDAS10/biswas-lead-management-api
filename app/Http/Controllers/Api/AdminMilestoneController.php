<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Milestone;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminMilestoneController extends Controller
{
    // Admin Project-এর জন্য Milestone তৈরি করবে
    public function store(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => [
                'sometimes',
                Rule::in(['Pending', 'In Progress', 'Completed'])
            ],
            'due_date' => ['nullable', 'date'],
        ]);

        if (($validated['status'] ?? 'Pending') === 'Completed') {
            $validated['completed_at'] = now();
        }

        $milestone = $project->milestones()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Milestone created successfully.',
            'milestone' => $milestone
        ], 201);
    }

    // Admin Milestone Update করবে
    public function update(Request $request, Milestone $milestone)
    {
        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => [
                'sometimes',
                Rule::in(['Pending', 'In Progress', 'Completed'])
            ],
            'due_date' => ['nullable', 'date'],
        ]);

        if (isset($validated['status'])) {
            $validated['completed_at'] =
                $validated['status'] === 'Completed' ? now() : null;
        }

        $milestone->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Milestone updated successfully.',
            'milestone' => $milestone->fresh()
        ]);
    }
}