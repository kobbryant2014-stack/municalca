@extends('layouts.public')

@section('title', 'Comunicados')
@section('meta_description', 'Comunicados y avisos oficiales publicados por la Municipalidad Provincial de Calca.')

@section('content')
    <section class="page-title"><div class="container"><p class="section-kicker">Información oficial</p><h1 class="display-5 fw-bold">Comunicados</h1></div></section>
    <section class="section-pad">
        <div class="container">
            <div class="list-group">
                @foreach($announcements as $item)
                    <a class="list-group-item list-group-item-action py-3" href="{{ route('announcements.show', $item) }}">
                        <div class="d-flex justify-content-between gap-3">
                            <strong>{{ $item->title }}</strong>
                            <span class="small text-secondary">{{ optional($item->published_at)->format('d/m/Y') }}</span>
                        </div>
                        <span class="text-secondary">{{ $item->summary }}</span>
                    </a>
                @endforeach
            </div>
            <div class="mt-4">{{ $announcements->links() }}</div>
        </div>
    </section>
@endsection
