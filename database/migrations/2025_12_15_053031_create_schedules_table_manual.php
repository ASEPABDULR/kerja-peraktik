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
        // Cek apakah tabel sudah ada
        $tableExists = DB::select("SHOW TABLES LIKE 'schedules'");
        
        if (empty($tableExists)) {
            // Buat tabel menggunakan raw SQL untuk menghindari masalah
            DB::statement("
                CREATE TABLE `schedules` (
                    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                    `user_id` VARCHAR(25) NOT NULL,
                    `mapel_id` BIGINT UNSIGNED NOT NULL,
                    `kelas_id` BIGINT UNSIGNED NOT NULL,
                    `hari` ENUM('Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu') NOT NULL,
                    `jam_mulai` TIME NOT NULL,
                    `jam_selesai` TIME NOT NULL,
                    `tahun_ajaran_id` BIGINT UNSIGNED NOT NULL,
                    `created_at` TIMESTAMP NULL,
                    `updated_at` TIMESTAMP NULL,
                    INDEX `schedules_user_id_index` (`user_id`),
                    INDEX `schedules_mapel_id_index` (`mapel_id`),
                    INDEX `schedules_kelas_id_index` (`kelas_id`),
                    INDEX `schedules_tahun_ajaran_id_index` (`tahun_ajaran_id`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            
            // Tambahkan foreign key constraints setelah tabel dibuat
            try {
                DB::statement("ALTER TABLE `schedules` ADD CONSTRAINT `schedules_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `guru` (`kodeguru`) ON DELETE CASCADE");
            } catch (\Exception $e) {
                // Skip jika error
            }
            
            try {
                DB::statement("ALTER TABLE `schedules` ADD CONSTRAINT `schedules_mapel_id_foreign` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`kodemapel`) ON DELETE CASCADE");
            } catch (\Exception $e) {
                // Skip jika error
            }
            
            try {
                DB::statement("ALTER TABLE `schedules` ADD CONSTRAINT `schedules_kelas_id_foreign` FOREIGN KEY (`kelas_id`) REFERENCES `kelas` (`id_kelas`) ON DELETE CASCADE");
            } catch (\Exception $e) {
                // Skip jika error
            }
            
            try {
                DB::statement("ALTER TABLE `schedules` ADD CONSTRAINT `schedules_tahun_ajaran_id_foreign` FOREIGN KEY (`tahun_ajaran_id`) REFERENCES `tahun_ajaran` (`id`) ON DELETE CASCADE");
            } catch (\Exception $e) {
                // Skip jika error
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
