<?php

namespace App\Http\Controllers\Backend;

use App\Models\Party;
use App\Models\AppSetting;
use App\Models\activity_log;
use App\Enums\PartiesType;
use App\Http\Requests\PartyRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PartyController
{
    public function index(Request $request)
    {
        $currency = AppSetting::get('currency', 'Rs');
        $search = trim($request->get('search', ''));
        $type = $request->get('type'); // contractor | vendor | employee | null (all)

        $query = Party::orderBy('name');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('cnic', 'like', "%{$search}%");
            });
        }

        if (!empty($type) && in_array($type, array_column(PartiesType::cases(), 'value'))) {
            $query->where('type', $type);
        }

        $parties = $query->paginate(15)->withQueryString();

        // Summary widgets
        $summary = (object) [
            'total' => Party::count(),
            'contractors' => Party::where('type', 'contractor')->count(),
            'vendors' => Party::where('type', 'vendor')->count(),
            'employees' => Party::where('type', 'employee')->count(),
            'outstanding' => Party::sum('current_outstanding'),
        ];

        // available filter types
        $types = PartiesType::cases();

        return view('backend.parties.index', compact('parties', 'currency', 'search', 'type', 'summary', 'types'));
    }

    public function create()
    {
        $types = PartiesType::cases();
        return view('backend.parties.create', compact('types'));
    }

    public function store(PartyRequest $request)
    {
        $data = $request->validated();
        $party = Party::create($data);

        $this->log('created', $party);

        return redirect()->route('parties.index')->with('success', 'Party created successfully.');
    }

    public function show(Party $party)
    {
        $currency = AppSetting::get('currency', 'Rs');

        $party->loadCount('bills');

        // Financial stats
        $totalWork = (float) $party->bills()->sum('total_amount');
        $totalPaid = (float) $party->payments()->sum('amount');

        $recentBills = $party->bills()->latest()->limit(5)->get();
        $recentPayments = $party->payments()->latest()->limit(5)->get();

        $stats = (object) [
            'total_work' => $totalWork,
            'total_paid' => $totalPaid,
            'remaining' => $party->current_outstanding,
        ];

        return view('backend.parties.show', compact('party', 'currency', 'stats', 'recentBills', 'recentPayments'));
    }

    public function edit(Party $party)
    {
        $types = PartiesType::cases();
        $hasTransactions = $party->bills()->exists() || $party->payments()->exists();
        return view('backend.parties.edit', compact('party', 'types', 'hasTransactions'));
    }

    public function update(PartyRequest $request, Party $party)
    {
        $data = $request->validated();

        $hasTransactions = $party->bills()->exists() || $party->payments()->exists();

        if ($hasTransactions) {
            // Don't allow opening_balance change once financial history exists.
            unset($data['opening_balance']);
        } else {
            // Recompute outstanding if opening balance changed but no history yet.
            $diff = (float) $data['opening_balance'] - (float) $party->opening_balance;
            $party->current_outstanding = (float) $party->current_outstanding + $diff;
        }

        $party->update($data);

        $this->log('updated', $party);

        return redirect()->route('parties.index')->with('success', 'Party updated successfully.');
    }

    public function destroy(Party $party)
    {
        $this->log('deleted', $party);
        $party->delete();

        return redirect()->route('parties.index')->with('success', 'Party deleted successfully.');
    }

    private function log($action, $party)
    {
        activity_log::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_id' => $party->id,
            'model_name' => 'party',
            'new_values' => json_encode(['name' => $party->name, 'type' => $party->type]),
            'ip_address' => request()->ip(),
            'is_read' => false,
        ]);
    }
}
