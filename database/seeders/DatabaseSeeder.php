<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1) Roles (idempotent)
        DB::table('roles')->updateOrInsert(
            ['role_id' => 1],
            ['role_name' => 'Administrator', 'created_at' => now(), 'updated_at' => now()]
        );
        DB::table('roles')->updateOrInsert(
            ['role_id' => 2],
            ['role_name' => 'User', 'created_at' => now(), 'updated_at' => now()]
        );

        // 2) Guru (idempotent)
        DB::table('guru')->updateOrInsert(
            ['kodeguru' => 'ADMIN'],
            [
                'password' => Hash::make('password123'),
                'nama' => 'Administrator',
                'tempatlahir' => 'Jakarta',
                'tanggallahir' => '1990-01-01',
                'alamat' => 'Jl. Administrasi No. 1',
                'email' => 'admin@jurnalmengajar.com',
                'nohp' => '081234567890',
                'photo' => '',
                'nip' => '123456789012345',
                'login_session_key' => null,
                'email_status' => null,
                'password_expire_date' => null,
                'password_reset_key' => null,
                'user_role_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('guru')->updateOrInsert(
            ['kodeguru' => 'GURU001'],
            [
                'password' => Hash::make('password123'),
                'nama' => 'Budi Santoso, S.Pd',
                'tempatlahir' => 'Bandung',
                'tanggallahir' => '1985-05-15',
                'alamat' => 'Jl. Pendidikan No. 10',
                'email' => 'budi.santoso@jurnalmengajar.com',
                'nohp' => '081234567891',
                'photo' => '',
                'nip' => '987654321098765',
                'login_session_key' => null,
                'email_status' => null,
                'password_expire_date' => null,
                'password_reset_key' => null,
                'user_role_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // 3) Mapel (idempotent)
        foreach (['Matematika', 'Bahasa Indonesia', 'Bahasa Inggris', 'IPA', 'IPS'] as $mapel) {
            DB::table('mapel')->updateOrInsert(
                ['namamapel' => $mapel],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        // 4) Kelas (idempotent)
        foreach (['X IPA 1', 'X IPA 2', 'XI IPA 1'] as $kelas) {
            DB::table('kelas')->updateOrInsert(
                ['kelas' => $kelas],
                ['created_at' => now(), 'updated_at' => now()]
            );
        }

        // 5) Agenda seeding dihapus karena struktur agenda sudah berubah (berbasis schedule)
    }
}
