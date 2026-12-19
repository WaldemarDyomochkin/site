<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::where('is_active', true)->get();

        return view('services.index', ['services' => $services]);
    }
}
