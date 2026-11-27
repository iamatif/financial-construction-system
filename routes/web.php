<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\NotificationController;
use App\Http\Controllers\Backend\ProfileController;
use App\Http\Controllers\Backend\WorkCategoryController;
use App\Http\Controllers\Backend\BankAccountController;
use App\Http\Controllers\Backend\SiteController;
use App\Http\Controllers\Backend\CompanyFundController;
use App\Http\Controllers\Backend\PartyController;
use App\Http\Controllers\Backend\MachineryController;
use App\Http\Controllers\Backend\MachineryLogController;
use App\Http\Controllers\Backend\BillController;
use App\Http\Controllers\Backend\PaymentController;
use App\Http\Controllers\Backend\InternalTransferController;
use App\Http\Controllers\Backend\OtherExpenseController;
use App\Http\Controllers\Backend\ReportController;
use App\Http\Controllers\Backend\LoaderController;
use App\Http\Controllers\Backend\SystemPreferencesController;
use App\Http\Controllers\Backend\DataBackupController;
use App\Http\Controllers\Backend\ActivityController;
use App\Http\Controllers\Backend\MediaController;


Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'getloginpage'])->name('login'); 
    Route::post('/admin/loginsubmit', [AuthController::class, 'submitlogin'])->name('getcredentials')->middleware('throttle:5,1');
    
    // Forgot Password
    Route::get('/admin/forgetpassword', [AuthController::class, 'getresetoasswordpage'])->name('forgetpassword');
    Route::post('/admin/forgetpassword', [AuthController::class, 'sendResetLink'])->name('password.email')->middleware('throttle:5,1');
    Route::get('/admin/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/admin/reset-password', [AuthController::class, 'updatePassword'])->name('password.update')->middleware('throttle:5,1');
});
 
Route::middleware(['auth', 'twofactor', 'session.timeout'])->group(function () {
    // 2FA Page aur verification
    Route::get('/admin/twofactor', [AuthController::class, 'gettwofactorpage'])->name('twofactor');
    Route::post('/admin/twofactor-verify', [AuthController::class, 'verifyTwoFactor'])->name('twofactor.verify')->middleware('throttle:5,1'); 
    Route::get('/admin/dashboard', [DashboardController::class, 'getdashboard'])->name('dashboard'); 
    Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout');

    // Notifications
    Route::get('/admin/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/admin/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/admin/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.readall');

    // Audit Trail (Module 9)
    Route::get('/admin/activity-logs', [ActivityController::class, 'index'])->name('logs.index');

    // Media Gallery (Module 9)
    Route::get('/admin/media-gallery', [MediaController::class, 'index'])->name('media.index');
    Route::get('/admin/media/{type}/{id}/{file}', [MediaController::class, 'download'])->name('media.download')->where('file', '.*');

    // Profile
    Route::get('/admin/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::get('/admin/profile/photo', [ProfileController::class, 'photo'])->name('profile.photo');
    Route::post('/admin/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');

    // Work Categories
    Route::get('work-categories/report', [WorkCategoryController::class, 'report'])->name('work_categories.report');
    Route::resource('work-categories', WorkCategoryController::class)->names('work_categories')->except(['show']);
    Route::get('work-categories/{work_category}', [WorkCategoryController::class, 'edit'])->name('work_categories.show');
    Route::post('work-categories/{work_category}/toggle', [WorkCategoryController::class, 'toggle'])->name('work_categories.toggle');

    // Bank & Cash Accounts
    Route::resource('bank-accounts', BankAccountController::class)->names('bank_accounts')->except(['show']);
    Route::get('bank-accounts/{bank_account}/ledger', [BankAccountController::class, 'ledger'])->name('bank_accounts.ledger');
    Route::get('bank-accounts/{bank_account}/ledger/export/{format}', [BankAccountController::class, 'ledgerExport'])->name('bank_accounts.ledger.export');

    // Sites
    Route::get('sites/archived', [SiteController::class, 'archived'])->name('sites.archived');
    Route::post('sites/{site}/restore', [SiteController::class, 'restore'])->name('sites.restore')->withTrashed();
    Route::delete('sites/{site}/destroy-archived', [SiteController::class, 'destroyArchived'])->name('sites.destroy-archived')->withTrashed();
    Route::resource('sites', SiteController::class)->names('sites');
    Route::get('sites/export/{format}', [SiteController::class, 'export'])->name('sites.export');
    Route::delete('sites/{site}/destroy-permanent', [SiteController::class, 'destroyPermanently'])->name('sites.destroy-permanent');
    Route::post('sites/archive-completed', [SiteController::class, 'archiveCompleted'])->name('sites.archive-completed');

    // Parties (Contractors, Vendors, Employees)
    Route::resource('parties', PartyController::class)->names('parties');

    // Billing & Machinery
    Route::resource('machinery', MachineryController::class)->names('machinery')->except(['show']);
    Route::resource('machinery-logs', MachineryLogController::class)->names('machinery_logs')->except(['show']);
    Route::resource('bills', BillController::class)->names('bills');

    // Payments & Internal Transfers
    Route::get('payments/bills', [PaymentController::class, 'billsForSite'])->name('payments.bills');
    Route::resource('payments', PaymentController::class)->names('payments');
    Route::resource('transfers', InternalTransferController::class)->names('transfers')->except(['show', 'edit', 'update']);

    // Other Site Expenses (Module 7)
    Route::resource('other-expenses', OtherExpenseController::class)->names('other_expenses');

    // Reports & Ledgers (Module 8)
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/site-ledger/{id}', [ReportController::class, 'siteLedger'])->name('reports.site-ledger');
    Route::get('reports/party-statement/{id}', [ReportController::class, 'partyStatement'])->name('reports.party-statement');
    Route::get('reports/profit-loss', [ReportController::class, 'profitLoss'])->name('reports.profit-loss');
    Route::get('reports/bank-statement/{id}', [ReportController::class, 'bankStatement'])->name('reports.bank-statement');
    Route::get('reports/machinery', [ReportController::class, 'machineryReport'])->name('reports.machinery');
    Route::get('reports/export/{type}/{target}', [ReportController::class, 'export'])->name('reports.export')->where('target', '.*');

    // Company Funds & Allocations
    Route::resource('company-funds', CompanyFundController::class)->names('company_funds')->parameters(['company-funds' => 'fund']);
    Route::post('company-funds/{company_fund}/allocate', [CompanyFundController::class, 'allocate'])->name('company_funds.allocate');
    Route::delete('fund-allocations/{fund_allocation}', [CompanyFundController::class, 'destroyAllocation'])->name('company_funds.allocations.destroy');

    // Loader Khata (separate from company accounts)
    Route::resource('loaders', LoaderController::class)->names('loaders');
    Route::post('loaders/{loader}/transactions', [LoaderController::class, 'storeTransaction'])->name('loaders.transactions.store');
    Route::delete('loaders/{loader}/transactions/{transaction}', [LoaderController::class, 'destroyTransaction'])->name('loaders.transactions.destroy');

    // Settings
    Route::get('/admin/settings/preferences', [SystemPreferencesController::class, 'index'])->name('settings.preferences');
    Route::post('/admin/settings/preferences', [SystemPreferencesController::class, 'update'])->name('settings.preferences.update');

    Route::get('/admin/settings/backup', [DataBackupController::class, 'index'])->name('settings.backup');
    Route::get('/admin/settings/backup/export', [DataBackupController::class, 'export'])->name('settings.backup.export');
    Route::get('/admin/settings/backup/mysqldump', [DataBackupController::class, 'mysqldump'])->name('settings.backup.mysqldump');
    Route::get('/admin/settings/backup/download/{file}', [DataBackupController::class, 'download'])->where('file', '.*')->name('settings.backup.download');
    Route::post('/admin/settings/backup/import', [DataBackupController::class, 'import'])->name('settings.backup.import');
    Route::delete('/admin/settings/backup/delete/{file}', [DataBackupController::class, 'destroy'])->where('file', '.*')->name('settings.backup.delete');
});
