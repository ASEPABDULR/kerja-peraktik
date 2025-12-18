<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Guru;
use App\Models\Schedule;
use App\Models\TahunAjaran;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    /**
     * Display the guru dashboard.
     */
    public function dashboard()
    {
        $kodeGuru = session('guru_kode');
        $activeYear = TahunAjaran::where('is_active', 1)->first();

        $hariIni = ucfirst(strtolower(Carbon::now()->locale('id')->isoFormat('dddd')));

        // Jadwal hari ini
        $schedulesToday = Schedule::with(['mapel', 'kelas'])
            ->where('user_id', $kodeGuru)
            ->where('hari', $hariIni)
            ->when($activeYear, fn($q) => $q->where('tahun_ajaran_id', $activeYear->id))
            ->orderBy('jam_mulai')
            ->get();

        // Agenda yang sudah diisi hari ini
        $agendasToday = Agenda::whereDate('tanggal', Carbon::today())
            ->whereHas('schedule', function ($q) use ($kodeGuru, $activeYear) {
                $q->where('user_id', $kodeGuru);
                if ($activeYear) {
                    $q->where('tahun_ajaran_id', $activeYear->id);
                }
            })
            ->get()
            ->keyBy('schedule_id');

        // Statistik
        $totalJadwalHariIni = $schedulesToday->count();
        $jurnalSudahDiisi = $agendasToday->count();
        $jurnalBelumDiisi = max($totalJadwalHariIni - $jurnalSudahDiisi, 0);

        // Tandai jadwal dengan status agenda
        $jadwalHariIni = $schedulesToday->map(function ($schedule) use ($agendasToday) {
            $schedule->agenda_hari_ini = $agendasToday->get($schedule->id);
            return $schedule;
        });

        return view('guru.dashboard', [
            'jadwalHariIni' => $jadwalHariIni,
            'totalJadwalHariIni' => $totalJadwalHariIni,
            'jurnalSudahDiisi' => $jurnalSudahDiisi,
            'jurnalBelumDiisi' => $jurnalBelumDiisi,
            'hariIni' => $hariIni,
        ]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gurus = Guru::orderBy('nama')->paginate(10);

        return view('admin.guru.index', compact('gurus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.guru.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kodeguru' => ['required', 'string', 'max:25', 'unique:guru,kodeguru'],
            'nama' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:255', 'unique:guru,email'],
            'nohp' => ['required', 'string', 'max:15'],
            'tempatlahir' => ['required', 'string', 'max:40'],
            'tanggallahir' => ['required', 'date'],
            'alamat' => ['required', 'string', 'max:45'],
            'nip' => ['required', 'string', 'max:35'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        Guru::create([
            'kodeguru' => $validated['kodeguru'],
            'password' => Hash::make($validated['password']),
            'nama' => $validated['nama'],
            'tempatlahir' => $validated['tempatlahir'],
            'tanggallahir' => $validated['tanggallahir'],
            'alamat' => $validated['alamat'],
            'email' => $validated['email'],
            'nohp' => $validated['nohp'],
            'photo' => '',
            'nip' => $validated['nip'],
            'login_session_key' => null,
            'email_status' => null,
            'password_expire_date' => null,
            'password_reset_key' => null,
            'user_role_id' => 2,
        ]);

        return redirect()->route('guru.index')->with('success', 'Guru berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $kodeguru)
    {
        $guru = Guru::findOrFail($kodeguru);
        return view('admin.guru.edit', compact('guru'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $kodeguru)
    {
        $guru = Guru::findOrFail($kodeguru);

        $validated = $request->validate([
            'kodeguru' => ['required', 'string', 'max:25', Rule::unique('guru', 'kodeguru')->ignore($guru->kodeguru, 'kodeguru')],
            'nama' => ['required', 'string', 'max:40'],
            'email' => ['required', 'email', 'max:255', Rule::unique('guru', 'email')->ignore($guru->kodeguru, 'kodeguru')],
            'nohp' => ['required', 'string', 'max:15'],
            'tempatlahir' => ['required', 'string', 'max:40'],
            'tanggallahir' => ['required', 'date'],
            'alamat' => ['required', 'string', 'max:45'],
            'nip' => ['required', 'string', 'max:35'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        // Gunakan DB transaction untuk memastikan konsistensi data
        DB::beginTransaction();
        try {
            $oldKodeguru = $guru->kodeguru;
            $newKodeguru = $validated['kodeguru'];
            
            // Jika kodeguru berubah, update menggunakan DB facade (karena primary key)
            if ($oldKodeguru !== $newKodeguru) {
                // Update primary key menggunakan DB facade
                // Foreign key cascade akan otomatis update kodeguru di tabel agenda
                DB::table('guru')
                    ->where('kodeguru', $oldKodeguru)
                    ->update(['kodeguru' => $newKodeguru]);
                
                // Reload model dengan kodeguru baru
                $guru = Guru::findOrFail($newKodeguru);
            }
            
            // Update field lainnya
            $guru->nama = $validated['nama'];
            $guru->email = $validated['email'];
            $guru->nohp = $validated['nohp'];
            $guru->tempatlahir = $validated['tempatlahir'];
            $guru->tanggallahir = $validated['tanggallahir'];
            $guru->alamat = $validated['alamat'];
            $guru->nip = $validated['nip'];
            
            if (!empty($validated['password'])) {
                $guru->password = Hash::make($validated['password']);
            }
            
            $guru->save();
            
            DB::commit();
            
            return redirect()->route('guru.index')->with('success', 'Guru berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Gagal memperbarui data guru: ' . $e->getMessage()]);
        }
    }

    /**
     * Show profile of logged-in guru.
     */
    public function profile()
    {
        $kodeGuru = Auth::user()->kodeguru ?? session('guru_kode');
        $guru = Guru::findOrFail($kodeGuru);

        return view('guru.profile', compact('guru'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $kodeguru)
    {
        $guru = Guru::findOrFail($kodeguru);
        $guru->delete();

        return redirect()->route('guru.index')->with('success', 'Guru berhasil dihapus.');
    }

    /**
     * Placeholder show to avoid resource route errors.
     */
    public function show($id)
    {
        return redirect()->back();
    }
}
