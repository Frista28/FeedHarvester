<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFileRequest;

class FileController extends Controller
{
    public function store(StoreFileRequest $request)
    {
        $file = $request->file('file');

        $file->store('files', 'public');
    }
}
