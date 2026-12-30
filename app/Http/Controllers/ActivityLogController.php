<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $allowedActions = ['CREATE', 'UPDATE', 'DELETE', 'EXPORT', 'SEED'];
        $actionFilter = strtoupper(trim((string) $request->query('action', '')));
        if ($actionFilter !== '' && ! in_array($actionFilter, $allowedActions, true)) {
            $actionFilter = '';
        }

        $query = ActivityLog::query()->orderByDesc('id');
        if ($actionFilter !== '') {
            $query->where('action', $actionFilter);
        }

        $logs = $query->paginate(20)->withQueryString();

        return view('logs.index', [
            'logs' => $logs,
            'allowedActions' => $allowedActions,
            'actionFilter' => $actionFilter,
        ]);
    }
}
