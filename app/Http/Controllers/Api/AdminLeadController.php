<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use Throwable;
class AdminLeadController extends Controller
{
    // Common validation for search and export
    private function validateFilters(Request $request): array
    {
        return $request->validate([
            'status' => [
                'sometimes',
                'required',
                Rule::in(['New', 'Contacted', 'Closed']),
            ],

            'start_date' => [
                'sometimes',
                'required',
                'date_format:Y-m-d',
            ],

            'end_date' => [
                'sometimes',
                'required',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],
        ]);
    }

    // Reusable search query
  
    // Reusable optimized search query
    private function getFilteredQuery(array $filters)
    {
        $query = Lead::query();

        // Filter by status
        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Optimized start date filter
        if (isset($filters['start_date'])) {
            $query->where(
                'created_at',
                '>=',
                $filters['start_date'] . ' 00:00:00'
            );
        }

        // Optimized end date filter
        if (isset($filters['end_date'])) {
            $query->where(
                'created_at',
                '<=',
                $filters['end_date'] . ' 23:59:59'
            );
        }

        return $query;
    }


    // Get all leads with optional filters
    public function index(Request $request)
    {
        try {
            $validated = $this->validateFilters($request);

            $leads = $this->getFilteredQuery($validated)
                ->latest()
                ->paginate(10)
                ->withQueryString();

            return response()->json([
                'success' => true,
                'message' => 'Leads retrieved successfully.',
                'data' => $leads,
            ], 200);

        } catch (Throwable $e) {

            Log::error('Lead search failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to retrieve leads.',
            ], 500);
        }
    }

    // Search leads by date and status
    public function search(Request $request)
    {
        return $this->index($request);
    }

    // Export filtered leads as CSV
    public function export(Request $request)
    {
        try {
            $validated = $this->validateFilters($request);

            $fileName = 'leads_report_' . now()->format('Y-m-d_H-i-s') . '.csv';

            $query = $this->getFilteredQuery($validated)
                ->orderBy('id');

            $totalExported = (clone $query)->count();

            Log::info('Lead CSV export requested', [
                'filters' => $validated,
                'total_leads' => $totalExported,
                'admin_id' => $request->user()?->id,
            ]);

            return response()->streamDownload(
                function () use ($query) {

                    $file = fopen('php://output', 'w');

                    // UTF-8 BOM for Excel compatibility
                    fwrite($file, "\xEF\xBB\xBF");

                    // CSV Header
                    fputcsv($file, [
                        'ID',
                        'Name',
                        'Email',
                        'Phone',
                        'Message',
                        'Status',
                        'Created At',
                    ]);

                    // Process large datasets in chunks
                    $query->chunk(500, function ($leads) use ($file) {

                        foreach ($leads as $lead) {

                            fputcsv($file, [
                                $lead->id,
                                $lead->name,
                                $lead->email,
                                $lead->phone,
                                $lead->message,
                                $lead->status,
                                $lead->created_at,
                            ]);
                        }
                    });

                    fclose($file);
                },
                $fileName,
                [
                    'Content-Type' => 'text/csv; charset=UTF-8',
                    'Cache-Control' => 'no-store, no-cache',
                ]
            );

        } catch (Throwable $e) {

            Log::error('Lead CSV export failed', [
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unable to export leads.',
            ], 500);
        }
    }

    // Update lead status
    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in(['New', 'Contacted', 'Closed']),
            ],
        ]);

        $lead = Lead::find($id);

        if (!$lead) {
            return response()->json([
                'success' => false,
                'message' => 'Lead not found.',
            ], 404);
        }

        $lead->status = $validated['status'];
        $lead->save();

        Log::info('Lead status updated', [
            'lead_id' => $lead->id,
            'new_status' => $lead->status,
            'admin_id' => $request->user()?->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lead status updated successfully.',
            'data' => $lead,
        ], 200);
    }
}
