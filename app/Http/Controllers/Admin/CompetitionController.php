<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use Illuminate\Http\Request;

class CompetitionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Competition::query();

        // Search
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('id_competition', 'like', '%' . $request->search . '%')
                    ->orWhere('location', 'like', '%' . $request->search . '%')
                    ->orWhere('status', 'like', '%' . $request->search . '%');
            });
        }

        // Filter status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $competitions = $query->latest()->paginate(10)->withQueryString();
        return view('admin.competitions.index', compact('competitions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.competitions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_competition'        => 'required|max:5|unique:competitions,id_competition',
            'name'                  => 'required|string|max:255',
            'description'           => 'nullable|string',
            'start_date'            => 'required|date',
            'registration_deadline' => 'required|date|before_or_equal:start_date',
            'location'              => 'required|string|max:255',
            'quota'                 => 'required|integer|min:1',
            'registration_fee'      => 'nullable|numeric|min:0',
            'status'                => 'required|in:active,inactive',
        ]);

        Competition::create($validated);

        return redirect()->route('admin.competitions.index')
            ->with('success', 'Kompetisi berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $competition = Competition::findOrFail($id);
        return view('admin.competitions.show', compact('competition'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $competition = Competition::findOrFail($id);
        return view('admin.competitions.edit', compact('competition'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $competition = Competition::findOrFail($id);

        $validated = $request->validate([
            'id_competition'        => 'required|max:5|unique:competitions,id_competition,' . $id,
            'name'                  => 'required|string|max:255',
            'description'           => 'nullable|string',
            'start_date'            => 'required|date',
            'registration_deadline' => 'required|date|before_or_equal:start_date',
            'location'              => 'required|string|max:255',
            'quota'                 => 'required|integer|min:1',
            'registration_fee'      => 'nullable|numeric|min:0',
            'status'                => 'required|in:active,inactive',
        ]);

        $competition->update($validated);

        return redirect()->route('admin.competitions.index')
            ->with('success', 'Kompetisi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $competition = Competition::findOrFail($id);
        $competition->delete();

        return redirect()->route('admin.competitions.index')
            ->with('success', 'Kompetisi berhasil dihapus!');
    }
}
