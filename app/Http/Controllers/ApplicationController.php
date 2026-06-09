<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicationRequest;
use App\Models\Application;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(): View
    {
        $services = Service::query()
            ->latest()
            ->get();

        return view('applications.index', compact('services'));
    }

    public function list(): View
    {
        $services = Service::query()
            ->with(['applications' => fn ($query) => $query->latest()])
            ->has('applications')
            ->latest()
            ->get();

        return view('applications.list', compact('services'));
    }

    public function create(Request $request): View
    {
        $service = Service::query()->findOrFail($request->integer('service_id'));

        return view('applications.create', compact('service'));
    }

    public function store(StoreApplicationRequest $request): RedirectResponse
    {
        Application::create($request->validated());

        return redirect()
            ->route('applications.index')
            ->with('status', 'Заявка успешно создана.');
    }
}
