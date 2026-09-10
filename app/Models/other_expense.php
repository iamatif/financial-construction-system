<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\OtherExpenseObserver;

#[ObservedBy([OtherExpenseObserver::class])]
class other_expense extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected array $ignoreLogActivity = ['updated_at'];

    protected $fillable = [
        'site_id',
        'bank_account_id',
        'category',
        'amount',
        'expense_date',
        'description',
        'attachment',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'expense_date' => 'date',
    ];

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class, 'bank_account_id');
    }

    public function getCategoryBadgeAttribute(): string
    {
        $palette = ['primary', 'info', 'warning', 'success', 'danger', 'secondary'];

        return $palette[(crc32($this->category ?: 'other') % count($palette))];
    }
}
