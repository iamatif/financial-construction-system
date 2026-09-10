<?php

namespace App\Http\Controllers\Backend;

use App\Models\bill;
use App\Models\BankAccount;
use App\Models\Party;
use App\Models\Site;
use App\Models\AppSetting;
use App\Models\activity_log;
use App\Models\payment;
use App\Services\PaymentService;
use App\Http\Requests\PaymentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController
{
    private PaymentService $service;

    public function __construct(PaymentService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $currency = AppSetting::get('currency', 'Rs');

        $siteFilter = $request->get('site_id');
        $partyFilter = $request->get('party_id');
        $dateFrom = $request->get('from');
        $dateTo = $request->get('to');

        $query = payment::with(['party', 'site', 'bankAccount', 'bill']);

        if (!empty($siteFilter)) {
            $query->where('site_id', $siteFilter);
        }
        if (!empty($partyFilter)) {
            $query->where('party_id', $partyFilter);
        }
        if (!empty($dateFrom)) {
            $query->whereDate('payment_date', '>=', $dateFrom);
        }
        if (!empty($dateTo)) {
            $query->whereDate('payment_date', '<=', $dateTo);
        }

        $payments = $query->orderByDesc('payment_date')->paginate(15)->withQueryString();

        $summary = (object) [
            'total' => payment::sum('amount'),
            'count' => payment::count(),
            'this_month' => payment::whereYear('payment_date', now()->year)
                ->whereMonth('payment_date', now()->month)->sum('amount'),
        ];

        $sites = Site::orderBy('name')->get();
        $parties = Party::orderBy('name')->get();

        return view('backend.payments.index', compact('payments', 'currency', 'summary', 'sites', 'parties'));
    }

    public function create()
    {
        $currency = AppSetting::get('currency', 'Rs');
        $sites = Site::orderBy('name')->get();
        $parties = Party::orderBy('name')->get();
        $accounts = BankAccount::orderBy('account_name')->get();
        $maxPaymentNo = $this->service->nextPaymentNo();

        return view('backend.payments.create', compact('sites', 'parties', 'accounts', 'maxPaymentNo', 'currency'));
    }

    public function store(PaymentRequest $request)
    {
        try {
            $payment = $this->service->create(
                $request->validated(),
                $request->file('payment_proof')
            );
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['amount' => $e->getMessage()])->with('error', $e->getMessage());
        }

        $this->log('created', $payment);

        return redirect()->route('payments.show', $payment->id)->with('success', 'Payment recorded and balances updated.');
    }

    public function show(payment $payment)
    {
        $currency = AppSetting::get('currency', 'Rs');
        $payment->load(['party', 'site', 'bankAccount', 'bill']);

        return view('backend.payments.show', compact('payment', 'currency'));
    }

    public function edit(payment $payment)
    {
        $currency = AppSetting::get('currency', 'Rs');
        $sites = Site::orderBy('name')->get();
        $parties = Party::orderBy('name')->get();
        $accounts = BankAccount::orderBy('account_name')->get();
        $availableBills = $payment->bill
            ? [$payment->bill]
            : collect();

        return view('backend.payments.edit', compact('payment', 'sites', 'parties', 'accounts', 'currency', 'availableBills'));
    }

    public function update(PaymentRequest $request, payment $payment)
    {
        try {
            $this->service->update($payment, $request->validated(), $request->file('payment_proof'));
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['amount' => $e->getMessage()])->with('error', $e->getMessage());
        }

        $this->log('updated', $payment->refresh());

        return redirect()->route('payments.show', $payment->id)->with('success', 'Payment updated and balances re-synced.');
    }

    public function destroy(payment $payment)
    {
        $this->service->delete($payment);

        $this->log('deleted', $payment);

        return redirect()->route('payments.index')->with('success', 'Payment deleted and balances reverted.');
    }

    /**
     * JSON: for a selected site, return bills that still have a remaining balance,
     * plus the party the bill belongs to. Used to populate the payment dropdown
     * and auto-fill the amount.
     */
    public function billsForSite(Request $request)
    {
        $siteId = $request->get('site_id');

        $bills = bill::where('site_id', $siteId)
            ->where('balance_amount', '>', 0)
            ->with('party')
            ->orderByDesc('bill_date')
            ->get()
            ->map(fn($b) => [
                'id' => $b->id,
                'text' => $b->bill_no . ' — ' . optional($b->party)->name . ' (remaining ' . number_format($b->balance_amount, 2) . ')',
                'party_id' => $b->party_id,
                'remaining' => number_format($b->balance_amount, 2),
            ]);

        return response()->json($bills);
    }

    private function log($action, $payment)
    {
        activity_log::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_id' => $payment->id,
            'model_name' => 'payment',
            'new_values' => json_encode(['payment_no' => $payment->payment_no, 'amount' => $payment->amount]),
            'ip_address' => request()->ip(),
            'is_read' => false,
        ]);
    }
}
