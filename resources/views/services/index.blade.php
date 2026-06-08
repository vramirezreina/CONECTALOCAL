@extends('layouts.app')

@section('title', 'Servicios locales - ConectaLocal')

@section('content')
<section class="hero">
    <div>
        <h1>Servicios confiables para tu comunidad</h1>
        <p class="muted">Busca, ofrece y solicita apoyo local con perfiles, reputación e historial de atención.</p>
        @auth
            <a class="button button-secondary" href="{{ route('servicios.create') }}">Publicar servicio</a>
        @else
            <a class="button button-secondary" href="{{ route('register') }}">Unirme a ConectaLocal</a>
        @endauth
    </div>
    <img src="{{ asset('conectalocal-logo.png') }}" alt="Logo ConectaLocal">
</section>

<form class="filters" method="GET" action="{{ route('home') }}">
    <label>Buscar
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Clases, reparaciones, asesorías...">
    </label>
    <label>Categoría
        <select name="category">
            <option value="">Todas</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
            @endforeach
        </select>
    </label>
    <button type="submit">Filtrar</button>
</form>

<section class="grid">
    @forelse ($services as $service)
        <article class="card service-card">
            <span class="tag">{{ $service->category->name }}</span>
            <h3>{{ $service->title }}</h3>
            <p class="muted">{{ str($service->description)->limit(135) }}</p>
            <p><strong>Proveedor:</strong> {{ $service->provider->name }}</p>
            <p class="rating">Reputación: {{ $service->average_rating ? $service->average_rating . '/5' : 'Sin calificaciones' }}</p>
            <div class="actions">
                <a class="button button-small" href="{{ route('servicios.show', $service) }}">Ver detalle</a>
            </div>
        </article>
    @empty
        <div class="panel">No hay servicios publicados con esos filtros.</div>
    @endforelse
</section>

<div style="margin-top: 22px;">{{ $services->links() }}</div>
@endsection
