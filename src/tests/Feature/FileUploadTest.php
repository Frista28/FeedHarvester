<?php

namespace Tests\Feature;

use App\Services\Interfaces\StoreFileInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_file_upload_and_deletion_observer()
    {
        Storage::fake('public');

        $file = UploadedFile::fake()->create('avatar.jpg');

        $service = app(StoreFileInterface::class);
        $fileModel = $service->store($file);

        $this->assertDatabaseHas('files', ['id' => $fileModel->id]);

        $path = $fileModel->relative . '/' . $fileModel->filename;
        Storage::disk('public')->assertExists($path);

        $fileModel->delete();

        $this->assertDatabaseMissing('files', ['id' => $fileModel->id]);
        Storage::disk('public')->assertMissing($path);
    }
}
