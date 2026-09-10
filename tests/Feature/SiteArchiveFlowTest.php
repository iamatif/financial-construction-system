<?php

namespace Tests\Feature;

use App\Models\Site;
use App\Models\User;
use Tests\TestCase;

class SiteArchiveFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::where('email', 'atifabbas296@gmail.com')->firstOrFail();
    }

    public function test_archive_restore_and_permanent_delete_flow(): void
    {
        $this->actingAs($this->user);
        session(['2fa_verified' => true]);

        $site = Site::factory()->create(['name' => 'Archive Test Site '.uniqid()]);
        $bill = \App\Models\Bill::factory()->create(['site_id' => $site->id]);

        $this->delete(route('sites.destroy', $site->id));
        $this->assertSoftDeleted('sites', ['id' => $site->id]);
        $this->assertDatabaseHas('bills', ['id' => $bill->id]);

        $resp = $this->get(route('sites.archived'));
        $this->assertEquals(200, $resp->getStatusCode());
        $resp->assertSee($site->name);

        $this->post(route('sites.restore', $site->id));
        $this->assertDatabaseHas('sites', ['id' => $site->id, 'deleted_at' => null]);

        $this->delete(route('sites.destroy', $site->id));
        $this->delete(route('sites.destroy-archived', $site->id));
        $this->assertDatabaseMissing('sites', ['id' => $site->id]);
        $this->assertDatabaseMissing('bills', ['id' => $bill->id]);
    }
}