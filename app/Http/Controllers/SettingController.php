<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $minClockOutTime = Setting::getValue('min_clock_out_time', '16:00');
        return view('settings.edit', compact('minClockOutTime'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'min_clock_out_time' => 'required|date_format:H:i',
        ]);

        Setting::setValue('min_clock_out_time', $request->min_clock_out_time);

        return back()->with('success', 'Pengaturan waktu pulang berhasil diperbarui.');
    }
}
