@extends('layouts.public')

@section('title', 'Documentos normativos')
@section('meta_description', 'Buscador de normas y documentos oficiales publicados por la Municipalidad Provincial de Calca.')

@section('content')
    <section class="page-title"><div class="container"><p class="section-kicker">Transparencia</p><h1 class="display-5 fw-bold">Documentos normativos</h1></div></section>
    <section class="section-pad">
        <div class="container">
            <form class="row g-2 mb-4" method="GET" action="{{ route('documents.index') }}" role="search">
                <div class="col-md-4">
                    <label class="visually-hidden" for="document-query">Palabra clave</label>
                    <input id="document-query" class="form-control" name="q" value="{{ request('q') }}" maxlength="100" placeholder="Buscar por palabra clave">
                </div>
                <div class="col-md-2">
                    <label class="visually-hidden" for="document-type">Tipo</label>
                    <select id="document-type" class="form-select" name="type"><option value="">Tipo</option>@foreach($types as $type)<option value="{{ $type }}" @selected(request('type') === $type)>{{ $type }}</option>@endforeach</select>
                </div>
                <div class="col-md-2">
                    <label class="visually-hidden" for="document-category">Categoría</label>
                    <select id="document-category" class="form-select" name="category"><option value="">Categoría</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>@endforeach</select>
                </div>
                <div class="col-md-2">
                    <label class="visually-hidden" for="document-year">Año</label>
                    <select id="document-year" class="form-select" name="year"><option value="">Año</option>@foreach($years as $year)<option value="{{ $year }}" @selected((string) request('year') === (string) $year)>{{ $year }}</option>@endforeach</select>
                </div>
                <div class="col-md-2"><button class="btn btn-calca w-100" type="submit">Filtrar</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Título</th><th>Tipo</th><th>Año</th><th>Categoría</th><th></th></tr></thead>
                    <tbody>
                    @forelse($documents as $document)
                        <tr>
                            <td>{{ $document->title }}</td>
                            <td>{{ $document->type }}</td>
                            <td>{{ $document->year }}</td>
                            <td>{{ $document->category->name }}</td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ asset('storage/'.$document->file_path) }}" target="_blank" rel="noopener">Abrir PDF</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-5">No se encontraron documentos con esos filtros.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            {{ $documents->links() }}
        </div>
    </section>
@endsection
