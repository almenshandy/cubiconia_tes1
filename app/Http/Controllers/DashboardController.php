<?php

namespace App\Http\Controllers;


use App\Models\Attendance;

class DashboardController extends Controller
{
    public function index()
    {
        $attendance = Attendance::where('user_id', auth()->id())
            ->where('date', now()->toDateString())
            ->first();
            
        return view('dashboard', compact('attendance'));
    }
}
