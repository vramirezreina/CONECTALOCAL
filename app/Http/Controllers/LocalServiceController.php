<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\LocalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocalServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = LocalService::query()
            ->with(['category', 'provider.profile', 'reviews'])
            ->where('status', 'active')
            ->when(request('category'), fn ($query, $category) => $query->whereHas('category', fn ($q) => $q->where('slug', $category)))
            ->when(request('q'), fn ($query, $term) => $query->where(fn ($q) => $q
                ->where('title', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%")))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('services.index', [
            'services' => $services,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('services.form', [
            'service' => new LocalService(['status' => 'active']),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['provider_id'] = Auth::id();

        LocalService::create($data);

        Auth::user()->assignRole('proveedor');

        return redirect()->route('dashboard')->with('status', 'Servicio publicado.');
    }

    /**
     * Display the specified resource.
     */
    public function show(LocalService $servicio)
    {
        $servicio->load(['category', 'provider.profile', 'reviews.reviewer']);

        return view('services.show', ['service' => $servicio]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LocalService $servicio)
    {
        $this->authorizeOwner($servicio);

        return view('services.form', [
            'service' => $servicio,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LocalService $servicio)
    {
        $this->authorizeOwner($servicio);
        $servicio->update($this->validated($request));

        return redirect()->route('servicios.show', $servicio)->with('status', 'Servicio actualizado.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LocalService $servicio)
    {
        $this->authorizeOwner($servicio);
        $servicio->delete();

        return redirect()->route('dashboard')->with('status', 'Servicio eliminado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:2000'],
            'price_reference' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:active,paused'],
        ]);
    }

    private function authorizeOwner(LocalService $service): void
    {
        abort_unless(Auth::id() === $service->provider_id || Auth::user()->hasRole('administrador'), 403);
    }
}
