@extends('layouts.public')

@section('title', $office->name)
@section('meta_description', Str::limit(strip_tags($office->description ?: $office->functions), 155, ''))

@section('content')
    <section class="page-title"><div class="container"><p class="section-kicker">Gerencia u oficina</p><h1 class="display-5 fw-bold">{{ $office->name }}</h1></div></section>
    <section class="section-pad"><div class="container"><div class="row g-4"><div class="col-lg-8"><h2 class="h4">Funciones</h2><p class="text-secondary fs-5">{!! nl2br(e($office->functions)) !!}</p></div><div class="col-lg-4"><div class="card card-soft"><div class="card-body"><p><strong>Responsable:</strong><br>{{ $office->responsible }}</p><p><strong>Correo:</strong><br>{{ $office->contact_email }}</p><p class="mb-0"><strong>Teléfono:</strong><br>{{ $office->phone }}</p></div></div></div></div></div></section>
@endsection
