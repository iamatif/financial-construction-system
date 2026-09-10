<?php

namespace App\Models;

use App\Models\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoaderTransaction extends Model
{
    use HasFactory, LogsActivity;

    protected array $ignoreLogActivity = ['updated_at'];

    protected $table = 'loader_transactions';

    protected $fillable = [
        'loader_id',
        'type',
        'amount',
        'transaction_date',
        'ref_no',
        'notes',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    public function loader()
    {
        return $this->belongsTo(Loader::class, 'loader_id');
    }
}