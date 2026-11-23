<?php

namespace App\Http\Controllers;

use App\Http\Requests\SettingRequest;
use App\Models\Setting;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        return view('settings.edit', ['setting' => Setting::current()]);
    }

    public function update(SettingRequest $request)
    {
        $setting = Setting::current();
        $data = $request->safe()->except('store_logo');

        if ($request->hasFile('store_logo')) {
            if ($setting->store_logo) {
                Storage::disk('public')->delete($setting->store_logo);
            }
            $data['store_logo'] = $request->file('store_logo')->store('settings', 'public');
        }

        $setting->update($data);
        Setting::flushCache();

        return back()->with('success', 'Settings saved.');
    }
}
