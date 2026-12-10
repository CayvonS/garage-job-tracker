<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(): View
    {
        $vehicles = Vehicle::orderBy('registration')->get();

        return view('vehicles.index', ['vehicles' => $vehicles]);
    }

    public function create(): View
    {
        return view('vehicles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $registration = $request->input('registration');

        if (is_string($registration)) {
            $request->merge([
                'registration' => strtoupper(trim($registration)),
            ]);
        }

        $validated = $request->validate([
            'registration' => [
                'required',
                'string',
                'max:20',
                'regex:/\A[A-Z0-9]+(?:[ -][A-Z0-9]+)*\z/',
                'unique:vehicles,registration',
            ],
            'make' => ['required', 'string', 'max:80'],
            'model' => ['required', 'string', 'max:80'],
        ], [
            'registration.regex' => 'Enter letters and numbers, with optional spaces or hyphens between groups.',
            'registration.unique' => 'A vehicle with this registration already exists.',
        ]);

        Vehicle::create($validated);

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Vehicle added successfully.');
    }
}
