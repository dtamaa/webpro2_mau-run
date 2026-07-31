<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $events = App\Models\Event::where('status', 'published')->latest()->get();
    return view('welcome', compact('events'));
});

Route::get('/register/peserta', [ProfileController::class, 'registerPesertaForm'])->name('register.peserta');
Route::post('/register/peserta', [ProfileController::class, 'registerPeserta'])->name('register.peserta.store');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil.index');
    Route::put('/profil', [ProfileController::class, 'updateProfile'])->name('profil.update');

    Route::post('/events/{event}/daftar', [EventController::class, 'daftar'])->name('events.daftar');
    Route::get('/events/{event}/konfirmasi/{participant}', [EventController::class, 'konfirmasi'])->name('events.konfirmasi');
    Route::post('/events/{event}/bayar/{participant}', [EventController::class, 'bayar'])->name('events.bayar');
    Route::get('/daftar-saya', [EventController::class, 'daftarSaya'])->name('events.daftarSaya');
    Route::post('/daftar-saya/{participant}/batal', [EventController::class, 'batalkanPendaftaran'])->name('events.batalkan');

    Route::middleware('admin')->group(function () {
        Route::resource('events', EventController::class)->except(['show']);
        Route::get('/events/{event}/participants', [EventController::class, 'participants'])->name('events.participants');
        Route::delete('/participants/{participant}', [EventController::class, 'participantDestroy'])->name('participants.destroy');
        Route::post('/participants/{participant}/bayar', [EventController::class, 'participantToggleBayar'])->name('participants.toggleBayar');
        Route::get('/semua-peserta', [EventController::class, 'allParticipants'])->name('events.semuaPeserta');
    });
});

Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');

require __DIR__.'/auth.php';
