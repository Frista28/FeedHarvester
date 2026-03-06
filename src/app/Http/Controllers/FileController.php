<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFileRequest;
use Illuminate\Http\Request;

class FileController extends Controller
{
    public function store(StoreFileRequest $request)
    {
        $file = $request->file('file');

        $file->store('files', 'public');
    }
}
