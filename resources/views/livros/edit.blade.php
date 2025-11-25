@extends('layout')

@section('title', 'Editar Livro')

@section('content')

<h1 class="mb-4">Editar Livro</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Existem erros no formulário:</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('livros.update', $livro->id) }}" 
      method="POST" 
      enctype="multipart/form-data" 
      class="card p-4 shadow-sm">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Título</label>
        <input name="titulo" 
               value="{{ old('titulo', $livro->titulo) }}" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Autor</label>
        <input name="autor" 
               value="{{ old('autor', $livro->autor) }}" 
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Ano</label>
        <input name="ano" 
               value="{{ old('ano', $livro->ano) }}" 
               class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Nova capa</label>
        <input type="file" name="capa" class="form-control" accept=".png,.jpg,.jpeg">
        <small class="text-muted">Apenas PNG ou JPG.</small>
    </div>

    @if($livro->capa)
        <div class="mb-3">
            <small class="text-muted">Capa atual:</small><br>
            <img src="{{ asset('storage/' . $livro->capa) }}" 
                 class="mt-2 border"
                 width="120">
        </div>
    @endif

    <div class="mt-3 d-flex align-items-center">
        <button type="submit" class="btn btn-success">Salvar</button>

        <button type="reset" class="btn btn-warning ms-2">
            Limpar
        </button>

        <a href="{{ route('livros.index') }}" class="btn btn-secondary ms-2">
            Voltar
        </a>
    </div>
</form>

@endsection
