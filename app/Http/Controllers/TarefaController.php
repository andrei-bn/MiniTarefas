<?php

namespace App\Http\Controllers;

use App\Models\Tarefa;
use App\Models\Categoria;
use Illuminate\Http\Request;

class TarefaController extends Controller
{

    public function index()
    {
        $tarefas = Tarefa::with('categoria')->get();
        return view('tarefas.index', compact('tarefas'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        return view('tarefas.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'concluida' => 'boolean',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $validated['concluida'] = $request->has('concluida');
        Tarefa::create($validated);

        return redirect()->route('tarefas.index')
            ->with('success', 'Tarefa criada com sucesso!');
    }

    public function show(string $id)
    {
        $tarefa = Tarefa::with('categoria')->findOrFail($id);
        return view('tarefas.show', compact('tarefa'));
    }

    public function edit(string $id)
    {
        $tarefa = Tarefa::findOrFail($id);
        $categorias = Categoria::all();
        return view('tarefas.edit', compact('tarefa', 'categorias'));
    }

    public function update(Request $request, string $id)
    {
        $tarefa = Tarefa::findOrFail($id);

        $validated = $request->validate([
            'titulo' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'concluida' => 'boolean',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $validated['concluida'] = $request->has('concluida');
        $tarefa->update($validated);

        return redirect()->route('tarefas.index')
            ->with('success', 'Tarefa atualizada com sucesso!');
    }

    public function destroy(string $id)
    {
        $tarefa = Tarefa::findOrFail($id);
        $tarefa->delete();

        return redirect()->route('tarefas.index')
            ->with('success', 'Tarefa removida com sucesso!');
    }
}
