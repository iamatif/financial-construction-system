<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Loader extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected array $ignoreLogActivity = ['updated_at'];

    protected $table = 'loaders';

    protected $fillable = [
        'name',
        'phone',
        'cnic',
        'address',
        'opening_balance',
        'current_balance',
        'status',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'status' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function (Loader $loader) {
            $loader->current_balance = $loader->opening_balance ?? 0;
            if (!array_key_exists('status', $loader->getAttributes()) || $loader->status === null) {
                $loader->status = true;
            }
        });
    }

    public function transactions()
    {
        return $this->hasMany(LoaderTransaction::class, 'loader_id');
    }

    /**
     * Running balance = opening balance + work earned - payments given.
     * A positive balance means the loader has more work earned than paid.
     */
    public function recomputeBalance(): void
    {
        $work = (float) $this->transactions()->where('type', 'work')->sum('amount');
        $paid = (float) $this->transactions()->where('type', 'payment')->sum('amount');

        $this->forceFill([
            'current_balance' => round((float) $this->opening_balance + $work - $paid, 2),
        ])->save();
    }

    /**
     * Safely adjust the running balance using a row lock to avoid race conditions.
     */
    public function adjustBalance($delta): void
    {
        if ((float) $delta == 0) {
            return;
        }

        \Illuminate\Support\Facades\DB::table('loaders')
            ->where('id', $this->id)
            ->lockForUpdate()
            ->update(['current_balance' => \Illuminate\Support\Facades\DB::raw('current_balance + ' . (float) $delta)]);
    }
}