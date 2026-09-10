<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class machinery extends Model
{
    use HasFactory, LogsActivity;

    protected array $ignoreLogActivity = ['updated_at'];

    protected $table = 'machineries';

    protected $fillable = [
        'name',
        'owner_name',
        'vechile_no',
        'hourly_rate',
        'status',
    ];

    protected $casts = [
        'hourly_rate' => 'decimal:2',
        'status' => 'boolean',
    ];

    public function logs()
    {
        return $this->hasMany(machinery_log::class, 'machinery_id');
    }
}
