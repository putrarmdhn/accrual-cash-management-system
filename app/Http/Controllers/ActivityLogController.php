<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Coa;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of the activity logs.
     */
    public function index()
    {
        $logs = ActivityLog::orderBy('created_at', 'desc')->paginate(10);
        return view('activity_logs.index', compact('logs'));
    }
}
