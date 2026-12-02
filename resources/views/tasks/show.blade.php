@extends('layouts.app')

@section('title', 'Detail Tugas - Personal Task Manager')
@section('page_title', 'Detail Tugas')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Informasi Lengkap Tugas</span>
                <span class="badge bg-{{ $task->status_badge }}">{{ $task->status_label }}</span>
            </div>

            <div class="card-body">
                <h4 class="fw-bold mb-3">{{ $task->title }}</h4>

                <table class="table table-bordered">
                    <tr>
                        <th width="200" class="bg-light">Kategori</th>
                        <td>{{ $task->category->name }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Prioritas</th>
                        <td>
                            <span class="badge bg-{{ $task->priority_badge }}">
                                {{ $task->priority_label }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th class="bg-light">Tanggal Mulai</th>
                        <td>{{ $task->start_date ? $task->start_date->format('d M Y') : '-' }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Deadline</th>
                        <td>{{ $task->due_date->format('d M Y') }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Status</th>
                        <td>
                            <span class="badge bg-{{ $task->status_badge }}">
                                {{ $task->status_label }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th class="bg-light">Tanggal Selesai</th>
                        <td>{{ $task->completed_at ? $task->completed_at->format('d M Y, H:i') : '-' }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Deskripsi</th>
                        <td>{!! nl2br(e($task->description ?? 'Tidak ada deskripsi.')) !!}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Dibuat Pada</th>
                        <td>{{ $task->created_at->format('d M Y, H:i') }}</td>
                    </tr>
                </table>

                <div class="d-flex justify-content-between mt-3">
                    <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali ke Daftar
                    </a>

                    <div class="d-flex gap-2">
                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">
                            <i class="bi bi-pencil"></i> Edit Tugas
                        </a>
                        <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                              onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection