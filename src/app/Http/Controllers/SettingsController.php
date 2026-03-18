<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    public function toggle_parser_enabled()
    {
        $user = Auth::user();

        if (!$user->hasRole('admin')) {
            abort(403, 'У вас нет прав на выполнение этого действия.');
        }

        Setting::toggle('parser_enabled');

        return redirect()->back();
    }
}
