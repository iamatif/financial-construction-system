<?php

namespace App\Enums;

enum BankAccountType: string {
    case Cash = 'cash';
    case Bank = 'bank';
    case Onlinetransfer = 'onlinetransfer'; 
}