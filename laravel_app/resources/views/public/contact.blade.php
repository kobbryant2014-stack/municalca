@extends('layouts.public')

@section('title', 'Contacto')

@section('content')
    <section class="page-title"><div class="container"><p class="section-kicker">Atención</p><h1 class="display-5 fw-bold">Contacto</h1></div></section>
    <section class="section-pad"><div class="container"><div class="row g-5">
        <div class="col-lg-5"><h2 class="h4">Información institucional</h2><p>Dirección: Plaza de Armas S/N - Calca - Cusco</p><p>Teléfono: 944044961</p><p>Correo: mesadepartes@municalca.gob.pe</p><p>Horario: Lunes a viernes de 8:00 a.m. a 5:00 p.m.</p><div class="ratio ratio-16x9"><iframe src="https://www.google.com/maps?q=Calca%20Cusco%20Peru&output=embed" loading="lazy"></iframe></div></div>
        <div class="col-lg-7"><h2 class="h4">Formulario de contacto</h2>@if(session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif<form method="POST" action="{{ route('contact.send') }}" class="row g-3">@csrf<div class="col-md-6"><label class="form-label">Nombre</label><input class="form-control" name="name" required></div><div class="col-md-6"><label class="form-label">Correo</label><input class="form-control" type="email" name="email" required></div><div class="col-md-6"><label class="form-label">Teléfono</label><input class="form-control" name="phone"></div><div class="col-md-6"><label class="form-label">Asunto</label><input class="form-control" name="subject" required></div><div class="col-12"><label class="form-label">Mensaje</label><textarea class="form-control" name="message" rows="5" required></textarea></div><div class="col-12"><button class="btn btn-calca">Enviar mensaje</button></div></form></div>
    </div></div></section>
@endsection
