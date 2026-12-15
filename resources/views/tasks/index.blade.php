
@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')
    <div class="page-header">
        <h1>Daftar Tugas</h1>
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
            + Tambah Tugas
        </a>
    </div>

    @forelse ($tasks as $task)
        <div class="card {{ $task->is_done ? 'task-done' : '' }}">
            <h3 class="task-title">{{ $task->title }}</h3>

            @if ($task->description)
                <p class="task-desc">{{ $task->description }}</p>
            @endif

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

            <div class="task-actions">
                <a href="{{ route('tasks.show', $task) }}"
                   class="btn btn-light btn-sm">
                    Detail
                </a>

                <form action="{{ route('tasks.toggle', $task) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    @if ($task->is_done)
                        <button type="submit" class="btn btn-light btn-sm">
                            Batalkan selesai
                        </button>
                    @else
                        <button type="submit" class="btn btn-primary btn-sm">
                            Tandai selesai
                        </button>
                    @endif
                </form>

                <a href="{{ route('tasks.edit', $task) }}"
                   class="btn btn-light btn-sm">
                    Edit
                </a>

                <form action="{{ route('tasks.destroy', $task) }}"
                      method="POST"
                      onsubmit="return confirm('Hapus tugas ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="card empty">
            <p>Belum ada tugas. Klik "Tambah Tugas" untuk mulai.</p>
        </div>
    @endforelse
@endsection
