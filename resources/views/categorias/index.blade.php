@extends('layouts.app')

@section('title', 'Categorias')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2>Categorias</h2>
            <a href="{{ route('categorias.create') }}" class="btn btn-primary">Nova Categoria</a>
        </div>

        @if(isset($categorias) && count($categorias) > 0)
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Número de Tarefas</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categorias as $categoria)
                        <tr>
                            <td>{{ $categoria->id }}</td>
                            <td>{{ $categoria->nome }}</td>
                            <td>{{ $categoria->tarefas_count }}</td>
                            <td>
                                <a href="{{ route('categorias.show', $categoria->id) }}" class="btn btn-secondary" style="padding: 5px 10px; font-size: 12px;">Ver</a>
                                <a href="{{ route('categorias.edit', $categoria->id) }}" class="btn btn-success" style="padding: 5px 10px; font-size: 12px;">Editar</a>
                                <form action="{{ route('categorias.destroy', $categoria->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;" onclick="return confirm('Tem certeza que deseja excluir esta categoria?')">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p>Nenhuma categoria cadastrada ainda. <a href="{{ route('categorias.create') }}">Criar primeira categoria</a></p>
        @endif
    </div>
@endsection

