<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreServiceRequest;
use Illuminate\View\View;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::where('is_active', true)->get();

        return view('services.index', compact('services'));
    }

    public function show(int $id): View
    {
        $service = Service::FindOrFail($id);

        return view('services.show', compact('service'));
    }

    public function create(): View
    {
        return view('services.create');
    }

    public function store(StoreServiceRequest $request)
    {
        $service = Service::create($request->validated());

        return redirect()->route('services.show', $service->id);
    }
}
