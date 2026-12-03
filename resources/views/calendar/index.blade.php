@extends('layouts.app')

@section('title', 'Kalender Tugas - Personal Task Manager')
@section('page_title', 'Kalender Tugas')

@section('content')
@php
    $namaBulan = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
@endphp

<div class="card app-card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('calendar.index', ['month' => $prevDate->month, 'year' => $prevDate->year]) }}"
               class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-chevron-left"></i>
                <span class="d-none d-sm-inline ms-1">Sebelumnya</span>
            </a>
            <a href="{{ route('calendar.index', ['month' => $nextDate->month, 'year' => $nextDate->year]) }}"
               class="btn btn-outline-secondary btn-sm">
                <span class="d-none d-sm-inline me-1">Berikutnya</span>
                <i class="bi bi-chevron-right"></i>
            </a>
        </div>

        <h5 class="mb-0 fw-bold text-dark d-flex align-items-center gap-2">
            <i class="bi bi-calendar3 text-primary"></i>
            <span>{{ $namaBulan[$currentDate->month] }} {{ $currentDate->year }}</span>
        </h5>

        <div class="d-flex gap-2">
            <a href="{{ route('calendar.index') }}" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-calendar-check me-1"></i> Bulan Ini
            </a>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Tugas
            </a>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered calendar-table mb-0">
                <thead>
                    <tr>
                        <th class="text-danger">Minggu</th>
                        <th>Senin</th>
                        <th>Selasa</th>
                        <th>Rabu</th>
                        <th>Kamis</th>
                        <th>Jumat</th>
                        <th>Sabtu</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $dayCounter = 1;
                        $totalCells = ceil(($startDayOfWeek + $daysInMonth) / 7) * 7;
                    @endphp

                    @for ($cell = 0; $cell < $totalCells; $cell++)
                        @if ($cell % 7 === 0)
                            <tr>
                        @endif

                        @if ($cell < $startDayOfWeek || $dayCounter > $daysInMonth)
                            <td class="bg-outside"></td>
                        @else
                            @php
                                $dateKey = sprintf('%04d-%02d-%02d', $currentDate->year, $currentDate->month, $dayCounter);
                                $isToday = $dateKey === now()->format('Y-m-d');
                                $dayTasks = $tasks->get($dateKey, collect());
                            @endphp

                            <td class="{{ $isToday ? 'today-cell' : '' }}">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="calendar-day-num {{ $isToday ? 'calendar-day-today' : '' }}">
                                        {{ $dayCounter }}
                                    </span>
                                    @if ($dayTasks->count() > 0)
                                        <span class="text-muted" style="font-size: 0.7rem; font-weight: 600;">
                                            {{ $dayTasks->count() }} tugas
                                        </span>
                                    @endif
                                </div>

                                @foreach ($dayTasks as $task)
                                    @php
                                        $itemClass = match($task->status) {
                                            'selesai' => 'calendar-task-selesai',
                                            'sedang_dikerjakan' => 'calendar-task-sedang',
                                            default => 'calendar-task-belum',
                                        };
                                    @endphp
                                    <a href="{{ route('tasks.show', $task) }}"
                                       class="calendar-task-item {{ $itemClass }}"
                                       title="{{ $task->title }} ({{ $task->status_label }})">
                                        {{ $task->title }}
                                    </a>
                                @endforeach
                            </td>

                            @php $dayCounter++; @endphp
                        @endif

                        @if ($cell % 7 === 6)
                            </tr>
                        @endif
                    @endfor
                </tbody>
            </table>
        </div>
    </div>

    <div class="card-footer d-flex flex-wrap align-items-center gap-3 small text-muted">
        <span class="fw-semibold text-dark">Keterangan Status:</span>
        <span class="d-inline-flex align-items-center gap-1">
            <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background: #64748b;"></span>
            Belum Dikerjakan
        </span>
        <span class="d-inline-flex align-items-center gap-1">
            <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background: #2563eb;"></span>
            Sedang Dikerjakan
        </span>
        <span class="d-inline-flex align-items-center gap-1">
            <span class="rounded-circle d-inline-block" style="width: 10px; height: 10px; background: #10b981;"></span>
            Selesai
        </span>
    </div>
</div>
@endsection
