<?php

namespace App\Http\Controllers\Backend;

use App\Models\bill;
use App\Models\CompanyFund;
use App\Models\other_expense;
use App\Models\payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Centralized Media Gallery — everything the system has ever uploaded in one place.
 * Sources: Payment Proofs, Bill Attachments, Expense Receipts, Fund Attachments.
 */
class MediaController
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'all');   // all | payment | bill | expense | fund
        $q    = $request->get('q');

        $items = collect();

        if ($type === 'all' || $type === 'payment') {
            $items = $items->concat($this->collectFrom(payment::whereNotNull('payment_proof'), 'payment'));
        }
        if ($type === 'all' || $type === 'bill') {
            $items = $items->concat($this->collectFrom(bill::whereNotNull('attachment'), 'bill'));
        }
        if ($type === 'all' || $type === 'expense') {
            $items = $items->concat($this->collectFrom(other_expense::whereNotNull('attachment'), 'expense'));
        }
        if ($type === 'all' || $type === 'fund') {
            $items = $items->concat($this->collectFrom(CompanyFund::whereNotNull('attachment'), 'fund'));
        }

        // Only files that actually exist on disk.
        $items = $items->filter(fn ($it) => $it->exists);

        if ($q) {
            $items = $items->filter(fn ($it) => Str::contains(strtolower($it->title), strtolower($q)));
        }

        // Sort newest first by the underlying record's date.
        $items = $items->sortByDesc('date')->values();

        $summary = (object) [
            'total'   => $items->count(),
            'payment' => $items->where('type', 'payment')->count(),
            'bill'    => $items->where('type', 'bill')->count(),
            'expense' => $items->where('type', 'expense')->count(),
            'fund'    => $items->where('type', 'fund')->count(),
        ];

        return view('backend.media.index', compact('items', 'summary', 'type', 'q'));
    }

    /**
     * Download a specific file by type + record id + filename.
     */
    public function download(Request $request, $source, $modelId, $file)
    {
        $map = [
            'payment' => [payment::class, 'payment_proof', 'payments.show'],
            'bill'    => [bill::class, 'attachment', 'bills.show'],
            'expense' => [other_expense::class, 'attachment', 'other_expenses.show'],
            'fund'    => [CompanyFund::class, 'attachment', 'company_funds.show'],
        ];

        if (! isset($map[$source])) {
            abort(404);
        }

        [$modelClass, $field, ] = $map[$source];
        $record = $modelClass::withTrashed()->find($modelId);

        if (! $record || ! $record->{$field}) {
            abort(404);
        }

        if (basename($record->{$field}) !== $file) {
            abort(404);
        }

        if (! Storage::disk('public')->exists($record->{$field})) {
            abort(404);
        }

        return Storage::disk('public')->download($record->{$field});
    }

    /**
     * Normalize a query of records that have a single attachment field into media items.
     */
    private function collectFrom($query, string $type)
    {
        $disk = Storage::disk('public');

        return $query->get()->map(function ($record) use ($type, $disk) {
            $field  = $type === 'payment' ? 'payment_proof' : 'attachment';
            $path   = $record->{$field};

            if (! $path) {
                return null;
            }

            $exists = $disk->exists($path);

            $title = match ($type) {
                'payment' => $record->payment_no ?? 'Payment proof',
                'bill'    => $record->bill_no ?? 'Bill attachment',
                'expense' => $record->category ?? 'Receipt attachment',
                default  => 'Fund attachment',
            };

            if ($type === 'expense' && $record->category) {
                $title = $record->category . ' — ' . ($record->description ?: 'receipt');
            }

            $route = match ($type) {
                'payment' => 'payments.show',
                'bill'    => 'bills.show',
                'expense' => 'other_expenses.show',
                'fund'    => 'company_funds.show',
            };

            return (object) [
                'type'       => $type,
                'model_id'   => $record->id,
                'title'      => $title,
                'filename'   => basename($path),
                'path'       => $path,
                'url'        => $exists ? Storage::disk('public')->url($path) : null,
                'download'   => route('media.download', [$type, $record->id, basename($path)]),
                'record_url' => $route ? (route($route, $record->id)) : null,
                'date'       => $record->created_at ?? now(),
                'size'       => $exists ? $disk->size($path) : 0,
                'is_image'   => $exists && in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), ['jpg','jpeg','png','gif','webp','bmp','svg']),
                'exists'     => $exists,
            ];
        })->filter();
    }
}
