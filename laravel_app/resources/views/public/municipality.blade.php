@extends('layouts.public')

@section('title', 'Municipalidad - Municipalidad Provincial de Calca')

@section('content')
    <section class="page-title">
        <div class="container">
            <p class="section-kicker">Institución</p>
            <h1 class="display-5 fw-bold">Municipalidad Provincial de Calca</h1>
            <p class="lead">Historia, misión, visión y organización municipal al servicio de la ciudadanía.</p>
        </div>
    </section>
    <section class="section-pad">
        <div class="container">
            <div class="row g-4">
                @foreach([
                    'Alcaldía' => 'Conduce la representación política e institucional de la provincia, promoviendo una gestión responsable, participativa y orientada al cierre de brechas.',
                    'Concejo Municipal' => 'Órgano de gobierno encargado de aprobar normas, fiscalizar la gestión y representar los intereses de la población.',
                    'Misión' => 'Brindar servicios públicos oportunos y de calidad, promoviendo desarrollo sostenible, identidad cultural y participación ciudadana.',
                    'Visión' => 'Ser una provincia organizada, segura, turística y competitiva, con instituciones modernas y ciudadanía activa.',
                    'Historia institucional' => 'Calca es parte esencial del Valle Sagrado de los Incas y conserva una trayectoria histórica vinculada a la agricultura, cultura y organización comunitaria.',
                    'Organigrama' => 'La estructura orgánica articula gerencias, oficinas y unidades responsables de ejecutar políticas municipales y servicios públicos.',
                ] as $title => $text)
                    <div class="col-md-6 col-lg-4">
                        <div class="card card-soft h-100">
                            <div class="card-body">
                                <h2 class="h4">{{ $title }}</h2>
                                <p class="text-secondary">{{ $text }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
