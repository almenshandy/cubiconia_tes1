<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use Carbon\Carbon;
use App\Models\Holiday;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }
        
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);
        
        // Calculate total working days in this month
        $daysInMonth = Carbon::createFromDate($year, $month, 1)->daysInMonth;
        $workingDays = 0;
        
        // Get holidays for this month
        $holidays = Holiday::whereYear('date', $year)
            ->whereMonth('date', $month)
            ->pluck('date')
            ->map(fn($date) => $date->format('Y-m-d'))
            ->toArray();

        for ($i = 1; $i <= $daysInMonth; $i++) {
            $date = Carbon::createFromDate($year, $month, $i);
            $dateString = $date->format('Y-m-d');
            
            if (!$date->isWeekend() && !in_array($dateString, $holidays)) {
                $workingDays++;
            }
        }
        
        // Get all employees
        $employees = User::where('role', 'employee')->with('attendances')->get();
        
        $report = [];
        foreach ($employees as $employee) {
            $presentCount = Attendance::where('user_id', $employee->id)
                ->whereYear('date', $year)
                ->whereMonth('date', $month)
                ->whereNotNull('clock_in')
                ->count();
                
            $absentCount = max(0, $workingDays - $presentCount);
            
            $report[] = [
                'name' => $employee->name,
                'nip' => $employee->nip,
                'present' => $presentCount,
                'absent' => $absentCount,
                'working_days' => $workingDays
            ];
        }
        
        return view('reports.index', compact('report', 'month', 'year'));
    }
}
