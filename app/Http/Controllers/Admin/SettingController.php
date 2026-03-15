<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::all()->pluck('value', 'key');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name'          => 'nullable|string|max:100',
            'google_analytics_id'=> 'nullable|string|max:50',
            'hero_bg_type'       => 'nullable|in:none,image,video',
            'hero_bg_value'      => 'nullable|string|max:500',
            'site_logo'          => 'nullable|image|max:2048',
            'site_favicon'       => 'nullable|mimes:png,ico,jpg|max:512',
        ]);

        $textKeys = [
            'site_name', 'google_analytics_id', 'hero_bg_type', 'hero_bg_value',
            'hero_title_1', 'hero_title_2', 'hero_description',
            'hero_title_1_en', 'hero_title_2_en', 'hero_description_en',
        ];
        foreach ($textKeys as $key) {
            Setting::set($key, $request->input($key));
        }

        if ($request->hasFile('site_logo')) {
            $old = Setting::get('site_logo');
            if ($old) Storage::disk('public')->delete($old);
            $path = $request->file('site_logo')->store('settings', 'public');
            Setting::set('site_logo', $path);
        }

        if ($request->hasFile('site_favicon')) {
            $old = Setting::get('site_favicon');
            if ($old) Storage::disk('public')->delete($old);
            $path = $request->file('site_favicon')->store('settings', 'public');
            Setting::set('site_favicon', $path);
        }

        return back()->with('success', 'Ayarlar kaydedildi.');
    }
}
