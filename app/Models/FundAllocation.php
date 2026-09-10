<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FundAllocation extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected array $ignoreLogActivity = ['updated_at'];

    protected $table = 'fund_allocations';

    protected $fillable = [
        'company_fund_id',
        'site_id',
        'party_id',
        'amount',
        'allocation_date',
        'notes',
        'attachment',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'allocation_date' => 'date',
    ];

    public function companyFund()
    {
        return $this->belongsTo(CompanyFund::class, 'company_fund_id');
    }

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id');
    }

    public function party()
    {
        return $this->belongsTo(Party::class, 'party_id');
    }
}
