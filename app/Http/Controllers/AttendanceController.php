<?php

namespace App\Http\Controllers;


use App\Models\Attendance;

class AttendanceController extends Controller
{
    public function clockIn()
    {
        $user = auth()->user();
        $today = now()->toDateString();
        
        $attendance = Attendance::where('user_id', $user->id)->where('date', $today)->first();
        if ($attendance) {
            return back()->with('error', 'Already clocked in today.');
        }
        
        Attendance::create([
            'user_id' => $user->id,
            'date' => $today,
            'clock_in' => now()->toTimeString(),
            'status' => 'present',
        ]);
        
        return back()->with('success', 'Clocked in successfully!');
    }

    public function clockOut()
    {
        $user = auth()->user();
        $today = now()->toDateString();
        
        $attendance = Attendance::where('user_id', $user->id)->where('date', $today)->first();
        
        if (!$attendance) {
            return back()->with('error', 'Anda belum melakukan absen masuk.');
        }

        $minClockOutTime = \App\Models\Setting::getValue('min_clock_out_time', '16:00');
        if (now()->format('H:i') < $minClockOutTime) {
            return back()->with('error', 'Belum waktunya pulang. Minimal jam pulang adalah ' . $minClockOutTime);
        }

        $attendance->update([
            'clock_out' => now()->toTimeString(),
        ]);
        
        return back()->with('success', 'Clocked out successfully!');
    }
}
