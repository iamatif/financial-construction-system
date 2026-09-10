<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class bill extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected array $ignoreLogActivity = ['updated_at'];

    protected $fillable = [
        'bill_no',
        'party_id',
        'site_id',
        'work_category_id',
        'total_amount',
        'paid_amount',
        'balance_amount',
        'status',
        'bill_date',
        'attachment',
        'notes',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'balance_amount' => 'decimal:2',
        'bill_date' => 'date',
    ];

    protected static function booted(): void
    {
        // Keep balance and status in sync with total/paid.
        static::saving(function (bill $bill) {
            $total = (float) $bill->total_amount;
            $bill->paid_amount = $bill->paid_amount ?: 0;
            $paid = (float) $bill->paid_amount;
            $bill->balance_amount = round($total - $paid, 2);

            if ($total <= 0) {
                $bill->status = 'unpaid';
            } elseif ($paid <= 0) {
                $bill->status = 'unpaid';
            } elseif ($paid >= $total) {
                $bill->status = 'paid';
            } else {
                $bill->status = 'partially_paid';
            }
        });
    }

    public function party()
    {
        return $this->belongsTo(Party::class, 'party_id');
    }

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function workCategory()
    {
        return $this->belongsTo(WorkCategory::class, 'work_category_id');
    }

    public function payments()
    {
        return $this->hasMany(payment::class, 'bill_id');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'paid' => 'success',
            'partially_paid' => 'warning',
            default => 'danger',
        };
    }
}
