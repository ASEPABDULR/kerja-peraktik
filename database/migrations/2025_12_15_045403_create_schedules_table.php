<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::dropIfExists('schedules'); // Hapus dulu jika ada (untuk fresh start)
        
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->string('user_id', 25); // kodeguru
            $table->unsignedBigInteger('mapel_id'); // kodemapel
            $table->unsignedBigInteger('kelas_id'); // id_kelas
            $table->enum('hari', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']);
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->unsignedBigInteger('tahun_ajaran_id');
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('user_id')->references('kodeguru')->on('guru')->onDelete('cascade');
            $table->foreign('mapel_id')->references('kodemapel')->on('mapel')->onDelete('cascade');
            $table->foreign('kelas_id')->references('id_kelas')->on('kelas')->onDelete('cascade');
            $table->foreign('tahun_ajaran_id')->references('id')->on('tahun_ajaran')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
