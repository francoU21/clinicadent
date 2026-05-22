<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


// PANEL ADMIN
Route::get('/admin', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'role:admin']);

// PACIENTES
Route::get('/admin/pacientes', [App\Http\Controllers\Admin\PacienteController::class, 'index'])
->middleware(['auth', 'role:admin']);
Route::get('/admin/pacientes/create', [App\Http\Controllers\Admin\PacienteController::class, 'create'])
->middleware(['auth', 'role:admin']);
Route::post('/admin/pacientes', [App\Http\Controllers\Admin\PacienteController::class, 'store'])
->middleware(['auth', 'role:admin']);
Route::get('/admin/pacientes/{id}', [App\Http\Controllers\Admin\PacienteController::class, 'show'])
->middleware(['auth', 'role:admin']);


// ESPECIALIDADES
Route::get('/admin/especialidades', [App\Http\Controllers\Admin\EspecialidadController::class, 'index'])
->middleware(['auth', 'role:admin']);

Route::get('/admin/especialidades/create', [App\Http\Controllers\Admin\EspecialidadController::class, 'create'])
->middleware(['auth', 'role:admin']);

Route::post('/admin/especialidades', [App\Http\Controllers\Admin\EspecialidadController::class, 'store'])
->middleware(['auth', 'role:admin']);

// MEDICOS
Route::get('/admin/medicos', [App\Http\Controllers\Admin\MedicoController::class, 'index'])
->middleware(['auth', 'role:admin']);

Route::get('/admin/medicos/create', [App\Http\Controllers\Admin\MedicoController::class, 'create'])
->middleware(['auth', 'role:admin']);

Route::post('/admin/medicos', [App\Http\Controllers\Admin\MedicoController::class, 'store'])
->middleware(['auth', 'role:admin']);

Route::get('/admin/medicos/{id}', [App\Http\Controllers\Admin\MedicoController::class, 'show'])
->middleware(['auth', 'role:admin']);
// EDITAR MEDICO
Route::get('/admin/medicos/{id}/edit', [App\Http\Controllers\Admin\MedicoController::class, 'edit'])
->middleware(['auth', 'role:admin']);

Route::put('/admin/medicos/{id}', [App\Http\Controllers\Admin\MedicoController::class, 'update'])
->middleware(['auth', 'role:admin']);

// HORARIOS
Route::get('/admin/horarios', [App\Http\Controllers\Admin\HorarioController::class, 'index'])
->middleware(['auth', 'role:admin']);

Route::get('/admin/horarios/create', [App\Http\Controllers\Admin\HorarioController::class, 'create'])
->middleware(['auth', 'role:admin']);

Route::post('/admin/horarios', [App\Http\Controllers\Admin\HorarioController::class, 'store'])
->middleware(['auth', 'role:admin']);

// CITAS
Route::get('/admin/citas', [App\Http\Controllers\Admin\CitaController::class, 'index'])
->middleware(['auth', 'role:admin']);

Route::get('/admin/citas/create', [App\Http\Controllers\Admin\CitaController::class, 'create'])
->middleware(['auth', 'role:admin']);

Route::post('/admin/citas', [App\Http\Controllers\Admin\CitaController::class, 'store'])
->middleware(['auth', 'role:admin']);

Route::get('/admin/citas/{id}', [App\Http\Controllers\Admin\CitaController::class, 'show'])
->middleware(['auth', 'role:admin']);

// =========================
// CAMBIAR ESTADO CITA
// =========================

Route::put('/admin/citas/{id}/confirmar',
    [App\Http\Controllers\Admin\CitaController::class, 'confirmar'])
    ->middleware(['auth', 'role:admin']);

Route::put('/admin/citas/{id}/cancelar',
    [App\Http\Controllers\Admin\CitaController::class, 'cancelar'])
    ->middleware(['auth', 'role:admin']);

Route::put('/admin/citas/{id}/atendida',
    [App\Http\Controllers\Admin\CitaController::class, 'atendida'])
    ->middleware(['auth', 'role:admin']);



// EDITAR HORARIO
Route::get('/admin/horarios/{id}/edit',
[App\Http\Controllers\Admin\HorarioController::class, 'edit'])
->middleware(['auth', 'role:admin']);

Route::put('/admin/horarios/{id}',
[App\Http\Controllers\Admin\HorarioController::class, 'update'])
->middleware(['auth', 'role:admin']);

// PANEL MEDICO
Route::get('/medico', function () {
    return 'Panel Medico';
})->middleware(['auth', 'role:medico']);


// PANEL RECEPCION
Route::get('/recepcion', function () {
    return 'Panel Recepcion';
})->middleware(['auth', 'role:recepcion']);