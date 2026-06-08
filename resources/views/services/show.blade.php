@extends('layouts.app')

@section('title', $service->title . ' - ConectaLocal')

@section('content')
<section class="two-col">
    <article class="panel">
        <span class="tag">{{ $service->category->name }}</span>
        <h1>{{ $service->title }}</h1>
        <p>{{ $service->description }}</p>
        <p><strong>Valor de referencia:</strong> {{ $service->price_reference ?: 'A convenir' }}</p>
        <p><strong>Proveedor:</strong> {{ $service->provider->name }}</p>
        <p class="muted">{{ $service->provider->profile?->neighborhood }}</p>
        <p class="rating">Reputación: {{ $service->average_rating ? $service->average_rating . '/5' : 'Sin calificaciones' }}</p>

        @auth
            @if (auth()->id() === $service->provider_id || auth()->user()->hasRole('administrador'))
                <div class="actions">
                    <a class="button" href="{{ route('servicios.edit', $service) }}">Editar</a>
                    <form method="POST" action="{{ route('servicios.destroy', $service) }}">
                        @csrf
                        @method('DELETE')
                        <button class="button-warning" type="submit">Eliminar</button>
                    </form>
                </div>
            @else
                <form method="POST" action="{{ route('requests.store', $service) }}" class="form-grid">
                    @csrf
                    <label>Mensaje para el proveedor
                        <textarea name="message" required placeholder="Describe lo que necesitas y cuándo te sirve."></textarea>
                    </label>
                    <label>Fecha sugerida
                        <input type="datetime-local" name="scheduled_at">
                    </label>
                    <button type="submit">Solicitar servicio</button>
                </form>
            @endif
        @else
            <a class="button" href="{{ route('login') }}">Ingresar para solicitar</a>
        @endauth
    </article>

    <aside class="panel">
        <h2>Opiniones</h2>
        @forelse ($service->reviews as $review)
            <div class="card" style="margin-bottom: 12px;">
                <p class="rating">{{ $review->rating }}/5</p>
                <p>{{ $review->comment ?: 'Sin comentario adicional.' }}</p>
                <p class="muted">{{ $review->reviewer->name }}</p>
            </div>
        @empty
            <p class="muted">Este servicio aún no tiene opiniones.</p>
        @endforelse
    </aside>
</section>
@endsection
