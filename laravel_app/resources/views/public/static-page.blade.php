@extends('layouts.public')

@section('title', $page['title'].' - Municipalidad Provincial de Calca')
@section('meta_description', Str::limit(strip_tags($page['summary'] ?? $page['intro'] ?? $page['title']), 155, ''))

@section('content')
    @php
        $routeAliases = [
            'institucion' => ['title' => 'Institución', 'route' => 'institution'],
            'transparencia' => ['title' => 'Transparencia', 'route' => 'transparency'],
            'documentos' => ['title' => 'Documentos normativos', 'route' => 'documents.index'],
            'noticias' => ['title' => 'Noticias', 'route' => 'news.index'],
            'comunicados' => ['title' => 'Comunicados', 'route' => 'announcements.index'],
            'contacto' => ['title' => 'Contacto', 'route' => 'contact'],
            'turismo' => ['title' => 'Turismo', 'route' => 'tourism.index'],
            'servicios' => ['title' => 'Servicios municipales', 'route' => 'services'],
        ];

        $related = collect($page['related'] ?? [])->map(function ($relatedSlug) use ($pages, $routeAliases) {
            if (isset($pages[$relatedSlug])) {
                $relatedUrl = $pages[$relatedSlug]['url'] ?? route('static.page', ['staticPage' => $relatedSlug]);

                return [
                    'title' => $pages[$relatedSlug]['title'],
                    'url' => $relatedUrl,
                    'external' => str_starts_with($relatedUrl, 'http://') || str_starts_with($relatedUrl, 'https://'),
                ];
            }

            if (isset($routeAliases[$relatedSlug])) {
                return [
                    'title' => $routeAliases[$relatedSlug]['title'],
                    'url' => route($routeAliases[$relatedSlug]['route']),
                    'external' => false,
                ];
            }

            return null;
        })->filter();
    @endphp

    <section class="page-title">
        <div class="container">
            <p class="section-kicker">{{ $page['kicker'] }}</p>
            <h1 class="display-5 fw-bold">{{ $page['title'] }}</h1>
            <p class="lead">{{ $page['summary'] }}</p>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <article class="content-panel">
                        <p class="lead text-secondary">{{ $page['intro'] }}</p>

                        @if(!empty($page['highlights']))
                            <div class="row g-3 mt-4">
                                @foreach($page['highlights'] as $highlight)
                                    <div class="col-md-6">
                                        <div class="info-tile h-100">
                                            <span class="info-tile__marker"></span>
                                            <p class="mb-0">{{ $highlight }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        @if(!empty($page['internal_links']) || !empty($page['external_links']))
                            <div class="mt-5">
                                <h2 class="h4 fw-bold">Accesos relacionados</h2>
                                <div class="list-group list-group-flush border rounded">
                                    @foreach($page['internal_links'] ?? [] as $link)
                                        <a class="list-group-item list-group-item-action py-3" href="{{ route($link['route']) }}">
                                            {{ $link['title'] }}
                                        </a>
                                    @endforeach
                                    @foreach($page['external_links'] ?? [] as $link)
                                        <a class="list-group-item list-group-item-action py-3" href="{{ $link['url'] }}" target="_blank" rel="noopener">
                                            {{ $link['title'] }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </article>
                </div>

                <aside class="col-lg-4">
                    <div class="card card-soft sidebar-card">
                        <div class="card-body">
                            <p class="section-kicker">Municipalidad de Calca</p>
                            <h2 class="h5">Más información</h2>
                            <p class="text-secondary small">
                                Las páginas institucionales están organizadas para facilitar la ubicación de autoridades,
                                oficinas, documentos y canales oficiales.
                            </p>
                            <a class="btn btn-calca w-100" href="{{ route('institution') }}">Ver institución</a>
                        </div>
                    </div>

                    @if($related->isNotEmpty())
                        <div class="card card-soft sidebar-card mt-3">
                            <div class="card-body">
                                <h2 class="h5">Enlaces de esta sección</h2>
                                <div class="nav flex-column small">
                                    @foreach($related as $item)
                                        <a class="sidebar-link" href="{{ $item['url'] }}" @if($item['external'] ?? false) target="_blank" rel="noopener" @endif>{{ $item['title'] }}</a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                </aside>
            </div>
        </div>
    </section>
@endsection
