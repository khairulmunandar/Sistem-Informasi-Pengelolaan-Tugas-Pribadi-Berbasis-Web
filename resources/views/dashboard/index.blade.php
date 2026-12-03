@extends('layouts.app')

@section('title', 'Dashboard - Personal Task Manager')
@section('page_title', 'Dashboard')

@section('content')
<!-- Kartu Ringkasan Tugas -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card border shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Total Seluruh Tugas</div>
                <h3 class="fw-bold text-primary mb-0">{{ $totalTasks }}</h3>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Belum Dikerjakan</div>
                <h3 class="fw-bold text-secondary mb-0">{{ $belumDikerjakan }}</h3>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Sedang Dikerjakan</div>
                <h3 class="fw-bold text-info mb-0">{{ $sedangDikerjakan }}</h3>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card border shadow-sm h-100">
            <div class="card-body">
                <div class="text-muted small mb-1">Tugas Selesai</div>
                <h3 class="fw-bold text-success mb-0">{{ $selesai }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Daftar Tugas Mendekati Deadline -->
    <div class="col-lg-6">
        <div class="card border shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">
                    <i class="bi bi-exclamation-circle text-danger me-1"></i> Tugas Mendekati Deadline
                </span>
                <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Judul Tugas</th>
                                <th>Deadline</th>
                                <th>Prioritas</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($upcomingTasks as $task)
                                <tr>
                                    <td>
                                        <a href="{{ route('tasks.show', $task) }}" class="text-decoration-none fw-medium">
                                            {{ $task->title }}
                                        </a>
                                        <div class="small text-muted">{{ $task->category->name }}</div>
                                    </td>
                                    <td class="small">
                                        {{ $task->due_date->format('d M Y') }}
                                        @if ($task->due_date->isPast() && !$task->due_date->isToday())
                                            <span class="badge bg-danger ms-1">Terlewat</span>
                                        @elseif ($task->due_date->isToday())
                                            <span class="badge bg-warning text-dark ms-1">Hari Ini</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $task->priority_badge }}">
                                            {{ $task->priority_label }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        Tidak ada tugas aktif yang mendekati deadline.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Tugas Terbaru -->
    <div class="col-lg-6">
        <div class="card border shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">
                    <i class="bi bi-clock text-primary me-1"></i> Tugas Terbaru
                </span>
                <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Tugas
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Judul Tugas</th>
                                <th>Kategori</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentTasks as $task)
                                <tr>
                                    <td>
                                        <a href="{{ route('tasks.show', $task) }}" class="text-decoration-none fw-medium">
                                            {{ $task->title }}
                                        </a>
                                    </td>
                                    <td class="small">{{ $task->category->name }}</td>
                                    <td>
                                        <span class="badge bg-{{ $task->status_badge }}">
                                            {{ $task->status_label }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">
                                        Belum ada data tugas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
