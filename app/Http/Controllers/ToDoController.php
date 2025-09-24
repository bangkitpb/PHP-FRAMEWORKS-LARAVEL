<?php

namespace App\Http\Controllers;

use App\Models\ToDo;
use Illuminate\Http\Request;

class ToDoController extends Controller
{
    /**
     * Tampilkan daftar ToDo.
     */
    public function index()
    {
        $todos = ToDo::orderBy('created_at', 'desc')->get();
        return view('todos.index', compact('todos'));
    }

    /**
     * Tampilkan form buat ToDo baru.
     */
    public function create()
    {
        return view('todos.create');
    }

    /**
     * Simpan ToDo baru.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
        ]);

        ToDo::create($validatedData);

        return redirect()->route('todos.index');
    }

    /**
     * Tampilkan form edit ToDo.
     */
    public function edit(ToDo $todo)
    {
        return view('todos.edit', compact('todo'));
    }

    /**
     * Update ToDo (judul & deskripsi).
     */
    public function update(Request $request, ToDo $todo)
    {
        $validatedData = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
        ]);

        $todo->update($validatedData);

        return redirect()->route('todos.index');
    }

    /**
     * Toggle status selesai/batalkan.
     */
    public function toggleStatus(ToDo $todo)
    {
        $todo->is_completed = !$todo->is_completed;
        $todo->completed_at = $todo->is_completed ? now() : null;
        $todo->save();

        return redirect()->route('todos.index');
    }

    /**
     * Hapus ToDo.
     */
    public function destroy(ToDo $todo)
    {
        $todo->delete();
        return redirect()->route('todos.index');
    }
}
