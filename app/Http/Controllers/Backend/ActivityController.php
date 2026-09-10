<?php

namespace App\Http\Controllers\Backend;

use App\Models\activity_log;
use Illuminate\Http\Request;

class ActivityController
{
    /**
     * Full audit trail with filters (module + action) and before/after detail.
     */
    public function index(Request $request)
    {
        $module = $request->get('module');
        $action = $request->get('action');
        $q      = $request->get('q');

        $query = activity_log::with('user')->latest();

        if ($module) {
            $query->where('model_name', $module);
        }

        if ($action) {
            $query->where('action', $action);
        }

        if ($q) {
            $query->where(function ($inner) use ($q) {
                $inner->where('model_id', 'like', "%{$q}%")
                      ->orWhere('ip_address', 'like', "%{$q}%");
            });
        }

        $logs = $query->paginate(25)->withQueryString();

        // Distinct modules + actions for the filters.
        $modules = activity_log::select('model_name')->distinct()->orderBy('model_name')->pluck('model_name');
        $actions = ['created', 'updated', 'deleted', 'archived', 'budget_updated', 'logged_in', 'logged_out', 'restored'];

        return view('backend.audit.index', compact('logs', 'modules', 'actions', 'module', 'action', 'q'));
    }
}
