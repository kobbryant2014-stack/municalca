@php
    $metaTitle = trim($__env->yieldContent('title', 'Municipalidad Provincial de Calca'));
    $metaDescription = trim($__env->yieldContent(
        'meta_description',
        'Información oficial de '.$metaTitle.'. Servicios, noticias, documentos y canales de atención de la Municipalidad Provincial de Calca.'
    ));
    $canonicalUrl = trim($__env->yieldContent('canonical')) ?: request()->fullUrlWithoutQuery([
        'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'fbclid', 'gclid',
    ]);
    $metaImage = trim($__env->yieldContent('meta_image')) ?: asset('assets/brand/escudo-calca.webp');
    $metaRobots = trim($__env->yieldContent('robots', 'index,follow,max-image-preview:large'));
    $cspNonce = request()->attributes->get('csp_nonce');
    $structuredData = [
        '@context' => 'https://schema.org',
        '@type' => 'GovernmentOrganization',
        'name' => 'Municipalidad Provincial de Calca',
        'url' => route('home'),
        'logo' => asset('assets/brand/escudo-calca.webp'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => 'Plaza de Armas S/N',
            'addressLocality' => 'Calca',
            'addressRegion' => 'Cusco',
            'addressCountry' => 'PE',
        ],
        'contactPoint' => [
            '@type' => 'ContactPoint',
            'telephone' => '+51 944 044 961',
            'contactType' => 'Atención ciudadana',
            'availableLanguage' => 'Spanish',
        ],
        'sameAs' => [
            'https://www.gob.pe/municalca',
            'https://www.facebook.com/profile.php?id=100352439267767',
            'https://www.instagram.com/municipalidadprovincialdecalca/',
        ],
    ];
@endphp
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ Str::limit($metaDescription, 160, '') }}">
    <meta name="robots" content="{{ $metaRobots }}">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <link rel="sitemap" type="application/xml" href="{{ route('sitemap') }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_PE">
    <meta property="og:site_name" content="Municipalidad Provincial de Calca">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ Str::limit($metaDescription, 200, '') }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:image" content="{{ $metaImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ Str::limit($metaDescription, 200, '') }}">
    <meta name="twitter:image" content="{{ $metaImage }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=5" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/brand/favicon-calca-32.png') }}?v=5">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('favicon.png') }}?v=5">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=5">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}?v=5">
    <meta name="theme-color" content="#25d366">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
    @stack('head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script type="application/ld+json" nonce="{{ $cspNonce }}">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
</head>
<body>
    <a class="skip-link" href="#main-content">Saltar al contenido principal</a>
    @php
        $pageGroups = collect(config('calca_pages.institution_groups'))->keyBy('title');
        $institutionDropdownGroups = collect([
            $pageGroups->get('Alcaldía'),
            $pageGroups->get('Concejo Municipal'),
            $pageGroups->get('Datos generales'),
            $pageGroups->get('Gerencias y oficinas'),
        ])->filter();
        $digitalItems = $pageGroups->get('Gobierno digital')['items'] ?? [];
        $convocationItems = $pageGroups->get('Convocatorias')['items'] ?? [];
        $convocationUrl = $convocationItems[0]['url'] ?? route('static.page', ['staticPage' => 'convocatorias']);
    @endphp
    <div class="topbar">
        <div class="container topbar__inner">
            <span>Plaza de Armas S/N - Calca - Cusco - Perú</span>
            <span class="topbar__address">
                <span class="topbar__pin" aria-hidden="true"></span>
                Plaza de Armas S/N - Calca - Cusco - Per&uacute;
            </span>
            <div class="topbar__links" aria-label="Accesos institucionales">
                <a href="https://www.gob.pe/municalca" target="_blank" rel="noopener" aria-label="Gob.pe Calca">
                    <img src="{{ asset('assets/institutional-links/gobpe.webp') }}" alt="Plataforma Gob.pe" width="900" height="157" decoding="async">
                </a>
                <a href="https://www.transparencia.gob.pe/enlaces/pte_transparencia_enlaces.aspx?id_entidad=11807" target="_blank" rel="noopener" aria-label="Portal de Transparencia">
                    <img src="{{ asset('assets/institutional-links/portal-transparencia.webp') }}" alt="Portal de Transparencia" width="900" height="124" decoding="async">
                </a>
                <a href="https://reclamos.servicios.gob.pe/" target="_blank" rel="noopener" aria-label="Libro de reclamaciones digital">
                    <img src="{{ asset('assets/institutional-links/libro-reclamaciones.webp') }}" alt="Libro de reclamaciones digital" width="900" height="169" decoding="async">
                </a>
            </div>
        </div>
    </div>
    <nav class="navbar navbar-expand-lg bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-3" href="{{ route('home') }}">
                <img class="brand-logo" src="{{ asset('assets/brand/escudo-calca.webp') }}" alt="Escudo de Calca" width="640" height="596" decoding="async">
                <span class="brand-copy">
                    <span class="brand-title d-block">Municipalidad Provincial de</span>
                    <span class="brand-subtitle d-block">
                        <span class="brand-calca-word">
                            <svg class="brand-calca-svg" viewBox="0 0 156 46" aria-hidden="true" focusable="false">
                                <defs>
                                    <linearGradient id="brandCalcaGradient" x1="0%" y1="0%" x2="100%" y2="0%">
                                        <stop offset="0%" stop-color="#004e80" />
                                        <stop offset="72%" stop-color="#1e9fd7" />
                                    </linearGradient>
                                </defs>
                                <text class="brand-calca-fill" x="0" y="35">CALCA</text>
                                <text class="brand-calca-border" x="0" y="35">CALCA</text>
                            </svg>
                            <span class="visually-hidden">CALCA</span>
                        </span>
                    </span>
                </span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Abrir menú principal">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div id="mainNav" class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 fw-semibold">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('institution') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">INSTITUCI&Oacute;N</a>
                        <div class="dropdown-menu institution-menu">
                            @foreach($institutionDropdownGroups as $group)
                                <div class="dropdown-submenu">
                                    <button class="dropdown-item dropdown-submenu__toggle" type="button">
                                        {{ $group['title'] }}
                                        <span aria-hidden="true">›</span>
                                    </button>
                                    <div class="dropdown-menu dropdown-submenu__menu">
                                        @foreach($group['items'] as $item)
                                            @php
                                                $itemUrl = $item['url'] ?? route('static.page', ['staticPage' => $item['slug']]);
                                                $itemExternal = str_starts_with($itemUrl, 'http://') || str_starts_with($itemUrl, 'https://');
                                            @endphp
                                            <a class="dropdown-item" href="{{ $itemUrl }}" @if($itemExternal) target="_blank" rel="noopener" @endif>{{ $item['title'] }}</a>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('static.page', ['staticPage' => 'gobierno-digital']) }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">GOBIERNO DIGITAL</a>
                        <ul class="dropdown-menu">
                            @foreach($digitalItems as $item)
                                <li><a class="dropdown-item" href="{{ route('static.page', ['staticPage' => $item['slug']]) }}">{{ $item['title'] }}</a></li>
                            @endforeach
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="{{ route('news.index') }}" role="button" data-bs-toggle="dropdown" aria-expanded="false">COMUNICACI&Oacute;N</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('news.index') }}">Noticias</a></li>
                            <li><a class="dropdown-item" href="{{ route('announcements.index') }}">Comunicados</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="{{ $convocationUrl }}" target="_blank" rel="noopener">CONVOCATORIAS</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('services') }}">SERVICIOS</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">CONTACTO</a></li>
                    <li class="nav-item"><a class="btn btn-calca ms-lg-2" href="{{ route('login') }}">Acceso</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main id="main-content" tabindex="-1">
        @yield('content')
    </main>

    <footer class="site-footer">
        @php
            $partnerLogos = [
                ['name' => 'PromPeru', 'slug' => 'promperu', 'url' => 'https://www.gob.pe/promperu', 'image' => 'assets/partners/promperu.webp'],
                ['name' => 'OSCE', 'slug' => 'osce', 'url' => 'https://www.gob.pe/osce', 'image' => 'assets/partners/osce.webp'],
                ['name' => 'Gobierno del Peru', 'slug' => 'gobierno', 'url' => 'https://www.gob.pe/', 'image' => 'assets/partners/gobierno-peru.webp'],
                ['name' => 'SUNAT', 'slug' => 'sunat', 'url' => 'https://www.sunat.gob.pe/', 'image' => 'assets/partners/sunat.webp'],
                ['name' => 'Emsapa Calca', 'slug' => 'emsapa', 'url' => 'https://www.facebook.com/sa.emsapacalca/', 'image' => 'assets/partners/emsapa-calca.webp'],
                ['name' => 'Banco de la Nacion', 'slug' => 'banco', 'url' => 'https://www.bn.com.pe/', 'image' => 'assets/partners/banco-nacion.webp'],
            ];
        @endphp

        <div class="footer-partners footer-partners--slider" aria-label="Logos institucionales">
            <div class="footer-partners__viewport">
                <div class="footer-partners__track">
                    @for ($repeat = 0; $repeat < 2; $repeat++)
                        <div class="footer-partners__group" @if ($repeat === 1) aria-hidden="true" @endif>
                            @foreach ($partnerLogos as $partnerLogo)
                                @php
                                    $partnerClass = 'partner-logo partner-logo--' . $partnerLogo['slug'];
                                @endphp

                                @if (! empty($partnerLogo['url']))
                                    <a class="{{ $partnerClass }}" href="{{ $partnerLogo['url'] }}" target="_blank" rel="noopener" aria-label="{{ $partnerLogo['name'] }}" @if ($repeat === 1) tabindex="-1" @endif>
                                        <img src="{{ asset($partnerLogo['image']) }}" alt="{{ $repeat === 0 ? $partnerLogo['name'] : '' }}" loading="lazy" decoding="async">
                                    </a>
                                @else
                                    <span class="{{ $partnerClass }}">
                                        <img src="{{ asset($partnerLogo['image']) }}" alt="" loading="lazy" decoding="async">
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    @endfor
                </div>
            </div>
        </div>

        <div class="footer-main">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-4">
                        <div class="footer-brand">
                            <img src="{{ asset('assets/brand/escudo-calca.webp') }}" alt="Escudo de Calca" width="640" height="596" loading="lazy" decoding="async">
                            <div>
                                <strong>Municipalidad Provincial</strong>
                                <span>de Calca</span>
                            </div>
                        </div>
                        <div class="footer-info-block">
                            <h3>Dirección</h3>
                            <p>Sede central: Plaza de Armas S/N - Calca - Cusco - Perú</p>
                        </div>
                        <div class="footer-info-block">
                            <h3>Horario de atención</h3>
                            <p>Lun - Vie: 8:00 - 13:00</p>
                            <p>Lun - Vie: 14:00 - 16:30</p>
                        </div>
                    </div>

                    <div class="col-md-4 col-lg-2">
                        <h2>Información</h2>
                        <ul class="footer-list">
                            <li><a href="https://www.gob.pe/42357-municipalidad-provincial-de-calca-vision-y-mision" target="_blank" rel="noopener">Misión y Visión</a></li>
                            <li><a href="{{ route('static.page', ['staticPage' => 'alcalde-de-calca']) }}">Alcaldía</a></li>
                            <li><a href="{{ route('static.page', ['staticPage' => 'directorio-de-funcionarios']) }}">Directorio</a></li>
                            <li><a href="{{ route('static.page', ['staticPage' => 'secretaria-general']) }}">Secretaría</a></li>
                            <li><a href="{{ route('privacy') }}">Política de privacidad</a></li>
                        </ul>
                    </div>

                    <div class="col-md-4 col-lg-3">
                        <h2>Números de emergencia</h2>
                        <ul class="footer-list footer-list--phones">
                            <li><strong>Comisaría PNP:</strong> <a class="footer-phone-link" href="tel:084202223">084202223</a> / <a class="footer-phone-link" href="tel:957825940">957825940</a></li>
                            <li><strong>MINSA:</strong> <a class="footer-phone-link" href="tel:982308478">982308478</a></li>
                            <li><strong>Bomberos:</strong> <a class="footer-phone-link" href="tel:084202312">084202312</a></li>
                            <li><strong>Seguridad Ciudadana - Serenazgo:</strong> <a class="footer-phone-link" href="tel:938157544">938157544</a> / <a class="footer-phone-link" href="tel:932091134">932091134</a></li>
                        </ul>
                    </div>

                    <div class="col-md-4 col-lg-3">
                        <h2>Canales de atención</h2>
                        <ul class="footer-list footer-list--phones mb-4">
                            <li><strong>Denuncias ambientales:</strong> <a class="footer-whatsapp-link" href="https://wa.me/51991320821" target="_blank" rel="noopener">51 991 320 821</a></li>
                            <li><strong>Central Telefónica:</strong> <a class="footer-phone-link" href="tel:+51944044961">944044961</a></li>
                            <li><strong>Denuncia ambiental:</strong> <a class="footer-phone-link" href="tel:+51991320821">991320821</a></li>
                        </ul>
                        <h2>Síguenos en:</h2>
                        <div class="footer-social">
                            <a class="footer-social__link footer-social__link--facebook" href="https://www.facebook.com/profile.php?id=100352439267767" target="_blank" rel="noopener" aria-label="Facebook">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M14.2 8.1V6.7c0-.7.5-.9 1-.9h1.8V2.7h-2.5c-2.9 0-4.5 1.7-4.5 4.3v1.1H7.6v3.4H10v9.8h4.2v-9.8h2.8l.4-3.4h-3.2Z"/>
                                </svg>
                            </a>
                            <a class="footer-social__link footer-social__link--instagram" href="https://www.instagram.com/municipalidadprovincialdecalca/" target="_blank" rel="noopener" aria-label="Instagram">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M7.6 2.8h8.8c2.7 0 4.8 2.1 4.8 4.8v8.8c0 2.7-2.1 4.8-4.8 4.8H7.6c-2.7 0-4.8-2.1-4.8-4.8V7.6c0-2.7 2.1-4.8 4.8-4.8Zm0 2A2.8 2.8 0 0 0 4.8 7.6v8.8a2.8 2.8 0 0 0 2.8 2.8h8.8a2.8 2.8 0 0 0 2.8-2.8V7.6a2.8 2.8 0 0 0-2.8-2.8H7.6Zm4.4 3.5a3.7 3.7 0 1 1 0 7.4 3.7 3.7 0 0 1 0-7.4Zm0 2a1.7 1.7 0 1 0 0 3.4 1.7 1.7 0 0 0 0-3.4Zm4.6-2.9a1 1 0 1 1 0 2.1 1 1 0 0 1 0-2.1Z"/>
                                </svg>
                            </a>
                            <a class="footer-social__link footer-social__link--youtube" href="https://www.youtube.com/@municipalidadprovincialcalca" target="_blank" rel="noopener" aria-label="YouTube">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M21.5 7.2a3 3 0 0 0-2.1-2.1C17.5 4.6 12 4.6 12 4.6s-5.5 0-7.4.5a3 3 0 0 0-2.1 2.1C2 9.1 2 12 2 12s0 2.9.5 4.8a3 3 0 0 0 2.1 2.1c1.9.5 7.4.5 7.4.5s5.5 0 7.4-.5a3 3 0 0 0 2.1-2.1c.5-1.9.5-4.8.5-4.8s0-2.9-.5-4.8ZM10 15.4V8.6l5.8 3.4L10 15.4Z"/>
                                </svg>
                            </a>
                            <a class="footer-social__link footer-social__link--tiktok" href="https://www.tiktok.com/@municipalidad_de_calca" target="_blank" rel="noopener" aria-label="TikTok">
                                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="M15.9 2.5c.4 3 2 4.8 4.8 5.1v3.4a8.1 8.1 0 0 1-4.7-1.5v6.7c0 3.2-2.3 5.4-5.5 5.4a5.2 5.2 0 0 1-5.3-5.2c0-3 2.2-5.3 5.2-5.3.4 0 .8 0 1.2.1v3.5a2.4 2.4 0 0 0-1.1-.3 1.9 1.9 0 0 0-1.9 2 1.9 1.9 0 0 0 2 1.9c1.2 0 2-.8 2-2.3V2.5h3.3Z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-copy">
            <div class="container text-center">
                <p>© Copyright {{ date('Y') }} | Municipalidad Provincial de Calca</p>
            </div>
        </div>
    </footer>

    @include('components.chatbot-widget')
    @include('components.boneyard-fixtures')
</body>
</html>
