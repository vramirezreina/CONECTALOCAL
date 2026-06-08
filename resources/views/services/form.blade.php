@extends('layouts.app')

@section('title', $service->exists ? 'Editar servicio' : 'Publicar servicio')

@section('content')
<section class="panel" style="max-width: 760px; margin: 0 auto;">
    <h1>{{ $service->exists ? 'Editar servicio' : 'Publicar servicio' }}</h1>
    <form method="POST" action="{{ $service->exists ? route('servicios.update', $service) : route('servicios.store') }}" class="form-grid">
        @csrf
        @if ($service->exists)
            @method('PUT')
        @endif
        <label>Categoría
            <select name="category_id" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $service->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label>Título
            <input type="text" name="title" value="{{ old('title', $service->title) }}" required>
        </label>
        <label>Descripción
            <textarea name="description" required>{{ old('description', $service->description) }}</textarea>
        </label>
        <label>Valor de referencia
            <input type="text" name="price_reference" value="{{ old('price_reference', $service->price_reference) }}" placeholder="Ej. Desde $30.000">
        </label>
        <label>Estado
            <select name="status" required>
                <option value="active" @selected(old('status', $service->status) === 'active')>Activo</option>
                <option value="paused" @selected(old('status', $service->status) === 'paused')>Pausado</option>
            </select>
        </label>
        <button type="submit">Guardar</button>
    </form>
</section>
@endsection
