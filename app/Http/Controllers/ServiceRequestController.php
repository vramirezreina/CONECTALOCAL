<?php

namespace App\Http\Controllers;

use App\Models\LocalService;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ServiceRequestController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('requests.index', [
            'incoming' => ServiceRequest::with(['service', 'requester'])
                ->where('provider_id', $user->id)
                ->latest()
                ->get(),
            'outgoing' => ServiceRequest::with(['service', 'provider', 'review'])
                ->where('requester_id', $user->id)
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request, LocalService $localService)
    {
        abort_if($localService->provider_id === Auth::id(), 403, 'No puedes solicitar tu propio servicio.');

        $data = $request->validate([
            'message' => ['required', 'string', 'max:1200'],
            'scheduled_at' => ['nullable', 'date'],
        ]);

        ServiceRequest::create([
            'local_service_id' => $localService->id,
            'requester_id' => Auth::id(),
            'provider_id' => $localService->provider_id,
            'message' => $data['message'],
            'scheduled_at' => $data['scheduled_at'] ?? null,
        ]);

        Auth::user()->assignRole('solicitante');

        return redirect()->route('requests.index')->with('status', 'Solicitud enviada al proveedor.');
    }

    public function update(Request $request, ServiceRequest $serviceRequest)
    {
        abort_unless(Auth::id() === $serviceRequest->provider_id || Auth::user()->hasRole('administrador'), 403);

        $data = $request->validate([
            'status' => ['required', 'in:accepted,rejected,completed'],
        ]);

        $serviceRequest->update([
            'status' => $data['status'],
            'completed_at' => $data['status'] === 'completed' ? now() : $serviceRequest->completed_at,
        ]);

        return redirect()->route('requests.index')->with('status', 'Estado actualizado.');
    }

    public function history()
    {
        $user = Auth::user();

        $requests = ServiceRequest::with(['service.category', 'requester', 'provider', 'review'])
            ->where(function ($query) use ($user) {
                $query->where('requester_id', $user->id)->orWhere('provider_id', $user->id);
            })
            ->latest()
            ->get();

        return view('history.index', compact('requests'));
    }
}
