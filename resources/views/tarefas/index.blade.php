@extends('layouts.app')

@section('title', 'Tarefas')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>Tarefas</h2>
            <a href="{{ route('tarefas.create') }}" class="btn btn-primary">Nova Tarefa</a>
        </div>

        @if(isset($tarefas) && count($tarefas) > 0)
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Descrição</th>
                        <th>Categoria</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tarefas as $tarefa)
                        <tr>
                            <td>{{ $tarefa->id }}</td>
                            <td>{{ $tarefa->titulo }}</td>
                            <td>{{ $tarefa->descricao ? (strlen($tarefa->descricao) > 50 ? substr($tarefa->descricao, 0, 50) . '...' : $tarefa->descricao) : 'Sem descrição' }}</td>
                            <td>{{ $tarefa->categoria ? $tarefa->categoria->nome : 'Sem categoria' }}</td>
                            <td>
                                @if($tarefa->concluida)
                                    <span class="badge badge-success">Concluída</span>
                                @else
                                    <span class="badge badge-warning">Pendente</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('tarefas.show', $tarefa->id) }}" class="btn btn-secondary" style="padding: 5px 10px; font-size: 12px;">Ver</a>
                                <a href="{{ route('tarefas.edit', $tarefa->id) }}" class="btn btn-success" style="padding: 5px 10px; font-size: 12px;">Editar</a>
                                <form action="{{ route('tarefas.destroy', $tarefa->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Tem certeza que deseja excluir esta tarefa?')">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Nenhuma tarefa cadastrada ainda. <a href="{{ route('tarefas.create') }}">Criar primeira tarefa</a></p>
        @endif
    </div>
@endsection

