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

<div class="card border shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <a href="{{ route('calendar.index', ['month' => $prevDate->month, 'year' => $prevDate->year]) }}"
           class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-chevron-left"></i> Bulan Sebelumnya
        </a>

        <h5 class="mb-0 fw-bold">
            {{ $namaBulan[$currentDate->month] }} {{ $currentDate->year }}
        </h5>

        <div class="d-flex gap-2">
            <a href="{{ route('calendar.index') }}" class="btn btn-outline-primary btn-sm">Bulan Ini</a>
            <a href="{{ route('calendar.index', ['month' => $nextDate->month, 'year' => $nextDate->year]) }}"
               class="btn btn-outline-secondary btn-sm">
                Bulan Berikutnya <i class="bi bi-chevron-right"></i>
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
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold {{ $isToday ? 'badge bg-primary' : '' }}">
                                        {{ $dayCounter }}
                                    </span>
                                </div>

                                @foreach ($dayTasks as $task)
                                    @php
                                        $itemClass = match($task->status) {
                                            'selesai' => 'bg-success text-white',
                                            'sedang_dikerjakan' => 'bg-primary text-white',
                                            default => 'bg-secondary text-white',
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

    <div class="card-footer bg-white small text-muted d-flex gap-3">
        <span><span class="badge bg-secondary">&nbsp;</span> Belum Dikerjakan</span>
        <span><span class="badge bg-primary">&nbsp;</span> Sedang Dikerjakan</span>
        <span><span class="badge bg-success">&nbsp;</span> Selesai</span>
    </div>
</div>
@endsection