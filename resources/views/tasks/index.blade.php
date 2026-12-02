@extends('layouts.app')

@section('title', 'Daftar Tugas - Personal Task Manager')
@section('page_title', 'Daftar Tugas')

@section('content')
<div class="card border shadow-sm mb-3">
    <div class="card-body">
        <form action="{{ route('tasks.index') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small mb-1">Cari Tugas</label>
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Judul atau deskripsi..." value="{{ request('search') }}">
            </div>

            <div class="col-md-2">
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

            <div class="col-md-2">
                <label class="form-label small mb-1">Prioritas</label>
                <select name="priority" class="form-select form-select-sm">
                    <option value="">Semua Prioritas</option>
                    <option value="tinggi" {{ request('priority') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                    <option value="sedang" {{ request('priority') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="rendah" {{ request('priority') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="belum_dikerjakan" {{ request('status') == 'belum_dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                    <option value="sedang_dikerjakan" {{ request('status') == 'sedang_dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="bi bi-search"></i> Filter
                </button>
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-sm">Reset</a>
                <a href="{{ route('tasks.create') }}" class="btn btn-success btn-sm ms-auto">
                    <i class="bi bi-plus-lg"></i> Tambah
                </a>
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
                        <th>Ubah Status</th>
                        <th width="160" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $index => $task)
                        <tr>
                            <td class="text-center">{{ $tasks->firstItem() + $index }}</td>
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
                            <td>
                                <form action="{{ route('tasks.status', $task) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="belum_dikerjakan" {{ $task->status == 'belum_dikerjakan' ? 'selected' : '' }}>
                                            Belum Dikerjakan
                                        </option>
                                        <option value="sedang_dikerjakan" {{ $task->status == 'sedang_dikerjakan' ? 'selected' : '' }}>
                                            Sedang Dikerjakan
                                        </option>
                                        <option value="selesai" {{ $task->status == 'selesai' ? 'selected' : '' }}>
                                            Selesai
                                        </option>
                                    </select>
                                </form>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-info btn-sm text-white" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Data tugas tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($tasks->hasPages())
        <div class="card-footer bg-white">
            {{ $tasks->links() }}
        </div>
    @endif
</div>
@endsection