<?php

namespace Tests\Feature;

use App\Models\Party;
use App\Models\Site;
use App\Models\CompanyFund;
use App\Models\FundAllocation;
use App\Models\BankAccount;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CompanyFundShowFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::where('email', 'atifabbas296@gmail.com')->firstOrFail();
        $this->fund = CompanyFund::factory()->create([
            'ref_no' => 'TEST-' . uniqid(),
            'amount' => 100000,
            'received_date' => now()->toDateString(),
            'bank_account_id' => BankAccount::first()->id ?? BankAccount::factory()->create()->id,
        ]);
    }

    public function test_show_page_lists_all_parties_even_without_bills(): void
    {
        $this->actingAs($this->user);
        session(['2fa_verified' => true]);

        Party::factory()->create(['type' => 'contractor', 'name' => 'Global Test Contractor ' . uniqid()]);

        $resp = $this->get(route('company_funds.show', $this->fund->id));

        $resp->assertOk();
        // JSON must be raw JSON (not HTML-escaped), so JS JSON.parse succeeds.
        $resp->assertSee('id="allocTemplateParties">[{"party_id"', false);
        $resp->assertDontSee('id="allocTemplateParties">[{&quot;', false);
    }

    public function test_allocate_with_notes_date_and_attachment(): void
    {
        Storage::fake('public');
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class);
        $this->actingAs($this->user);
        session(['2fa_verified' => true]);

        $site = Site::factory()->create();
        $party = Party::factory()->create(['type' => 'vendor']);

        $resp = $this->post(route('company_funds.allocate', $this->fund->id), [
            'allocations' => [
                [
                    'site_id' => $site->id,
                    'party_id' => $party->id,
                    'amount' => 25000,
                    'allocation_date' => '2026-09-07',
                    'notes' => 'Proof of transfer',
                    'attachment' => UploadedFile::fake()->image('proof.jpg'),
                ],
            ],
        ]);

        $resp->assertRedirect(route('company_funds.show', $this->fund->id));

        $alloc = FundAllocation::where('company_fund_id', $this->fund->id)->first();
        $this->assertNotNull($alloc);
        $this->assertEquals(25000, (float) $alloc->amount);
        $this->assertEquals($site->id, $alloc->site_id);
        $this->assertEquals($party->id, $alloc->party_id);
        $this->assertEquals('Proof of transfer', $alloc->notes);
        $this->assertEquals('2026-09-07', $alloc->allocation_date->toDateString());
        $this->assertNotNull($alloc->attachment);
        Storage::disk('public')->assertExists($alloc->attachment);
    }
}