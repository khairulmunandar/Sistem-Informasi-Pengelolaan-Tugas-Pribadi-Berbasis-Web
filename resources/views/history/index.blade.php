@extends('layouts.app')

@section('title', 'Riwayat Tugas - Personal Task Manager')
@section('page_title', 'Riwayat Tugas Selesai')

@section('content')
<div class="card border shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('history.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small mb-1">Cari Riwayat Tugas</label>
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Cari judul atau deskripsi tugas selesai..." value="{{ request('search') }}">
            </div>

            <div class="col-md-4">
                <label class="form-label small mb-1">Kategori</label>
                <select name="category_id" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-search"></i> Cari
                </button>
                <a href="{{ route('history.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th>Judul Tugas</th>
                        <th>Kategori</th>
                        <th>Prioritas</th>
                        <th>Deadline</th>
                        <th>Tanggal Selesai</th>
                        <th width="90" class="text-center">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($completedTasks as $index => $task)
                        <tr>
                            <td class="text-center">{{ $completedTasks->firstItem() + $index }}</td>
                            <td>
                                <div class="fw-semibold">{{ $task->title }}</div>
                                @if ($task->description)
                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit($task->description, 60) }}</small>
                                @endif
                            </td>
                            <td>{{ $task->category->name }}</td>
                            <td>
                                <span class="badge bg-{{ $task->priority_badge }}">
                                    {{ $task->priority_label }}
                                </span>
                            </td>
                            <td class="small">{{ $task->due_date->format('d M Y') }}</td>
                            <td class="small text-success fw-medium">
                                {{ $task->completed_at ? $task->completed_at->format('d M Y, H:i') : '-' }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-info btn-sm text-white" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada tugas yang selesai.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($completedTasks->hasPages())
        <div class="card-footer bg-white">
            {{ $completedTasks->links() }}
        </div>
    @endif
</div>
@endsection