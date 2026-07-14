@extends('layouts.public')

@section('title', $news->title)
@section('meta_description', Str::limit(strip_tags($news->excerpt ?: $news->body), 155, ''))
@section('meta_image', asset($news->image_path ?? 'assets/hero/feria-provincial-1.webp'))

@section('content')
    <section class="page-title"><div class="container"><p class="section-kicker">{{ $news->category }}</p><h1 class="display-5 fw-bold">{{ $news->title }}</h1><p>{{ optional($news->published_at)->format('d/m/Y') }}</p></div></section>
    <section class="section-pad">
        <div class="container col-lg-9">
            <img class="img-fluid rounded shadow mb-4" src="{{ asset($news->image_path ?? 'assets/hero/feria-provincial-1.webp') }}" alt="{{ $news->title }}" fetchpriority="high" decoding="async">
            <p class="lead">{{ $news->excerpt }}</p>
            <div class="fs-5 text-secondary">{!! nl2br(e($news->body)) !!}</div>
        </div>
    </section>
@endsection
