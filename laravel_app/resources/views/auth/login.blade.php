@extends('layouts.public')

@section('title', 'Acceso administrativo')

@section('content')
    <section class="section-pad bg-light">
        <div class="container col-md-7 col-lg-5">
            <div class="card card-soft">
                <div class="card-body p-4">
                    <h1 class="h3 mb-3">Acceso administrativo</h1>
                    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="mb-3"><label class="form-label">Correo</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
                        <div class="mb-3"><label class="form-label">Contraseña</label><input class="form-control" type="password" name="password" required></div>
                        <label class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember"> <span class="form-check-label">Recordarme</span></label>
                        <button class="btn btn-calca w-100">Ingresar</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
