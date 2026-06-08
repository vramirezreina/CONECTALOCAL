@extends('layouts.app')

@section('title', 'Solicitudes - ConectaLocal')

@section('content')
<h1>Solicitudes</h1>
<section class="two-col">
    <div class="panel">
        <h2>Recibidas</h2>
        @forelse ($incoming as $request)
            <article class="card" style="margin-bottom: 12px;">
                <h3>{{ $request->service->title }}</h3>
                <p>{{ $request->message }}</p>
                <p class="muted">Solicita: {{ $request->requester->name }}</p>
                <p class="status">Estado: {{ $request->status }}</p>
                @if ($request->status !== 'completed' && $request->status !== 'rejected')
                    <form method="POST" action="{{ route('requests.update', $request) }}" class="actions">
                        @csrf
                        @method('PUT')
                        <button name="status" value="accepted" class="button-secondary">Aceptar</button>
                        <button name="status" value="completed">Finalizar</button>
                        <button name="status" value="rejected" class="button-warning">Rechazar</button>
                    </form>
                @endif
            </article>
        @empty
            <p class="muted">No tienes solicitudes recibidas.</p>
        @endforelse
    </div>

    <div class="panel">
        <h2>Enviadas</h2>
        @forelse ($outgoing as $request)
            <article class="card" style="margin-bottom: 12px;">
                <h3>{{ $request->service->title }}</h3>
                <p class="muted">Proveedor: {{ $request->provider->name }}</p>
                <p class="status">Estado: {{ $request->status }}</p>
                @if ($request->status === 'completed' && ! $request->review)
                    <form method="POST" action="{{ route('reviews.store', $request) }}" class="form-grid">
                        @csrf
                        <label>Calificación
                            <select name="rating" required>
                                <option value="5">5 - Excelente</option>
                                <option value="4">4 - Bueno</option>
                                <option value="3">3 - Aceptable</option>
                                <option value="2">2 - Regular</option>
                                <option value="1">1 - Malo</option>
                            </select>
                        </label>
                        <label>Comentario
                            <textarea name="comment"></textarea>
                        </label>
                        <button type="submit">Calificar</button>
                    </form>
                @elseif ($request->review)
                    <p class="rating">Calificado: {{ $request->review->rating }}/5</p>
                @endif
            </article>
        @empty
            <p class="muted">No has enviado solicitudes.</p>
        @endforelse
    </div>
</section>
@endsection
