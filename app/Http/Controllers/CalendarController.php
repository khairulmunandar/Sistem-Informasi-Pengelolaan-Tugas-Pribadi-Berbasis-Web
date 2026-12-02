<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CalendarController extends Controller
{
    public function index(Request $request): View
    {
        $month = (int) $request->input('month', now()->month);
        $year = (int) $request->input('year', now()->year);

        if ($month < 1 || $month > 12) {
            $month = now()->month;
        }
        if ($year < 2000 || $year > 2100) {
            $year = now()->year;
        }

        $currentDate = Carbon::createFromDate($year, $month, 1);
        $prevDate = $currentDate->copy()->subMonth();
        $nextDate = $currentDate->copy()->addMonth();

        $daysInMonth = $currentDate->daysInMonth;
        $startDayOfWeek = $currentDate->dayOfWeek; // 0 (Minggu) - 6 (Sabtu)

        $tasks = Task::with('category')
            ->where('user_id', Auth::id())
            ->whereYear('due_date', $year)
            ->whereMonth('due_date', $month)
            ->orderBy('due_date', 'asc')
            ->get()
            ->groupBy(function ($task) {
                return $task->due_date->format('Y-m-d');
            });

        return view('calendar.index', compact(
            'currentDate',
            'prevDate',
            'nextDate',
            'daysInMonth',
            'startDayOfWeek',
            'tasks'
        ));
    }
}