@extends('layouts.app')

@section('title', 'Ingresar - ConectaLocal')

@section('content')
<section class="panel" style="max-width: 520px; margin: 0 auto;">
    <h1>Ingresar</h1>
    <p class="muted">Accede para publicar, solicitar y calificar servicios locales.</p>
    <form method="POST" action="{{ route('login') }}" class="form-grid">
        @csrf
        <label>Correo
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        </label>
        <label>Contraseña
            <input type="password" name="password" required>
        </label>
        <label style="display:flex; gap:8px; align-items:center; font-weight:400;">
            <input type="checkbox" name="remember" value="1" style="width:auto;"> Recordarme
        </label>
        <button type="submit">Entrar</button>
    </form>
</section>
@endsection
