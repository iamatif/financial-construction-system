<?php

namespace App\Http\Controllers\Backend;

use App\Models\bill;
use App\Models\CompanyFund;
use App\Models\FundAllocation;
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
    private const PREVIEW_TYPES = [
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'bmp' => 'image/bmp',
    ];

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
            'payment' => [payment::class, 'payment_proof'],
            'bill' => [bill::class, 'attachment'],
            'expense' => [other_expense::class, 'attachment'],
            'fund' => [CompanyFund::class, 'attachment'],
            'allocation' => [FundAllocation::class, 'attachment'],
        ];

        if (! isset($map[$source])) {
            abort(404);
        }

        [$modelClass, $field] = $map[$source];
        $record = $modelClass::withTrashed()->find($modelId);

        if (! $record || ! $record->{$field}) {
            abort(404);
        }

        if (basename($record->{$field}) !== $file) {
            abort(404);
        }

        $path = $record->{$field};
        $disk = Storage::disk('public');
        if (! $disk->exists($path)) {
            abort(404);
        }

        $headers = ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff'];
        $previewType = self::PREVIEW_TYPES[strtolower(pathinfo($path, PATHINFO_EXTENSION))] ?? null;
        if ($request->boolean('inline') && $previewType !== null) {
            return $disk->response($path, null, $headers + ['Content-Type' => $previewType]);
        }

        return $disk->download($path, null, $headers);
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

            $download = route('media.download', [$type, $record->id, basename($path)], false);

            return (object) [
                'type'       => $type,
                'model_id'   => $record->id,
                'title'      => $title,
                'filename'   => basename($path),
                'path'       => $path,
                'url'        => $exists ? $download . '?inline=1' : null,
                'download'   => $download,
                'record_url' => $route ? (route($route, $record->id)) : null,
                'date'       => $record->created_at ?? now(),
                'size'       => $exists ? $disk->size($path) : 0,
                'is_image'   => $exists && isset(self::PREVIEW_TYPES[strtolower(pathinfo($path, PATHINFO_EXTENSION))]),
                'exists'     => $exists,
            ];
        })->filter();
    }
}
