<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminProjectController extends Controller
{
    // Admin নতুন Project তৈরি করবে
    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => ['required', 'exists:users,id'],
            'project_name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => [
                'sometimes',
                Rule::in(['Pending', 'In Progress', 'On Hold', 'Completed'])
            ],
            'progress' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'start_date' => ['nullable', 'date'],
            'deadline' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $client = User::findOrFail($validated['client_id']);

        if ($client->role !== 'client') {
            return response()->json([
                'success' => false,
                'message' => 'Selected user is not a client.'
            ], 422);
        }

        $project = Project::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Project created successfully.',
            'project' => $project
        ], 201);
    }

    // Admin Project Update করবে
    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'client_id' => ['sometimes', 'required', 'exists:users,id'],
            'project_name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => [
                'sometimes',
                Rule::in(['Pending', 'In Progress', 'On Hold', 'Completed'])
            ],
            'progress' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'start_date' => ['nullable', 'date'],
            'deadline' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        if (isset($validated['client_id'])) {
            $client = User::findOrFail($validated['client_id']);

            if ($client->role !== 'client') {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected user is not a client.'
                ], 422);
            }
        }

        $project->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Project updated successfully.',
            'project' => $project->fresh()
        ]);
    }

    // Admin Project Delete করবে
    public function destroy(Project $project)
    {
        $project->delete();

        return response()->json([
            'success' => true,
            'message' => 'Project deleted successfully.'
        ]);
    }
}