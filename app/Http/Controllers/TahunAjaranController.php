<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TahunAjaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('admin.tahun_ajaran.index', compact('tahunAjarans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.tahun_ajaran.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'in:Ganjil,Genap'],
        ]);

        TahunAjaran::create($validated + ['is_active' => false]);

        return redirect()->route('tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TahunAjaran $tahun_ajaran)
    {
        return view('admin.tahun_ajaran.edit', ['tahunAjaran' => $tahun_ajaran]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TahunAjaran $tahun_ajaran)
    {
        $validated = $request->validate([
            'tahun' => ['required', 'string', 'max:20'],
            'semester' => ['required', 'in:Ganjil,Genap'],
        ]);

        $tahun_ajaran->update($validated);

        return redirect()->route('tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TahunAjaran $tahun_ajaran)
    {
        $tahun_ajaran->delete();

        return redirect()->route('tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil dihapus.');
    }

    /**
     * Activate a specific tahun ajaran.
     */
    public function activate($id)
    {
        DB::beginTransaction();
        
        try {
            // Reset semua ke non-aktif (gunakan 0 untuk false)
            DB::table('tahun_ajaran')->update(['is_active' => 0]);
            
            // Aktifkan tahun ajaran terpilih (gunakan 1 untuk true)
            DB::table('tahun_ajaran')
                ->where('id', $id)
                ->update(['is_active' => 1]);
            
            DB::commit();
            
            return redirect()->route('tahun-ajaran.index')->with('success', 'Tahun ajaran berhasil diaktifkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('tahun-ajaran.index')->with('error', 'Gagal mengaktifkan tahun ajaran: ' . $e->getMessage());
        }
    }
}

