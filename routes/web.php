<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SinadaController;
use App\Http\Controllers\ConsultaDenunciasController;
use App\Http\Controllers\AdminController;

Route::get('/', [SinadaController::class, 'index'])->name('home');
/*
|--------------------------------------------------------------------------
| Rutas Administrativas
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    // Login
    Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'login']);
    
    // Rutas protegidas (autenticación manejada en el controlador)
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/denuncias', [AdminController::class, 'denuncias'])->name('denuncias');
    Route::patch('/denuncias/{id}/estado', [AdminController::class, 'actualizarEstado'])->name('denuncias.estado');
    
    Route::get('/denuncias/{id}/pdf', [AdminController::class, 'descargarPdf'])->name('denuncias.descargar_pdf');
    Route::get('/denuncias/{id}/medios', [AdminController::class, 'descargarMedios'])->name('denuncias.descargar_medios');
    
    Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
});

/*
|--------------------------------------------------------------------------
| Rutas para Denuncia Anónima
|--------------------------------------------------------------------------
*/
// Ubicación
Route::get('/denuncia-anonima/ubicacion', [SinadaController::class, 'denunciaAnonimaUbicacion'])->name('denuncia_anonima.ubicacion');
Route::post('/denuncia-anonima/ubicacion/guardar', [SinadaController::class, 'guardarUbicacion'])->name('denuncia_anonima.ubicacion.guardar');
Route::delete('/denuncia-anonima/ubicacion/{id}', [SinadaController::class, 'eliminarUbicacion'])->name('denuncia_anonima.ubicacion.eliminar');
Route::get('/denuncia-anonima/ubicaciones', [SinadaController::class, 'obtenerUbicaciones'])->name('denuncia_anonima.ubicaciones.obtener');
Route::post('/denuncia-anonima/validar-ubicacion-manual', [SinadaController::class, 'validarUbicacionManual'])->name('denuncia_anonima.validar_ubicacion_manual');
// Problema ambiental
Route::get('/denuncia-anonima/problema-ambiental', [SinadaController::class, 'denunciaAnonimaProblema'])->name('denuncia_anonima.problema_ambiental');
Route::post('/denuncia-anonima/problema-ambiental/guardar', [SinadaController::class, 'guardarDatoDenuncia'])->name('denuncia_anonima.problema_ambiental.guardar');
// Denunciado
Route::get('/denuncia-anonima/denunciado', [SinadaController::class, 'denunciaAnonymaDenunciado'])->name('denuncia_anonima.denunciado');
Route::post('/denuncia-anonima/denunciado/guardar', [SinadaController::class, 'guardarDatoDenuncia'])->name('denuncia_anonima.denunciado.guardar');
// Presunto responsable
Route::get('/denuncia-anonima/presunto-responsable', [SinadaController::class, 'denunciaAnonymaPresuntoResponsable'])->name('denuncia_anonima.presunto_responsable');
Route::get('/denuncia-anonima/describa-denunciado', [SinadaController::class, 'denunciaAnonymaDescribaDenunciado'])->name('denuncia_anonima.describa_denunciado');
Route::post('/denuncia-anonima/describa-denunciado/guardar', [SinadaController::class, 'guardarDatoDenuncia'])->name('denuncia_anonima.describa_denunciado.guardar');
Route::post('/denuncia-anonima/buscar-persona', [SinadaController::class, 'buscarPersona'])->name('denuncia_anonima.buscar_persona');
Route::post('/denuncia-anonima/presunto-responsable/guardar', [SinadaController::class, 'guardarDatoDenuncia'])->name('denuncia_anonima.presunto_responsable.guardar');
// Medios probatorios
Route::get('/denuncia-anonima/medios-probatorios', [SinadaController::class, 'denunciaAnonymaMediosProbatorios'])->name('denuncia_anonima.medios_probatorios');
Route::post('/denuncia-anonima/medios-probatorios/guardar', [SinadaController::class, 'guardarDatoDenuncia'])->name('denuncia_anonima.medios_probatorios.guardar');
Route::post('/denuncia-anonima/medios-probatorios/cargar-archivo', [SinadaController::class, 'guardarArchivoEnSesion'])->name('denuncia_anonima.medios_probatorios.cargar_archivo');
Route::get('/denuncia-anonima/medios-probatorios/obtener-archivos', [SinadaController::class, 'obtenerArchivosDesdeSession'])->name('denuncia_anonima.medios_probatorios.obtener_archivos');
Route::delete('/denuncia-anonima/medios-probatorios/eliminar-archivo', [SinadaController::class, 'eliminarArchivoDeSession'])->name('denuncia_anonima.medios_probatorios.eliminar_archivo');
// Vista previa y envío
Route::get('/denuncia-anonima/vista-previa', [SinadaController::class, 'denunciaAnonymaVistaPrevia'])->name('denuncia_anonima.vista_previa');
Route::post('/denuncia-anonima/enviar', [SinadaController::class, 'enviarDenunciaAnonima'])->name('denuncia_anonima.enviar');
// Confirmación
Route::get('/denuncia-anonima/confirmacion/{codigo}', [SinadaController::class, 'denunciaAnonymaConfirmacion'])->name('denuncia_anonima.confirmacion');
Route::get('/descargar-pdf/{codigo}', [SinadaController::class, 'descargarPDF'])->name('denuncia_anonima.descargar_pdf');

/*
|--------------------------------------------------------------------------
| Rutas para Denuncia Sin Reserva
|--------------------------------------------------------------------------
*/

// Denunciante
Route::get('/denuncia-sin-reserva/denunciante', [SinadaController::class, 'denunciaSinReservaDenunciante'])->name('denuncia_sin_reserva.denunciante');
Route::post('/denuncia-sin-reserva/denunciante/guardar', [SinadaController::class, 'guardarDenunciante'])->name('denuncia_sin_reserva.denunciante.guardar');
Route::get('/denuncia-sin-reserva/obtener-denunciantes', [SinadaController::class, 'obtenerDenunciantes'])->name('denuncia_sin_reserva.obtener_denunciantes');
Route::delete('/denuncia-sin-reserva/denunciante/eliminar', [SinadaController::class, 'eliminarDenunciante'])->name('denuncia_sin_reserva.denunciante.eliminar');
Route::post('/denuncia-sin-reserva/representante/toggle', [SinadaController::class, 'toggleRepresentante'])->name('denuncia_sin_reserva.representante.toggle');

// Ubicación
Route::get('/denuncia-sin-reserva/ubicacion', [SinadaController::class, 'denunciaSinReservaUbicacion'])->name('denuncia_sin_reserva.ubicacion');
Route::post('/denuncia-sin-reserva/ubicacion/guardar', [SinadaController::class, 'guardarUbicacion'])->name('denuncia_sin_reserva.ubicacion.guardar');
Route::delete('/denuncia-sin-reserva/ubicacion/{id}', [SinadaController::class, 'eliminarUbicacion'])->name('denuncia_sin_reserva.ubicacion.eliminar');
Route::get('/denuncia-sin-reserva/ubicaciones', [SinadaController::class, 'obtenerUbicaciones'])->name('denuncia_sin_reserva.ubicaciones.obtener');
Route::post('/denuncia-sin-reserva/validar-ubicacion-manual', [SinadaController::class, 'validarUbicacionManual'])->name('denuncia_sin_reserva.validar_ubicacion_manual');

// Problema ambiental
Route::get('/denuncia-sin-reserva/problema', [SinadaController::class, 'denunciaSinReservaProblema'])->name('denuncia_sin_reserva.problema');
Route::post('/denuncia-sin-reserva/problema/guardar', [SinadaController::class, 'guardarDatoDenuncia'])->name('denuncia_sin_reserva.problema.guardar');

// Denunciado
Route::get('/denuncia-sin-reserva/denunciado', [SinadaController::class, 'denunciaSinReservaDenunciado'])->name('denuncia_sin_reserva.denunciado');
Route::post('/denuncia-sin-reserva/denunciado/guardar', [SinadaController::class, 'guardarDatoDenuncia'])->name('denuncia_sin_reserva.denunciado.guardar');

// Presunto responsable
Route::get('/denuncia-sin-reserva/presunto-responsable', [SinadaController::class, 'denunciaSinReservaPresuntoResponsable'])->name('denuncia_sin_reserva.presunto_responsable');
Route::get('/denuncia-sin-reserva/describa-denunciado', [SinadaController::class, 'denunciaSinReservaDescribaDenunciado'])->name('denuncia_sin_reserva.describa_denunciado');
Route::post('/denuncia-sin-reserva/describa-denunciado/guardar', [SinadaController::class, 'guardarDatoDenuncia'])->name('denuncia_sin_reserva.describa_denunciado.guardar');
Route::post('/denuncia-sin-reserva/presunto-responsable/guardar', [SinadaController::class, 'guardarDatoDenuncia'])->name('denuncia_sin_reserva.presunto_responsable.guardar');

// Medios probatorios
Route::get('/denuncia-sin-reserva/medios-probatorios', [SinadaController::class, 'denunciaSinReservaMediosProbatorios'])->name('denuncia_sin_reserva.medios_probatorios');
Route::post('/denuncia-sin-reserva/medios-probatorios/guardar', [SinadaController::class, 'guardarDatoDenuncia'])->name('denuncia_sin_reserva.medios_probatorios.guardar');
Route::post('/denuncia-sin-reserva/medios-probatorios/cargar-archivo', [SinadaController::class, 'guardarArchivoEnSesion'])->name('denuncia_sin_reserva.medios_probatorios.cargar_archivo');
Route::get('/denuncia-sin-reserva/medios-probatorios/obtener-archivos', [SinadaController::class, 'obtenerArchivosDesdeSession'])->name('denuncia_sin_reserva.medios_probatorios.obtener_archivos');
Route::delete('/denuncia-sin-reserva/medios-probatorios/eliminar-archivo', [SinadaController::class, 'eliminarArchivoDeSession'])->name('denuncia_sin_reserva.medios_probatorios.eliminar_archivo');
// Vista previa y envío
Route::get('/denuncia-sin-reserva/vista-previa', [SinadaController::class, 'denunciaSinReservaVistaPrevia'])->name('denuncia_sin_reserva.vista_previa');
Route::post('/denuncia-sin-reserva/enviar', [SinadaController::class, 'enviarDenunciaSinReserva'])->name('denuncia_sin_reserva.enviar');

// Confirmación
Route::get('/denuncia-sin-reserva/confirmacion/{codigo}', [SinadaController::class, 'denunciaSinReservaConfirmacion'])->name('denuncia_sin_reserva.confirmacion');
Route::post('/enviar', [SinadaController::class, 'enviarDenunciaSinReserva'])->name('enviar');
Route::get('/confirmacion/{codigo}', [SinadaController::class, 'denunciaSinReservaConfirmacion'])->name('confirmacion');
Route::get('/denuncia-sin-reserva/descargar-pdf/{codigo}', [SinadaController::class, 'descargarPDFSinReserva'])->name('denuncia_sin_reserva.descargar_pdf');
/*
|--------------------------------------------------------------------------
| Rutas Compartidas
|--------------------------------------------------------------------------
*/
// Búsqueda de personas
Route::post('/buscar-persona', [SinadaController::class, 'buscarPersona'])->name('buscar_persona');

// Obtener datos de sesión
Route::get('/denuncia-anonima/datos', [SinadaController::class, 'obtenerDatos'])->name('denuncia_anonima.obtener_datos');
Route::get('/denuncia-sin-reserva/datos', [SinadaController::class, 'obtenerDatos'])->name('denuncia_sin_reserva.datos');

/*
|--------------------------------------------------------------------------
| RUTAS PARA Consulta de Denuncias
|--------------------------------------------------------------------------
*/
// Consulta de denuncias
Route::get('/consulta-denuncias', [ConsultaDenunciasController::class, 'index'])->name('consulta_denuncias');
Route::post('/consulta-denuncias/buscar', [ConsultaDenunciasController::class, 'buscar'])->name('consulta_denuncias.buscar');
Route::post('/consulta-denuncias/provincias', [ConsultaDenunciasController::class, 'obtenerProvincias'])->name('consulta_denuncias.provincias');
Route::post('/consulta-denuncias/distritos', [ConsultaDenunciasController::class, 'obtenerDistritos'])->name('consulta_denuncias.distritos');
Route::get('/consulta-denuncias/detalle/{codigo}', [ConsultaDenunciasController::class, 'verDetalle'])->name('consulta_denuncias.detalle');

