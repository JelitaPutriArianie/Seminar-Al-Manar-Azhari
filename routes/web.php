<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SeminarController;
use App\Models\Seminar;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $seminars = Seminar::withCount('registrations')->latest()->get();
    return view('landing', compact('seminars'));
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/seminars', [SeminarController::class, 'index'])->name('seminars.index');
    Route::post('/seminars', [SeminarController::class, 'store'])->name('seminars.store');
    Route::get('/seminars/{seminar}/edit', [SeminarController::class, 'edit'])->name('seminars.edit');
    Route::put('/seminars/{seminar}', [SeminarController::class, 'update'])->name('seminars.update');
    Route::delete('/seminars/{seminar}', [SeminarController::class, 'destroy'])->name('seminars.destroy');
    Route::post('/seminars/{seminar}/register', [SeminarController::class, 'register'])->name('seminars.register');
    Route::get('/seminars/{seminar}/peserta', [SeminarController::class, 'peserta'])->name('seminars.peserta');
    Route::patch('/registrations/{registration}/hadir', [SeminarController::class, 'tandaiHadir'])->name('registrations.hadir');
    Route::get('/registrations/{registration}/sertifikat', [SeminarController::class, 'cetakSertifikat'])->name('registrations.sertifikat');
});