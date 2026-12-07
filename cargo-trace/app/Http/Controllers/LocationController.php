<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Location::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('location_name', 'like', "%{$search}%")
                  ->orWhere('port_code', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%");
            });
        }

        $locations = $query->orderBy('country')
                           ->orderBy('location_name')
                           ->paginate(10)
                           ->withQueryString();

        return view('locations.index', compact('locations'));
    }

    public function create(): View
    {
        return view('locations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'location_name' => ['required', 'string', 'max:255'],
            'port_code' => ['required', 'string', 'max:20', 'unique:locations,port_code'],
            'country' => ['required', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $validated['port_code'] = strtoupper($validated['port_code']);

        Location::create($validated);

        return redirect()->route('locations.index')
            ->with('success', 'Data pelabuhan berhasil ditambahkan.');
    }

    public function edit(Location $location): View
    {
        return view('locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location): RedirectResponse
    {
        $validated = $request->validate([
            'location_name' => ['required', 'string', 'max:255'],
            'port_code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('locations', 'port_code')->ignore($location->id),
            ],
            'country' => ['required', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $validated['port_code'] = strtoupper($validated['port_code']);

        $location->update($validated);

        return redirect()->route('locations.index')
            ->with('success', 'Data pelabuhan berhasil diperbarui.');
    }

    public function destroy(Location $location): RedirectResponse
    {
        try {
            $location->delete();

            return redirect()->route('locations.index')
                ->with('success', 'Data pelabuhan berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()->route('locations.index')
                ->withErrors(['delete' => 'Pelabuhan tidak dapat dihapus karena masih digunakan dalam jadwal voyage atau shipment.']);
        }
    }
}