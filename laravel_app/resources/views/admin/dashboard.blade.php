@extends('layouts.admin')

@section('title', 'Panel administrativo')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <p class="section-kicker mb-1">Panel administrativo</p>
            <h1 class="h3 fw-bold mb-0">Resumen institucional</h1>
        </div>
        <a class="btn btn-calca" href="{{ route('home') }}">Ver sitio público</a>
    </div>

    <div class="row g-3 mb-4">
        @foreach($counts as $label => $count)
            <div class="col-sm-6 col-xl-3">
                <div class="card card-soft h-100">
                    <div class="card-body">
                        <p class="text-secondary mb-1">{{ $label }}</p>
                        <p class="display-6 fw-bold mb-0">{{ $count }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card card-soft">
        <div class="card-body">
            <h2 class="h5 fw-bold">Accesos rápidos</h2>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <a class="btn btn-outline-primary" href="{{ route('admin.content.create', 'news') }}">Nueva noticia</a>
                <a class="btn btn-outline-primary" href="{{ route('admin.content.create', 'announcements') }}">Nuevo comunicado</a>
                @if(auth()->user()?->hasRole('admin'))
                    <a class="btn btn-outline-primary" href="{{ route('admin.content.create', 'documents') }}">Subir documento</a>
                    <a class="btn btn-outline-primary" href="{{ route('admin.content.create', 'tourism') }}">Nuevo atractivo</a>
                @endif
                <a class="btn btn-outline-primary" href="{{ route('admin.content.create', 'galleries') }}">Subir imagen turística</a>
            </div>
        </div>
    </div>
@endsection
