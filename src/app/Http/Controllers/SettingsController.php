<?php

namespace App\Http\Controllers;

use App\Models\Setting;

class SettingsController extends Controller
{
    public function toggle_parser_enabled()
    {
        Setting::toggle('parser_enabled');

        return redirect()->back();
    }
}
