<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MapelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $mapels = Mapel::orderBy('namamapel')->paginate(10);
        return view('admin.mapel.index', compact('mapels'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.mapel.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kodemapel' => ['required', 'integer'],
            'namamapel' => ['required', 'string', 'max:100'],
        ]);

        Mapel::create([
            'kodemapel' => $validated['kodemapel'],
            'namamapel' => $validated['namamapel'],
        ]);

        return redirect()->route('mapel.index')->with('success', 'Mapel berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $kodemapel)
    {
        $mapel = Mapel::findOrFail($kodemapel);
        return view('admin.mapel.edit', compact('mapel'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $kodemapel)
    {
        $mapel = Mapel::findOrFail($kodemapel);

        $validated = $request->validate([
            'namamapel' => ['required', 'string', 'max:100'],
        ]);

        $mapel->namamapel = $validated['namamapel'];
        $mapel->save();

        return redirect()->route('mapel.index')->with('success', 'Mapel berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $kodemapel)
    {
        $mapel = Mapel::findOrFail($kodemapel);
        $mapel->delete();

        return redirect()->route('mapel.index')->with('success', 'Mapel berhasil dihapus.');
    }
}


