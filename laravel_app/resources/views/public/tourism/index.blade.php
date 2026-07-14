@extends('layouts.public')

@section('title', 'Turismo en Calca')
@section('meta_description', 'Atractivos turísticos, patrimonio, naturaleza y rutas culturales de la provincia de Calca.')

@section('content')
    <section class="page-title">
        <div class="container">
            <p class="section-kicker">Turismo</p>
            <h1 class="display-5 fw-bold">Atractivos turísticos</h1>
            <p class="lead">Patrimonio, naturaleza y rutas culturales de la provincia de Calca.</p>
        </div>
    </section>
    <section class="section-pad">
        <div class="container">
            <div class="row g-4">
                @foreach($places as $place)
                    <div class="col-md-6 col-lg-4">
                        <a class="card card-soft h-100 text-dark" href="{{ route('tourism.show', $place) }}">
                            <span class="boneyard-media boneyard-media--object-cover" data-boneyard-media aria-busy="true">
                                <span class="boneyard-media__loader" data-boneyard-loader="content-card-media" hidden aria-hidden="true"></span>
                                <img class="object-cover" src="{{ asset($place->main_image_path ?: 'assets/hero/feria-provincial-1.webp') }}" alt="{{ $place->name }}" loading="lazy" decoding="async">
                            </span>
                            <div class="card-body">
                                <h2 class="h4">{{ $place->name }}</h2>
                                <p class="text-secondary">{{ Str::limit($place->description, 135) }}</p>
                                <span class="small text-primary fw-bold">{{ $place->location }}</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="mt-4">{{ $places->links() }}</div>
        </div>
    </section>
@endsection
