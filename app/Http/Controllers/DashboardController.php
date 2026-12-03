<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $userId = Auth::id();

        $totalTasks = Task::where('user_id', $userId)->count();
        $belumDikerjakan = Task::where('user_id', $userId)
            ->where('status', 'belum_dikerjakan')
            ->count();
        $sedangDikerjakan = Task::where('user_id', $userId)
            ->where('status', 'sedang_dikerjakan')
            ->count();
        $selesai = Task::where('user_id', $userId)
            ->where('status', 'selesai')
            ->count();

        $recentTasks = Task::with('category')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        $upcomingTasks = Task::with('category')
            ->where('user_id', $userId)
            ->where('status', '!=', 'selesai')
            ->orderBy('due_date', 'asc')
            ->take(5)
            ->get();

        return view('dashboard.index', compact(
            'totalTasks',
            'belumDikerjakan',
            'sedangDikerjakan',
            'selesai',
            'recentTasks',
            'upcomingTasks'
        ));
    }
}
