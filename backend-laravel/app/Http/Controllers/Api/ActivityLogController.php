<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Display a listing of activity logs.
     */
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();

        // Filter by action (only if not empty)
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by user (only if not empty)
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by model type (only if not empty)
        if ($request->filled('model_type')) {
            if ($request->model_type === 'NULL') {
                $query->whereNull('model_type');
            } else {
                $query->where('model_type', $request->model_type);
            }
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        // Get per_page from request or default to 15
        $perPage = $request->get('per_page', 15);

        $logs = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $logs
        ], 200);
    }

    /**
     * Display the specified activity log.
     */
    public function show(string $id)
    {
        $log = ActivityLog::with('user')->find($id);

        if (!$log) {
            return response()->json([
                'success' => false,
                'message' => 'Activity log not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $log
        ], 200);
    }

    /**
     * Get activity statistics
     */
    public function statistics()
    {
        $stats = [
            'total_activities' => ActivityLog::count(),
            'today_activities' => ActivityLog::whereDate('created_at', today())->count(),
            'by_action' => ActivityLog::selectRaw('action, count(*) as count')
                ->groupBy('action')
                ->pluck('count', 'action'),
            'by_user' => ActivityLog::with('user')
                ->selectRaw('user_id, count(*) as count')
                ->whereNotNull('user_id')
                ->groupBy('user_id')
                ->get()
                ->map(function ($item) {
                    return [
                        'user' => $item->user ? $item->user->name : 'Unknown',
                        'count' => $item->count
                    ];
                }),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ], 200);
    }
}
