@extends('layouts.app')

@section('title', 'Historial - ConectaLocal')

@section('content')
<h1>Historial de servicios</h1>
<div class="panel">
    <table class="table">
        <thead>
            <tr>
                <th>Servicio</th>
                <th>Categoría</th>
                <th>Solicitante</th>
                <th>Proveedor</th>
                <th>Estado</th>
                <th>Calificación</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($requests as $request)
                <tr>
                    <td>{{ $request->service->title }}</td>
                    <td>{{ $request->service->category->name }}</td>
                    <td>{{ $request->requester->name }}</td>
                    <td>{{ $request->provider->name }}</td>
                    <td class="status">{{ $request->status }}</td>
                    <td>{{ $request->review ? $request->review->rating . '/5' : 'Pendiente' }}</td>
                </tr>
            @empty
                <tr><td colspan="6">No hay historial registrado.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
