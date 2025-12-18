<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\AdminAgendaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\Guru\ProfileController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes (require authentication)
Route::middleware(['auth.guru', 'role.admin'])
    ->prefix('admin')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/agenda/export-pdf', [AdminAgendaController::class, 'exportPdf'])->name('admin.agenda.export-pdf');
        Route::resource('guru', GuruController::class);
        Route::resource('mapel', MapelController::class);
        Route::resource('kelas', KelasController::class);
        Route::resource('schedule', ScheduleController::class);
        Route::resource('agenda', AdminAgendaController::class)->except(['create', 'store', 'edit', 'update'])->names('admin.agenda');
        Route::resource('tahun-ajaran', TahunAjaranController::class);
        Route::get('/tahun-ajaran/{id}/aktifkan', [TahunAjaranController::class, 'activate'])->name('tahun-ajaran.activate');
    });

Route::middleware(['auth.guru', 'role.guru'])
    ->prefix('guru')
    ->group(function () {
        Route::get('/dashboard', [GuruController::class, 'dashboard'])->name('guru.dashboard');
        Route::get('/agenda/export-pdf', [AgendaController::class, 'exportPdf'])->name('agenda.export-pdf');
        Route::get('/profile', [ProfileController::class, 'index'])->name('guru.profile');
        Route::put('/profile', [ProfileController::class, 'update'])->name('guru.profile.update');
        Route::resource('agenda', AgendaController::class)->names('guru.agenda');
    });
