@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold text-secondary">Daftar ToDo</h1>
        <a href="{{ route('todos.create') }}" class="btn btn-dark btn-custom">
            Buat ToDo Baru
        </a>
    </div>

    <div class="row">
        @forelse($todos as $todo)
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm h-100 border-0">
                    <div class="card-body">
                        <h5 class="card-title fw-semibold text-dark">{{ $todo->title }}</h5>
                        <p class="card-text text-muted">{{ $todo->description }}</p>

                        <span class="badge {{ $todo->is_completed ? 'bg-success' : 'bg-secondary' }}">
                            {{ $todo->is_completed ? 'Selesai' : 'Belum Selesai' }}
                        </span>

                        @if($todo->is_completed)
                            <small class="text-secondary d-block mt-2">
                                Diselesaikan pada: {{ $todo->completed_at }}
                            </small>
                        @endif
                    </div>

                    <div class="card-footer bg-white border-0 d-flex justify-content-end">
                        <!-- Edit -->
                        <a href="{{ route('todos.edit', $todo) }}" class="btn btn-sm btn-outline-secondary me-2 btn-custom">
                            Edit
                        </a>

                        <!-- Toggle Status -->
                        <form action="{{ route('todos.toggleStatus', $todo) }}" method="POST" class="me-2">
                            @csrf
                            @method('PATCH')
                            <button type="submit" 
                                class="btn btn-sm {{ $todo->is_completed ? 'btn-warning' : 'btn-success' }} btn-custom">
                                {{ $todo->is_completed ? 'Batalkan' : 'Selesaikan' }}
                            </button>
                        </form>

                        <!-- Hapus -->
                        <form action="{{ route('todos.destroy', $todo) }}" method="POST" 
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus ToDo ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger btn-custom">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted">Belum ada ToDo yang dibuat.</p>
        @endforelse
    </div>
@endsection
