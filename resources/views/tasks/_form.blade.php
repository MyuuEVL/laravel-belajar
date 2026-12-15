@php $task = $task ?? null; @endphp

<form action="{{ $action }}" method="POST" class="card">
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <div class="form-group">
        <label for="title">Judul</label>
        <input type="text" name="title" id="title"
               class="form-control @error('title') is-invalid @enderror"
               value="{{ old('title', $task?->title) }}"
               placeholder="Contoh: Kerjakan laporan praktikum">
        @error('title')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="description">Deskripsi</label>
        <textarea name="description" id="description" rows="4"
                  class="form-control @error('description') is-invalid @enderror"
                  placeholder="Opsional">{{ old('description', $task?->description) }}</textarea>
        @error('description')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-group">
        <label for="due_date">Tenggat</label>
        <input type="date" name="due_date" id="due_date"
               class="form-control @error('due_date') is-invalid @enderror"
               value="{{ old('due_date', $task?->due_date?->format('Y-m-d')) }}">
        @error('due_date')
            <p class="error-text">{{ $message }}</p>
        @enderror
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">{{ $submit }}</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-light">Batal</a>
    </div>
</form>