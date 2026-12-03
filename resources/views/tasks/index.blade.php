@extends('layouts.app')

@section('title', 'Daftar Tugas - Personal Task Manager')
@section('page_title', 'Daftar Tugas')

@section('content')
<div class="card app-card mb-4">
    <div class="card-body p-3 p-md-4">
        <form action="{{ route('tasks.index') }}" method="GET" class="ptm-filter-grid">
            <div class="ptm-filter-search">
                <label class="form-label small mb-1">Cari Tugas</label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light text-muted border-end-0" style="border-radius: 8px 0 0 8px;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control form-control-sm border-start-0"
                           style="border-radius: 0 8px 8px 0;"
                           placeholder="Judul atau deskripsi..." value="{{ request('search') }}">
                </div>
            </div>

            <div>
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

            <div>
                <label class="form-label small mb-1">Prioritas</label>
                <select name="priority" class="form-select form-select-sm">
                    <option value="">Semua Prioritas</option>
                    <option value="tinggi" {{ request('priority') == 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                    <option value="sedang" {{ request('priority') == 'sedang' ? 'selected' : '' }}>Sedang</option>
                    <option value="rendah" {{ request('priority') == 'rendah' ? 'selected' : '' }}>Rendah</option>
                </select>
            </div>

            <div>
                <label class="form-label small mb-1">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="belum_dikerjakan" {{ request('status') == 'belum_dikerjakan' ? 'selected' : '' }}>Belum Dikerjakan</option>
                    <option value="sedang_dikerjakan" {{ request('status') == 'sedang_dikerjakan' ? 'selected' : '' }}>Sedang Dikerjakan</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="ptm-filter-actions d-flex gap-2">
                <button type="submit" class="btn btn-primary btn-sm px-3 flex-grow-1 flex-xl-grow-0">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary btn-sm">
                    Reset
                </a>
            </div>
        </form>
    </div>
</div>

<div class="card app-card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold text-dark">Semua Tugas</span>
            <span class="badge bg-primary">{{ $tasks->total() }}</span>
        </div>
        <div class="d-flex align-items-center gap-3">
            <small class="text-muted d-none d-md-inline">Ubah status langsung melalui dropdown pada tabel</small>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm px-3">
                <i class="bi bi-plus-lg me-1"></i> Tambah Tugas
            </a>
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
                        <th width="200">Status</th>
                        <th width="140" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tasks as $index => $task)
                        @php
                            $selectStyle = match($task->status) {
                                'selesai' => 'status-select-selesai',
                                'sedang_dikerjakan' => 'status-select-sedang',
                                default => 'status-select-belum',
                            };
                            $dotStyle = match($task->status) {
                                'selesai' => 'status-dot-selesai',
                                'sedang_dikerjakan' => 'status-dot-sedang',
                                default => 'status-dot-belum',
                            };
                        @endphp
                        <tr>
                            <td class="text-center text-muted fw-semibold d-none d-md-table-cell">{{ $tasks->firstItem() + $index }}</td>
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
                            <td class="small text-nowrap">
                                <div class="fw-medium text-dark">{{ $task->due_date->format('d M Y') }}</div>
                                @if ($task->status !== 'selesai' && $task->due_date->isPast() && !$task->due_date->isToday())
                                    <span class="badge bg-danger mt-1">Terlewat</span>
                                @elseif ($task->status !== 'selesai' && $task->due_date->isToday())
                                    <span class="badge bg-warning mt-1">Hari Ini</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('tasks.status', $task) }}" method="POST" class="status-update-form">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="{{ $task->status }}">
                                    <div class="status-dropdown-wrap">
                                        <button type="button"
                                                class="status-dropdown-btn {{ $selectStyle }}"
                                                aria-expanded="false">
                                            <span class="d-inline-flex align-items-center gap-2">
                                                <span class="status-dot {{ $dotStyle }}"></span>
                                                <span>{{ $task->status_label }}</span>
                                            </span>
                                            <i class="bi bi-chevron-down status-chevron"></i>
                                        </button>
                                        <ul class="status-dropdown-menu">
                                            <li>
                                                <button type="button"
                                                        class="status-dropdown-item {{ $task->status == 'belum_dikerjakan' ? 'is-active' : '' }}"
                                                        data-status-value="belum_dikerjakan">
                                                    <span class="d-inline-flex align-items-center gap-2">
                                                        <span class="status-dot status-dot-belum"></span>
                                                        <span>Belum Dikerjakan</span>
                                                    </span>
                                                    @if ($task->status == 'belum_dikerjakan')
                                                        <i class="bi bi-check2"></i>
                                                    @endif
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button"
                                                        class="status-dropdown-item {{ $task->status == 'sedang_dikerjakan' ? 'is-active' : '' }}"
                                                        data-status-value="sedang_dikerjakan">
                                                    <span class="d-inline-flex align-items-center gap-2">
                                                        <span class="status-dot status-dot-sedang"></span>
                                                        <span>Sedang Dikerjakan</span>
                                                    </span>
                                                    @if ($task->status == 'sedang_dikerjakan')
                                                        <i class="bi bi-check2"></i>
                                                    @endif
                                                </button>
                                            </li>
                                            <li>
                                                <button type="button"
                                                        class="status-dropdown-item {{ $task->status == 'selesai' ? 'is-active' : '' }}"
                                                        data-status-value="selesai">
                                                    <span class="d-inline-flex align-items-center gap-2">
                                                        <span class="status-dot status-dot-selesai"></span>
                                                        <span>Selesai</span>
                                                    </span>
                                                    @if ($task->status == 'selesai')
                                                        <i class="bi bi-check2"></i>
                                                    @endif
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </form>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex align-items-center gap-1">
                                    <a href="{{ route('tasks.show', $task) }}" class="btn btn-icon-soft btn-icon-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-icon-soft btn-icon-warning" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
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
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-state-icon"><i class="bi bi-clipboard2-x"></i></div>
                                    <div class="fw-semibold text-dark">Data tugas tidak ditemukan</div>
                                    <div class="small mb-3">Coba ubah filter pencarian atau tambahkan tugas baru.</div>
                                    <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-plus-lg me-1"></i> Tambah Tugas Baru
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($tasks->hasPages())
        <div class="card-footer d-flex justify-content-center justify-content-md-end">
            {{ $tasks->links() }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        let activePortal = null;

        function closeActiveMenu() {
            if (!activePortal) return;
            const { btn, menu, wrap } = activePortal;
            menu.classList.remove('is-open');
            btn.setAttribute('aria-expanded', 'false');
            wrap.appendChild(menu);
            activePortal = null;
        }

        function positionMenu(btn, menu) {
            const rect = btn.getBoundingClientRect();
            const width = Math.max(rect.width, 184);
            menu.style.width = width + 'px';

            const menuHeight = menu.offsetHeight || 128;
            const spaceBelow = window.innerHeight - rect.bottom - 10;
            const openUpward = spaceBelow < menuHeight && rect.top > menuHeight + 10;

            const top = openUpward
                ? Math.max(8, rect.top - menuHeight - 6)
                : Math.min(window.innerHeight - menuHeight - 8, rect.bottom + 6);

            const left = Math.min(
                Math.max(8, rect.left),
                window.innerWidth - width - 8
            );

            menu.style.top = top + 'px';
            menu.style.left = left + 'px';
        }

        document.querySelectorAll('.status-update-form').forEach(function (form) {
            const input = form.querySelector('input[name="status"]');
            const wrap = form.querySelector('.status-dropdown-wrap');
            const btn = form.querySelector('.status-dropdown-btn');
            const menu = form.querySelector('.status-dropdown-menu');
            const navProgress = document.getElementById('ptmNavProgress');

            if (!wrap || !btn || !menu) return;

            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isSameOpen = activePortal && activePortal.menu === menu;
                closeActiveMenu();
                if (isSameOpen) return;

                document.body.appendChild(menu);
                menu.classList.add('is-open');
                btn.setAttribute('aria-expanded', 'true');
                positionMenu(btn, menu);
                activePortal = { btn: btn, menu: menu, wrap: wrap };
            });

            menu.querySelectorAll('.status-dropdown-item').forEach(function (item) {
                item.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const nextVal = item.getAttribute('data-status-value');
                    closeActiveMenu();
                    if (!nextVal || nextVal === input.value) return;

                    input.value = nextVal;
                    btn.disabled = true;
                    if (navProgress) {
                        navProgress.classList.remove('is-done');
                        navProgress.classList.add('is-loading');
                    }
                    form.submit();
                });
            });
        });

        document.addEventListener('click', function (e) {
            if (activePortal && !activePortal.menu.contains(e.target) && !activePortal.btn.contains(e.target)) {
                closeActiveMenu();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeActiveMenu();
            }
        });

        window.addEventListener('scroll', function (e) {
            if (activePortal && (!e.target || !activePortal.menu.contains(e.target))) {
                closeActiveMenu();
            }
        }, true);
        window.addEventListener('resize', closeActiveMenu);
    });
</script>
@endpush
