@extends('layouts.public')

@section('title', $place->name.' - Turismo en Calca')
@section('meta_description', Str::limit(strip_tags($place->description), 155, ''))
@section('meta_image', asset($place->main_image_path ?: 'assets/hero/feria-provincial-1.webp'))

@section('content')
    @php
        $tourismFacts = [
            'huchuy-qosqo' => [
                ['label' => 'Categoria', 'value' => 'Complejo arqueologico'],
                ['label' => 'Altitud referencial', 'value' => '3 600 m s. n. m.'],
                ['label' => 'Ruta recomendada', 'value' => 'Senderos altos del Valle Sagrado'],
                ['label' => 'Mejor temporada', 'value' => 'Mayo a octubre'],
                ['label' => 'Dificultad', 'value' => 'Moderada a exigente'],
                ['label' => 'Experiencia', 'value' => 'Caminata, paisaje y patrimonio inca'],
            ],
            'ankasmarka' => [
                ['label' => 'Categoria', 'value' => 'Sitio arqueologico'],
                ['label' => 'Entorno', 'value' => 'Paisaje altoandino de Calca'],
                ['label' => 'Ruta recomendada', 'value' => 'Salida desde la ciudad de Calca'],
                ['label' => 'Mejor temporada', 'value' => 'Mayo a octubre'],
                ['label' => 'Dificultad', 'value' => 'Moderada'],
                ['label' => 'Experiencia', 'value' => 'Arqueologia, caminata y paisaje'],
            ],
            'urco' => [
                ['label' => 'Categoria', 'value' => 'Sitio arqueologico y ceremonial'],
                ['label' => 'Tema principal', 'value' => 'Agua, agricultura y paisaje'],
                ['label' => 'Ruta recomendada', 'value' => 'Carretera Calca - Urubamba'],
                ['label' => 'Mejor temporada', 'value' => 'Mayo a octubre'],
                ['label' => 'Dificultad', 'value' => 'Baja a moderada'],
                ['label' => 'Experiencia', 'value' => 'Patrimonio, andenes y ritualidad'],
            ],
            'kalispuquio' => [
                ['label' => 'Categoria', 'value' => 'Sitio arqueologico local'],
                ['label' => 'Entorno', 'value' => 'Caminos, laderas y paisaje rural'],
                ['label' => 'Ruta recomendada', 'value' => 'Coordinar acceso desde Calca'],
                ['label' => 'Mejor temporada', 'value' => 'Mayo a octubre'],
                ['label' => 'Dificultad', 'value' => 'Variable según ruta'],
                ['label' => 'Experiencia', 'value' => 'Patrimonio local y caminata'],
            ],
            'machacancha' => [
                ['label' => 'Categoria', 'value' => 'Aguas termales'],
                ['label' => 'Entorno', 'value' => 'Paisaje natural de Calca'],
                ['label' => 'Ruta recomendada', 'value' => 'Movilidad local desde Calca'],
                ['label' => 'Mejor temporada', 'value' => 'Todo el ano'],
                ['label' => 'Dificultad', 'value' => 'Baja'],
                ['label' => 'Experiencia', 'value' => 'Descanso y turismo familiar'],
            ],
            'valle-sagrado' => [
                ['label' => 'Categoria', 'value' => 'Paisaje cultural vivo'],
                ['label' => 'Entorno', 'value' => 'Rio Vilcanota, pueblos y montanas'],
                ['label' => 'Ruta recomendada', 'value' => 'Circuitos desde Calca'],
                ['label' => 'Mejor temporada', 'value' => 'Mayo a octubre'],
                ['label' => 'Dificultad', 'value' => 'Variable según atractivo'],
                ['label' => 'Experiencia', 'value' => 'Cultura, arqueologia y naturaleza'],
            ],
        ];
    @endphp

    <section class="page-title">
        <div class="container">
            <p class="section-kicker">Atractivo turístico</p>
            <h1 class="display-5 fw-bold">{{ $place->name }}</h1>
            <p class="lead">{{ $place->location }}</p>
        </div>
    </section>
    <section class="section-pad">
        <div class="container">
            <img class="img-fluid rounded shadow mb-4" src="{{ asset($place->main_image_path ?: 'assets/hero/feria-provincial-1.webp') }}" alt="{{ $place->name }}" fetchpriority="high" decoding="async">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="tourism-detail-content">
                        @foreach(collect(preg_split("/\n\s*\n/", trim($place->description)))->filter() as $block)
                            @php
                                $isHeadingBlock = Str::startsWith($block, '## ');
                                $heading = $isHeadingBlock ? trim(Str::after(Str::before($block, "\n"), '## ')) : null;
                                $body = $isHeadingBlock ? trim(Str::after($block, "\n")) : trim($block);
                            @endphp

                            <section class="tourism-detail-block">
                                @if($heading)
                                    <h2>{{ $heading }}</h2>
                                @endif
                                @if($body)
                                    <p>{{ $body }}</p>
                                @endif
                            </section>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card card-soft">
                        <div class="card-body">
                            <h3 class="h5">Ubicación</h3>
                            <p class="mb-0">{{ $place->location }}</p>
                        </div>
                    </div>
                    @if(isset($tourismFacts[$place->slug]))
                        <div class="tourism-facts mt-3">
                            @foreach($tourismFacts[$place->slug] as $fact)
                                <div>
                                    <span>{{ $fact['label'] }}</span>
                                    <strong>{{ $fact['value'] }}</strong>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @if($place->slug === 'huchuy-qosqo')
                        <div class="tourism-map mt-3">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d813.9713202863559!2d-71.9447740840588!3d-13.36616295676027!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e1!3m2!1ses!2spe!4v1783004075474!5m2!1ses!2spe" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin" title="Mapa de Huchuy Qosqo"></iframe>
                        </div>
                    @endif
                </div>
            </div>
            <h2 class="h4 mt-5">Galería</h2>
            <div class="row g-3">
                @foreach($place->gallery as $image)
                    <div class="col-md-4">
                        <img class="img-fluid rounded" src="{{ asset($image->image_path) }}" alt="{{ $image->caption ?? $place->name }}" loading="lazy" decoding="async">
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
