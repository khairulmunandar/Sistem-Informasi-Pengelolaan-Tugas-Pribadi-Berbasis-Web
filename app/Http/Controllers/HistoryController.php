<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        $userId = Auth::id();

        $query = Task::with('category')
            ->where('user_id', $userId)
            ->where('status', 'selesai');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $completedTasks = $query->orderBy('completed_at', 'desc')
            ->orderBy('updated_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::where('user_id', $userId)
            ->orderBy('name', 'asc')
            ->get();

        return view('history.index', compact('completedTasks', 'categories'));
    }
}