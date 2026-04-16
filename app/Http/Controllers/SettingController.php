<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $logo = Setting::where('setting_key', 'site_logo')->first();
        return view('admin.setting', compact('logo'));
    }

    public function updateLogo(Request $request)
    {
        $request->validate([
            'logo' => 'nullable|image|max:2048'
        ]);

        $setting = Setting::firstOrCreate(
            ['setting_key' => 'site_logo']
        );

        if ($request->hasFile('logo')) {

            $file = $request->file('logo');
            $filename = 'logo_'.time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('uploads/logo/'), $filename);

            $setting->setting_value = 'uploads/logo/'.$filename;
            $setting->save();
        }

        return back()->with('success', 'Logo berhasil diperbarui!');
    }
}
