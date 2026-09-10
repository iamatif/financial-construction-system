<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\MachineryLogObserver;

#[ObservedBy([MachineryLogObserver::class])]
class machinery_log extends Model
{
    use HasFactory, LogsActivity;

    protected array $ignoreLogActivity = ['updated_at'];

    protected $fillable = [
        'machinery_id',
        'site_id',
        'work_date',
        'total_hours',
        'rate_at_time',
        'total_amount',
        'notes',
    ];

    protected $casts = [
        'work_date' => 'date',
        'total_hours' => 'decimal:2',
        'rate_at_time' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    public function machinery()
    {
        return $this->belongsTo(machinery::class, 'machinery_id');
    }

    public function site()
    {
        return $this->belongsTo(Site::class, 'site_id');
    }
}
