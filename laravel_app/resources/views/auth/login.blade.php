@extends('layouts.public')

@section('title', 'Acceso administrativo')
@section('meta_description', 'Acceso restringido al panel administrativo de la Municipalidad Provincial de Calca.')
@section('robots', 'noindex,nofollow,noarchive')

@section('content')
    <section class="section-pad bg-light">
        <div class="container col-md-7 col-lg-5">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <h1 class="h3 mb-3">Acceso administrativo</h1>
                    @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
                    <form method="POST" action="{{ route('login.post') }}" data-submit-lock>
                        @csrf
                        <div class="mb-3"><label class="form-label" for="login-email">Correo</label><input id="login-email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" maxlength="255" autocomplete="username" required autofocus></div>
                        <div class="mb-3"><label class="form-label" for="login-password">Contraseña</label><input id="login-password" class="form-control @error('password') is-invalid @enderror" type="password" name="password" autocomplete="current-password" required></div>
                        <label class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember"> <span class="form-check-label">Recordarme</span></label>
                        <button class="btn btn-calca w-100" type="submit" data-submit-label="Verificando...">Ingresar</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
