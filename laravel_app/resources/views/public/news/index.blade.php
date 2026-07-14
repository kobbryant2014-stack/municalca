@extends('layouts.public')

@section('title', 'Noticias')
@section('meta_description', 'Noticias, actividades y comunicados recientes de la Municipalidad Provincial de Calca.')

@section('content')
    <section class="page-title"><div class="container"><p class="section-kicker">Comunicación</p><h1 class="display-5 fw-bold">Noticias</h1></div></section>
    <section class="section-pad">
        <div class="container">
            <div class="row g-4">
                @foreach($news as $item)
                    <div class="col-md-6 col-lg-4">
                        <article class="card card-soft h-100">
                            <span class="boneyard-media boneyard-media--object-cover" data-boneyard-media aria-busy="true">
                                <span class="boneyard-media__loader" data-boneyard-loader="content-card-media" hidden aria-hidden="true"></span>
                                <img class="object-cover" src="{{ asset($item->image_path ?? 'assets/hero/feria-provincial-1.webp') }}" alt="{{ $item->title }}" loading="lazy" decoding="async">
                            </span>
                            <div class="card-body">
                                <p class="small text-primary fw-bold">{{ optional($item->published_at)->format('d/m/Y') }} · {{ $item->category }}</p>
                                <h2 class="h5"><a href="{{ route('news.show', $item) }}">{{ $item->title }}</a></h2>
                                <p class="text-secondary">{{ $item->excerpt }}</p>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $news->links() }}</div>
        </div>
    </section>
@endsection
