<?php

namespace App\Http\Controllers;

use App\Models\ServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, ServiceRequest $serviceRequest)
    {
        abort_unless(Auth::id() === $serviceRequest->requester_id, 403);
        abort_unless($serviceRequest->status === 'completed', 403, 'Solo puedes calificar servicios finalizados.');
        abort_if($serviceRequest->review()->exists(), 403, 'Esta solicitud ya fue calificada.');

        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $serviceRequest->review()->create([
            'local_service_id' => $serviceRequest->local_service_id,
            'reviewer_id' => Auth::id(),
            'provider_id' => $serviceRequest->provider_id,
            'rating' => $data['rating'],
            'comment' => $data['comment'] ?? null,
        ]);

        return redirect()->route('history.index')->with('status', 'Calificación registrada.');
    }
}
