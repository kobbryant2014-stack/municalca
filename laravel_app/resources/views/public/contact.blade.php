@extends('layouts.public')

@section('title', 'Contacto')
@section('meta_description', 'Canales de atención y formulario de contacto de la Municipalidad Provincial de Calca.')

@section('content')
    <section class="page-title">
        <div class="container">
            <p class="section-kicker">Atención</p>
            <h1 class="display-5 fw-bold">Contacto</h1>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-5">
                    <h2 class="h4">Información institucional</h2>
                    <p>Dirección: Plaza de Armas S/N - Calca - Cusco</p>
                    <p>Teléfono: <a href="tel:+51944044961">944044961</a></p>
                    <p>Correo: <a href="mailto:mesadepartes@municalca.gob.pe">mesadepartes@municalca.gob.pe</a></p>
                    <p>Horario: Lunes a viernes de 8:00 a.m. a 5:00 p.m.</p>
                    <div class="ratio ratio-16x9">
                        <iframe src="https://www.google.com/maps?q=Calca%20Cusco%20Peru&output=embed" title="Ubicación de la Municipalidad Provincial de Calca" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
                    </div>
                </div>

                <div class="col-lg-7">
                    <h2 class="h4">Formulario de contacto</h2>

                    @if(session('status'))
                        <div class="alert alert-success" role="status" aria-live="polite">{{ session('status') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger" role="alert">Revisa los campos marcados antes de enviar el formulario.</div>
                    @endif

                    <form method="POST" action="{{ route('contact.send') }}" class="row g-3" data-submit-lock>
                        @csrf

                        <div class="form-honeypot" aria-hidden="true">
                            <label for="website">Sitio web</label>
                            <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="name">Nombre</label>
                            <input id="name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" maxlength="150" autocomplete="name" required aria-describedby="name-error">
                            @error('name')<div id="name-error" class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="email">Correo</label>
                            <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" maxlength="150" autocomplete="email" required aria-describedby="email-error">
                            @error('email')<div id="email-error" class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="phone">Teléfono <span class="text-secondary">(opcional)</span></label>
                            <input id="phone" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" maxlength="30" inputmode="tel" autocomplete="tel" aria-describedby="phone-error">
                            @error('phone')<div id="phone-error" class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="subject">Asunto</label>
                            <input id="subject" class="form-control @error('subject') is-invalid @enderror" name="subject" value="{{ old('subject') }}" maxlength="180" required aria-describedby="subject-error">
                            @error('subject')<div id="subject-error" class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="message">Mensaje</label>
                            <textarea id="message" class="form-control @error('message') is-invalid @enderror" name="message" rows="5" maxlength="3000" required aria-describedby="message-error">{{ old('message') }}</textarea>
                            @error('message')<div id="message-error" class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input id="privacy_accepted" class="form-check-input @error('privacy_accepted') is-invalid @enderror" type="checkbox" name="privacy_accepted" value="1" @checked(old('privacy_accepted')) required>
                                <label class="form-check-label" for="privacy_accepted">He leído y acepto la <a href="{{ route('privacy') }}">política de privacidad</a>.</label>
                                @error('privacy_accepted')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-calca" type="submit" data-submit-label="Enviando...">Enviar mensaje</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
