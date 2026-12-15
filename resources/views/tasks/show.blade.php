
@extends('layouts.app')

@section('title', 'Detail Tugas')

@section('content')
    <div class="page-header">
        <h1>Detail Tugas</h1>
        <a href="{{ route('tasks.index') }}" class="btn btn-light">
            Kembali
        </a>
    </div>

    <div class="card">
        <h2 class="task-title">{{ $task->title }}</h2>

        <div class="task-meta">
            @if ($task->is_done)
                <span class="badge badge-done">Selesai</span>
            @else
                <span class="badge">Belum selesai</span>
            @endif

            @if ($task->due_date)
                <span class="badge {{ !$task->is_done && $task->due_date->lt(today()) ? 'badge-late' : '' }}">
                    Tenggat: {{ $task->due_date->format('d M Y') }}

                    @if (!$task->is_done && $task->due_date->lt(today()))
                        (terlambat)
                    @endif
                </span>
            @else
                <span class="badge">Tanpa tenggat</span>
            @endif
        </div>

        <hr>

        <h3>Deskripsi</h3>

        <p class="task-desc">
            {{ $task->description ?: 'Tidak ada deskripsi untuk tugas ini.' }}
        </p>

        <hr>

        <p>
            <strong>Dibuat:</strong>
            {{ $task->created_at->format('d M Y, H:i') }}
        </p>

        <p>
            <strong>Terakhir diperbarui:</strong>
            {{ $task->updated_at->format('d M Y, H:i') }}
        </p>

        <div class="task-actions">
            <a href="{{ route('tasks.edit', $task) }}"
               class="btn btn-primary">
                Edit Tugas
            </a>

            <a href="{{ route('tasks.index') }}"
               class="btn btn-light">
                Kembali ke Daftar
            </a>
        </div>
    </div>
@endsection
