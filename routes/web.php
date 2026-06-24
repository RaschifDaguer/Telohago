<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\CategoriumController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HistorialestadoController;
use App\Http\Controllers\MensajeController;
use App\Http\Controllers\MultimediaservicioController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\ResenaController;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\SolicitudservicioController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('jobs.index');
});

Auth::routes();

Route::get('auth/google', [GoogleController::class, 'redirect'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'callback']);

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// ============================================================
// SERVICIOS (Publicados por TRABAJADORES)
// ============================================================
Route::resource('jobs', JobController::class)->middleware('auth');

// ============================================================
// SOLICITUDES (CLIENTES solicitan servicios)
// ============================================================
Route::middleware('auth')->group(function () {
    Route::get('/applications/{application}/finalizar', [JobApplicationController::class, 'finalize'])
        ->name('applications.finalize');
    Route::post('/applications/{application}/finalizar', [JobApplicationController::class, 'complete'])
        ->name('applications.complete');
    Route::resource('applications', JobApplicationController::class);
    Route::post('/jobs/{job}/applications/{application}/aceptar', [JobApplicationController::class, 'accept'])
        ->name('jobs.aplicar.aceptar');
    Route::post('/jobs/{job}/applications/{application}/rechazar', [JobApplicationController::class, 'reject'])
        ->name('jobs.aplicar.rechazar');

    Route::get('/resenas/solicitud/{id}/crear', [ResenaController::class, 'createForApplication'])
        ->name('resenas.create-for-application');
    Route::post('/resenas/solicitud/{id}/guardar', [ResenaController::class, 'storeForApplication'])
        ->name('resenas.store-for-application');
});

// ============================================================
// DASHBOARD (Diferenciar entre Cliente y Trabajador)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard/trabajador', [DashboardController::class, 'trabajador'])->name('dashboard.trabajador');
    Route::get('/dashboard/cliente', [DashboardController::class, 'cliente'])->name('dashboard.cliente');
    Route::get('/mis-solicitudes', [DashboardController::class, 'misSolicitudes'])->name('mis.solicitudes');
    Route::get('/solicitudes-recibidas', [DashboardController::class, 'solicitudesRecibidas'])->name('solicitudes.recibidas');
    Route::get('/postular-trabajador', [DashboardController::class, 'postularTrabajador'])->name('postular.trabajador');
});

// ============================================================
// PERFIL Y MENSAJES
// ============================================================
Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
});

// ============================================================
// RUTAS ANTIGUAS (Mantener por compatibilidad)
// ============================================================
Route::resource('usuarios', UsuarioController::class);
Route::resource('categoria', CategoriumController::class);
Route::resource('chats', ChatController::class);
Route::resource('historialestados', HistorialestadoController::class);
Route::resource('mensajes', MensajeController::class);
Route::resource('multimediaservicios', MultimediaservicioController::class);
// Chat: abrir chat por solicitud (crea o redirige al chat existente)
Route::get('/chats/solicitud/{id}', [ChatController::class, 'openBySolicitud'])
    ->middleware('auth')
    ->name('chats.open-by-solicitud');
Route::resource('pagos', PagoController::class);
Route::resource('reportes', ReporteController::class);
Route::resource('resenas', ResenaController::class);
Route::resource('servicios', ServicioController::class);
Route::resource('solicitudservicios', SolicitudservicioController::class);

