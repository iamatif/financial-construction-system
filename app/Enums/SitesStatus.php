<?php

namespace App\Enums;

enum SitesStatus: string {
    case Active = 'active';
    case OnHold = 'on-hold';
    case Completed = 'completed';
    case Pending = 'pending';
    case Inactive = 'inactive';
    case Archeived = 'archeived';
}
