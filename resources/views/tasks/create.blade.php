<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Tugas</title>
</head>
<body>
    <h1>Tambah Tugas</h1>

    @foreach ($errors->all() as $error)
        <p style="color: red">{{ $error }}</p>
    @endforeach

    <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <p>Judul:<br><input type="text" name="title" value="{{ old('title') }}"></p>
        <p>Deskripsi:<br><textarea name="description">{{ old('description') }}</textarea></p>
        <p>Tenggat:<br><input type="date" name="due_date" value="{{ old('due_date') }}"></p>
        <button type="submit">Simpan</button>
    </form>

    <a href="{{ route('tasks.index') }}">Kembali</a>
</body>
</html>