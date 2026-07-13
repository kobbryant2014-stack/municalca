<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel administrativo')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <aside class="col-lg-3 col-xl-2 admin-sidebar p-3">
                <h1 class="h5 text-white mb-4">MPC Calca</h1>
                @php
                    $modules = [
                    'news' => 'Noticias',
                    'announcements' => 'Comunicados',
                    'documents' => 'Documentos',
                    'tourism' => 'Turismo',
                    'galleries' => 'Galería turística',
                    'offices' => 'Gerencias',
                    'services' => 'Servicios',
                    'transparency' => 'Transparencia',
                    'homepage' => 'Portada',
                    ];
                @endphp
                <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>Resumen</a>
                @foreach($modules as $key => $label)
                    @if(auth()->user()?->hasRole('admin') || in_array($key, ['news', 'announcements', 'galleries'], true))
                        <a href="{{ route('admin.content.index', $key) }}" @class(['active' => request()->route('module') === $key])>{{ $label }}</a>
                    @endif
                @endforeach
                <hr class="border-light opacity-25">
                <a href="{{ route('home') }}">Ver sitio público</a>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button class="btn btn-sm btn-outline-light w-100">Cerrar sesión</button>
                </form>
            </aside>
            <main class="col-lg-9 col-xl-10 p-4">
                @if(session('status'))
                    <div class="alert alert-success">{{ session('status') }}</div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
