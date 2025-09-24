@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit ToDo</h1>
    </div>

    <form action="{{ route('todos.update', $todo) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Judul:</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $todo->title }}" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Keterangan:</label>
            <textarea name="description" id="description" class="form-control">{{ $todo->description }}</textarea>
        </div>
        <div class="form-check mb-3">
            <input type="checkbox" name="is_completed" id="is_completed" value="1" class="form-check-input" {{ $todo->is_completed ? 'checked' : '' }}>
            <label for="is_completed" class="form-check-label">Selesai?</label>
        </div>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </form>
@endsection