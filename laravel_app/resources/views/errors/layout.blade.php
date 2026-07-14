<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow,noarchive">
    <title>@yield('title') - Municipalidad Provincial de Calca</title>
    <style nonce="{{ request()->attributes->get('csp_nonce') }}">
        :root { color-scheme: light; font-family: Inter, "Segoe UI", Arial, sans-serif; }
        * { box-sizing: border-box; }
        body { align-items: center; background: #f4f7fa; color: #172433; display: flex; justify-content: center; margin: 0; min-height: 100vh; padding: 1.5rem; }
        main { max-width: 680px; text-align: center; }
        .code { color: #006db2; font-size: clamp(3rem, 12vw, 7rem); font-weight: 800; line-height: 1; margin: 0; }
        h1 { font-size: clamp(1.5rem, 5vw, 2.4rem); margin: 1rem 0 .75rem; }
        p { color: #526171; font-size: 1.05rem; line-height: 1.65; }
        a { background: #006db2; color: #fff; display: inline-block; font-weight: 700; margin-top: 1rem; padding: .75rem 1.15rem; text-decoration: none; }
        a:focus-visible { outline: 3px solid #f4b740; outline-offset: 3px; }
    </style>
</head>
<body>
    <main>
        <p class="code" aria-hidden="true">@yield('code')</p>
        <h1>@yield('heading')</h1>
        <p>@yield('message')</p>
        <a href="{{ route('home') }}">Volver a la página principal</a>
    </main>
</body>
</html>
