@extends('layouts.public')

@section('title', 'Servicios municipales en Gob.pe')
@section('meta_description', 'Accesos oficiales a trámites, servicios y canales digitales de la Municipalidad Provincial de Calca.')

@section('content')
    @php
        $officialLinks = collect($officialLinks ?? config('calca_pages.gobpe_sections'));
        $servicePortal = $officialLinks->firstWhere('title', 'Trámites y servicios');
        $secondaryLinks = $officialLinks->reject(fn ($link) => $link['title'] === 'Trámites y servicios');
    @endphp

    <section class="page-title">
        <div class="container">
            <p class="section-kicker">Atención ciudadana</p>
            <h1 class="display-5 fw-bold">Servicios municipales en Gob.pe</h1>
            <p class="lead mb-0">
                Los trámites y servicios oficiales no se duplican en este portal. Se consultan directamente en la Plataforma del Estado Peruano.
            </p>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-5">
                    <div class="card card-soft h-100">
                        <div class="card-body p-4">
                            <p class="small text-primary fw-bold">{{ $servicePortal['tag'] ?? 'Gob.pe' }}</p>
                            <h2 class="h3 fw-bold">{{ $servicePortal['title'] ?? 'Trámites y servicios' }}</h2>
                            <p class="text-secondary">
                                Accede al catálogo oficial actualizado de trámites, requisitos, canales y servicios de la Municipalidad Provincial de Calca.
                            </p>
                            <a class="btn btn-calca" href="{{ $servicePortal['url'] ?? 'https://www.gob.pe/institucion/municalca/tramites-y-servicios' }}" target="_blank" rel="noopener">
                                Abrir trámites en Gob.pe
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="row g-3">
                        @foreach($secondaryLinks as $link)
                            <div class="col-md-6">
                                <a class="card card-soft h-100 text-reset" href="{{ $link['url'] }}" target="_blank" rel="noopener">
                                    <div class="card-body">
                                        <p class="small text-primary fw-bold">{{ $link['tag'] }}</p>
                                        <h2 class="h5">{{ $link['title'] }}</h2>
                                        <p class="text-secondary mb-0">{{ $link['description'] }}</p>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
