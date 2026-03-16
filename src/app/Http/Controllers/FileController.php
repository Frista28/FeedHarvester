<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Services\Interfaces\StoreFileInterface;

class FileController extends Controller
{
    public function store(StoreArticleRequest $request, StoreFileInterface $fileService)
    {
        $fileModel = $fileService->store($request->file('file'));

        return response()->json([
            'message' => 'Успешно!',
            'file_id' => $fileModel->uuid,
        ], 201);
    }
}
