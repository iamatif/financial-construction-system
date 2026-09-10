<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\CompanyFundObserver;

#[ObservedBy([CompanyFundObserver::class])]
class CompanyFund extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected array $ignoreLogActivity = ['updated_at'];

    protected $table = 'company_funds';

    protected $fillable = [
        'amount',
        'received_date',
        'bank_account_id',
        'payment_method',
        'ref_no',
        'attachment',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'received_date' => 'date',
    ];

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function allocations()
    {
        return $this->hasMany(FundAllocation::class, 'company_fund_id');
    }

    /**
     * Total amount allocated out of this fund (across all sites).
     */
    public function getAllocatedTotalAttribute()
    {
        return (float) $this->allocations()->sum('amount');
    }

    /**
     * Remaining unallocated balance of this fund.
     */
    public function getRemainingAttribute()
    {
        return round((float) $this->amount - $this->allocated_total, 2);
    }
}
