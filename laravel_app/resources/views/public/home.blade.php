@extends('layouts.public')

@section('title', 'Municipalidad Provincial de Calca')
@section('meta_description', 'Portal oficial de la Municipalidad Provincial de Calca: servicios, turismo, noticias, documentos y canales de atención ciudadana.')

@push('head')
    @php
        $preloadHero = $settings['hero_image_1'] ?? 'assets/hero/aniversario-calca-201.webp';
        $preloadHeroUrl = Str::startsWith($preloadHero, ['http://', 'https://']) ? $preloadHero : asset($preloadHero);
    @endphp
    <link rel="preload" as="image" href="{{ $preloadHeroUrl }}" fetchpriority="high">
@endpush

@section('content')
    @php
        $facebookPageId = config('services.facebook.page_id', config('facebook.page_id', '100352439267767'));
        $facebookBaseUrl = 'https://www.facebook.com/profile.php?id='.$facebookPageId;
        $facebookProfileUrl = $facebookBaseUrl.'&locale=es_LA';
        $heroImages = collect([
            $settings['hero_image_1'] ?? 'assets/hero/aniversario-calca-201.webp',
            $settings['hero_image_2'] ?? 'assets/hero/fiestas-patrias-peru.webp',
            $settings['hero_image_3'] ?? 'assets/hero/expo-calca-2026.webp',
            $settings['hero_image'] ?? null,
        ])->filter()->unique()->values();

        if ($heroImages->isEmpty()) {
            $heroImages = collect(['assets/hero/aniversario-calca.webp']);
        }

        $facebookPosts = collect($facebookPosts ?? [])->filter(function ($post) {
            return filled($post['title'] ?? null) || filled($post['message'] ?? null);
        })->values();
        $officialLinks = collect($officialLinks ?? config('calca_pages.gobpe_sections'));
        $citizenServices = collect(config('calca_pages.citizen_services'));
        $servicePortalUrl = data_get($officialLinks->firstWhere('title', 'Trámites y servicios'), 'url')
            ?? 'https://www.gob.pe/institucion/municalca/tramites-y-servicios';

    @endphp
    <section class="hero">
        <div id="heroCarousel" class="carousel slide hero-bg-carousel" data-bs-ride="carousel" data-bs-interval="5500">
            <div class="carousel-inner">
                @foreach($heroImages as $image)
                    @php
                        $heroImageUrl = Str::startsWith($image, ['http://', 'https://']) ? $image : asset($image);
                    @endphp
                    <div class="carousel-item @if($loop->first) active @endif">
                        <div class="hero-slide" style="background-image: url('{{ $heroImageUrl }}')"></div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="container">
            <div class="hero-caption">
                <p class="hero-caption__kicker">Gobierno al servicio del pueblo</p>
                <h1 class="hero-caption__title">Municipalidad Provincial de Calca</h1>
            </div>
        </div>
    </section>

    <section class="quick-platform">
        <div class="container">
            <div class="platform-box">
                <div class="platform-box__heading">
                    <h2>Servicios Municipales</h2>
                    <span aria-hidden="true"></span>
                    <p>Accesos oficiales por tema en la Plataforma del Estado Peruano.</p>
                </div>
                <div class="row g-4">
                    @foreach($citizenServices as $service)
                        @php
                            $href = isset($service['route'])
                                ? route($service['route'], $service['params'] ?? [])
                                : $service['url'];
                            $isExternal = Str::startsWith($href, ['http://', 'https://']);
                            $tone = $loop->odd ? 'blue' : 'white';
                        @endphp
                        <div class="col-md-6 col-xl-4 d-flex">
                            <article class="service-card service-card--compact service-card--{{ $tone }}">
                                <a class="service-card__head" href="{{ $href }}" aria-label="Acceder a {{ $service['title'] }}" @if($isExternal) target="_blank" rel="noopener" @endif>
                                    <span class="service-card__icon service-card__icon--{{ $service['icon'] ?? 'file' }}"></span>
                                    <strong>{{ $service['title'] }}</strong>
                                    <span class="service-card__arrow" aria-hidden="true">&rarr;</span>
                                </a>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad official-channels-section" style="--official-channels-background: url('{{ asset('assets/backgrounds/calca-network.svg') }}')">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-lg-5">
                    <p class="section-kicker">Canales oficiales</p>
                    <h2 class="fw-bold">Información municipal actualizada desde Gob.pe</h2>
                    <p class="text-secondary">
                        Los trámites, normas, noticias, datos institucionales y canales de contacto se consultan en las secciones oficiales de Gob.pe para evitar duplicar información.
                    </p>
                    <a href="{{ $servicePortalUrl }}" class="btn btn-calca" target="_blank" rel="noopener">Ver trámites y servicios</a>
                </div>
                <div class="col-lg-7">
                    <div class="row g-3">
                        @foreach($officialLinks as $link)
                            <div class="col-md-6">
                                <div class="card card-soft h-100">
                                    <div class="card-body">
                                        <p class="small text-primary fw-bold">{{ $link['tag'] }}</p>
                                        <h3 class="h5">{{ $link['title'] }}</h3>
                                        <p class="text-secondary">{{ $link['description'] }}</p>
                                        <a href="{{ $link['url'] }}" target="_blank" rel="noopener">Abrir en Gob.pe</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-pad tourism-featured-section">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <p class="section-kicker">Turismo en Calca</p>
                    <h2 class="fw-bold">Destinos destacados</h2>
                </div>
                <a href="{{ route('tourism.index') }}" class="btn btn-outline-light">Ver turismo</a>
            </div>
            <div class="row g-4">
                @foreach($tourismPlaces as $place)
                    <div class="col-md-6 col-lg-4">
                        <a class="tourism-place-card" href="{{ route('tourism.show', $place) }}" aria-label="Ver destino {{ $place->name }}">
                            <span class="boneyard-media boneyard-media--tourism" data-boneyard-media aria-busy="true">
                                <span class="boneyard-media__loader" data-boneyard-loader="content-card-media" hidden aria-hidden="true"></span>
                                <img src="{{ asset($place->main_image_path ?: 'assets/hero/feria-provincial-1.webp') }}" alt="{{ $place->name }}" loading="lazy" decoding="async">
                            </span>
                            <div class="tourism-place-card__overlay">
                                <h3>{{ $place->name }}</h3>
                                <span aria-hidden="true">&rarr;</span>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section-pad articles-section">
        <div class="container">
            <div class="articles-section__header">
                <div class="articles-section__intro">
                    <h2>Noticias &amp;<br>Campañas</h2>
                </div>
                <a href="{{ $facebookProfileUrl }}" target="_blank" rel="noopener">Saber Más</a>
            </div>

            <div class="row g-4 articles-section__grid">
                @forelse($facebookPosts->take(3) as $post)
                    @php
                        $postUrl = $post['permalink_url'] ?? $post['url'] ?? $facebookProfileUrl;
                        $image = $post['full_picture'] ?? $post['image'] ?? null;
                        $imageUrl = $image && Str::startsWith($image, ['http://', 'https://'])
                            ? $image
                            : ($image ? asset($image) : null);
                        $message = trim($post['message'] ?? $post['excerpt'] ?? '');
                        $title = trim($post['title'] ?? Str::limit($message, 90));
                        $excerpt = Str::limit(preg_replace('/\s+/', ' ', $message), 180);
                        $createdAt = $post['created_time'] ?? $post['date'] ?? null;
                        $dateLabel = $createdAt ? \Illuminate\Support\Carbon::parse($createdAt)->format('d/m/Y') : 'Facebook';
                    @endphp
                    <div class="col-md-6 col-lg-4 d-flex">
                        <article class="article-card article-card--facebook-column">
                            <a class="article-card__image @unless($imageUrl) article-card__image--empty @endunless" href="{{ $postUrl }}" target="_blank" rel="noopener">
                                @if($imageUrl)
                                    <span class="boneyard-media boneyard-media--article" data-boneyard-media aria-busy="true">
                                        <span class="boneyard-media__loader" data-boneyard-loader="content-card-media" hidden aria-hidden="true"></span>
                                        <img src="{{ $imageUrl }}" alt="{{ $title }}" loading="lazy" decoding="async">
                                    </span>
                                @else
                                    <span>Publicación oficial de Facebook</span>
                                @endif
                                <time datetime="{{ $createdAt }}">{{ $dateLabel }}</time>
                            </a>
                            <div class="article-card__body">
                                <p class="article-card__meta">Facebook oficial</p>
                                <h3><a href="{{ $postUrl }}" target="_blank" rel="noopener">{{ $title }}</a></h3>
                                @if($excerpt !== '')
                                    <p>{{ $excerpt }}</p>
                                @endif
                                <a class="article-card__link" href="{{ $postUrl }}" target="_blank" rel="noopener">Ver publicación <span aria-hidden="true">&rarr;</span></a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12 d-flex">
                        <article class="article-card article-card--facebook-row article-card--facebook-empty w-100">
                            <div class="article-card__body">
                                <p class="article-card__meta">Facebook oficial</p>
                                <h3>No se pudieron cargar las publicaciones recientes</h3>
                                <p>Revisa la configuración de Meta Graph API, el Page ID y los permisos del token de página. El detalle técnico queda registrado en el log de Laravel.</p>
                                <a class="article-card__link" href="{{ $facebookProfileUrl }}" target="_blank" rel="noopener">Abrir Facebook <span aria-hidden="true">&rarr;</span></a>
                            </div>
                        </article>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

@endsection
