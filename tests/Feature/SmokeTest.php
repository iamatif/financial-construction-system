<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::where('email', 'atifabbas296@gmail.com')->firstOrFail();
    }

    public function test_all_admin_get_pages_load(): void
    {
        $this->actingAs($this->user);
        session(['2fa_verified' => true]);

        $routes = [
            'dashboard',
            'logs.index',
            'media.index',
            'notifications.index',
            'settings.preferences',
            'settings.backup',
            'work_categories.index',
            'work_categories.create',
            'work_categories.report',
            'bank_accounts.index',
            'bank_accounts.create',
            'sites.index',
            'sites.create',
            'parties.index',
            'parties.create',
            'machinery.index',
            'machinery.create',
            'machinery_logs.index',
            'machinery_logs.create',
            'bills.index',
            'bills.create',
            'payments.index',
            'payments.create',
            'transfers.index',
            'transfers.create',
            'other_expenses.index',
            'other_expenses.create',
            'reports.index',
            'reports.profit-loss',
            'reports.machinery',
            'company_funds.index',
            'company_funds.create',
            'profile.edit',
        ];

        foreach ($routes as $name) {
            $response = $this->get(route($name));
            $status = $response->getStatusCode();
            $this->assertTrue(
                $status === 200,
                "Route [$name] returned {$status} instead of 200. Body: " . mb_substr($response->getContent(), 0, 300)
            );
        }

        $this->assertTrue(true);
    }

    public function test_show_edit_and_export_pages_load(): void
    {
        $this->actingAs($this->user);
        session(['2fa_verified' => true]);

        $check = function (string $name, array $params) {
            $response = $this->get(route($name, $params));
            $status = $response->getStatusCode();
            $this->assertTrue(
                $status === 200,
                "Route [$name] returned {$status}. Body: " . mb_substr($response->getContent(), 0, 300)
            );
        };

        if ($site = \App\Models\Site::first()) {
            $check('sites.show', ['site' => $site->id]);
            $check('sites.edit', ['site' => $site->id]);
            $check('sites.export', ['format' => 'csv']);
            $check('sites.export', ['format' => 'excel']);
            $check('sites.export', ['format' => 'pdf']);
            $check('sites.export', ['format' => 'txt']);
        }
        if ($acct = \App\Models\BankAccount::first()) {
            $check('bank_accounts.edit', ['bank_account' => $acct->id]);
            $check('bank_accounts.ledger', ['bank_account' => $acct->id]);
            $check('bank_accounts.ledger.export', ['bank_account' => $acct->id, 'format' => 'csv']);
            $check('bank_accounts.ledger.export', ['bank_account' => $acct->id, 'format' => 'excel']);
            $check('bank_accounts.ledger.export', ['bank_account' => $acct->id, 'format' => 'pdf']);
            $check('bank_accounts.ledger.export', ['bank_account' => $acct->id, 'format' => 'txt']);
        }
        if ($bill = \App\Models\bill::first()) {
            $check('bills.show', ['bill' => $bill->id]);
            $check('bills.edit', ['bill' => $bill->id]);
        }
        if ($exp = \App\Models\other_expense::first()) {
            $check('other_expenses.show', ['other_expense' => $exp->id]);
            $check('other_expenses.edit', ['other_expense' => $exp->id]);
        }
        $this->assertTrue(true);
    }
}