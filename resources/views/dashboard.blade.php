@extends('layouts.app')

@section('title', 'Panel - ConectaLocal')

@section('content')
<h1>Panel de gestión</h1>
<p class="muted">Resumen de tu actividad en la plataforma.</p>

<section class="stats">
    <div class="card stat"><strong>{{ $publishedCount }}</strong>Servicios publicados</div>
    <div class="card stat"><strong>{{ $requestedCount }}</strong>Solicitudes enviadas</div>
    <div class="card stat"><strong>{{ $incomingCount }}</strong>Solicitudes pendientes</div>
    <div class="card stat"><strong>{{ $completedCount }}</strong>Servicios completados</div>
</section>

<div class="actions" style="margin-bottom: 22px;">
    <a class="button button-secondary" href="{{ route('servicios.create') }}">Publicar servicio</a>
    <a class="button" href="{{ route('requests.index') }}">Gestionar solicitudes</a>
</div>

<h2>Servicios recientes</h2>
<section class="grid">
    @foreach ($latestServices as $service)
        <article class="card service-card">
            <span class="tag">{{ $service->category->name }}</span>
            <h3>{{ $service->title }}</h3>
            <p class="muted">{{ str($service->description)->limit(110) }}</p>
            <a class="button button-small" href="{{ route('servicios.show', $service) }}">Ver</a>
        </article>
    @endforeach
</section>
@endsection
