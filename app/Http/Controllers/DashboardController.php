<?php

namespace App\Http\Controllers;

use App\Models\LocalService;
use App\Models\ServiceRequest;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('dashboard', [
            'publishedCount' => $user->services()->count(),
            'requestedCount' => $user->requestedServices()->count(),
            'incomingCount' => $user->providerRequests()->where('status', 'pending')->count(),
            'completedCount' => ServiceRequest::query()
                ->where(function ($query) use ($user) {
                    $query->where('requester_id', $user->id)->orWhere('provider_id', $user->id);
                })
                ->where('status', 'completed')
                ->count(),
            'latestServices' => LocalService::with(['category', 'provider'])
                ->where('status', 'active')
                ->latest()
                ->take(4)
                ->get(),
        ]);
    }
}
