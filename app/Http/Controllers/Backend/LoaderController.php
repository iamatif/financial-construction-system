<?php

namespace App\Http\Controllers\Backend;

use App\Models\Loader;
use App\Models\LoaderTransaction;
use App\Models\AppSetting;
use App\Models\activity_log;
use App\Http\Requests\LoaderRequest;
use App\Http\Requests\LoaderTransactionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoaderController
{
    public function index(Request $request)
    {
        $currency = AppSetting::get('currency', 'Rs');
        $search = trim($request->get('search', ''));

        $query = Loader::withCount('transactions');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('cnic', 'like', "%{$search}%");
            });
        }

        $loaders = $query->orderBy('name')->paginate(15)->withQueryString();

        $summary = (object) [
            'total' => Loader::count(),
            'active' => Loader::where('status', true)->count(),
            'balance' => Loader::sum('current_balance'),
        ];

        return view('backend.loaders.index', compact('loaders', 'currency', 'search', 'summary'));
    }

    public function create()
    {
        return view('backend.loaders.create');
    }

    public function store(LoaderRequest $request)
    {
        $data = $request->validated();
        $loader = Loader::create($data);

        $this->log('created', $loader);

        return redirect()->route('loaders.index')->with('success', 'Loader profile created successfully.');
    }

    public function show(Loader $loader)
    {
        $currency = AppSetting::get('currency', 'Rs');

        $loader->load([
            'transactions' => fn($q) => $q->orderByDesc('transaction_date')->orderByDesc('id'),
        ]);

        // Running balance shown line by line (opening -> latest)
        $reversed = $loader->transactions->reverse()->values();
        $running = (float) $loader->opening_balance;
        $history = [];
        foreach ($reversed as $t) {
            $running += $t->type === 'work' ? (float) $t->amount : -1 * (float) $t->amount;
            $history[] = (object) [
                'id' => $t->id,
                'type' => $t->type,
                'amount' => (float) $t->amount,
                'date' => $t->transaction_date ? $t->transaction_date->toDateString() : '—',
                'ref_no' => $t->ref_no,
                'notes' => $t->notes,
                'balance' => round($running, 2),
            ];
        }

        return view('backend.loaders.show', compact('loader', 'currency', 'history'));
    }

    public function edit(Loader $loader)
    {
        $hasTransactions = $loader->transactions()->exists();
        return view('backend.loaders.edit', compact('loader', 'hasTransactions'));
    }

    public function update(LoaderRequest $request, Loader $loader)
    {
        $data = $request->validated();

        $hasTransactions = $loader->transactions()->exists();

        if ($hasTransactions) {
            unset($data['opening_balance']);
        } else {
            $diff = (float) $data['opening_balance'] - (float) $loader->opening_balance;
            $loader->current_balance = round((float) $loader->current_balance + $diff, 2);
        }

        $loader->update($data);

        $this->log('updated', $loader);

        return redirect()->route('loaders.show', $loader->id)->with('success', 'Loader profile updated successfully.');
    }

    public function destroy(Loader $loader)
    {
        $this->log('deleted', $loader);
        $loader->delete();

        return redirect()->route('loaders.index')->with('success', 'Loader profile deleted successfully.');
    }

    /**
     * Record a khata transaction (payment to loader, or labour work earned).
     * +work increases what is owed to the loader; +payment decreases it.
     */
    public function storeTransaction(LoaderTransactionRequest $request, Loader $loader)
    {
        $data = $request->validated();
        $data['loader_id'] = $loader->id;

        $delta = $data['type'] === 'work' ? (float) $data['amount'] : -1 * (float) $data['amount'];

        DB::transaction(function () use ($loader, $data, $delta) {
            $tx = LoaderTransaction::create($data);
            $loader->adjustBalance($delta);
            $this->log('transaction', $loader, $tx->fresh());
        });

        return redirect()->route('loaders.show', $loader->id)
            ->with('success', ucfirst($data['type']) . ' recorded successfully.');
    }

    public function destroyTransaction(Loader $loader, LoaderTransaction $transaction)
    {
        $delta = $transaction->type === 'work' ? -1 * (float) $transaction->amount : (float) $transaction->amount;

        DB::transaction(function () use ($loader, $transaction, $delta) {
            $this->log('transaction_deleted', $loader, $transaction);
            $transaction->delete();
            $loader->adjustBalance($delta);
        });

        return redirect()->route('loaders.show', $loader->id)
            ->with('success', 'Transaction removed and balance adjusted.');
    }

    private function log($action, $loader, ?LoaderTransaction $tx = null)
    {
        activity_log::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_id' => $loader->id,
            'model_name' => 'loader',
            'new_values' => json_encode([
                'loader' => $loader->name,
                'type' => $tx->type ?? null,
                'amount' => $tx->amount ?? $loader->current_balance,
                'date' => isset($tx) && $tx->transaction_date ? $tx->transaction_date->toDateString() : null,
            ]),
            'ip_address' => request()->ip(),
            'is_read' => false,
        ]);
    }
}