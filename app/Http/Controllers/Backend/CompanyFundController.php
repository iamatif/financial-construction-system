<?php

namespace App\Http\Controllers\Backend;

use App\Models\CompanyFund;
use App\Models\FundAllocation;
use App\Models\BankAccount;
use App\Models\Site;
use App\Models\activity_log;
use App\Http\Requests\CompanyFundRequest;
use App\Http\Requests\FundAllocationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CompanyFundController
{
    public function index(Request $request)
    {
        $query = CompanyFund::with(['bankAccount', 'allocations'])
            ->orderBy('received_date', 'desc');

        // Filters: date range, account, payment method, search by ref
        if ($request->filled('from')) {
            $query->whereDate('received_date', '>=', $request->get('from'));
        }
        if ($request->filled('to')) {
            $query->whereDate('received_date', '<=', $request->get('to'));
        }
        if ($request->filled('bank_account_id')) {
            $query->where('bank_account_id', $request->get('bank_account_id'));
        }
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->get('payment_method'));
        }
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('ref_no', 'like', '%' . $request->get('search') . '%')
                  ->orWhere('notes', 'like', '%' . $request->get('search') . '%')
                  ->orWhereHas('bankAccount', fn($b) => $b->where('account_name', 'like', '%' . $request->get('search') . '%'));
            });
        }

        $funds = $query->paginate(15)->withQueryString();

        // Filtered totals (match current filter, not global)
        $filtered = (clone $query);

        $summary = (object) [
            'total_received' => (clone $filtered)->sum('amount'),
            'total_allocated' => (clone $filtered)->with('allocations')->get()->sum(fn($f) => (float) $f->allocated_total),
            'total_unallocated' => (clone $filtered)->sum('amount') - (clone $filtered)->with('allocations')->get()->sum(fn($f) => (float) $f->allocated_total),
            'count' => (clone $filtered)->count(),
        ];

        $accounts = BankAccount::orderBy('account_name')->get();
        $paymentMethods = CompanyFund::select('payment_method')->distinct()->pluck('payment_method')->filter()->values();

        return view('backend.company_funds.index', compact('funds', 'summary', 'accounts', 'paymentMethods'));
    }

    public function create()
    {
        $accounts = BankAccount::all();
        return view('backend.company_funds.create', compact('accounts'));
    }

    public function store(CompanyFundRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('funds', 'public');
        }

        $fund = CompanyFund::create($data);

        $this->log('created', $fund);

        return redirect()->route('company_funds.index')->with('success', 'Fund received and bank balance updated.');
    }

    public function show(CompanyFund $fund)
    {
        $fund->load(['bankAccount', 'allocations.site', 'allocations.party']);
        $sites = Site::all();

        // All contractors / vendors / employees — global list (not tied to bills)
        // so the dropdown is usable even before any bill has been recorded.
        $parties = DB::table('parties')
            ->whereNull('deleted_at')
            ->whereIn('type', ['contractor', 'vendor', 'employee'])
            ->orderBy('name')
            ->get(['id', 'name', 'type']);

        return view('backend.company_funds.show', compact('fund', 'sites', 'parties'));
    }

    public function edit(CompanyFund $fund)
    {
        $accounts = BankAccount::all();
        return view('backend.company_funds.edit', compact('fund', 'accounts'));
    }

    public function update(CompanyFundRequest $request, CompanyFund $fund)
    {
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            if ($fund->attachment) {
                Storage::disk('public')->delete($fund->attachment);
            }
            $data['attachment'] = $request->file('attachment')->store('funds', 'public');
        } else {
            unset($data['attachment']);
        }

        $fund->update($data);

        $this->log('updated', $fund);

        return redirect()->route('company_funds.index')->with('success', 'Fund updated successfully.');
    }

    public function destroy(CompanyFund $fund)
    {
        DB::transaction(function () use ($fund) {
            // Break down the allocations before deleting the fund
            $fund->allocations()->delete();
            $fund->delete();
        });

        $this->log('deleted', $fund);

        return redirect()->route('company_funds.index')->with('success', 'Fund deleted and bank balance decreased.');
    }

    /**
     * Allocate a fund's amount across multiple sites.
     */
    public function allocate(FundAllocationRequest $request, $id)
    {
        $fund = CompanyFund::findOrFail($id);

        $incoming = collect($request->input('allocations') ?? []);
        $replaceAll = (bool) $request->input('replace', false);

        $currentlyAllocated = (float) $fund->allocations()->sum('amount');
        $available = (float) $fund->amount - $currentlyAllocated;
        $total = $incoming->sum(fn($row) => (float) ($row['amount'] ?? 0));

        if ($replaceAll && $total > (float) $fund->amount) {
            return back()->withErrors([
                'allocations' => 'Total allocation (' . number_format($total, 2) . ') exceeds the fund amount (' . number_format($fund->amount, 2) . ').',
            ])->withInput();
        }

        if (!$replaceAll && $total > $available) {
            return back()->withErrors([
                'allocations' => 'Allocation amount (' . number_format($total, 2) . ') exceeds the remaining fund balance (' . number_format($available, 2) . ').',
            ])->withInput();
        }

        DB::transaction(function () use ($fund, $incoming, $replaceAll, $request) {
            if ($replaceAll) {
                $fund->allocations()->forceDelete();
            }

            foreach ($incoming as $key => $row) {
                $attachment = null;
                if ($request->hasFile("allocations.{$key}.attachment")) {
                    $attachment = $request->file("allocations.{$key}.attachment")->store('fund-allocations/proofs', 'public');
                }

                FundAllocation::create([
                    'company_fund_id' => $fund->id,
                    'site_id' => $row['site_id'],
                    'party_id' => $row['party_id'] ?? null,
                    'amount' => $row['amount'],
                    'allocation_date' => $row['allocation_date'] ?? $request->input('allocation_date', now()->toDateString()),
                    'notes' => $row['notes'] ?? null,
                    'attachment' => $attachment,
                ]);
            }
        });

        $this->log('allocated', $fund);

        return redirect()->route('company_funds.show', $fund->id)->with('success', 'Fund allocated to sites successfully.');
    }

    /**
     * Remove a single allocation from a fund.
     */
    public function destroyAllocation($id)
    {
        $allocation = FundAllocation::findOrFail($id);

        DB::transaction(function () use ($allocation) {
            if ($allocation->attachment) {
                Storage::disk('public')->delete($allocation->attachment);
            }
            $allocation->delete();
        });

        return redirect()->route('company_funds.show', $allocation->company_fund_id)
            ->with('success', 'Allocation removed successfully.');
    }

    public function log($action, $fund)
    {
        activity_log::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_id' => $fund->id,
            'model_name' => 'company_fund',
            'new_values' => json_encode(['amount' => $fund->amount, 'ref_no' => $fund->ref_no]),
            'ip_address' => request()->ip(),
            'is_read' => false,
        ]);
    }
}
