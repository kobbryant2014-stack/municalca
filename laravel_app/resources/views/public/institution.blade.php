@extends('layouts.public')

@section('title', 'Institución - Municipalidad Provincial de Calca')
@section('meta_description', 'Información institucional, autoridades, organización, gerencias y gobierno digital de la Municipalidad Provincial de Calca.')
@section('canonical', route('institution'))

@section('content')
    <section class="page-title">
        <div class="container">
            <p class="section-kicker">Institucion</p>
            <h1 class="display-5 fw-bold">Municipalidad Provincial de Calca</h1>
            <p class="lead">Organización, autoridades, concejo municipal, gobierno digital, transparencia y convocatorias.</p>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-4">
                    <p class="section-kicker">Portal ciudadano</p>
                    <h2 class="fw-bold">Opciones ciudadanas de Calca</h2>
                    <p class="text-secondary">
                        Accesos directos para autoridades, mesa de partes, Gob.pe, correo institucional,
                        reclamaciones y transparencia.
                    </p>
                    <a class="btn btn-calca" href="{{ route('services') }}">Ver servicios oficiales</a>
                </div>
                <div class="col-lg-8">
                    <div class="row g-3">
                        @foreach(config('calca_pages.citizen_services') as $service)
                            @php
                                $href = isset($service['route']) ? route($service['route']) : $service['url'];
                            @endphp
                            <div class="col-md-6">
                                <a class="card card-soft h-100 text-dark quick-service" href="{{ $href }}" @if(isset($service['url'])) target="_blank" rel="noopener" @endif>
                                    <div class="card-body">
                                        <span class="quick-service__dot"></span>
                                        <h3 class="h5">{{ $service['title'] }}</h3>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad bg-light">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <p class="section-kicker">Mapa institucional</p>
                    <h2 class="fw-bold">Páginas y subpáginas</h2>
                </div>
                <a class="btn btn-outline-primary" href="{{ route('offices.index') }}">Ver gerencias registradas</a>
            </div>

            <div class="row g-4">
                @foreach($groups as $group)
                    <div class="col-lg-6">
                        <article class="card card-soft h-100 page-group-card">
                            <div class="card-body">
                                <p class="section-kicker mb-2">{{ $group['title'] }}</p>
                                <p class="text-secondary">{{ $group['description'] }}</p>
                                <div class="institution-link-grid">
                                    @foreach($group['items'] as $item)
                                        @php
                                            $itemUrl = $item['url'] ?? route('static.page', ['staticPage' => $item['slug']]);
                                            $itemExternal = str_starts_with($itemUrl, 'http://') || str_starts_with($itemUrl, 'https://');
                                        @endphp
                                        <a href="{{ $itemUrl }}" @if($itemExternal) target="_blank" rel="noopener" @endif>
                                            {{ $item['title'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
