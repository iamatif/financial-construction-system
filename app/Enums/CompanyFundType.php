<?php
namespace App\Enums;

enum CompanyFundType: string{
    case Bank= 'bank';
    case Cash = 'Cash';
    case BankTransfer = 'BankTransfer';
}