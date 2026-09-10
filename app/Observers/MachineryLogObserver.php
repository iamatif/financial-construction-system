<?php

namespace App\Observers;

use App\Models\machinery_log;

class MachineryLogObserver
{
    /**
     * Auto-calculate the total cost whenever a machinery log is saved.
     * total_amount = total_hours * rate_at_time
     */
    public function saving(machinery_log $log): void
    {
        $log->total_amount = round((float) $log->total_hours * (float) $log->rate_at_time, 2);
    }

    public function restored(machinery_log $log): void
    {
        $log->total_amount = round((float) $log->total_hours * (float) $log->rate_at_time, 2);
        $log->saveQuietly();
    }
}
