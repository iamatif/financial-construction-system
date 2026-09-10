<?php

namespace App\Http\Controllers\Backend;

use App\Models\bill;
use App\Models\Party;
use App\Models\Site;
use App\Models\WorkCategory;
use App\Models\AppSetting;
use App\Models\activity_log;
use App\Enums\BillStatus;
use App\Http\Requests\BillRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BillController
{
    public function index(Request $request)
    {
        $currency = AppSetting::get('currency', 'Rs');

        $siteFilter = $request->get('site_id');
        $partyFilter = $request->get('party_id');
        $statusFilter = $request->get('status');
        $search = trim($request->get('search', ''));

        $query = bill::with(['party', 'site', 'workCategory']);

        if (!empty($siteFilter)) {
            $query->where('site_id', $siteFilter);
        }
        if (!empty($partyFilter)) {
            $query->where('party_id', $partyFilter);
        }
        if (!empty($statusFilter) && in_array($statusFilter, array_column(BillStatus::cases(), 'value'))) {
            $query->where('status', $statusFilter);
        }
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('bill_no', 'like', "%{$search}%")
                  ->orWhereHas('party', fn($p) => $p->where('name', 'like', "%{$search}%"));
            });
        }

        $bills = $query->orderByDesc('bill_date')->paginate(15)->withQueryString();

        $summary = (object) [
            'total_billed' => bill::sum('total_amount'),
            'total_paid' => bill::sum('paid_amount'),
            'outstanding' => bill::sum('balance_amount'),
            'count' => bill::count(),
            'unpaid' => bill::where('status', 'unpaid')->count(),
            'partial' => bill::where('status', 'partially_paid')->count(),
            'paid' => bill::where('status', 'paid')->count(),
        ];

        $sites = Site::orderBy('name')->get();
        $parties = Party::orderBy('name')->get();
        $statuses = BillStatus::cases();

        return view('backend.bills.index', compact('bills', 'currency', 'summary', 'sites', 'parties', 'statuses', 'search'));
    }

    public function create()
    {
        $sites = Site::orderBy('name')->get();
        $parties = Party::orderBy('name')->get();
        $categories = WorkCategory::orderBy('name')->get();
        $maxBillNo = $this->generateBillNo();

        return view('backend.bills.create', compact('sites', 'parties', 'categories', 'maxBillNo'));
    }

    public function store(BillRequest $request)
    {
        $data = $request->validated();
        $data['bill_no'] = $data['bill_no'] ?: $this->generateBillNo();
        $data['paid_amount'] = $data['paid_amount'] ?? 0;

        $bill = DB::transaction(function () use ($data, $request) {
            if ($request->hasFile('attachment')) {
                $data['attachment'] = $request->file('attachment')->store('bills', 'public');
            }

            $bill = bill::create($data); // balance_amount + status auto-set in model

            // Increase the party's outstanding balance by the bill total.
            $party = Party::find($data['party_id']);
            $party->adjustOutstanding($bill->total_amount);

            return $bill;
        });

        $this->log('created', $bill);

        return redirect()->route('bills.show', $bill->id)->with('success', 'Bill created and party outstanding updated.');
    }

    public function show(bill $bill)
    {
        $currency = AppSetting::get('currency', 'Rs');
        $bill->load(['party', 'site', 'workCategory', 'payments']);

        return view('backend.bills.show', compact('bill', 'currency'));
    }

    public function edit(bill $bill)
    {
        $sites = Site::orderBy('name')->get();
        $parties = Party::orderBy('name')->get();
        $categories = WorkCategory::orderBy('name')->get();

        return view('backend.bills.edit', compact('bill', 'sites', 'parties', 'categories'));
    }

    public function update(BillRequest $request, bill $bill)
    {
        $data = $request->validated();
        $data['paid_amount'] = $data['paid_amount'] ?? 0;

        DB::transaction(function () use ($data, $request, $bill) {
            if ($request->hasFile('attachment')) {
                if ($bill->attachment) {
                    Storage::disk('public')->delete($bill->attachment);
                }
                $data['attachment'] = $request->file('attachment')->store('bills', 'public');
            } else {
                unset($data['attachment']);
            }

            $oldTotal = (float) $bill->total_amount;
            $bill->update($data); // recomputes balance + status

            $newTotal = (float) $bill->total_amount;
            $delta = $newTotal - $oldTotal;

            if ($delta != 0 && $bill->party) {
                $bill->party->adjustOutstanding($delta);
            }
        });

        $this->log('updated', $bill->refresh());

        return redirect()->route('bills.show', $bill->id)->with('success', 'Bill updated.');
    }

    public function destroy(bill $bill)
    {
        DB::transaction(function () use ($bill) {
            // Revert the party outstanding attributable to this bill.
            if ($bill->party) {
                $bill->party->adjustOutstanding(-(float) $bill->balance_amount);
            }
            $this->log('deleted', $bill);
            $bill->delete();
        });

        return redirect()->route('bills.index')->with('success', 'Bill deleted and party outstanding reverted.');
    }

    private function generateBillNo(): string
    {
        $last = bill::withTrashed()->orderByDesc('id')->value('bill_no');
        $num = 1;
        if ($last && preg_match('/(\d+)$/', $last, $m)) {
            $num = ((int) $m[1]) + 1;
        } else {
            $num = bill::withTrashed()->count() + 1;
        }
        return 'BILL-' . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
    }

    private function log($action, $bill)
    {
        activity_log::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_id' => $bill->id,
            'model_name' => 'bill',
            'new_values' => json_encode(['bill_no' => $bill->bill_no, 'total' => $bill->total_amount]),
            'ip_address' => request()->ip(),
            'is_read' => false,
        ]);
    }
}
