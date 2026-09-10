<?php

namespace App\Http\Controllers\Backend;

use App\Models\machinery;
use App\Models\AppSetting;
use App\Models\activity_log;
use App\Http\Requests\MachineryRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MachineryController
{
    public function index()
    {
        $machineries = machinery::withCount('logs')->orderBy('name')->get();
        $currency = AppSetting::get('currency', 'Rs');

        return view('backend.machinery.index', compact('machineries', 'currency'));
    }

    public function create()
    {
        return view('backend.machinery.create');
    }

    public function store(MachineryRequest $request)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status', true);

        $machine = machinery::create($data);

        $this->log('created', $machine);

        return redirect()->route('machinery.index')->with('success', 'Machinery profile created.');
    }

    public function edit(machinery $machinery)
    {
        return view('backend.machinery.edit', compact('machinery'));
    }

    public function update(MachineryRequest $request, machinery $machinery)
    {
        $data = $request->validated();
        $data['status'] = $request->boolean('status', true);

        $machinery->update($data);

        $this->log('updated', $machinery);

        return redirect()->route('machinery.index')->with('success', 'Machinery profile updated.');
    }

    public function destroy(machinery $machinery)
    {
        $this->log('deleted', $machinery);
        $machinery->delete();

        return redirect()->route('machinery.index')->with('success', 'Machinery profile deleted.');
    }

    private function log($action, $machine)
    {
        activity_log::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_id' => $machine->id,
            'model_name' => 'machinery',
            'new_values' => json_encode(['name' => $machine->name]),
            'ip_address' => request()->ip(),
            'is_read' => false,
        ]);
    }
}
