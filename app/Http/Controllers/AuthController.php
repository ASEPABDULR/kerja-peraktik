<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    /**
     * Display the login form.
     */
    public function index()
    {
        // Redirect to dashboard if already logged in
        if (Session::has('guru_logged_in')) {
            $guru = Guru::find(Session::get('guru_kode'));
            if ($guru) {
                if ($guru->isAdmin()) {
                    return redirect()->route('admin.dashboard');
                } else {
                    return redirect()->route('guru.dashboard');
                }
            }
        }

        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'kodeguru' => 'required|string',
            'password' => 'required|string',
        ]);

        // Find guru by kodeguru
        $guru = Guru::where('kodeguru', $request->kodeguru)->first();

        // Check if guru exists and password matches
        if (!$guru || !Hash::check($request->password, $guru->password)) {
            return back()->withErrors([
                'kodeguru' => 'Kode Guru atau Password salah.',
            ])->withInput($request->only('kodeguru'));
        }

        // Set session
        Session::put('guru_logged_in', true);
        Session::put('guru_kode', $guru->kodeguru);
        Session::put('guru_nama', $guru->nama);
        Session::put('guru_role_id', $guru->user_role_id);

        // Redirect based on role
        if ($guru->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('guru.dashboard');
        }
    }

    /**
     * Handle logout request.
     */
    public function logout()
    {
        Session::flush();
        return redirect()->route('login')->with('success', 'Anda telah berhasil logout.');
    }
}

