<?php

use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TurnadoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\PlazoController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('portada'))->name('portada');

// Portal ciudadano (público)
Route::get('/consulta', [ConsultaController::class, 'form'])->name('consulta.form');
Route::post('/consulta', [ConsultaController::class, 'buscar'])->middleware('throttle:10,1')->name('consulta.buscar');
Route::get('/consulta/{folio}', [ConsultaController::class, 'ver'])->name('consulta.ver');
Route::get('/consulta/{folio}/documento/{documento}', [ConsultaController::class, 'documento'])->name('consulta.documento');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Todos los roles
    Route::middleware('rol:admin,oficialia,area,rrhh')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/solicitudes', [SolicitudController::class, 'index'])->name('solicitudes.index');
    });

    // Admin y Oficialía de Partes: registro y canalización
    Route::middleware('rol:admin,oficialia')->group(function () {
        Route::get('/solicitudes/crear', [SolicitudController::class, 'create'])->name('solicitudes.create');
        Route::post('/solicitudes', [SolicitudController::class, 'store'])->name('solicitudes.store');
        Route::post('/solicitudes/{solicitud}/sugerir', [TurnadoController::class, 'sugerir'])->name('solicitudes.sugerir');
        Route::post('/solicitudes/{solicitud}/turnar', [TurnadoController::class, 'store'])->name('solicitudes.turnar');
        Route::get('/solicitudes/{solicitud}/acuse', [SolicitudController::class, 'acuse'])->name('solicitudes.acuse');
        Route::post('/prorrogas/{prorroga}/{accion}', [PlazoController::class, 'resolver'])
            ->whereIn('accion', ['autorizar', 'rechazar'])->name('prorrogas.resolver');
        Route::post('/plazos/revisar', [PlazoController::class, 'revisar'])->name('plazos.revisar');
    });

    // Ver detalle (el área solo ve lo suyo por el filtro del modelo)
        Route::get('/solicitudes/{solicitud}', [SolicitudController::class, 'show'])
            ->middleware('rol:admin,oficialia,area,rrhh')->name('solicitudes.show');

        Route::delete('/solicitudes/{solicitud}', [SolicitudController::class, 'destroy'])
            ->middleware('rol:admin')->name('solicitudes.destroy');

    // Áreas responden y piden prórroga solo de sus turnados
    Route::middleware(['rol:admin,oficialia,area', 'turnado.propio'])->group(function () {
        Route::post('/turnados/{turnado}/responder', [TurnadoController::class, 'responder'])->name('turnados.responder');
        Route::post('/turnados/{turnado}/prorroga', [PlazoController::class, 'solicitar'])->name('prorrogas.solicitar');
    });

    // Apercibimientos
    Route::post('/apercibimientos/{apercibimiento}/validar', [PlazoController::class, 'validar'])
        ->middleware('rol:admin')->name('apercibimientos.validar');
    Route::get('/apercibimientos/{apercibimiento}/pdf', [PlazoController::class, 'pdf'])
        ->middleware('rol:admin,oficialia,rrhh')->name('apercibimientos.pdf');
});

require __DIR__.'/auth.php';
Route::middleware(['auth', 'rol:admin'])->group(function () {
    Route::get('/reglas-ia', [\App\Http\Controllers\ReglaIaController::class, 'index'])->name('reglas-ia.index');
    Route::post('/reglas-ia', [\App\Http\Controllers\ReglaIaController::class, 'store'])->name('reglas-ia.store');
    Route::put('/reglas-ia/{regla}', [\App\Http\Controllers\ReglaIaController::class, 'update'])->name('reglas-ia.update');
    Route::delete('/reglas-ia/{regla}', [\App\Http\Controllers\ReglaIaController::class, 'destroy'])->name('reglas-ia.destroy');
});

Route::middleware(['auth', 'rol:ciudadano'])->group(function () {
    Route::get('/mis-solicitudes', [\App\Http\Controllers\CiudadanoController::class, 'index'])->name('mis-solicitudes');
});

Route::post('/consulta/directa', function (\Illuminate\Http\Request $r) {
    $r->merge(['contacto' => auth()->user()->email]);
    return app(\App\Http\Controllers\ConsultaController::class)->buscar($r);
})->middleware(['auth', 'rol:ciudadano', 'throttle:10,1'])->name('consulta.directa');
