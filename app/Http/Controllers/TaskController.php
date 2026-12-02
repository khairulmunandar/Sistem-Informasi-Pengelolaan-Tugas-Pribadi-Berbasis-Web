<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $userId = Auth::id();

        $query = Task::with('category')
            ->where('user_id', $userId);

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

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tasks = $query->orderBy('due_date', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::where('user_id', $userId)
            ->orderBy('name', 'asc')
            ->get();

        return view('tasks.index', compact('tasks', 'categories'));
    }

    public function create(): View
    {
        $categories = Category::where('user_id', Auth::id())
            ->orderBy('name', 'asc')
            ->get();

        return view('tasks.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = Auth::id();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('user_id', $userId),
            ],
            'priority' => ['required', Rule::in(['rendah', 'sedang', 'tinggi'])],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(['belum_dikerjakan', 'sedang_dikerjakan', 'selesai'])],
        ], [
            'title.required' => 'Judul tugas wajib diisi.',
            'title.max' => 'Judul tugas maksimal 200 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'priority.required' => 'Prioritas wajib dipilih.',
            'due_date.required' => 'Tanggal deadline wajib diisi.',
            'due_date.after_or_equal' => 'Deadline tidak boleh lebih awal dari tanggal mulai.',
            'status.required' => 'Status tugas wajib dipilih.',
        ]);

        $validated['user_id'] = $userId;
        $validated['completed_at'] = $validated['status'] === 'selesai' ? now() : null;

        Task::create($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas baru berhasil ditambahkan.');
    }

    public function show(Task $task): View
    {
        $this->authorizeTask($task);
        $task->load('category');

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        $this->authorizeTask($task);

        $categories = Category::where('user_id', Auth::id())
            ->orderBy('name', 'asc')
            ->get();

        return view('tasks.edit', compact('task', 'categories'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeTask($task);
        $userId = Auth::id();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string'],
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where('user_id', $userId),
            ],
            'priority' => ['required', Rule::in(['rendah', 'sedang', 'tinggi'])],
            'start_date' => ['nullable', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', Rule::in(['belum_dikerjakan', 'sedang_dikerjakan', 'selesai'])],
        ], [
            'title.required' => 'Judul tugas wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'due_date.required' => 'Tanggal deadline wajib diisi.',
            'due_date.after_or_equal' => 'Deadline tidak boleh lebih awal dari tanggal mulai.',
        ]);

        if ($validated['status'] === 'selesai') {
            $validated['completed_at'] = $task->completed_at ?? now();
        } else {
            $validated['completed_at'] = null;
        }

        $task->update($validated);

        return redirect()->route('tasks.index')
            ->with('success', 'Data tugas berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Task $task): RedirectResponse
    {
        $this->authorizeTask($task);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['belum_dikerjakan', 'sedang_dikerjakan', 'selesai'])],
        ]);

        $completedAt = null;
        if ($validated['status'] === 'selesai') {
            $completedAt = $task->completed_at ?? now();
        }

        $task->update([
            'status' => $validated['status'],
            'completed_at' => $completedAt,
        ]);

        return back()->with('success', 'Status tugas berhasil diubah.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->authorizeTask($task);
        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Tugas berhasil dihapus.');
    }

    private function authorizeTask(Task $task): void
    {
        if ($task->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki akses ke tugas ini.');
        }
    }
}