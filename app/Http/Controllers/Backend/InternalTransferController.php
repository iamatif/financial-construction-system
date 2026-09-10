<?php

namespace App\Http\Controllers\Backend;

use App\Http\Requests\InternalTransferRequest;
use App\Models\activity_log;
use App\Models\AppSetting;
use App\Models\BankAccount;
use App\Models\InternalTransfer;
use App\Services\InternalTransferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InternalTransferController
{
    private InternalTransferService $service;

    public function __construct(InternalTransferService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $currency = AppSetting::get('currency', 'Rs');

        $query = InternalTransfer::with(['fromAccount', 'toAccount']);

        if ($request->has('from') && $request->get('from')) {
            $query->whereDate('transfer_date', '>=', $request->get('from'));
        }
        if ($request->has('to') && $request->get('to')) {
            $query->whereDate('transfer_date', '<=', $request->get('to'));
        }

        $transfers = $query->orderByDesc('transfer_date')->paginate(15)->withQueryString();

        $summary = (object) [
            'total' => InternalTransfer::sum('amount'),
            'count' => InternalTransfer::count(),
        ];

        return view('backend.transfers.index', compact('transfers', 'currency', 'summary'));
    }

    public function create()
    {
        $accounts = BankAccount::orderBy('account_name')->get();

        return view('backend.transfers.create', compact('accounts'));
    }

    public function store(InternalTransferRequest $request)
    {
        try {
            $transfer = $this->service->create($request->validated());
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['amount' => $e->getMessage()])->with('error', $e->getMessage());
        }

        $this->log('created', $transfer);

        return redirect()->route('transfers.index')->with('success', 'Transfer completed.');
    }

    public function destroy(InternalTransfer $transfer)
    {
        $this->service->reverse($transfer);

        $this->log('deleted', $transfer);

        return redirect()->route('transfers.index')->with('success', 'Transfer reversed and balances restored.');
    }

    private function log($action, $transfer)
    {
        activity_log::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_id' => $transfer->id,
            'model_name' => 'internal_transfer',
            'new_values' => json_encode([
                'from' => optional($transfer->fromAccount)->account_name,
                'to' => optional($transfer->toAccount)->account_name,
                'amount' => $transfer->amount,
            ]),
            'ip_address' => request()->ip(),
            'is_read' => false,
        ]);
    }
}
