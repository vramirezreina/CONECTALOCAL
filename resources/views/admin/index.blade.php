@extends('layouts.app')

@section('title', 'Administración - ConectaLocal')

@section('content')
<h1>Administración</h1>
<section class="stats">
    <div class="card stat"><strong>{{ $users->count() }}</strong>Usuarios</div>
    <div class="card stat"><strong>{{ $servicesCount }}</strong>Servicios</div>
    <div class="card stat"><strong>{{ $requestsCount }}</strong>Solicitudes</div>
    <div class="card stat"><strong>{{ $reviewsCount }}</strong>Calificaciones</div>
</section>

<div class="panel">
    <h2>Usuarios registrados</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Roles</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->roles->pluck('name')->join(', ') }}</td>
                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
