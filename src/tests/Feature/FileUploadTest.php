<?php

namespace Tests\Feature;

use App\Http\Controllers\FileController;
use App\Models\File;
use App\Services\Interfaces\StoreFileInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FileUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::post('/files', [FileController::class, 'store']);
    }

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

    public function test_http_upload_returns_201_and_stores_file(): void
    {
        Storage::fake('public');

        $uploadedFile = UploadedFile::fake()->create('avatar.jpg');

        $response = $this->post('/files', [
            'file' => $uploadedFile,
        ]);

        $response->assertStatus(201)->assertJsonStructure([
            'message',
            'file_id',
        ]);

        $fileModel = File::query()->where('uuid', $response->json('file_id'))->firstOrFail();
        $path = $fileModel->relative . '/' . $fileModel->filename;

        $this->assertDatabaseHas('files', ['id' => $fileModel->id]);
        Storage::disk('public')->assertExists($path);
    }
}
