<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Tugas</title>
</head>
<body>
    <h1>Daftar Tugas</h1>
    <a href="{{ route('tasks.create') }}">+ Tambah Tugas</a>

    <ul>
        @forelse ($tasks as $task)
            <li>
                <strong>{{ $task->title }}</strong>
                <p>{{ $task->description }}</p>
                <small>Tenggat: {{ $task->due_date ?? '-' }}</small>
            </li>
        @empty
            <li>Belum ada tugas.</li>
        @endforelse
    </ul>
</body>
</html>