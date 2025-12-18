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
        Schema::create('agenda', function (Blueprint $table) {
            $table->id('kodeagenda');
            $table->date('tanggal');
            $table->string('waktu', 200);
            $table->string('kodeguru', 25);
            $table->string('kodemapel', 100);
            $table->string('kelas', 15);
            $table->text('materi');
            $table->string('jumlahsiswa', 3);
            $table->string('tidakhadir', 500)->default('');
            $table->string('photo', 500)->default('');
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('kodeguru')->references('kodeguru')->on('guru')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('agenda');
    }
};

