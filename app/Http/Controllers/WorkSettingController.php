<?php

namespace App\Http\Controllers;

use App\Models\WorkSetting;
use Illuminate\Http\Request;

class WorkSettingController extends Controller
{
    public function index()
    {
        $setting = WorkSetting::firstOrNew([]);
        return view('work-settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'office_latitude'  => 'required|numeric|between:-90,90',
            'office_longitude' => 'required|numeric|between:-180,180',
            'max_radius_meters'=> 'required|integer|min:10|max:5000',
            'work_start_time'  => 'required|date_format:H:i',
            'work_end_time'    => 'required|date_format:H:i|after:work_start_time',
        ]);

        WorkSetting::updateOrCreate([], $validated);

        return redirect()->back()
            ->with('success', 'Pengaturan lokasi dan jam kerja berhasil disimpan.');
    }
}
