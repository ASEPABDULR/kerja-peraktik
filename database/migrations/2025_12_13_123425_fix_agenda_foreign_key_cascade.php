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
        Schema::table('agenda', function (Blueprint $table) {
            // Drop foreign key lama
            $table->dropForeign(['kodeguru']);
            
            // Buat foreign key baru dengan cascade
            $table->foreign('kodeguru')
                ->references('kodeguru')
                ->on('guru')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agenda', function (Blueprint $table) {
            // Drop foreign key cascade
            $table->dropForeign(['kodeguru']);
            
            // Kembalikan ke settingan awal (restrict)
            $table->foreign('kodeguru')
                ->references('kodeguru')
                ->on('guru')
                ->onDelete('restrict');
        });
    }
};
