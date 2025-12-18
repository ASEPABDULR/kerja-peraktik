<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AgendaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kodeGuru = Auth::user()->kodeguru ?? session('guru_kode');
        $activeYear = TahunAjaran::where('is_active', 1)->first();

        $agendas = Agenda::with(['schedule.mapel', 'schedule.kelas'])
            ->whereHas('schedule', function ($query) use ($kodeGuru) {
                $query->where('user_id', $kodeGuru);
            })
            ->when($activeYear, function ($query) use ($activeYear) {
                return $query->where('tahun_ajaran_id', $activeYear->id);
            }, function ($query) {
                return $query->whereRaw('1 = 0');
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('guru.agenda.index', compact('agendas', 'activeYear'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $kodeGuru = Auth::user()->kodeguru ?? session('guru_kode');
        $activeYear = TahunAjaran::where('is_active', 1)->first();

        if (!$activeYear) {
            return view('guru.agenda.create', [
                'schedulesToday' => collect(),
                'agendasToday' => collect(),
                'hariIni' => Carbon::now()->locale('id')->isoFormat('dddd'),
                'activeYear' => null,
                'schedule' => null,
            ])->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $scheduleId = $request->get('schedule_id');
        $hariIni = ucfirst(strtolower(Carbon::now()->locale('id')->isoFormat('dddd')));

        $schedulesToday = \App\Models\Schedule::with(['mapel', 'kelas'])
            ->where('user_id', $kodeGuru)
            ->where('hari', $hariIni)
            ->where('tahun_ajaran_id', $activeYear->id)
            ->orderBy('jam_mulai')
            ->get();

        $agendasToday = Agenda::with(['schedule.mapel', 'schedule.kelas'])
            ->whereHas('schedule', function ($query) use ($kodeGuru) {
                $query->where('user_id', $kodeGuru);
            })
            ->where('tanggal', Carbon::today())
            ->get()
            ->keyBy('schedule_id');

        $schedule = null;
        if ($scheduleId) {
            $schedule = \App\Models\Schedule::with(['mapel', 'kelas', 'guru'])
                ->where('id', $scheduleId)
                ->where('user_id', $kodeGuru)
                ->where('tahun_ajaran_id', $activeYear->id)
                ->firstOrFail();

            $existingAgenda = Agenda::where('schedule_id', $scheduleId)
                ->where('tanggal', Carbon::today())
                ->first();

            if ($existingAgenda) {
                return redirect()->route('guru.agenda.create')
                    ->with('error', 'Jurnal untuk jadwal ini sudah dibuat hari ini.');
            }
        }

        return view('guru.agenda.create', compact('schedulesToday', 'agendasToday', 'hariIni', 'activeYear', 'schedule'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $kodeGuru = Auth::user()->kodeguru ?? session('guru_kode');
        $activeYear = TahunAjaran::where('is_active', true)->first();

        if (!$activeYear) {
            return redirect()->route('guru.agenda.index')
                ->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $validated = $request->validate([
            'schedule_id' => ['required', 'integer', 'exists:schedules,id'],
            'tanggal' => ['required', 'date'],
            'materi' => ['required', 'string'],
            'foto_kegiatan' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'jumlah_hadir' => ['required', 'integer', 'min:0'],
            'jumlah_sakit' => ['required', 'integer', 'min:0'],
            'jumlah_izin' => ['required', 'integer', 'min:0'],
            'jumlah_alpha' => ['required', 'integer', 'min:0'],
            'keterangan_absensi' => ['nullable', 'string'],
        ]);

        // Verifikasi bahwa schedule milik guru yang login
        $schedule = \App\Models\Schedule::where('id', $validated['schedule_id'])
            ->where('user_id', $kodeGuru)
            ->where('tahun_ajaran_id', $activeYear->id)
            ->firstOrFail();

        // Cek apakah sudah ada agenda untuk jadwal ini pada tanggal yang sama
        $existingAgenda = Agenda::where('schedule_id', $validated['schedule_id'])
            ->where('tanggal', $validated['tanggal'])
            ->first();

        if ($existingAgenda) {
            return back()->withInput()->with('error', 'Jurnal untuk jadwal ini pada tanggal tersebut sudah dibuat.');
        }

        // Upload foto
        $photoPath = null;
        if ($request->hasFile('foto_kegiatan')) {
            $file = $request->file('foto_kegiatan');
            $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('uploads/agenda');
            if (!is_dir($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }
            $file->move($destinationPath, $fileName);
            $photoPath = 'uploads/agenda/' . $fileName;
        }

        Agenda::create([
            'schedule_id' => $validated['schedule_id'],
            'tanggal' => $validated['tanggal'],
            'materi' => $validated['materi'],
            'photo' => $photoPath ?? '', // Keep for backward compatibility
            'foto_kegiatan' => $photoPath ?? '',
            'status_validasi' => 'pending',
            'jumlah_hadir' => $validated['jumlah_hadir'],
            'jumlah_sakit' => $validated['jumlah_sakit'],
            'jumlah_izin' => $validated['jumlah_izin'],
            'jumlah_alpha' => $validated['jumlah_alpha'],
            'keterangan_absensi' => $validated['keterangan_absensi'] ?? null,
            'tahun_ajaran_id' => $activeYear->id,
        ]);

        return redirect()->route('guru.agenda.index')->with('success', 'Jurnal mengajar berhasil disimpan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kodeGuru = Auth::user()->kodeguru ?? session('guru_kode');
        $agenda = Agenda::with('schedule')
            ->where('kodeagenda', $id)
            ->whereHas('schedule', function ($query) use ($kodeGuru) {
                $query->where('user_id', $kodeGuru);
            })
            ->firstOrFail();

        // Hapus foto jika ada
        if (!empty($agenda->photo)) {
            $photoFullPath = public_path($agenda->photo);
            if (file_exists($photoFullPath)) {
                @unlink($photoFullPath);
            }
        }

        if (!empty($agenda->foto_kegiatan)) {
            $fotoFullPath = public_path($agenda->foto_kegiatan);
            if (file_exists($fotoFullPath)) {
                @unlink($fotoFullPath);
            }
        }

        $agenda->delete();

        return redirect()->route('guru.agenda.index')->with('success', 'Jurnal mengajar berhasil dihapus.');
    }

    /**
     * Export agenda to PDF for the logged-in guru.
     */
    public function exportPdf()
    {
        $kodeGuru = Auth::user()->kodeguru ?? session('guru_kode');
        $activeYear = TahunAjaran::where('is_active', 1)->first();

        if (!$activeYear) {
            return redirect()->route('guru.agenda.index')
                ->with('error', 'Tidak ada tahun ajaran aktif. Silakan aktifkan tahun ajaran terlebih dahulu.');
        }

        $agendas = Agenda::with(['schedule.mapel', 'schedule.kelas'])
            ->whereHas('schedule', function ($query) use ($kodeGuru) {
                $query->where('user_id', $kodeGuru);
            })
            ->where('tahun_ajaran_id', $activeYear->id)
            ->orderByDesc('tanggal')
            ->orderByDesc('created_at')
            ->get();

        $pdf = Pdf::loadView('guru.agenda.pdf', compact('agendas'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('Laporan_Jurnal_Saya.pdf');
    }
}


