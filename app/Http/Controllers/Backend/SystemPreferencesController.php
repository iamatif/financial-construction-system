<?php

namespace App\Http\Controllers\Backend;

use App\Models\AppSetting;
use App\Models\activity_log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SystemPreferencesController
{
    public function index()
    {
        $settings = AppSetting::pluck('value', 'key')->toArray();

        $defaults = [
            'company_name' => 'Building Dreams',
            'currency' => 'Rs',
            'timezone' => 'Asia/Karachi',
            'default_work_category' => '',
            'low_balance_threshold' => '10000',

            // Appearance
            'theme_mode' => 'light',
            'primary_color' => '#696cff',
            'sidebar_theme' => 'dark',
            'font_family' => 'Montserrat',

            // Security
            'two_factor_enabled' => true,
            'session_timeout' => 0,
        ];

        return view('backend.settings.preferences', compact('settings', 'defaults'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'currency' => 'nullable|string|max:10',
            'timezone' => 'nullable|string|max:100',
            'default_work_category' => 'nullable|string|max:255',
            'low_balance_threshold' => 'nullable|numeric',

            'theme_mode' => 'nullable|in:light,dark,system',
            'primary_color' => 'nullable|string|max:20',
            'sidebar_theme' => 'nullable|in:light,dark',
            'font_family' => 'nullable|string|max:255',

            'two_factor_enabled' => 'nullable|in:0,1,on,true',
            'session_timeout' => 'nullable|integer|min:0|max:10080',
        ]);

        // Checkbox normalization: unchecked => false
        if (!array_key_exists('two_factor_enabled', $data)) {
            $data['two_factor_enabled'] = '0';
        } else {
            $data['two_factor_enabled'] = in_array($data['two_factor_enabled'], ['1', 'on', 'true', 1, true], true) ? '1' : '0';
        }

        foreach ($data as $key => $value) {
            AppSetting::set($key, $value);
        }

        activity_log::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_id' => 'global',
            'model_name' => 'app_setting',
            'new_values' => json_encode($data),
            'ip_address' => $request->ip(),
            'is_read' => false,
        ]);

        return redirect()->route('settings.preferences')->with('success', 'System preferences saved successfully.');
    }
}
