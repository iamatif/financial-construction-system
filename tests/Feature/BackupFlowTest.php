<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackupFlowTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::where('email', 'atifabbas296@gmail.com')->firstOrFail();
    }

    public function test_backup_page_and_download(): void
    {
        $this->actingAs($this->user);
        session(['2fa_verified' => true]);

        $resp = $this->get(route('settings.backup'));
        $this->assertEquals(200, $resp->getStatusCode());

        $files = Storage::disk('local')->files('backups');
        if (count($files) > 0) {
            $name = basename($files[0]);
            $dl = $this->get(route('settings.backup.download', ['file' => $name]));
            $this->assertEquals(200, $dl->getStatusCode());
        }

        $this->assertTrue(true);
    }
}
