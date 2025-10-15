<?php

namespace App\Helpers;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ActivityLogger
{
    public static function log($action,$description = null)
    {   
        Log::info('activity Log',['message' => $description]);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'Description' => $description,
            'ip_address' => request()->ip(),
        ]);
    }
}
