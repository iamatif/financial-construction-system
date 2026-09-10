<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Party extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected array $ignoreLogActivity = ['updated_at'];

    protected $fillable = [
        'name',
        'type',
        'phone',
        'cnic',
        'address',
        'opening_balance',
        'current_outstanding',
        'status',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'current_outstanding' => 'decimal:2',
        'status' => 'boolean',
    ];

    protected static function booted(): void
    {
        // On creation, the outstanding balance starts at the opening balance.
        static::creating(function (Party $party) {
            $party->current_outstanding = $party->opening_balance ?? 0;
            if (!array_key_exists('status', $party->getAttributes()) || $party->status === null) {
                $party->status = true;
            }
        });
    }

    public function bills()
    {
        return $this->hasMany(bill::class, 'party_id');
    }

    public function payments()
    {
        return $this->hasMany(payment::class, 'party_id');
    }

    /**
     * Safely adjust the outstanding balance, using a row lock to avoid race conditions.
     */
    public function adjustOutstanding($delta): void
    {
        if ((float) $delta == 0) {
            return;
        }

        \Illuminate\Support\Facades\DB::table('parties')
            ->where('id', $this->id)
            ->lockForUpdate()
            ->update(['current_outstanding' => \Illuminate\Support\Facades\DB::raw('current_outstanding + ' . (float) $delta)]);
    }
}
