@extends('layouts.app')

@section('title', 'Dashboard - Personal Task Manager')
@section('page_title', 'Dashboard')

@section('content')
@php
    $completionRate = $totalTasks > 0 ? round(($selesai / $totalTasks) * 100) : 0;
@endphp

<!-- Banner Sambutan & Progres -->
<div class="welcome-banner mb-4">
    <div class="row align-items-center g-3 position-relative" style="z-index: 1;">
        <div class="col-lg-7">
            <div class="welcome-date-pill mb-2">
                <i class="bi bi-calendar-event"></i>
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
            </div>
            <h4 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}!</h4>
            <p class="mb-0 welcome-subtitle small">
                Pantau prioritas, kelola deadline, dan selesaikan target tugas Anda hari ini.
            </p>
        </div>
        <div class="col-lg-5">
            <div class="welcome-progress-box">
                <div class="d-flex justify-content-between align-items-center mb-2 small">
                    <span class="fw-semibold">Progres Penyelesaian Tugas</span>
                    <span class="fw-bold">{{ $completionRate }}% ({{ $selesai }}/{{ $totalTasks }})</span>
                </div>
                <div class="progress-track-light">
                    <div class="progress-fill-light" data-progress="{{ $completionRate }}" style="width: 0%;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kartu Ringkasan Tugas -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Total Seluruh Tugas</div>
                    <div class="stat-value text-primary" data-countup="{{ $totalTasks }}">{{ $totalTasks }}</div>
                </div>
                <span class="stat-icon stat-icon-primary">
                    <i class="bi bi-layers-fill"></i>
                </span>
            </div>
            <div class="mt-3 pt-2 border-top small text-muted">
                Semua tugas terdaftar
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Belum Dikerjakan</div>
                    <div class="stat-value text-secondary" data-countup="{{ $belumDikerjakan }}">{{ $belumDikerjakan }}</div>
                </div>
                <span class="stat-icon stat-icon-slate">
                    <i class="bi bi-hourglass-split"></i>
                </span>
            </div>
            <div class="mt-3 pt-2 border-top small text-muted">
                Menunggu untuk dimulai
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Sedang Dikerjakan</div>
                    <div class="stat-value" style="color: #d97706;" data-countup="{{ $sedangDikerjakan }}">{{ $sedangDikerjakan }}</div>
                </div>
                <span class="stat-icon stat-icon-amber">
                    <i class="bi bi-lightning-charge-fill"></i>
                </span>
            </div>
            <div class="mt-3 pt-2 border-top small text-muted">
                Aktif dalam pengerjaan
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Tugas Selesai</div>
                    <div class="stat-value text-success" data-countup="{{ $selesai }}">{{ $selesai }}</div>
                </div>
                <span class="stat-icon stat-icon-emerald">
                    <i class="bi bi-check-circle-fill"></i>
                </span>
            </div>
            <div class="mt-3 pt-2 border-top small text-muted">
                Berhasil diselesaikan
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Daftar Tugas Mendekati Deadline -->
    <div class="col-lg-6">
        <div class="card app-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-danger bg-opacity-10 text-danger"
                          style="width: 32px; height: 32px;">
                        <i class="bi bi-exclamation-circle-fill"></i>
                    </span>
                    <span class="fw-bold text-dark">Tugas Mendekati Deadline</span>
                </div>
                <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern mb-0">
                        <thead>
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
                                        <a href="{{ route('tasks.show', $task) }}" class="text-decoration-none fw-semibold text-dark d-block">
                                            {{ $task->title }}
                                        </a>
                                        <span class="badge bg-secondary mt-1" style="font-size: 0.7rem;">
                                            <i class="bi bi-folder2 me-1"></i>{{ $task->category->name }}
                                        </span>
                                    </td>
                                    <td class="small text-nowrap">
                                        <div class="fw-medium text-dark">{{ $task->due_date->format('d M Y') }}</div>
                                        @if ($task->due_date->isPast() && !$task->due_date->isToday())
                                            <span class="badge bg-danger mt-1">Terlewat</span>
                                        @elseif ($task->due_date->isToday())
                                            <span class="badge bg-warning mt-1">Hari Ini</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge badge-pill-soft bg-{{ $task->priority_badge }}">
                                            {{ $task->priority_label }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">
                                        <div class="empty-state">
                                            <div class="empty-state-icon"><i class="bi bi-calendar-check"></i></div>
                                            <div class="fw-semibold text-dark">Semua aman terkendali</div>
                                            <div class="small">Tidak ada tugas aktif yang mendekati deadline.</div>
                                        </div>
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
        <div class="card app-card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary bg-opacity-10 text-primary"
                          style="width: 32px; height: 32px;">
                        <i class="bi bi-clock-fill"></i>
                    </span>
                    <span class="fw-bold text-dark">Tugas Terbaru</span>
                </div>
                <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Tugas
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern mb-0">
                        <thead>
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
                                        <a href="{{ route('tasks.show', $task) }}" class="text-decoration-none fw-semibold text-dark">
                                            {{ $task->title }}
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary" style="font-size: 0.74rem;">
                                            {{ $task->category->name }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge badge-pill-soft bg-{{ $task->status_badge }}">
                                            {{ $task->status_label }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3">
                                        <div class="empty-state">
                                            <div class="empty-state-icon"><i class="bi bi-inbox"></i></div>
                                            <div class="fw-semibold text-dark">Belum ada tugas</div>
                                            <div class="small mb-2">Mulai tambahkan tugas pertama Anda sekarang.</div>
                                            <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary">
                                                <i class="bi bi-plus-lg me-1"></i> Buat Tugas
                                            </a>
                                        </div>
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
