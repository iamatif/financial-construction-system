<?php

namespace App\Http\Controllers\Backend;

use App\Models\activity_log;
use App\Models\bill;
use App\Models\WorkCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class WorkCategoryController
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $categories = WorkCategory::with('contractors')
            ->when($search, function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10);

        return view('backend.work_categories.index', compact('categories', 'search'));
    }

    public function create()
    {
        return view('backend.work_categories.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('work_categories', 'name')->whereNull('deleted_at'),
            ],
        ]);

        $category = WorkCategory::create([
            'name' => $data['name'],
            'is_active' => true,
        ]);

        $this->log('created', $category);

        return redirect()->route('work_categories.index')->with('success', 'Work category created successfully.');
    }

    public function edit($id)
    {
        $category = WorkCategory::findOrFail($id);

        return view('backend.work_categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = WorkCategory::findOrFail($id);

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('work_categories', 'name')->ignore($category->id)->whereNull('deleted_at'),
            ],
        ]);

        $category->update([
            'name' => $data['name'],
        ]);

        $this->log('updated', $category);

        return redirect()->route('work_categories.index')->with('success', 'Work category updated successfully.');
    }

    public function toggle($id)
    {
        $category = WorkCategory::findOrFail($id);
        $category->update(['is_active' => ! $category->is_active]);

        return redirect()->route('work_categories.index')->with('success', 'Status updated.');
    }

    public function destroy($id)
    {
        $category = WorkCategory::findOrFail($id);

        if ($category->contractors()->exists()) {
            return redirect()->route('work_categories.index')->with('error', 'Cannot delete category — it is linked to contractors.');
        }

        if ($category->bills()->exists()) {
            return redirect()->route('work_categories.index')->with('error', 'Cannot delete category — it is linked to bills.');
        }

        $this->log('deleted', $category);
        $category->delete();

        return redirect()->route('work_categories.index')->with('success', 'Work category deleted successfully.');
    }

    public function report()
    {
        $categories = WorkCategory::withCount('contractors')->orderBy('name')->get();

        $rows = $categories->map(function ($category) {
            $bills = bill::where('work_category_id', $category->id)->get();
            $total = $bills->sum('total_amount');
            $paid = $bills->sum('paid_amount');

            return (object) [
                'name' => $category->name,
                'contractors_count' => $category->contractors_count,
                'total' => $total,
                'paid' => $paid,
                'outstanding' => $total - $paid,
            ];
        });

        $totals = (object) [
            'total' => $rows->sum('total'),
            'paid' => $rows->sum('paid'),
            'outstanding' => $rows->sum('outstanding'),
        ];

        return view('backend.work_categories.report', compact('rows', 'totals'));
    }

    private function log($action, $category)
    {
        activity_log::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'model_id' => $category->id,
            'model_name' => 'work_category',
            'new_values' => json_encode(['name' => $category->name]),
            'ip_address' => request()->ip(),
            'is_read' => false,
        ]);
    }
}
