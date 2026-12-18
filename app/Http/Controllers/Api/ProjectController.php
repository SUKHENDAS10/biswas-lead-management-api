<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    // Admin সব Project দেখবে, Client শুধু নিজের Project দেখবে
    public function index(Request $request)
    {
        $query = Project::with('milestones', 'client:id,name,email');

        if ($request->user()->role !== 'admin') {
            $query->where('client_id', $request->user()->id);
        }

        return response()->json([
            'success' => true,
            'projects' => $query->latest()->get()
        ]);
    }

    // নির্দিষ্ট Project দেখা
    public function show(Request $request, Project $project)
    {
        // Client অন্য Client-এর Project দেখতে পারবে না
        if (
            $request->user()->role !== 'admin' &&
            $project->client_id !== $request->user()->id
        ) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to view this project.'
            ], 403);
        }

        $project->load('milestones', 'client:id,name,email');

        return response()->json([
            'success' => true,
            'project' => $project
        ]);
    }
}