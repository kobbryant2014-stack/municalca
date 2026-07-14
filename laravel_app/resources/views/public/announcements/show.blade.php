@extends('layouts.public')

@section('title', $announcement->title)
@section('meta_description', Str::limit(strip_tags($announcement->summary ?: $announcement->body), 155, ''))

@section('content')
    <section class="page-title"><div class="container"><p class="section-kicker">Comunicado</p><h1 class="display-5 fw-bold">{{ $announcement->title }}</h1></div></section>
    <section class="section-pad">
        <div class="container col-lg-8">
            <p class="lead">{{ $announcement->summary }}</p>
            <div class="text-secondary fs-5">{!! nl2br(e($announcement->body)) !!}</div>
            @if($announcement->pdf_path)
                <a class="btn btn-calca mt-4" href="{{ asset('storage/'.$announcement->pdf_path) }}" target="_blank" rel="noopener">Abrir PDF</a>
            @endif
        </div>
    </section>
@endsection
