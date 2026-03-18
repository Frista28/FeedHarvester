<?php

namespace App\Http\Controllers;

use App\Enums\ParsingLogLevel;
use App\Models\ParsingLog;
use Illuminate\Http\Request;

class ParsingLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ParsingLog::query();

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('dashboard.parsing-logs.index', [
            'logs' => $logs,
            'levels' => ParsingLogLevel::cases(),
        ]);
    }
}
