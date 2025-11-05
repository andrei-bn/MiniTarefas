@extends('layouts.app')

@section('title', 'Detalhes da Tarefa')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>{{ $tarefa->titulo }}</h2>
            <div>
                <a href="{{ route('tarefas.edit', $tarefa->id) }}" class="btn btn-success">Editar</a>
                <a href="{{ route('tarefas.index') }}" class="btn btn-secondary">Voltar</a>
            </div>
        </div>

        <p><strong>ID:</strong> {{ $tarefa->id }}</p>
        <p><strong>Título:</strong> {{ $tarefa->titulo }}</p>
        <p><strong>Descrição:</strong> {{ $tarefa->descricao ?? 'Sem descrição' }}</p>
        <p><strong>Categoria:</strong> {{ $tarefa->categoria->nome }}</p>
        <p><strong>Status:</strong> 
            @if($tarefa->concluida)
                <span class="badge badge-success">Concluída</span>
            @else
                <span class="badge badge-warning">Pendente</span>
            @endif
        </p>
        <p><strong>Criada em:</strong> {{ $tarefa->created_at->format('d/m/Y H:i') }}</p>
        <p><strong>Atualizada em:</strong> {{ $tarefa->updated_at->format('d/m/Y H:i') }}</p>
    </div>
@endsection

