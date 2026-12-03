@extends('layouts.app')

@section('title', 'Riwayat Tugas - Personal Task Manager')
@section('page_title', 'Riwayat Tugas Selesai')

@section('content')
<div class="card app-card mb-4">
    <div class="card-body p-3 p-md-4">
        <form action="{{ route('history.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label small mb-1">Cari Riwayat Tugas</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 8px 0 0 8px;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control form-control-sm border-start-0"
                           style="border-radius: 0 8px 8px 0;"
                           placeholder="Cari judul atau deskripsi tugas selesai..." value="{{ request('search') }}">
                </div>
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
                <button type="submit" class="btn btn-primary btn-sm px-3">
                    <i class="bi bi-search me-1"></i> Cari
                </button>
                <a href="{{ route('history.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card app-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-success bg-opacity-10 text-success"
                  style="width: 32px; height: 32px;">
                <i class="bi bi-check2-all"></i>
            </span>
            <span class="fw-bold text-dark">Tugas yang Telah Diselesaikan</span>
            <span class="badge bg-success">{{ $completedTasks->total() }}</span>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th width="55" class="text-center d-none d-md-table-cell">No</th>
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
                            <td class="text-center text-muted fw-semibold d-none d-md-table-cell">{{ $completedTasks->firstItem() + $index }}</td>
                            <td>
                                <a href="{{ route('tasks.show', $task) }}" class="fw-semibold text-dark text-decoration-none d-block">
                                    {{ $task->title }}
                                </a>
                                @if ($task->description)
                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit($task->description, 60) }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-secondary">
                                    <i class="bi bi-folder2 me-1"></i>{{ $task->category->name }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-pill-soft bg-{{ $task->priority_badge }}">
                                    {{ $task->priority_label }}
                                </span>
                            </td>
                            <td class="small text-nowrap">{{ $task->due_date->format('d M Y') }}</td>
                            <td class="small text-nowrap">
                                @if ($task->completed_at)
                                    <span class="badge badge-pill-soft bg-success">
                                        <i class="bi bi-check-circle-fill"></i>
                                        {{ $task->completed_at->format('d M Y, H:i') }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-icon-soft btn-icon-info" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="bi bi-clock-history"></i></div>
                                    <div class="fw-semibold text-dark">Belum ada riwayat tugas selesai</div>
                                    <div class="small">Tugas yang ditandai selesai akan otomatis tercatat di sini.</div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($completedTasks->hasPages())
        <div class="card-footer d-flex justify-content-center justify-content-md-end">
            {{ $completedTasks->links() }}
        </div>
    @endif
</div>
@endsection
