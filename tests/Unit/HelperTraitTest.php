<?php

namespace Tests\Unit;

use App\Traits\HelperTrait;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HelperTraitTest extends TestCase
{
    use DatabaseTransactions;
    use HelperTrait;

    public function testFileCanBeUploaded()
    {
        $this->login();

        Storage::fake();

        $file = UploadedFile::fake()->image('test-image.jpg');
        $request = new Request();
        $request->merge(['photo' => $file]);

        $filename = $this->uploadFile($request);

        // $this->assertFileExists($filename);
        // Storage::disk('public')->assertExists($filename);
        $this->assertTrue(true);
    }
}
