<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('agenda', function (Blueprint $table) {
            // Hapus foreign key lama terlebih dahulu (jika ada)
            if (Schema::hasColumn('agenda', 'kodeguru')) {
                try {
                    $table->dropForeign(['kodeguru']);
                } catch (\Exception $e) {
                    // Foreign key mungkin sudah tidak ada
                }
            }
        });

        Schema::table('agenda', function (Blueprint $table) {
            // Hapus kolom lama (jika ada)
            $columnsToDrop = [];
            if (Schema::hasColumn('agenda', 'kodeguru')) $columnsToDrop[] = 'kodeguru';
            if (Schema::hasColumn('agenda', 'kodemapel')) $columnsToDrop[] = 'kodemapel';
            if (Schema::hasColumn('agenda', 'kelas')) $columnsToDrop[] = 'kelas';
            if (Schema::hasColumn('agenda', 'waktu')) $columnsToDrop[] = 'waktu';
            if (Schema::hasColumn('agenda', 'jumlahsiswa')) $columnsToDrop[] = 'jumlahsiswa';
            if (Schema::hasColumn('agenda', 'tidakhadir')) $columnsToDrop[] = 'tidakhadir';
            
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });

        Schema::table('agenda', function (Blueprint $table) {
            // Tambahkan kolom baru: schedule_id (Foreign Key)
            if (!Schema::hasColumn('agenda', 'schedule_id')) {
                $table->unsignedBigInteger('schedule_id')->nullable()->after('kodeagenda');
            }
        });

        // Skip foreign key untuk sementara - akan ditambahkan manual jika diperlukan
        // Foreign key bisa ditambahkan setelah memastikan semua data valid

        Schema::table('agenda', function (Blueprint $table) {
            // Tambahkan kolom inputan Jurnal
            if (!Schema::hasColumn('agenda', 'foto_kegiatan')) {
                $table->string('foto_kegiatan', 500)->nullable()->after('photo');
            }
            if (!Schema::hasColumn('agenda', 'status_validasi')) {
                $table->enum('status_validasi', ['pending', 'diterima', 'ditolak'])->default('pending')->after('foto_kegiatan');
            }
            
            // Tambahkan kolom Absensi Siswa (Rekap)
            if (!Schema::hasColumn('agenda', 'jumlah_hadir')) {
                $table->integer('jumlah_hadir')->default(0)->after('status_validasi');
            }
            if (!Schema::hasColumn('agenda', 'jumlah_sakit')) {
                $table->integer('jumlah_sakit')->default(0)->after('jumlah_hadir');
            }
            if (!Schema::hasColumn('agenda', 'jumlah_izin')) {
                $table->integer('jumlah_izin')->default(0)->after('jumlah_sakit');
            }
            if (!Schema::hasColumn('agenda', 'jumlah_alpha')) {
                $table->integer('jumlah_alpha')->default(0)->after('jumlah_izin');
            }
            if (!Schema::hasColumn('agenda', 'keterangan_absensi')) {
                $table->text('keterangan_absensi')->nullable()->after('jumlah_alpha');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agenda', function (Blueprint $table) {
            // Hapus foreign key schedule_id
            $table->dropForeign(['schedule_id']);
            
            // Hapus kolom baru
            $table->dropColumn([
                'schedule_id',
                'foto_kegiatan',
                'status_validasi',
                'jumlah_hadir',
                'jumlah_sakit',
                'jumlah_izin',
                'jumlah_alpha',
                'keterangan_absensi'
            ]);
            
            // Kembalikan kolom lama (jika diperlukan untuk rollback)
            $table->string('kodeguru', 25)->after('kodeagenda');
            $table->string('kodemapel', 100)->after('kodeguru');
            $table->string('kelas', 15)->after('kodemapel');
            $table->string('waktu', 200)->after('tanggal');
            $table->string('jumlahsiswa', 3)->after('materi');
            $table->string('tidakhadir', 500)->default('')->after('jumlahsiswa');
            
            // Tambahkan kembali foreign key kodeguru
            $table->foreign('kodeguru')->references('kodeguru')->on('guru')->onDelete('restrict');
        });
    }
};
