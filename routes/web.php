<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// routes/web.php
// Route::get('/csrf-token', function () {
//     return response()->json(['csrf_token' => csrf_token()]);
// });


// Route::resource('/', 'SolicitudController');
// Route::resource('solicitud', 'SolicitudController');
// Route::get('buscar_seguimiento/{solicitud_id}','HistorialController@consultarHistorial')->name('buscar_seguimiento');
// Route::get('detalle_seguimiento','HistorialController@detalleSeguimeinto')->name('detalle_seguimiento');

// Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function () {

//     Route::get('generar_pdf/{solicitud_id}','BonoPdfController@generarPdf')->name('generar_pdf');

//     Route::resource('historial','HistorialController');
//     Route::resource('usuarios','UserController');

//     Route::post('actualizar_usuario','UserController@actualizarUsuario')->name('actualizar_usuario');

//     Route::get('ver_historial/{solicitud_id}','HistorialController@verHistorial')->name('ver_historial');
//     Route::get('ver_carta/{solicitud_id}','BonoPdfController@generarCarta')->name('ver_carta');

    
//     Route::resource('registrar_bono','RegistroController');
//     Route::post('actualizar_solicitud','SolicitudController@actualizarSolicitud')->name('actualizar_solicitud');
//     Route::get('pago_verificado/{solicitud_id}/{respuesta_estado}/','SolicitudController@pagoVerificado')->name('pago_verificado');


//     Route::get('estado_solicitud/{solicitud_id}/{respuesta_pago}/','SolicitudController@estado')->name('estado_solicitud');
//     Route::post('actualizar_seguimiento','HistorialController@actualizarSeguimiento')->name('actualizar_seguimiento');

//     // Ruta para agregar un Arbolito a la solicitud 
//     Route::get('agregar_arbol/{arbol_id}/','SolicitudController@agregarArbol')->name('agregar_arbol');
//     Route::get('arbol_reporte/{arbol_id}/','SolicitudController@arbolReporte')->name('arbol_reporte');
    
//     Route::resource('aporte','BonoAporteController');
//     Route::post('actualizar_bono_aporte','BonoAporteController@actualizarAporte')->name('actualizar_bono_aporte');
//     Route::get('ver_certificado/{solicitud_id}','BonoPdfController@generarCertificado')->name('ver_certificado');
//     Route::get('bono_lanzamiento','SolicitudController@bonoLanzamiento')->name('bono_lanzamiento');

//     // RUTA PARA EL REPORTE GENERAL DE LOS BONOS
//     Route::get('reporte_general','SolicitudController@reporteGeneral')->name('reporte_general');

 
// });

// Auth::routes();

// Route::get('/home', 'HomeController@index')->name('home');

// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\SolicitudController;
// use App\Http\Controllers\HistorialController;


// /*
// |--------------------------------------------------------------------------
// | Web Routes
// |--------------------------------------------------------------------------
// |
// | Here is where you can register web routes for your application. These
// | routes are loaded by the RouteServiceProvider within a group which
// | contains the "web" middleware group. Now create something great!
// |
// */

// // Ruta para obtener el token CSRF
// Route::get('/csrf', function () {
//     return response()->json(['csrf_token' => csrf_token()]);
// });

// Route::resource('/', 'SolicitudController');
// Route::resource('solicitud', 'SolicitudController');
// // routes/web.php


// Route::post('/solicitud', [SolicitudController::class, 'store'])->name('solicitud.store');
// Route::post('/actualizar_seguimiento', [HistorialController::class, 'actualizarSeguimiento'])->name('actualizar_seguimiento');


// Route::get('buscar_seguimiento/{solicitud_id}', 'HistorialController@consultarHistorial')->name('buscar_seguimiento');
// Route::get('detalle_seguimiento', 'HistorialController@detalleSeguimeinto')->name('detalle_seguimiento');

// Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function () {
//     Route::get('generar_pdf/{solicitud_id}', 'BonoPdfController@generarPdf')->name('generar_pdf');
//     Route::resource('historial', 'HistorialController');
//     Route::resource('usuarios', 'UserController');
//     Route::post('actualizar_usuario', 'UserController@actualizarUsuario')->name('actualizar_usuario');
//     Route::get('ver_historial/{solicitud_id}', 'HistorialController@verHistorial')->name('ver_historial');
//     Route::get('ver_carta/{solicitud_id}', 'BonoPdfController@generarCarta')->name('ver_carta');
//     Route::resource('registrar_bono', 'RegistroController');
//     Route::post('actualizar_solicitud', 'SolicitudController@actualizarSolicitud')->name('actualizar_solicitud');
//     Route::get('pago_verificado/{solicitud_id}/{respuesta_estado}', 'SolicitudController@pagoVerificado')->name('pago_verificado');
//     Route::get('estado_solicitud/{solicitud_id}/{respuesta_pago}', 'SolicitudController@estado')->name('estado_solicitud');
//     Route::get('agregar_arbol/{arbol_id}', 'SolicitudController@agregarArbol')->name('agregar_arbol');
//     Route::get('arbol_reporte/{arbol_id}', 'SolicitudController@arbolReporte')->name('arbol_reporte');
//     Route::resource('aporte', 'BonoAporteController');
//     Route::post('actualizar_bono_aporte', 'BonoAporteController@actualizarAporte')->name('actualizar_bono_aporte');
//     Route::get('ver_certificado/{solicitud_id}', 'BonoPdfController@generarCertificado')->name('ver_certificado');
//     Route::get('bono_lanzamiento', 'SolicitudController@bonoLanzamiento')->name('bono_lanzamiento');
//     Route::get('reporte_general', 'SolicitudController@reporteGeneral')->name('reporte_general');
// });

// Auth::routes();
// Route::get('/home', 'HomeController@index')->name('home');










use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SolicitudController;
use App\Http\Controllers\HistorialController;
use App\Http\Controllers\BonoPdfController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\BonoAporteController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Ruta para obtener el token CSRF
Route::get('/csrf', function () {
    return response()->json(['csrf_token' => csrf_token()]);
});

// Recursos principales
Route::get('/', [SolicitudController::class, 'index'])->name('index');
// Route::resource('/', SolicitudController::class);
Route::resource('solicitud', SolicitudController::class);


Route::post('/crear_seguimiento', [HistorialController::class, 'store'])->name('crear_seguimiento');


// Rutas específicas de SolicitudController
Route::post('/solicitud', [SolicitudController::class, 'store'])->name('solicitud.store');
Route::post('/actualizar_seguimiento', [HistorialController::class, 'actualizarSeguimiento'])->name('actualizar_seguimiento');
Route::get('buscar_seguimiento/{solicitud_id}', [HistorialController::class, 'consultarHistorial'])->name('buscar_seguimiento');
Route::get('detalle_seguimiento', [HistorialController::class, 'detalleSeguimeinto'])->name('detalle_seguimiento');

Route::post('/editar_seguimiento/{id}', [HistorialController::class, 'editarSeguimiento'])->name('editar_seguimiento');


// Grupo de rutas con prefijo 'admin' y middleware 'auth'
Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function () {
    Route::get('generar_pdf/{solicitud_id}', [BonoPdfController::class, 'generarPdf'])->name('generar_pdf');
    Route::resource('historial', HistorialController::class);
    Route::resource('usuarios', UserController::class);
    Route::post('actualizar_usuario', [UserController::class, 'actualizarUsuario'])->name('actualizar_usuario');
    Route::get('ver_historial/{solicitud_id}', [HistorialController::class, 'verHistorial'])->name('ver_historial');
    Route::get('ver_carta/{solicitud_id}', [BonoPdfController::class, 'generarCarta'])->name('ver_carta');
    Route::resource('registrar_bono', RegistroController::class);
    Route::post('actualizar_solicitud', [SolicitudController::class, 'actualizarSolicitud'])->name('actualizar_solicitud');
    Route::get('pago_verificado/{solicitud_id}/{respuesta_estado}', [SolicitudController::class, 'pagoVerificado'])->name('pago_verificado');
    Route::get('estado_solicitud/{solicitud_id}/{respuesta_pago}', [SolicitudController::class, 'estado'])->name('estado_solicitud');
    Route::get('agregar_arbol/{arbol_id}', [SolicitudController::class, 'agregarArbol'])->name('agregar_arbol');
    Route::get('arbol_reporte/{arbol_id}', [SolicitudController::class, 'arbolReporte'])->name('arbol_reporte');
    Route::resource('aporte', BonoAporteController::class);
    Route::post('actualizar_bono_aporte', [BonoAporteController::class, 'actualizarAporte'])->name('actualizar_bono_aporte');
    Route::get('ver_certificado/{solicitud_id}', [BonoPdfController::class, 'generarCertificado'])->name('ver_certificado');

    // En routes/web.php
    Route::get('sobre_carta/{solicitud_id}', [BonoPdfController::class, 'sobreCarta'])->name('sobre_carta');

    // Route::get('ver_Sobre/{solicitud_id}', [BonoPdfController::class, 'generarSobre'])->name('ver_Sobre');

    Route::get('bono_lanzamiento', [SolicitudController::class, 'bonoLanzamiento'])->name('bono_lanzamiento');
    Route::get('reporte_general', [SolicitudController::class, 'reporteGeneral'])->name('reporte_general');
});
Route::get('/home', [HomeController::class, 'index'])->name('home');

Auth::routes();



































/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route::resource('/', SolicitudController::class);
// Route::resource('solicitud', SolicitudController::class);
// Route::post('/solicitud', [SolicitudController::class, 'store'])->name('solicitud.store');
// Route::post('/actualizar_seguimiento', [HistorialController::class, 'actualizarSeguimiento'])->name('actualizar_seguimiento');
// Route::post('/editar_seguimiento', [HistorialController::class, 'editarSeguimiento'])->name('editar_seguimiento');
// Route::get('buscar_seguimiento/{solicitud_id}', [HistorialController::class, 'consultarHistorial'])->name('buscar_seguimiento');
// Route::get('detalle_seguimiento', [HistorialController::class, 'detalleSeguimeinto'])->name('detalle_seguimiento');

// Route::group(['prefix' => 'admin', 'middleware' => 'auth'], function () {
//     Route::get('generar_pdf/{solicitud_id}', 'BonoPdfController@generarPdf')->name('generar_pdf');
//     Route::resource('historial', HistorialController::class);
//     Route::resource('usuarios', UserController::class);
//     Route::post('actualizar_usuario', 'UserController@actualizarUsuario')->name('actualizar_usuario');
//     Route::get('ver_historial/{solicitud_id}', 'HistorialController@verHistorial')->name('ver_historial');
//     Route::get('ver_carta/{solicitud_id}', 'BonoPdfController@generarCarta')->name('ver_carta');
//     Route::resource('registrar_bono', 'RegistroController');
//     Route::post('actualizar_solicitud', [SolicitudController::class, 'actualizarSolicitud'])->name('actualizar_solicitud');
//     Route::get('pago_verificado/{solicitud_id}/{respuesta_estado}', [SolicitudController::class, 'pagoVerificado'])->name('pago_verificado');
//     Route::get('estado_solicitud/{solicitud_id}/{respuesta_pago}', [SolicitudController::class, 'estado'])->name('estado_solicitud');
//     Route::get('agregar_arbol/{arbol_id}', [SolicitudController::class, 'agregarArbol'])->name('agregar_arbol');
//     Route::get('arbol_reporte/{arbol_id}', [SolicitudController::class, 'arbolReporte'])->name('arbol_reporte');
//     Route::resource('aporte', 'BonoAporteController');
//     Route::post('actualizar_bono_aporte', [BonoAporteController::class, 'actualizarAporte'])->name('actualizar_bono_aporte');
//     Route::get('ver_certificado/{solicitud_id}', 'BonoPdfController@generarCertificado')->name('ver_certificado');
//     Route::get('bono_lanzamiento', [SolicitudController::class, 'bonoLanzamiento'])->name('bono_lanzamiento');
//     Route::get('reporte_general', [SolicitudController::class, 'reporteGeneral'])->name('reporte_general');
// });

// Auth::routes();
// Route::get('/home', [HomeController::class, 'index'])->name('home');

