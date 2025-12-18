<?php

namespace App\Http\Controllers;

use App\Models\Agenda;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function dashboard()
    {
        // Get statistics
        $totalGuru = Guru::count();
        $totalAgenda = Agenda::count();
        $totalMapel = Mapel::count();
        $totalKelas = Kelas::count();

        // Get latest 5 agendas with schedule relation (only those with schedule_id)
        $agendaTerbaru = Agenda::with(['schedule.guru', 'schedule.mapel', 'schedule.kelas'])
            ->whereNotNull('schedule_id')
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', [
            'totalGuru' => $totalGuru,
            'totalAgenda' => $totalAgenda,
            'totalMapel' => $totalMapel,
            'totalKelas' => $totalKelas,
            'agendaTerbaru' => $agendaTerbaru,
        ]);
    }
}

