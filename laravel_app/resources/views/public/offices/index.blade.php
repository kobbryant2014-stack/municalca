@extends('layouts.public')

@section('title', 'Gerencias y oficinas')
@section('meta_description', 'Directorio de gerencias y oficinas de la Municipalidad Provincial de Calca.')

@section('content')
    <section class="page-title"><div class="container"><p class="section-kicker">Organización</p><h1 class="display-5 fw-bold">Gerencias y oficinas</h1></div></section>
    <section class="section-pad"><div class="container"><div class="row g-4">
        @foreach($offices as $office)
            <div class="col-md-6 col-lg-4"><a class="card card-soft h-100 text-dark" href="{{ route('offices.show', $office) }}"><div class="card-body"><h2 class="h4">{{ $office->name }}</h2><p class="text-secondary">{{ $office->description }}</p><span class="small text-primary fw-bold">{{ $office->responsible }}</span></div></a></div>
        @endforeach
    </div><div class="mt-4">{{ $offices->links() }}</div></div></section>
@endsection
