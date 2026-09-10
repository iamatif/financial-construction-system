<?php

namespace App\Models\Traits;

use App\Models\activity_log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

/**
 * Automatically records every financial change (create / update / delete) into the
 * activity_logs audit trail, capturing BOTH the old and new values plus IP address.
 *
 * Usage:
 *     use LogsActivity;
 *
 * To exclude noisy fields from update logging (e.g. balance synced by observers):
 *     protected array $ignoreLogActivity = ['updated_at', 'current_balance'];
 *
 * The `deleted` event snapshots the full record so an admin can always see exactly
 * what was removed, even after a soft-delete.
 */
trait LogsActivity
{
    protected static function bootLogsActivity(): void
    {
        static::created(function ($model) {
            static::recordActivity($model, 'created', [], $model->getAttributes());
        });

        static::updated(function ($model) {
            if (! $model->getChanges() || $model->isLogActivityIgnored($model->getChanges())) {
                return;
            }

            $old = array_intersect_key($model->getOriginal(), $model->getChanges());
            $new = $model->getChanges();

            static::recordActivity($model, 'updated', $old, $new);
        });

        static::deleted(function ($model) {
            // Full snapshot of what was removed, so the trail is verifiable later.
            static::recordActivity($model, 'deleted', $model->getAttributes(), $model->getAttributes());
        });
    }

    protected function isLogActivityIgnored(array $changes): bool
    {
        $ignored = property_exists($this, 'ignoreLogActivity') ? $this->ignoreLogActivity : ['updated_at'];

        foreach (array_keys($changes) as $field) {
            if (! in_array($field, $ignored, true)) {
                return false;
            }
        }

        return true;
    }

    protected static function recordActivity($model, string $action, array $old, array $new): void
    {
        try {
            activity_log::create([
                'user_id'    => Auth::id(),
                'action'     => $action,
                'model_id'   => $model->getKey(),
                'model_name' => class_basename($model),
                'old_values' => json_encode($old ?: null),
                'new_values' => json_encode($new ?: null),
                'ip_address' => request()->ip(),
                'is_read'    => false,
            ]);

            // Any financial change means the dashboard & navbar snapshots are stale.
            Cache::forget('dashboard.widgets');
            Cache::forget('nav.widgets');
        } catch (\Throwable $e) {
            // Never let audit-logging break the primary business operation.
        }
    }
}
