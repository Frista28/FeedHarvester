<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;

class FileSystemException extends Exception
{
    public function render(Request $request)
    {
        return response()->json([
            'status' => 'error',
            'message' => $this->getMessage(),
        ], 500);
    }
}
