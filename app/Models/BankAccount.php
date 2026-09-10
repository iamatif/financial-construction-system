<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BankAccount extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected array $ignoreLogActivity = ['updated_at', 'current_balance'];

    protected $fillable = [
        'account_name',
        'account_no',
        'bank_name',
        'branch_code',
        'type',
        'opening_balance',
        'current_balance',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (BankAccount $account) {
            $account->current_balance = $account->opening_balance;
        });
    }

    public function payments()
    {
        return $this->hasMany(payment::class, 'bank_account_id');
    }

    public function outgoingTransfers()
    {
        return $this->hasMany(InternalTransfer::class, 'from_account_id');
    }

    public function incomingTransfers()
    {
        return $this->hasMany(InternalTransfer::class, 'to_account_id');
    }
}
