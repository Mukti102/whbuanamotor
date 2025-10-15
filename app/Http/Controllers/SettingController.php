<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityLogger;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        // Fetch all settings
        $settings = Setting::all()->pluck('value', 'key')->toArray();
        return view('pages.setting.setting', compact('settings'));
    }
    public function update(Request $request)
    {
        try {
            $data = $request->except(['_token', '_method', 'logo', 'favicon']);


            // Upload logo
            if ($request->hasFile('logo')) {
                $request->validate([
                    'logo' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048'
                ]);
                $logoPath = $request->file('logo')->store('logos', 'public');
                $data['logo'] = $logoPath;
            }

            // Upload favicon
            if ($request->hasFile('favicon')) {
                $request->validate([
                    'favicon' => 'image|mimes:ico,png,jpg,gif,svg|max:2048'
                ]);
                $faviconPath = $request->file('favicon')->store('favicons', 'public');
                $data['favicon'] = $faviconPath;
            }

            // Simpan ke database
            foreach ($data as $key => $value) {
                $setting = Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );

                ActivityLogger::log('Update', 'Updated Setting  Dengan Id ' . $setting->id);
            }

            return redirect()->route('settings.index')->with('success', 'Setting updated successfully.');
        } catch (\Exception $e) {
            return redirect()->route('settings.index')->with('error', 'Failed to update setting: ' . $e->getMessage());
        }
    }
}
