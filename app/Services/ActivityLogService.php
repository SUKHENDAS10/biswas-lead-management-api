<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ActivityLogService
{
    public function log(
        string $action,
        string $description,
        ?Model $subject = null,
        ?Request $request = null
    ): ActivityLog {

        $request = $request ?? request();

        return ActivityLog::create([
            'user_id' => Auth::id(),

            'action' => $action,

            'description' => $description,

            'subject_type' => $subject
                ? get_class($subject)
                : null,

            'subject_id' => $subject?->getKey(),

            'ip_address' => $request->ip(),

            'user_agent' => $request->userAgent(),
        ]);
    }
}
