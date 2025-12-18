<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Guru;
use App\Models\Mapel;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $activeYear = TahunAjaran::where('is_active', 1)->first();
        
        $schedules = Schedule::with(['guru', 'mapel', 'kelas', 'tahunAjaran'])
            ->when($activeYear, function ($query) use ($activeYear) {
                return $query->where('tahun_ajaran_id', $activeYear->id);
            }, function ($query) {
                return $query->whereRaw('1 = 0');
            })
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->paginate(15);

        return view('admin.schedule.index', compact('schedules', 'activeYear'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $gurus = Guru::where('user_role_id', 2)->orderBy('nama')->get();
        $mapels = Mapel::orderBy('namamapel')->get();
        $kelas = Kelas::orderBy('kelas')->get();
        $activeYear = TahunAjaran::where('is_active', 1)->first();

        if (!$activeYear) {
            return redirect()->route('schedule.index')
                ->with('error', 'Tidak ada tahun ajaran aktif. Silakan aktifkan tahun ajaran terlebih dahulu.');
        }

        return view('admin.schedule.create', compact('gurus', 'mapels', 'kelas', 'activeYear'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $activeYear = TahunAjaran::where('is_active', 1)->first();

        if (!$activeYear) {
            return redirect()->route('schedule.index')
                ->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $validated = $request->validate([
            'user_id' => ['required', 'string', 'exists:guru,kodeguru'],
            'mapel_id' => ['required', 'integer', 'exists:mapel,kodemapel'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id_kelas'],
            'hari' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ]);

        // Validasi bentrok jadwal: Guru yang sama di jam yang sama
        $jamMulai = Carbon::createFromFormat('H:i', $validated['jam_mulai']);
        $jamSelesai = Carbon::createFromFormat('H:i', $validated['jam_selesai']);

        $conflictingSchedule = Schedule::where('user_id', $validated['user_id'])
            ->where('hari', $validated['hari'])
            ->where('tahun_ajaran_id', $activeYear->id)
            ->where(function ($query) use ($jamMulai, $jamSelesai) {
                $query->where(function ($q) use ($jamMulai, $jamSelesai) {
                    // Cek apakah jam baru overlap dengan jadwal yang sudah ada
                    $q->where('jam_mulai', '<', $jamSelesai->format('H:i:s'))
                      ->where('jam_selesai', '>', $jamMulai->format('H:i:s'));
                });
            })
            ->first();

        if ($conflictingSchedule) {
            return back()->withInput()->with('error', 
                'Guru ini sudah memiliki jadwal pada hari dan jam yang sama. Silakan pilih waktu lain.');
        }

        // Validasi bentrok: Kelas yang sama di jam yang sama (opsional, bisa dihapus jika diizinkan)
        $conflictingKelas = Schedule::where('kelas_id', $validated['kelas_id'])
            ->where('hari', $validated['hari'])
            ->where('tahun_ajaran_id', $activeYear->id)
            ->where(function ($query) use ($jamMulai, $jamSelesai) {
                $query->where(function ($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<', $jamSelesai->format('H:i:s'))
                      ->where('jam_selesai', '>', $jamMulai->format('H:i:s'));
                });
            })
            ->first();

        if ($conflictingKelas) {
            return back()->withInput()->with('error', 
                'Kelas ini sudah memiliki jadwal pada hari dan jam yang sama. Silakan pilih waktu lain.');
        }

        Schedule::create([
            'user_id' => $validated['user_id'],
            'mapel_id' => $validated['mapel_id'],
            'kelas_id' => $validated['kelas_id'],
            'hari' => $validated['hari'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'tahun_ajaran_id' => $activeYear->id,
        ]);

        return redirect()->route('schedule.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $schedule = Schedule::with(['guru', 'mapel', 'kelas', 'tahunAjaran', 'agendas'])->findOrFail($id);
        return view('admin.schedule.show', compact('schedule'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $schedule = Schedule::findOrFail($id);
        $gurus = Guru::where('user_role_id', 2)->orderBy('nama')->get();
        $mapels = Mapel::orderBy('namamapel')->get();
        $kelas = Kelas::orderBy('kelas')->get();
        $activeYear = TahunAjaran::where('is_active', 1)->first();

        return view('admin.schedule.edit', compact('schedule', 'gurus', 'mapels', 'kelas', 'activeYear'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $schedule = Schedule::findOrFail($id);
        $activeYear = TahunAjaran::where('is_active', 1)->first();

        $validated = $request->validate([
            'user_id' => ['required', 'string', 'exists:guru,kodeguru'],
            'mapel_id' => ['required', 'integer', 'exists:mapel,kodemapel'],
            'kelas_id' => ['required', 'integer', 'exists:kelas,id_kelas'],
            'hari' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
        ]);

        // Validasi bentrok jadwal (exclude current schedule)
        $jamMulai = Carbon::createFromFormat('H:i', $validated['jam_mulai']);
        $jamSelesai = Carbon::createFromFormat('H:i', $validated['jam_selesai']);

        $conflictingSchedule = Schedule::where('user_id', $validated['user_id'])
            ->where('hari', $validated['hari'])
            ->where('tahun_ajaran_id', $activeYear->id)
            ->where('id', '!=', $id)
            ->where(function ($query) use ($jamMulai, $jamSelesai) {
                $query->where(function ($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<', $jamSelesai->format('H:i:s'))
                      ->where('jam_selesai', '>', $jamMulai->format('H:i:s'));
                });
            })
            ->first();

        if ($conflictingSchedule) {
            return back()->withInput()->with('error', 
                'Guru ini sudah memiliki jadwal pada hari dan jam yang sama. Silakan pilih waktu lain.');
        }

        $conflictingKelas = Schedule::where('kelas_id', $validated['kelas_id'])
            ->where('hari', $validated['hari'])
            ->where('tahun_ajaran_id', $activeYear->id)
            ->where('id', '!=', $id)
            ->where(function ($query) use ($jamMulai, $jamSelesai) {
                $query->where(function ($q) use ($jamMulai, $jamSelesai) {
                    $q->where('jam_mulai', '<', $jamSelesai->format('H:i:s'))
                      ->where('jam_selesai', '>', $jamMulai->format('H:i:s'));
                });
            })
            ->first();

        if ($conflictingKelas) {
            return back()->withInput()->with('error', 
                'Kelas ini sudah memiliki jadwal pada hari dan jam yang sama. Silakan pilih waktu lain.');
        }

        $schedule->update($validated);

        return redirect()->route('schedule.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $schedule = Schedule::findOrFail($id);
        
        // Cek apakah ada agenda yang menggunakan schedule ini
        if ($schedule->agendas()->count() > 0) {
            return redirect()->route('schedule.index')
                ->with('error', 'Jadwal tidak dapat dihapus karena sudah digunakan dalam jurnal mengajar.');
        }

        $schedule->delete();

        return redirect()->route('schedule.index')->with('success', 'Jadwal berhasil dihapus.');
    }
}
