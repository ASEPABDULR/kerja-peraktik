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
        Schema::create('guru', function (Blueprint $table) {
            $table->string('kodeguru', 25)->primary();
            $table->string('password', 255)->nullable();
            $table->string('nama', 40);
            $table->string('tempatlahir', 40);
            $table->date('tanggallahir');
            $table->string('alamat', 45);
            $table->string('email', 255);
            $table->string('nohp', 15);
            $table->string('photo', 500)->default('');
            $table->string('nip', 35);
            $table->string('login_session_key', 255)->nullable();
            $table->string('email_status', 255)->nullable();
            $table->dateTime('password_expire_date')->nullable()->default('2021-08-16 00:00:00');
            $table->string('password_reset_key', 255)->nullable();
            $table->unsignedBigInteger('user_role_id');
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('user_role_id')->references('role_id')->on('roles')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guru');
    }
};

