@extends('layouts.app')

@section('title', 'Perfil - ConectaLocal')

@section('content')
<section class="panel" style="max-width: 760px; margin: 0 auto;">
    <h1>Mi perfil</h1>
    <p class="muted">Esta información ayuda a generar confianza dentro de la comunidad.</p>
    <form method="POST" action="{{ route('profile.update') }}" class="form-grid">
        @csrf
        @method('PUT')
        <label>Teléfono
            <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}">
        </label>
        <label>Barrio o comunidad
            <input type="text" name="neighborhood" value="{{ old('neighborhood', $profile->neighborhood) }}">
        </label>
        <label>Biografía
            <textarea name="bio">{{ old('bio', $profile->bio) }}</textarea>
        </label>
        <label>Habilidades o competencias
            <textarea name="skills">{{ old('skills', $profile->skills) }}</textarea>
        </label>
        <button type="submit">Actualizar perfil</button>
    </form>
</section>
@endsection
