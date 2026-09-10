<?php

namespace App\Http\Controllers\Backend;

use App\Http\Requests\SiteRequest;
use App\Models\activity_log;
use App\Models\AppSetting;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class SiteController
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort', 'latest');

        $query = Site::when($search, function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%");
        });

        if ($sort === 'oldest') {
            $query->orderBy('created_at', 'asc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $sites = $query->withCount('bills')->paginate(10);

        $currency = AppSetting::get('currency', 'Rs');

        $totals = (object) [
            'budget' => Site::sum('total_budget'),
            'active' => Site::where('status', 'active')->count(),
            'sites' => Site::count(),
            'high_util' => Site::get()->filter->high_utilization->count(),
        ];

        return view('backend.sites.index', compact('sites', 'search', 'currency', 'totals', 'sort'));
    }

    public function create()
    {
        return view('backend.sites.create');
    }

    public function store(SiteRequest $request)
    {
        $site = Site::create($request->validated());

        $this->log('created', $site);

        return redirect()->route('sites.index')->with('success', 'Site created successfully.');
    }

    public function show(Site $site)
    {
        $site->load(['bills', 'machineryLogs.machinery', 'allocations.site', 'allocations.companyFund']);
        $currency = AppSetting::get('currency', 'Rs');
        $allocatedTotal = (float) $site->allocations()->sum('amount');

        return view('backend.sites.show', compact('site', 'currency', 'allocatedTotal'));
    }

    public function edit(Site $site)
    {
        return view('backend.sites.edit', compact('site'));
    }

    public function update(SiteRequest $request, Site $site)
    {
        $oldBudget = $site->total_budget;
        $site->update($request->validated());

        if ($oldBudget != $site->total_budget) {
            $this->log('budget_updated', $site);
        } else {
            $this->log('updated', $site);
        }

        return redirect()->route('sites.index')->with('success', 'Site updated successfully.');
    }

    public function destroy(Site $site)
    {
        $this->log('archived', $site);
        $site->delete();

        return redirect()->route('sites.index')->with('success', 'Site archived successfully.');
    }

    /**
     * List soft-deleted (archived) sites so they can be restored or removed.
     */
    public function archived(Request $request)
    {
        $search = $request->get('search');

        $sites = Site::onlyTrashed()
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            })
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        $currency = AppSetting::get('currency', 'Rs');

        return view('backend.sites.archived', compact('sites', 'search', 'currency'));
    }

    /**
     * Bring an archived site back so its data is visible again.
     */
    public function restore(Site $site)
    {
        $site = Site::withTrashed()->findOrFail($site->id);
        $archivedAt = $site->deleted_at;
        $site->restore();

        activity_log::create([
            'user_id' => Auth::id(),
            'action' => 'restored',
            'model_id' => $site->id,
            'model_name' => 'site',
            'old_values' => json_encode(['archived_at' => (string) $archivedAt]),
            'new_values' => json_encode(['name' => $site->name]),
            'ip_address' => request()->ip(),
            'is_read' => false,
        ]);

        return redirect()->route('sites.archived')->with('success', "Site '{$site->name}' restored successfully.");
    }

    /**
     * Permanently delete an archived site. Related records (bills, payments,
     * allocations, machinery logs, expenses) are cascade-deleted by the
     * database so nothing is left orphaned. Strong confirmation is shown in UI.
     */
    public function destroyArchived(Site $site)
    {
        $site = Site::withTrashed()->findOrFail($site->id);

        $this->log('deleted', $site);
        $site->forceDelete();

        return redirect()->route('sites.archived')->with('success', 'Site permanently deleted.');
    }

    /**
     * Module 9: mark every past-due active site as "completed" in one click so the
     * active dashboard progress stays clean.
     */
    public function archiveCompleted(Request $request)
    {
        $count = Site::archiveCompleted();

        if ($count > 0) {
            activity_log::create([
                'user_id' => Auth::id(),
                'action' => 'archived',
                'model_id' => 'bulk',
                'model_name' => 'site',
                'new_values' => json_encode(['completed_sites' => $count]),
                'ip_address' => $request->ip(),
                'is_read' => false,
            ]);
        }

        return redirect()->route('sites.index')->with(
            $count > 0 ? 'success' : 'info',
            $count > 0
                ? "{$count} finished site(s) marked as completed."
                : 'No past-due active sites to archive.'
        );
    }

    /**
     * Permanently remove a site from the database (hard delete).
     * We only allow this when the site has no related records, so we never
     * orphan bills/payments/allocations and break financial history.
     */
    public function destroyPermanently(Site $site)
    {
        $related = (int) DB::table('bills')->where('site_id', $site->id)->count()
            + (int) DB::table('payments')->where('site_id', $site->id)->count()
            + (int) DB::table('fund_allocations')->where('site_id', $site->id)->count()
            + (int) DB::table('machinery_logs')->where('site_id', $site->id)->count()
            + (int) DB::table('other_expenses')->where('site_id', $site->id)->count();

        if ($related > 0) {
            return redirect()->route('sites.index')->with('error', 'This site has '.$related.' related record(s). Archive it instead to preserve history.');
        }

        $this->log('deleted', $site);
        $site->forceDelete();

        return redirect()->route('sites.index')->with('success', 'Site permanently deleted.');
    }

    /**
     * Export sites list in various formats.
     */
    public function export(Request $request, $format = 'pdf')
    {
        $sites = Site::orderBy('created_at', 'desc')->get();
        $currency = AppSetting::get('currency', 'Rs');

        $rows = $sites->map(function ($site) {
            return [
                'id' => $site->id,
                'name' => $site->name,
                'location' => $site->location,
                'status' => ucfirst($site->status),
                'budget' => $site->total_budget,
                'spent' => $site->total_spent,
                'utilization' => $site->budget_utilization.'%',
                'start_date' => optional($site->start_date)->format('Y-m-d'),
                'end_date' => optional($site->end_date)->format('Y-m-d'),
                'notes' => $site->notes,
            ];
        });

        switch ($format) {
            case 'excel':
            case 'xls':
                return $this->exportExcel($rows, $currency);
            case 'csv':
                return $this->exportCsv($rows);
            case 'txt':
                return $this->exportText($rows, $currency);
            case 'pdf':
            default:
                return view('backend.sites.exports.pdf', compact('sites', 'currency'));
        }
    }

    private function exportExcel($rows, $currency)
    {
        $thead = '<tr>'.implode('', array_map(fn ($c) => "<th>{$c}</th>", array_keys((array) $rows->first() ?: []))).'</tr>';
        $tbody = '';
        foreach ($rows as $row) {
            $cells = '';
            foreach ($row as $value) {
                $cells .= "<td>{$value}</td>";
            }
            $tbody .= "<tr>{$cells}</tr>";
        }

        $html = '<html xmlns:x="urn:schemas-microsoft-com:office:excel">'
            .'<head><meta charset="UTF-8"><style>table{border-collapse:collapse}th,td{border:1px solid #000;padding:5px}</style></head>'
            ."<body><table>{$thead}{$tbody}</table></body></html>";

        return Response::make($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="sites.xls"',
        ]);
    }

    private function exportCsv($rows)
    {
        $filename = 'sites_'.date('Y-m-d').'.csv';
        $handle = fopen('php://temp', 'w');

        fputcsv($handle, array_keys((array) $rows->first() ?: []));
        foreach ($rows as $row) {
            fputcsv($handle, array_values($row));
        }
        rewind($handle);
        $csv = stream_get_contents($handle);
        fclose($handle);

        return Response::make($csv, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function exportText($rows, $currency)
    {
        $lines = ['SITES REPORT', str_repeat('=', 50), ''];
        foreach ($rows as $row) {
            $lines[] = "Name: {$row['name']}";
            $lines[] = "Location: {$row['location']}";
            $lines[] = "Status: {$row['status']}";
            $lines[] = "Total Budget: {$currency} ".number_format($row['budget'], 2);
            $lines[] = "Total Spent: {$currency} ".number_format($row['spent'], 2);
            $lines[] = "Utilization: {$row['utilization']}";
            $lines[] = "Start Date: {$row['start_date']}";
            $lines[] = 'End Date: '.($row['end_date'] ?: 'N/A');
            $lines[] = 'Notes: '.($row['notes'] ?: 'N/A');
            $lines[] = str_repeat('-', 50);
        }

        return Response::make(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain',
            'Content-Disposition' => 'attachment; filename="sites_'.date('Y-m-d').'.txt"',
        ]);
    }

    private function log($action, $site)
    {
        activity_log::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_id' => $site->id,
            'model_name' => 'site',
            'new_values' => json_encode(['name' => $site->name, 'total_budget' => $site->total_budget]),
            'ip_address' => request()->ip(),
            'is_read' => false,
        ]);
    }
}
