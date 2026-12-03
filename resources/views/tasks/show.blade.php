@extends('layouts.app')

@section('title', 'Detail Tugas - Personal Task Manager')
@section('page_title', 'Detail Tugas')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card app-card">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-info bg-opacity-10 text-info"
                          style="width: 34px; height: 34px;">
                        <i class="bi bi-file-earmark-text-fill"></i>
                    </span>
                    <span class="fw-bold text-dark">Informasi Lengkap Tugas</span>
                </div>
                <span class="badge badge-pill-soft bg-{{ $task->status_badge }}">{{ $task->status_label }}</span>
            </div>

            <div class="card-body p-3 p-sm-4">
                <h4 class="fw-bold text-dark mb-4">{{ $task->title }}</h4>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="text-muted small mb-1"><i class="bi bi-folder2 me-1"></i> Kategori</div>
                            <div class="fw-semibold text-dark">{{ $task->category->name }}</div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="text-muted small mb-1"><i class="bi bi-flag me-1"></i> Prioritas</div>
                            <div>
                                <span class="badge badge-pill-soft bg-{{ $task->priority_badge }}">
                                    {{ $task->priority_label }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="text-muted small mb-1"><i class="bi bi-calendar-plus me-1"></i> Tanggal Mulai</div>
                            <div class="fw-semibold text-dark">
                                {{ $task->start_date ? $task->start_date->format('d M Y') : '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="text-muted small mb-1"><i class="bi bi-calendar-event me-1"></i> Deadline</div>
                            <div class="fw-semibold text-dark d-flex align-items-center gap-2">
                                <span>{{ $task->due_date->format('d M Y') }}</span>
                                @if ($task->status !== 'selesai' && $task->due_date->isPast() && !$task->due_date->isToday())
                                    <span class="badge bg-danger">Terlewat</span>
                                @elseif ($task->status !== 'selesai' && $task->due_date->isToday())
                                    <span class="badge bg-warning">Hari Ini</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="text-muted small mb-1"><i class="bi bi-check2-circle me-1"></i> Tanggal Selesai</div>
                            <div class="fw-semibold {{ $task->completed_at ? 'text-success' : 'text-dark' }}">
                                {{ $task->completed_at ? $task->completed_at->format('d M Y, H:i') : '-' }}
                            </div>
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="text-muted small mb-1"><i class="bi bi-clock me-1"></i> Dibuat Pada</div>
                            <div class="fw-semibold text-dark">{{ $task->created_at->format('d M Y, H:i') }}</div>
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="text-muted small fw-semibold mb-2">Deskripsi Tugas</div>
                    <div class="p-3 rounded-3 bg-light border text-dark" style="min-height: 90px;">
                        {!! nl2br(e($task->description ?? 'Tidak ada deskripsi.')) !!}
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between gap-2 pt-3 border-top">
                    <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">
                        Kembali ke Daftar
                    </a>

                    <div class="d-flex gap-2">
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning text-dark">
                            <i class="bi bi-pencil me-1"></i> Edit Tugas
                        </a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
