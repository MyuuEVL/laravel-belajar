@extends('layouts.app')

@section('title', 'Edit Tugas')

@section('content')
    <div class="page-header">
        <h1>Edit Tugas</h1>
    </div>

    @include('tasks._form', [
        'action' => route('tasks.update', $task),
        'method' => 'PUT',
        'task'   => $task,
        'submit' => 'Simpan Perubahan',
    ])
@endsection