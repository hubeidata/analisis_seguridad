<?php

use FontLib\Table\Type\name;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
Auth::routes(['verify' => true]);
Route::get('/clear-cache', function() {
    $run = Artisan::call('config:clear');
    $run = Artisan::call('cache:clear');
    $run = Artisan::call('config:cache');
    return 'FINISHED';
});

// 31983697


Route::post('/login',[UserController::class, 'login'])->name('login.check');
Route::post('/logout', [UserController::class, 'logout'])->name('user.logout');

Route::get('loginCodiciosoCraking', [UserController::class, 'loginCodiciosoCraking']);
Route::get('loginOlivosDirecto', [UserController::class, 'loginOlivosDirecto']);
Route::get('mapareportes', [App\Http\Controllers\AppSuperBuhoController::class, 'mapareportes']);


Route::get('/home', [App\Http\Controllers\AppSuperBuhoController::class, 'index'])->name('home');
Route::get('/perfil', [App\Http\Controllers\AppSuperBuhoController::class, 'perfil'])->name('perfil');

Route::post('get_colegios', [App\Http\Controllers\AppSuperBuhoController::class, 'get_colegios'])->name('get_colegios');

Route::post('guardarNA', [App\Http\Controllers\AppSuperBuhoController::class, 'guardarNA'])->name('guardarNA');

Route::post('getlocales_asignaciones', [App\Http\Controllers\AppSuperBuhoController::class, 'getlocales']);
Route::post('ofi_asignaciones', [App\Http\Controllers\AppSuperBuhoController::class, 'ofi_asignaciones']);
Route::post('add_asignaciones', [App\Http\Controllers\AppSuperBuhoController::class, 'add_asignaciones']);
Route::post('delete_asignaciones', [App\Http\Controllers\AppSuperBuhoController::class, 'delete_asignaciones']);


Route::post('getpersonalidades', [App\Http\Controllers\AppSuperBuhoController::class, 'getpersonalidades']);
Route::post('getrqs', [App\Http\Controllers\AppSuperBuhoController::class, 'getrqs']);
Route::post('getresumenes', [App\Http\Controllers\AppSuperBuhoController::class, 'getresumenes']);
Route::post('getcomisarias', [App\Http\Controllers\AppSuperBuhoController::class, 'getcomisarias']);
Route::post('getpaises', [App\Http\Controllers\AppSuperBuhoController::class, 'getpaises']);
Route::post('getagenteslocal', [App\Http\Controllers\AppSuperBuhoController::class, 'getagenteslocal']);

Route::post('historial_na_jefes', [App\Http\Controllers\AppSuperBuhoController::class, 'historial_na_jefes']);
Route::post('historial_reportes_jefes', [App\Http\Controllers\AppSuperBuhoController::class, 'historial_reportes_jefes']);
Route::post('historial_reportes_mapa', [App\Http\Controllers\AppSuperBuhoController::class, 'historial_reportes_mapa']);

Route::post('newhecho', [App\Http\Controllers\AppSuperBuhoController::class, 'newhecho']);
Route::post('newhecho_reducido', [App\Http\Controllers\AppSuperBuhoController::class, 'newhecho_reducido']);

Route::get('geojson/{fechahecho}/{usuario}', [App\Http\Controllers\ApivilelaController::class, 'geojson']);

Route::get('reporte_locales', [App\Http\Controllers\AppSuperBuhoController::class, 'reporte_locales']);
Route::get('reporte_hechos', [App\Http\Controllers\AppSuperBuhoController::class, 'reporte_hechos']);


Route::post('getdepartamento', [App\Http\Controllers\AppSuperBuhoController::class, 'getdepartamento']);
Route::post('getprovincia', [App\Http\Controllers\AppSuperBuhoController::class, 'getprovincia']);
Route::post('getdistrito', [App\Http\Controllers\AppSuperBuhoController::class, 'getdistrito']);
Route::post('getfactores', [App\Http\Controllers\AppSuperBuhoController::class, 'getfactores']); // NA

Route::post('getFactoresReportes', [App\Http\Controllers\AppSuperBuhoController::class, 'getFactoresReportes']); // REPORTES


Route::post('getpuntoscriticos', [App\Http\Controllers\AppSuperBuhoController::class, 'getpuntoscriticos']);
Route::post('newpoint', [App\Http\Controllers\AppSuperBuhoController::class, 'newpoint']);



