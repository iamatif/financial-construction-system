<?php

namespace App\Http\Controllers\Backend;

use App\Models\machinery;
use App\Models\machinery_log;
use App\Models\Site;
use App\Models\AppSetting;
use App\Models\activity_log;
use App\Http\Requests\MachineryLogRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MachineryLogController
{
    public function index(Request $request)
    {
        $currency = AppSetting::get('currency', 'Rs');

        $machineFilter = $request->get('machinery_id');
        $siteFilter = $request->get('site_id');
        $dateFrom = $request->get('from');
        $dateTo = $request->get('to');

        $query = machinery_log::with(['machinery', 'site']);

        if (!empty($machineFilter)) {
            $query->where('machinery_id', $machineFilter);
        }
        if (!empty($siteFilter)) {
            $query->where('site_id', $siteFilter);
        }
        if (!empty($dateFrom)) {
            $query->whereDate('work_date', '>=', $dateFrom);
        }
        if (!empty($dateTo)) {
            $query->whereDate('work_date', '<=', $dateTo);
        }

        $logs = $query->orderByDesc('work_date')->paginate(15)->withQueryString();

        // Summary
        $summary = (object) [
            'total_hours' => machinery_log::sum('total_hours'),
            'total_cost' => machinery_log::sum('total_amount'),
            'count' => machinery_log::count(),
        ];

        // Total cost per site (dashboard)
        $perSite = machinery_log::select('site_id', DB::raw('SUM(total_hours) as hours'), DB::raw('SUM(total_amount) as cost'))
            ->groupBy('site_id')
            ->with('site')
            ->get();

        $machineries = machinery::where('status', true)->orderBy('name')->get();
        $sites = Site::orderBy('name')->get();

        return view('backend.machinery_logs.index', compact('logs', 'currency', 'summary', 'perSite', 'machineries', 'sites'));
    }

    public function create()
    {
        $machineries = machinery::where('status', true)->orderBy('name')->get();
        $sites = Site::orderBy('name')->get();

        return view('backend.machinery_logs.create', compact('machineries', 'sites'));
    }

    public function store(MachineryLogRequest $request)
    {
        $data = $request->validated();

        // Capture the hourly rate from the machinery profile at the time of entry,
        // unless the user explicitly overrode it.
        if (empty($data['rate_at_time'])) {
            $machine = machinery::find($data['machinery_id']);
            $data['rate_at_time'] = $machine ? $machine->hourly_rate : 0;
        }

        $log = machinery_log::create($data); // observer auto-computes total_amount

        $this->log('created', $log);

        return redirect()->route('machinery_logs.index')->with('success', 'Work log recorded.');
    }

    public function edit(machinery_log $machinery_log)
    {
        $machineries = machinery::where('status', true)->orderBy('name')->get();
        $sites = Site::orderBy('name')->get();

        return view('backend.machinery_logs.edit', compact('machinery_log', 'machineries', 'sites'));
    }

    public function update(MachineryLogRequest $request, machinery_log $machinery_log)
    {
        $data = $request->validated();

        if (empty($data['rate_at_time'])) {
            $machine = machinery::find($data['machinery_id']);
            $data['rate_at_time'] = $machine ? $machine->hourly_rate : 0;
        }

        $machinery_log->update($data);

        $this->log('updated', $machinery_log);

        return redirect()->route('machinery_logs.index')->with('success', 'Work log updated.');
    }

    public function destroy(machinery_log $machinery_log)
    {
        $this->log('deleted', $machinery_log);
        $machinery_log->delete();

        return redirect()->route('machinery_logs.index')->with('success', 'Work log deleted.');
    }

    private function log($action, $log)
    {
        activity_log::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_id' => $log->id,
            'model_name' => 'machinery_log',
            'new_values' => json_encode(['date' => optional($log->work_date)->toDateString(), 'hours' => $log->total_hours]),
            'ip_address' => request()->ip(),
            'is_read' => false,
        ]);
    }
}
