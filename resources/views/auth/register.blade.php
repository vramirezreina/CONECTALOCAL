@extends('layouts.app')

@section('title', 'Registro - ConectaLocal')

@section('content')
<section class="panel" style="max-width: 620px; margin: 0 auto;">
    <h1>Crear cuenta</h1>
    <p class="muted">Elige el rol inicial. Puedes tener ambos roles cuando publiques o solicites servicios.</p>
    <form method="POST" action="{{ route('register') }}" class="form-grid">
        @csrf
        <label>Nombre
            <input type="text" name="name" value="{{ old('name') }}" required>
        </label>
        <label>Correo
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>
        <label>Rol inicial
            <select name="role" required>
                <option value="solicitante">Solicitante de servicios</option>
                <option value="proveedor">Proveedor de servicios</option>
            </select>
        </label>
        <label>Contraseña
            <input type="password" name="password" required>
        </label>
        <label>Confirmar contraseña
            <input type="password" name="password_confirmation" required>
        </label>
        <button type="submit">Registrarme</button>
    </form>
</section>
@endsection
