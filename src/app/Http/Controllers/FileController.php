<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFileRequest;
use App\Services\Interfaces\StoreFileInterface;

class FileController extends Controller
{
    public function store(StoreFileRequest $request, StoreFileInterface $fileService)
    {
        $fileModel = $fileService->store($request->file('file'));

        return response()->json([
            'message' => 'Успешно!',
            'file_id' => $fileModel->uuid,
        ], 201);
    }
}
