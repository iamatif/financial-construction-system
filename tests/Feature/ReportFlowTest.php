<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Site;
use App\Models\Party;
use App\Models\BankAccount;
use Tests\TestCase;

class ReportFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::where('email', 'atifabbas296@gmail.com')->firstOrFail();
    }

    public function test_report_pages_with_data(): void
    {
        $this->actingAs($this->user);
        session(['2fa_verified' => true]);

        $pages = ['reports.index', 'reports.profit-loss', 'reports.machinery'];
        foreach ($pages as $p) {
            $r = $this->get(route($p));
            $this->assertEquals(200, $r->getStatusCode(), "$p returned " . $r->getStatusCode() . ' ' . mb_substr($r->getContent(), 0, 200));
        }

        if ($s = Site::first()) {
            $r = $this->get(route('reports.site-ledger', $s->id));
            $this->assertEquals(200, $r->getStatusCode(), 'site-ledger returned ' . $r->getStatusCode());
        }
        if ($p = Party::first()) {
            $r = $this->get(route('reports.party-statement', $p->id));
            $this->assertEquals(200, $r->getStatusCode(), 'party-statement returned ' . $r->getStatusCode());
        }
        if ($b = BankAccount::first()) {
            $r = $this->get(route('reports.bank-statement', $b->id));
            $this->assertEquals(200, $r->getStatusCode(), 'bank-statement returned ' . $r->getStatusCode());
        }
        $this->assertTrue(true);
    }
}
