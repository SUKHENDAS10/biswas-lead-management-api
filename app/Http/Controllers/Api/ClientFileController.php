<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\ClientFile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class ClientFileController extends Controller
{
    // =====================================
    // 1. ADMIN: UPLOAD CLIENT FILE
    // =====================================

    public function store(Request $request, User $client)
    {
        try {

            // Check selected user is a client
            if ($client->role !== 'client') {
                return response()->json([
                    'success' => false,
                    'message' => 'Selected user is not a client.',
                ], 422);
            }

            // Validate uploaded file
            $validated = $request->validate([
                'file' => [
                    'required',
                    'file',
                    'mimes:pdf',
                    'mimetypes:application/pdf',
                    'max:5120',
                ],

                'document_type' => [
                    'required',
                    'string',
                    Rule::in(['proposal', 'audit_report']),
                ],
            ]);

            $uploadedFile = $request->file('file');

            // Generate a unique file name
            $storedName = Str::uuid() . '.pdf';

            // Store in private local storage
            $path = Storage::disk('local')->putFileAs(
                'client-files',
                $uploadedFile,
                $storedName
            );

            if (!$path) {
                return response()->json([
                    'success' => false,
                    'message' => 'File upload failed.',
                ], 500);
            }

            // Save file information in database
            $clientFile = ClientFile::create([
                'client_id' => $client->id,
                'uploaded_by' => $request->user()->id,
                'original_name' => $uploadedFile->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => 'pdf',
                'file_size' => $uploadedFile->getSize(),
                'document_type' => $validated['document_type'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Client file uploaded successfully.',
                'data' => $clientFile,
            ], 201);

        } catch (Throwable $e) {

            return response()->json([
                'success' => false,
                'message' => 'File upload failed.',
                'error' => config('app.debug')
                    ? $e->getMessage()
                    : null,
            ], 500);
        }
    }


    // =====================================
    // 2. CLIENT: VIEW OWN FILES
    // =====================================

    public function index(Request $request)
    {
        $files = ClientFile::where(
            'client_id',
            $request->user()->id
        )
        ->latest()
        ->get([
            'id',
            'original_name',
            'file_type',
            'file_size',
            'document_type',
            'created_at',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Your documents retrieved successfully.',
            'data' => $files,
        ], 200);
    }


    // =====================================
    // 3. CLIENT: SECURE FILE DOWNLOAD
    // =====================================

    public function download(Request $request, ClientFile $file)
    {
        // Authorization: Client can download own files only
        if ($file->client_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'You are not authorized to download this file.',
            ], 403);
        }

        // Check file exists in private storage
        if (!Storage::disk('local')->exists($file->file_path)) {
            return response()->json([
                'success' => false,
                'message' => 'File not found.',
            ], 404);
        }

        // Secure download
        return Storage::disk('local')->download(
            $file->file_path,
            basename($file->original_name),
            [
                'Content-Type' => 'application/pdf',
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store',
            ]
        );
    }
}
