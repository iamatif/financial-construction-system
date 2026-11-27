<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Site extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    protected array $ignoreLogActivity = ['updated_at'];

    protected $fillable = [
        'name',
        'location',
        'total_budget',
        'status',
        'start_date',
        'end_date',
        'notes',
    ];

    protected $casts = [
        'total_budget' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    /**
     * Total spent on this site so far (sum of bills paid + other site expenses).
     * Falls back to 0 when no related data exists yet.
     */
    public function getTotalSpentAttribute(): float
    {
        $billsPaid = (float) DB::table('bills')
            ->whereNull('deleted_at')
            ->where('site_id', $this->id)
            ->sum('paid_amount');

        $otherExpenses = (float) DB::table('other_expenses')
            ->whereNull('deleted_at')
            ->where('site_id', $this->id)
            ->sum('amount');

        return round($billsPaid + $otherExpenses, 2);
    }

    /**
     * Budget utilization percentage: (Total Spent / Total Budget) * 100.
     */
    public function getBudgetUtilizationAttribute(): float
    {
        if ($this->total_budget <= 0) {
            return 0.0;
        }

        return round(($this->total_spent / $this->total_budget) * 100, 2);
    }

    /**
     * Flag whether the site has exceeded the high utilization threshold (80%).
     */
    public function getHighUtilizationAttribute(): bool
    {
        return $this->budget_utilization > 80;
    }

    public function bills()
    {
        return $this->hasMany(bill::class, 'site_id');
    }

    public function payments()
    {
        return $this->hasMany(payment::class, 'site_id');
    }

    public function machineryLogs()
    {
        return $this->hasMany(machinery_log::class, 'site_id');
    }

    public function otherExpenses()
    {
        return $this->hasMany(other_expense::class, 'site_id');
    }

    public function allocations()
    {
        return $this->hasMany(FundAllocation::class, 'site_id');
    }

    /**
     * Automatically mark finished sites as "completed" so they no longer clutter
     * the active dashboard progress. A site qualifies when its end date has passed.
     * Returns the number of sites that were archived.
     */
    public static function archiveCompleted(): int
    {
        return static::where('status', 'active')
            ->whereNotNull('end_date')
            ->where('end_date', '<', now()->toDateString())
            ->update(['status' => 'completed']);
    }
}
