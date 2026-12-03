@extends('layouts.app')

@section('title', 'Daftar Kategori - Personal Task Manager')
@section('page_title', 'Manajemen Kategori')

@section('content')
<div class="card app-card mb-4">
    <div class="card-body p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h6 class="fw-bold text-dark mb-1">Daftar Kategori Tugas</h6>
            <p class="text-muted small mb-0">Kelola kategori untuk mengelompokkan tugas pribadi Anda secara rapi.</p>
        </div>
        <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </a>
    </div>
</div>

<div class="card app-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold text-dark">Semua Kategori</span>
            <span class="badge bg-primary">{{ $categories->total() }}</span>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern mb-0">
                <thead>
                    <tr>
                        <th width="55" class="text-center d-none d-md-table-cell">No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th width="140" class="text-center">Jumlah Tugas</th>
                        <th width="130" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $index => $category)
                        <tr>
                            <td class="text-center text-muted fw-semibold d-none d-md-table-cell">{{ $categories->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary bg-opacity-10 text-primary"
                                          style="width: 30px; height: 30px;">
                                        <i class="bi bi-folder-fill"></i>
                                    </span>
                                    <span class="fw-semibold text-dark">{{ $category->name }}</span>
                                </div>
                            </td>
                            <td class="text-muted small">{{ $category->description ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge badge-pill-soft bg-secondary">
                                    {{ $category->tasks_count }} tugas
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('categories.edit', $category) }}" class="btn btn-icon-soft btn-icon-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-icon-soft btn-icon-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="bi bi-folder-x"></i></div>
                                    <div class="fw-semibold text-dark">Belum ada kategori</div>
                                    <div class="small mb-3">Silakan tambahkan kategori baru untuk mengelompokkan tugas Anda.</div>
                                    <a href="{{ route('categories.create') }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($categories->hasPages())
        <div class="card-footer d-flex justify-content-center justify-content-md-end">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection
