@extends('layout')

@section('title', 'Livros')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="mb-0">Lista de Livros</h1>

    <div class="d-flex align-items-center">
        @if(session('user'))
            <span class="me-3 text-muted">Olá, {{ session('user.email') }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-danger btn-sm" type="submit">Sair</button>
            </form>
        @else
            <a href="{{ route('login.form') }}" class="btn btn-outline-primary btn-sm">Login</a>
        @endif
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if (Cookie::get('ultimo_livro'))
    <div class="alert alert-info">
        Último livro adicionado: 
        <strong>{{ Cookie::get('ultimo_livro') }}</strong>
    </div>
@endif

@if(session('user'))
<a href="{{ route('livros.create') }}" class="btn btn-primary mb-3">
    Cadastrar Novo Livro
</a>
@else
<div class="alert alert-warning">
    Faça login para cadastrar, editar ou excluir livros.
    <a href="{{ route('login.form') }}" class="ms-2">Ir para login</a>
</div>
@endif

<table class="table table-bordered table-striped align-middle">
    <tr>
        <th>ID</th>
        <th>Título</th>
        <th>Autor</th>
        <th>Ano</th>
        <th>Capa</th>
        <th width="170">Ações</th>
    </tr>

    @forelse($livros as $livro)
    <tr>
        <td>{{ $livro->id }}</td>
        <td>{{ $livro->titulo }}</td>
        <td>{{ $livro->autor }}</td>
        <td>{{ $livro->ano }}</td>
        <td>
            @if($livro->capa)
                <img src="{{ asset('storage/' . $livro->capa) }}" width="60" alt="Capa">
            @endif
        </td>
        <td>
            @if(session('user'))
                <a href="{{ route('livros.edit', $livro->id) }}" 
                   class="btn btn-sm btn-warning">
                    Editar
                </a>

                <form action="{{ route('livros.destroy', $livro->id) }}" 
                      method="POST" 
                      class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" type="submit">
                        Excluir
                    </button>
                </form>
            @else
                <small class="text-muted">Restrito</small>
            @endif
        </td>
    </tr>
    @empty
        <tr>
            <td colspan="6" class="text-center">Nenhum livro cadastrado.</td>
        </tr>
    @endforelse

</table>

@endsection
