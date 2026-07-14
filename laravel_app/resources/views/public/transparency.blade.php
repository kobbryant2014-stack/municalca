@extends('layouts.public')

@section('title', 'Transparencia')
@section('meta_description', 'Enlaces de transparencia, acceso a la información y documentos oficiales de la Municipalidad Provincial de Calca.')

@section('content')
    <section class="page-title"><div class="container"><p class="section-kicker">Gobierno abierto</p><h1 class="display-5 fw-bold">Transparencia</h1></div></section>
    <section class="section-pad"><div class="container"><p class="lead mb-4">Acceda a información pública, documentos institucionales y portales oficiales de transparencia.</p><div class="row g-3">
        @foreach($links as $link)
            <div class="col-md-6"><a class="card card-soft h-100 text-dark" href="{{ $link->url }}" target="_blank" rel="noopener"><div class="card-body"><h2 class="h5">{{ $link->title }}</h2><p class="text-secondary mb-0">{{ $link->description }}</p></div></a></div>
        @endforeach
    </div></div></section>
@endsection
