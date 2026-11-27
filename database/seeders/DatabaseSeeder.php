<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\activity_log;
use App\Models\BankAccount;
use App\Models\bill;
use App\Models\company_fund;
use App\Models\fund_allocation;
use App\Models\machinery;
use App\Models\machinery_log;
use App\Models\other_expense;
use App\Models\Party;
use App\Models\payment;
use App\Models\Site;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'atifabbas296@gmail.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        $manager = User::create([
            'name' => 'Manager User',
            'email' => 'admin@portal.com',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        // 2. Bank Accounts
        $all_account= BankAccount::factory(10)->create();

        $meezan = BankAccount::create([
            'account_name' => 'Meezan Bank - Main',
            'account_no' => '010203040506',
            'type' => 'bank',
            'current_balance' => 2000000.00,
        ]);

        $hbl = BankAccount::create([
            'account_name' => 'HBL - Corporate',
            'account_no' => '12345678901234',
            'type' => 'bank',
            'current_balance' => 1500000.00,
        ]);

        $cash = BankAccount::create([
            'account_name' => 'Office Cash (Petty)',
            'account_no' => 'CASH-001',
            'type' => 'cash',
            'current_balance' => 100000.00,
        ]);

        $wallet = BankAccount::create([
            'account_name' => 'JazzCash - Operations',
            'account_no' => '03001234567',
            'type' => 'digital_wallet',
            'current_balance' => 50000.00,
        ]);

        // 3. Sites
        $siteA = Site::create([
            'name' => 'Gulberg Commercial Plaza',
            'locations' => 'Gulberg III, Lahore',
            'total_budget' => 5000000.00,
            'status' => 'active',
            'start_date' => '2026-01-15',
            'notes' => 'Primary commercial project - 5 floors',
        ]);

        $siteB = Site::create([
            'name' => 'DHA Phase 6 Villa',
            'locations' => 'DHA Phase 6, Lahore',
            'total_budget' => 3000000.00,
            'status' => 'active',
            'start_date' => '2026-03-01',
            'notes' => 'Residential villa project - 2 kanal',
        ]);

        $siteC = Site::create([
            'name' => 'Bahria Town Apartments',
            'locations' => 'Bahria Town, Rawalpindi',
            'total_budget' => 8000000.00,
            'status' => 'active',
            'start_date' => '2026-02-10',
            'notes' => '10-storey apartment block',
        ]);

        $siteD = Site::create([
            'name' => 'Johar Town Office Complex',
            'locations' => 'Johar Town, Lahore',
            'total_budget' => 4500000.00,
            'status' => 'pending',
            'start_date' => '2026-06-01',
            'notes' => 'Corporate office building - on hold',
        ]);

        // 4. Parties

        $all_contractors = Party::factory(10)->create();

        $contractor1 = Party::create([
            'name' => 'Aslam Electrician',
            'parties_type' => 'contractor',
            'email' => 'aslam@gmail.com',
            'phone' => '03001112223',
            'city' => 'Lahore',
            'cnic' => '35201-0000000-1',
            'address' => 'Gulberg, Lahore',
        ]);

        $contractor2 = Party::create([
            'name' => 'Bashir Plumbing',
            'parties_type' => 'contractor',
            'email' => 'bashir.plumb@yahoo.com',
            'phone' => '03002223334',
            'city' => 'Lahore',
            'cnic' => '35201-2222222-2',
            'address' => 'DHA Phase 5, Lahore',
        ]);

        $contractor3 = Party::create([
            'name' => 'Raza Builders',
            'parties_type' => 'contractor',
            'email' => 'raza.builders@gmail.com',
            'phone' => '03113334445',
            'city' => 'Rawalpindi',
            'cnic' => '13101-3333333-3',
            'address' => 'Satellite Town, Rawalpindi',
        ]);

        $vendor1 = Party::create([
            'name' => 'Ittehad Steel',
            'parties_type' => 'vendor',
            'email' => 'info@ittehadsteel.com',
            'phone' => '03004445556',
            'city' => 'Lahore',
            'cnic' => '35201-4444444-4',
            'address' => 'Badami Bagh, Lahore',
        ]);

        $vendor2 = Party::create([
            'name' => 'Khan Cement Supply',
            'parties_type' => 'vendor',
            'email' => 'khan.cement@gmail.com',
            'phone' => '03215556667',
            'city' => 'Lahore',
            'cnic' => '35201-5555555-5',
            'address' => 'Multan Road, Lahore',
        ]);

        $vendor3 = Party::create([
            'name' => 'Haider Tiles & Ceramics',
            'parties_type' => 'vendor',
            'email' => 'haider.tiles@hotmail.com',
            'phone' => '03336667778',
            'city' => 'Faisalabad',
            'cnic' => '32101-6666666-6',
            'address' => 'D Ground, Faisalabad',
        ]);

        $employee1 = Party::create([
            'name' => 'Imran Khan',
            'parties_type' => 'employee',
            'email' => 'imran@company.com',
            'phone' => '03417778889',
            'city' => 'Lahore',
            'cnic' => '35201-7777777-7',
            'address' => 'Model Town, Lahore',
        ]);

        // 5. Machineries
        $loader = machinery::create([
            'name' => 'JCB Loader - L1',
            'owner_name' => 'Malik Sahab',
            'vechile_no' => 'LEA-2024',
            'hourly_rate' => 3000.00,
        ]);

        $excavator = machinery::create([
            'name' => 'CAT Excavator - E1',
            'owner_name' => 'Butt Traders',
            'vechile_no' => 'PIT-5566',
            'hourly_rate' => 5000.00,
        ]);

        $crane = machinery::create([
            'name' => 'Hyundai Crane - C1',
            'owner_name' => 'Rao Machinery',
            'vechile_no' => 'PK-7788',
            'hourly_rate' => 7000.00,
        ]);

        $compactor = machinery::create([
            'name' => 'Compactor Machine - CM1',
            'owner_name' => 'Sultan Sahab',
            'vechile_no' => 'ABC-1234',
            'hourly_rate' => 2500.00,
        ]);

        // 6. Company Funds (Income)
        $fund1 = company_fund::create([
            'amount' => 1000000.00,
            'received_date' => '2026-01-20',
            'bank_accounts_id' => $meezan->id,
            'payment_method' => 'Bank Transfer',
            'reference_no' => 'TXN-998877',
            'attatcment' => 'funds/proof_001.jpg',
            'notes' => 'Initial investment - Week 1',
        ]);

        $fund2 = company_fund::create([
            'amount' => 750000.00,
            'received_date' => '2026-02-10',
            'bank_accounts_id' => $meezan->id,
            'payment_method' => 'Cheque',
            'reference_no' => 'CHQ-445566',
            'attatcment' => 'funds/proof_002.jpg',
            'notes' => 'Monthly allocation - February',
        ]);

        $fund3 = company_fund::create([
            'amount' => 500000.00,
            'received_date' => '2026-03-05',
            'bank_accounts_id' => $hbl->id,
            'payment_method' => 'Online',
            'reference_no' => 'OL-778899',
            'attatcment' => null,
            'notes' => 'March top-up from HBL',
        ]);

        $fund4 = company_fund::create([
            'amount' => 1200000.00,
            'received_date' => '2026-04-01',
            'bank_accounts_id' => $meezan->id,
            'payment_method' => 'Bank Transfer',
            'reference_no' => 'TXN-112233',
            'attatcment' => 'funds/proof_004.jpg',
            'notes' => 'Quarter 2 initial fund',
        ]);

        // 7. Fund Allocations
        fund_allocation::create([
            'company_fund_id' => $fund1->id,
            'site_id' => $siteA->id,
            'amount' => 600000.00,
            'allocation_date' => '2026-01-21',
            'notes' => 'Gulberg project startup allocation',
        ]);

        fund_allocation::create([
            'company_fund_id' => $fund1->id,
            'site_id' => $siteB->id,
            'amount' => 400000.00,
            'allocation_date' => '2026-01-22',
            'notes' => 'DHA Villa initial allocation',
        ]);

        fund_allocation::create([
            'company_fund_id' => $fund2->id,
            'site_id' => $siteA->id,
            'amount' => 500000.00,
            'allocation_date' => '2026-02-11',
            'notes' => 'Gulberg monthly allocation',
        ]);

        fund_allocation::create([
            'company_fund_id' => $fund2->id,
            'site_id' => $siteC->id,
            'amount' => 250000.00,
            'allocation_date' => '2026-02-12',
            'notes' => 'Bahria Town seed allocation',
        ]);

        fund_allocation::create([
            'company_fund_id' => $fund3->id,
            'site_id' => $siteB->id,
            'amount' => 300000.00,
            'allocation_date' => '2026-03-06',
            'notes' => 'DHA Villa March allocation',
        ]);

        fund_allocation::create([
            'company_fund_id' => $fund3->id,
            'site_id' => $siteC->id,
            'amount' => 200000.00,
            'allocation_date' => '2026-03-07',
            'notes' => 'Bahria Town March allocation',
        ]);

        fund_allocation::create([
            'company_fund_id' => $fund4->id,
            'site_id' => $siteA->id,
            'amount' => 500000.00,
            'allocation_date' => '2026-04-02',
            'notes' => 'Gulberg Q2 allocation',
        ]);

        fund_allocation::create([
            'company_fund_id' => $fund4->id,
            'site_id' => $siteC->id,
            'amount' => 400000.00,
            'allocation_date' => '2026-04-03',
            'notes' => 'Bahria Town Q2 allocation',
        ]);

        fund_allocation::create([
            'company_fund_id' => $fund4->id,
            'site_id' => $siteB->id,
            'amount' => 300000.00,
            'allocation_date' => '2026-04-04',
            'notes' => 'DHA Villa Q2 allocation',
        ]);

        // 8. Bills
        $bill1 = bill::create([
            'bill_no' => 'BILL-2026-001',
            'party_id' => $contractor1->id,
            'site_id' => $siteA->id,
            'work_catgeory' => 'Electrical',
            'total_amount' => 150000.00,
            'paid_amount' => 50000.00,
            'balance_amount' => 100000.00,
            'bill_date' => '2026-02-15',
            'attachments' => 'bills/bill_001.jpg',
            'notes' => 'First floor complete wiring',
        ]);

        $bill2 = bill::create([
            'bill_no' => 'BILL-2026-002',
            'party_id' => $vendor1->id,
            'site_id' => $siteA->id,
            'work_catgeory' => 'Structural Steel',
            'total_amount' => 500000.00,
            'paid_amount' => 200000.00,
            'balance_amount' => 300000.00,
            'bill_date' => '2026-02-20',
            'attachments' => 'bills/bill_002.pdf',
            'notes' => 'Steel supply for columns and beams',
        ]);

        $bill3 = bill::create([
            'bill_no' => 'BILL-2026-003',
            'party_id' => $contractor2->id,
            'site_id' => $siteB->id,
            'work_catgeory' => 'Plumbing',
            'total_amount' => 80000.00,
            'paid_amount' => 0.00,
            'balance_amount' => 80000.00,
            'bill_date' => '2026-03-10',
            'attachments' => null,
            'notes' => 'Underground plumbing - Phase 1',
        ]);

        $bill4 = bill::create([
            'bill_no' => 'BILL-2026-004',
            'party_id' => $vendor2->id,
            'site_id' => $siteC->id,
            'work_catgeory' => 'Cement Supply',
            'total_amount' => 320000.00,
            'paid_amount' => 320000.00,
            'balance_amount' => 0.00,
            'bill_date' => '2026-03-15',
            'attachments' => 'bills/bill_004.jpg',
            'notes' => '500 bags OPC cement delivery - PAID',
        ]);

        $bill5 = bill::create([
            'bill_no' => 'BILL-2026-005',
            'party_id' => $contractor3->id,
            'site_id' => $siteC->id,
            'work_catgeory' => 'Grey Structure',
            'total_amount' => 800000.00,
            'paid_amount' => 200000.00,
            'balance_amount' => 600000.00,
            'bill_date' => '2026-04-01',
            'attachments' => 'bills/bill_005.pdf',
            'notes' => 'Foundation and grey structure - 4 floors',
        ]);

        $bill6 = bill::create([
            'bill_no' => 'BILL-2026-006',
            'party_id' => $vendor3->id,
            'site_id' => $siteB->id,
            'work_catgeory' => 'Tiles & Flooring',
            'total_amount' => 120000.00,
            'paid_amount' => 60000.00,
            'balance_amount' => 60000.00,
            'bill_date' => '2026-04-20',
            'attachments' => 'bills/bill_006.jpg',
            'notes' => 'Marble flooring - ground floor',
        ]);

        $bill7 = bill::create([
            'bill_no' => 'BILL-2026-007',
            'party_id' => $contractor1->id,
            'site_id' => $siteA->id,
            'work_catgeory' => 'Electrical',
            'total_amount' => 200000.00,
            'paid_amount' => 100000.00,
            'balance_amount' => 100000.00,
            'bill_date' => '2026-05-01',
            'attachments' => 'bills/bill_007.jpg',
            'notes' => 'Second and third floor wiring',
        ]);

        // 9. Payments
        payment::create([
            'payment_no' => 'PAY-2026-001',
            'bill_id' => $bill1->id,
            'party_id' => $contractor1->id,
            'site_id' => $siteA->id,
            'bank_account_id' => $meezan->id,
            'amount' => 50000.00,
            'payment_date' => '2026-03-01',
            'ref_no' => 'REF-001',
            'payment_proof' => 'payments/pay_001.jpg',
            'notes' => 'Partial payment for electrical work',
        ]);

        payment::create([
            'payment_no' => 'PAY-2026-002',
            'bill_id' => $bill2->id,
            'party_id' => $vendor1->id,
            'site_id' => $siteA->id,
            'bank_account_id' => $meezan->id,
            'amount' => 200000.00,
            'payment_date' => '2026-03-05',
            'ref_no' => 'REF-002',
            'payment_proof' => 'payments/pay_002.pdf',
            'notes' => 'Steel advance payment',
        ]);

        payment::create([
            'payment_no' => 'PAY-2026-003',
            'bill_id' => $bill4->id,
            'party_id' => $vendor2->id,
            'site_id' => $siteC->id,
            'bank_account_id' => $hbl->id,
            'amount' => 320000.00,
            'payment_date' => '2026-03-20',
            'ref_no' => 'REF-003',
            'payment_proof' => 'payments/pay_003.jpg',
            'notes' => 'Full payment for cement supply',
        ]);

        payment::create([
            'payment_no' => 'PAY-2026-004',
            'bill_id' => $bill5->id,
            'party_id' => $contractor3->id,
            'site_id' => $siteC->id,
            'bank_account_id' => $meezan->id,
            'amount' => 200000.00,
            'payment_date' => '2026-04-10',
            'ref_no' => 'REF-004',
            'payment_proof' => 'payments/pay_004.jpg',
            'notes' => 'Grey structure partial payment',
        ]);

        payment::create([
            'payment_no' => 'PAY-2026-005',
            'bill_id' => $bill6->id,
            'party_id' => $vendor3->id,
            'site_id' => $siteB->id,
            'bank_account_id' => $cash->id,
            'amount' => 60000.00,
            'payment_date' => '2026-05-01',
            'ref_no' => 'REF-005',
            'payment_proof' => 'payments/pay_005.jpg',
            'notes' => 'Half payment for tiles',
        ]);

        payment::create([
            'payment_no' => 'PAY-2026-006',
            'bill_id' => $bill7->id,
            'party_id' => $contractor1->id,
            'site_id' => $siteA->id,
            'bank_account_id' => $hbl->id,
            'amount' => 100000.00,
            'payment_date' => '2026-05-15',
            'ref_no' => 'REF-006',
            'payment_proof' => 'payments/pay_006.jpg',
            'notes' => 'Electrical Phase 2 payment',
        ]);

        // 10. Other Expenses
        other_expense::create([
            'site_id' => $siteA->id,
            'bank_account_id' => $cash->id,
            'category' => 'Transport',
            'amount' => 2000.00,
            'description' => 'Diesel for generator',
            'expense_date' => '2026-02-10',
            'attachments' => 'expenses/exp_001.jpg',
        ]);

        other_expense::create([
            'site_id' => $siteA->id,
            'bank_account_id' => $cash->id,
            'category' => 'Labor',
            'amount' => 5000.00,
            'description' => 'Daily wage workers - cleaning',
            'expense_date' => '2026-02-15',
            'attachments' => null,
        ]);

        other_expense::create([
            'site_id' => $siteB->id,
            'bank_account_id' => $wallet->id,
            'category' => 'Office',
            'amount' => 1500.00,
            'description' => 'Stationery and printing',
            'expense_date' => '2026-03-01',
            'attachments' => 'expenses/exp_003.jpg',
        ]);

        other_expense::create([
            'site_id' => $siteC->id,
            'bank_account_id' => $cash->id,
            'category' => 'Security',
            'amount' => 15000.00,
            'description' => 'Security guard monthly salary',
            'expense_date' => '2026-03-05',
            'attachments' => null,
        ]);

        other_expense::create([
            'site_id' => $siteA->id,
            'bank_account_id' => $meezan->id,
            'category' => 'Utilities',
            'amount' => 8000.00,
            'description' => 'Electricity bill - February',
            'expense_date' => '2026-02-28',
            'attachments' => 'expenses/exp_005.jpg',
        ]);

        other_expense::create([
            'site_id' => $siteC->id,
            'bank_account_id' => $cash->id,
            'category' => 'Transport',
            'amount' => 3500.00,
            'description' => 'Truck rental - sand delivery',
            'expense_date' => '2026-04-10',
            'attachments' => 'expenses/exp_006.jpg',
        ]);

        other_expense::create([
            'site_id' => $siteB->id,
            'bank_account_id' => $wallet->id,
            'category' => 'Maintenance',
            'amount' => 4000.00,
            'description' => 'Equipment repair and maintenance',
            'expense_date' => '2026-04-20',
            'attachments' => null,
        ]);

        other_expense::create([
            'site_id' => $siteA->id,
            'bank_account_id' => $cash->id,
            'category' => 'Miscellaneous',
            'amount' => 1000.00,
            'description' => 'Tea and refreshments for workers',
            'expense_date' => '2026-05-01',
            'attachments' => null,
        ]);

        // 11. Machinery Logs
        machinery_log::create([
            'machinery_id' => $loader->id,
            'site_id' => $siteA->id,
            'word_date' => '2026-02-10',
            'total_hours' => 5.5,
            'rate_at_time' => 3000.00,
            'total_amount' => 16500.00,
        ]);

        machinery_log::create([
            'machinery_id' => $excavator->id,
            'site_id' => $siteC->id,
            'word_date' => '2026-03-10',
            'total_hours' => 8.0,
            'rate_at_time' => 5000.00,
            'total_amount' => 40000.00,
        ]);

        machinery_log::create([
            'machinery_id' => $loader->id,
            'site_id' => $siteB->id,
            'word_date' => '2026-03-15',
            'total_hours' => 3.0,
            'rate_at_time' => 3000.00,
            'total_amount' => 9000.00,
        ]);

        machinery_log::create([
            'machinery_id' => $crane->id,
            'site_id' => $siteA->id,
            'word_date' => '2026-04-01',
            'total_hours' => 6.0,
            'rate_at_time' => 7000.00,
            'total_amount' => 42000.00,
        ]);

        machinery_log::create([
            'machinery_id' => $compactor->id,
            'site_id' => $siteC->id,
            'word_date' => '2026-04-05',
            'total_hours' => 4.0,
            'rate_at_time' => 2500.00,
            'total_amount' => 10000.00,
        ]);

        machinery_log::create([
            'machinery_id' => $excavator->id,
            'site_id' => $siteC->id,
            'word_date' => '2026-04-15',
            'total_hours' => 7.5,
            'rate_at_time' => 5000.00,
            'total_amount' => 37500.00,
        ]);

        machinery_log::create([
            'machinery_id' => $loader->id,
            'site_id' => $siteA->id,
            'word_date' => '2026-05-01',
            'total_hours' => 4.5,
            'rate_at_time' => 3000.00,
            'total_amount' => 13500.00,
        ]);

        machinery_log::create([
            'machinery_id' => $crane->id,
            'site_id' => $siteC->id,
            'word_date' => '2026-05-10',
            'total_hours' => 10.0,
            'rate_at_time' => 7000.00,
            'total_amount' => 70000.00,
        ]);

        // 12. Activity Logs
        $admin = User::first();
        $manager = User::skip(1)->first();
        activity_log::create([
            'user_id' => $admin->id,
            'action' => 'created',
            'model_id' => '1',
            'model_name' => 'site',
            'old_values' => null,
            'new_values' => json_encode(['name' => $siteA->name]),
            'ip_address' => '192.168.1.100',
        ]);

        activity_log::create([
            'user_id' => $admin->id,
            'action' => 'created',
            'model_id' => '2',
            'model_name' => 'site',
            'old_values' => null,
            'new_values' => json_encode(['name' => $siteB->name]),
            'ip_address' => '192.168.1.100',
        ]);

        activity_log::create([
            'user_id' => $admin->id,
            'action' => 'updated',
            'model_id' => '1',
            'model_name' => 'bill',
            'old_values' => json_encode(['paid_amount' => 0]),
            'new_values' => json_encode(['paid_amount' => 50000]),
            'ip_address' => '192.168.1.100',
        ]);

        activity_log::create([
            'user_id' => $manager->id,
            'action' => 'created',
            'model_id' => '1',
            'model_name' => 'payment',
            'old_values' => null,
            'new_values' => json_encode(['amount' => 50000, 'payment_no' => 'PAY-2026-001']),
            'ip_address' => '192.168.1.101',
        ]);

        activity_log::create([
            'user_id' => $admin->id,
            'action' => 'updated',
            'model_id' => '1',
            'model_name' => 'bank_account',
            'old_values' => json_encode(['current_balance' => 2050000.00]),
            'new_values' => json_encode(['current_balance' => 2000000.00]),
            'ip_address' => '192.168.1.100',
        ]);
    }
}
