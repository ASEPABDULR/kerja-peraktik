<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminAgendaController extends Controller
{
    /**
     * Display a listing of the agendas.
     */
    public function index()
    {
        // Cari Tahun Ajaran yang sedang aktif
        $activeYear = TahunAjaran::where('is_active', 1)->first();

        // JIKA ADA Tahun Aktif
        if ($activeYear) {
            // Ambil data agenda HANYA yang tahun_ajaran_id-nya sama dengan ID tahun aktif
            // Urutkan dari yang terbaru (latest)
            // Sertakan relasi yang dibutuhkan (schedule dengan guru, mapel, kelas) agar query efisien
            // Hanya ambil agenda yang punya schedule_id (data baru)
            $agendas = Agenda::with(['schedule.guru', 'schedule.mapel', 'schedule.kelas'])
                ->where('tahun_ajaran_id', $activeYear->id)
                ->whereNotNull('schedule_id')
                ->latest()
                ->paginate(10);
        } else {
            // JIKA TIDAK ADA Tahun Aktif
            // Variable $agendas diisi dengan koleksi kosong
            $agendas = new LengthAwarePaginator(
                collect(), // Koleksi kosong
                0, // Total items
                10, // Items per page
                1, // Current page
                ['path' => request()->url(), 'query' => request()->query()] // Options
            );
        }

        return view('admin.agenda.index', compact('agendas'));
    }

    /**
     * Remove the specified agenda from storage.
     */
    public function destroy(string $id)
    {
        $agenda = Agenda::findOrFail($id);
        $agenda->delete();

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil dihapus.');
    }

    /**
     * Export all agendas to PDF.
     */
    public function exportPdf()
    {
        $activeYear = TahunAjaran::where('is_active', 1)->first();

        if (!$activeYear) {
            return redirect()->route('admin.agenda.index')
                ->with('error', 'Tidak ada tahun ajaran aktif. Silakan aktifkan tahun ajaran terlebih dahulu.');
        }

        $agendas = Agenda::with(['schedule.guru', 'schedule.mapel', 'schedule.kelas'])
            ->where('tahun_ajaran_id', $activeYear->id)
            ->whereNotNull('schedule_id')
            ->orderBy('agenda.tanggal', 'DESC')
            ->get()
            ->sortBy(function($agenda) {
                return $agenda->schedule ? ($agenda->schedule->kelas->kelas ?? '') : '';
            })
            ->values();

        $pdf = Pdf::loadView('admin.agenda.pdf', compact('agendas'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Rekap_Jurnal_Semua_Guru.pdf');
    }

    /**
     * Placeholder show to avoid resource route calling undefined show.
     */
    public function show($id)
    {
        return redirect()->back();
    }
}


