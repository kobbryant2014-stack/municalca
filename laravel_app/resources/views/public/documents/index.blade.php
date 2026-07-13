@extends('layouts.public')

@section('title', 'Documentos normativos')

@section('content')
    <section class="page-title"><div class="container"><p class="section-kicker">Transparencia</p><h1 class="display-5 fw-bold">Documentos normativos</h1></div></section>
    <section class="section-pad">
        <div class="container">
            <form class="row g-2 mb-4">
                <div class="col-md-4"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Buscar por palabra clave"></div>
                <div class="col-md-3"><select class="form-select" name="type"><option value="">Tipo</option>@foreach($types as $type)<option @selected(request('type')===$type)>{{ $type }}</option>@endforeach</select></div>
                <div class="col-md-3"><select class="form-select" name="year"><option value="">Año</option>@foreach($years as $year)<option @selected(request('year')==$year)>{{ $year }}</option>@endforeach</select></div>
                <div class="col-md-2"><button class="btn btn-calca w-100">Filtrar</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Título</th><th>Tipo</th><th>Año</th><th>Categoría</th><th></th></tr></thead>
                    <tbody>
                    @foreach($documents as $document)
                        <tr>
                            <td>{{ $document->title }}</td>
                            <td>{{ $document->type }}</td>
                            <td>{{ $document->year }}</td>
                            <td>{{ $document->category->name }}</td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ asset('storage/'.$document->file_path) }}" target="_blank">PDF</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            {{ $documents->links() }}
        </div>
    </section>
@endsection
