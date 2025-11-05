@extends('layouts.app')

@section('title', 'Detalhes da Categoria')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>Categoria: {{ $categoria->nome }}</h2>
            <div>
                <a href="{{ route('categorias.edit', $categoria->id) }}" class="btn btn-success">Editar</a>
                <a href="{{ route('categorias.index') }}" class="btn btn-secondary">Voltar</a>
            </div>
        </div>

        <p><strong>ID:</strong> {{ $categoria->id }}</p>
        <p><strong>Nome:</strong> {{ $categoria->nome }}</p>
        <p><strong>Número de Tarefas:</strong> {{ $categoria->tarefas->count() }}</p>

        @if($categoria->tarefas->count() > 0)
            <h3 style="margin-top: 30px; margin-bottom: 15px;">Tarefas desta Categoria</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categoria->tarefas as $tarefa)
                        <tr>
                            <td>{{ $tarefa->id }}</td>
                            <td>{{ $tarefa->titulo }}</td>
                            <td>
                                @if($tarefa->concluida)
                                    <span class="badge badge-success">Concluída</span>
                                @else
                                    <span class="badge badge-warning">Pendente</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('tarefas.show', $tarefa->id) }}" class="btn btn-secondary" style="padding: 5px 10px; font-size: 12px;">Ver</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="margin-top: 20px;">Nenhuma tarefa cadastrada nesta categoria ainda.</p>
        @endif
    </div>
@endsection

