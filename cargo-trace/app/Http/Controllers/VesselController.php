<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Vessel;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VesselController extends Controller
{
    public function index(Request $request): View
    {
        $query = Vessel::with('carrier');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('vessel_name', 'like', "%{$search}%")
                  ->orWhere('vessel_code', 'like', "%{$search}%")
                  ->orWhere('vessel_type', 'like', "%{$search}%");
            });
        }

        $vessels = $query->orderBy('vessel_name')->paginate(10)->withQueryString();

        return view('vessels.index', compact('vessels'));
    }

    public function create(): View
    {
        $carriers = Carrier::where('status', 'active')->orderBy('carrier_name')->get();

        return view('vessels.create', compact('carriers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'carrier_id' => ['required', 'exists:carriers,id'],
            'vessel_name' => ['required', 'string', 'max:255'],
            'vessel_code' => ['required', 'string', 'max:30', 'unique:vessels,vessel_code'],
            'vessel_type' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:active,maintenance,inactive'],
        ]);

        $validated['vessel_code'] = strtoupper($validated['vessel_code']);

        Vessel::create($validated);

        return redirect()->route('vessels.index')
            ->with('success', 'Data kapal berhasil ditambahkan.');
    }

    public function edit(Vessel $vessel): View
    {
        $carriers = Carrier::orderBy('carrier_name')->get();

        return view('vessels.edit', compact('vessel', 'carriers'));
    }

    public function update(Request $request, Vessel $vessel): RedirectResponse
    {
        $validated = $request->validate([
            'carrier_id' => ['required', 'exists:carriers,id'],
            'vessel_name' => ['required', 'string', 'max:255'],
            'vessel_code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('vessels', 'vessel_code')->ignore($vessel->id),
            ],
            'vessel_type' => ['required', 'string', 'max:100'],
            'capacity' => ['required', 'integer', 'min:1'],
            'status' => ['required', 'in:active,maintenance,inactive'],
        ]);

        $validated['vessel_code'] = strtoupper($validated['vessel_code']);

        $vessel->update($validated);

        return redirect()->route('vessels.index')
            ->with('success', 'Data kapal berhasil diperbarui.');
    }

    public function destroy(Vessel $vessel): RedirectResponse
    {
        try {
            $vessel->delete();

            return redirect()->route('vessels.index')
                ->with('success', 'Data kapal berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()->route('vessels.index')
                ->withErrors(['delete' => 'Kapal tidak dapat dihapus karena masih memiliki jadwal voyage terdaftar.']);
        }
    }
}