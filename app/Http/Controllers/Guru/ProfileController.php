<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * Display the profile edit form.
     */
    public function index()
    {
        $kodeGuru = session('guru_kode');
        $guru = Guru::findOrFail($kodeGuru);

        return view('guru.profile', compact('guru'));
    }

    /**
     * Update the profile.
     */
    public function update(Request $request)
    {
        $kodeGuru = session('guru_kode');
        $guru = Guru::findOrFail($kodeGuru);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:40'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        // Update Nama
        $guru->nama = $validated['name'];

        // Update Foto
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika bukan default
            if (!empty($guru->photo) && $guru->photo !== 'default.jpg') {
                $oldPhotoPath = public_path($guru->photo);
                if (File::exists($oldPhotoPath)) {
                    File::delete($oldPhotoPath);
                }
            }

            // Upload foto baru
            $file = $request->file('foto');
            $fileName = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('img/profile');
            
            // Buat folder jika belum ada
            if (!is_dir($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $file->move($destinationPath, $fileName);
            $guru->photo = 'img/profile/' . $fileName;
        }

        $guru->save();

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }
}

