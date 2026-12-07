<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CarrierController extends Controller
{
    public function index(Request $request): View
    {
        $query = Carrier::withCount('vessels');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('carrier_name', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%");
            });
        }

        $carriers = $query->orderBy('carrier_name')->paginate(10)->withQueryString();

        return view('carriers.index', compact('carriers'));
    }

    public function create(): View
    {
        return view('carriers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'carrier_name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        Carrier::create($validated);

        return redirect()->route('carriers.index')
            ->with('success', 'Data carrier berhasil ditambahkan.');
    }

    public function edit(Carrier $carrier): View
    {
        return view('carriers.edit', compact('carrier'));
    }

    public function update(Request $request, Carrier $carrier): RedirectResponse
    {
        $validated = $request->validate([
            'carrier_name' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:100'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $carrier->update($validated);

        return redirect()->route('carriers.index')
            ->with('success', 'Data carrier berhasil diperbarui.');
    }

    public function destroy(Carrier $carrier): RedirectResponse
    {
        try {
            $carrier->delete();

            return redirect()->route('carriers.index')
                ->with('success', 'Data carrier berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()->route('carriers.index')
                ->withErrors(['delete' => 'Carrier tidak dapat dihapus karena masih memiliki armada kapal terdaftar.']);
        }
    }
}