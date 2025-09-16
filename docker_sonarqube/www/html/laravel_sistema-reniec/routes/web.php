<?php

use App\Http\Controllers\BandejasAJAXController;
use App\Http\Controllers\BandejasController;
use App\Http\Controllers\CorreosController;
use App\Http\Controllers\EstadisticaController;
use App\Http\Controllers\ExportarController;
use App\Http\Controllers\RequerimientosController;
use App\Http\Controllers\ServiciosAJAXController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('auth.login');
});
Route::get('/clear-cache', function() {
    $run = Artisan::call('config:clear');
    $run = Artisan::call('cache:clear');
    $run = Artisan::call('config:cache');
    $run = Artisan::call('route:clear');
    $run = Artisan::call('view:clear');
    return "Cache is cleared";
});

Auth::routes();

Route::get('/home', [EstadisticaController::class, 'index'])->name('home');
Route::get('/origen', [EstadisticaController::class, 'estadisticaOrigen'])->name('estadisticaOrigen');
Route::get('/calificacion', [EstadisticaController::class, 'estadisticaCalificacion'])->name('estadisticaCalificacion');
Route::get('/motivo', [EstadisticaController::class, 'estadisticaMotivo'])->name('estadisticaMotivo');
Route::get('/acceso', [EstadisticaController::class, 'estadisticaAcceso'])->name('estadisticaAcceso');




//bandejas
Route::get('/bandeja-requerimientos', [BandejasController::class, 'bandejasRequerimientos'])->name('bandeja-requerimientos');
Route::get('/bandeja-usuarios', [BandejasController::class, 'bandejasUsuarios'])->name('bandeja-usuarios');
Route::get('/bandeja-pedido-informacion', [BandejasController::class, 'bandejasPedidoInformacion'])->name('bandeja-pedido-informacion');
Route::get('/bandeja-pedido-referencia', [BandejasController::class, 'bandejasPedidoReferencia'])->name('bandeja-pedido-referencia');
Route::get('/bandeja-constancia', [BandejasController::class, 'bandejasConstancia'])->name('bandeja-constancia');


//requerimientos
Route::get('/crear-requerimientos', [RequerimientosController::class, 'createRequerimientos'])->name('create-requerimientos');
Route::get('/provincia/{id}', [RequerimientosController::class, 'provinciaRequerimientos'])->name('provincia-requerimientos');
Route::get('/distrito/{id}', [RequerimientosController::class, 'distritoRequerimientos'])->name('distrito-requerimientos');
Route::post('/store', [RequerimientosController::class, 'storeRequerimientos'])->name('store-requerimientos');

Route::get('/crear-requerimientos-usuarios/{id}', [RequerimientosController::class, 'createRequerimientosUsuarios'])->name('create-requerimientos-usuarios');
Route::get('/unidad2/{id}', [RequerimientosController::class, 'unidad2'])->name('unidad-2');
Route::get('/unidad3/{id}', [RequerimientosController::class, 'unidad3'])->name('unidad-3');
Route::get('/unidad4/{id}', [RequerimientosController::class, 'unidad4'])->name('unidad-4');
Route::get('/unidad5/{id}', [RequerimientosController::class, 'unidad5'])->name('unidad-5');
Route::get('/unidad6/{id}', [RequerimientosController::class, 'unidad6'])->name('unidad-6');
Route::get('/unidad7/{id}', [RequerimientosController::class, 'unidad7'])->name('unidad-7');
Route::get('/unidad8/{id}', [RequerimientosController::class, 'unidad8'])->name('unidad-8');
Route::get('/unidad9/{id}', [RequerimientosController::class, 'unidad9'])->name('unidad-9');

Route::post('/store-usu', [RequerimientosController::class, 'storeRequerimientosUsuarios'])->name('store-requerimientos-usuarios');
Route::get('/tabla-usuarios/{id}', [RequerimientosController::class, 'tablaUsuarios'])->name('tabla-requerimientos-usuarios');
Route::get('/eliminar-usuarios/{id}', [RequerimientosController::class, 'eliminarUsuarioTablas'])->name('eliminar-usuarios-table');


//pedidos de informacion

Route::get('/crear-pedido-informacion', [RequerimientosController::class, 'createPedidoInformacion'])->name('create-pedido-informacion');
Route::post('/spi', [RequerimientosController::class, 'storePedidoInformacion'])->name('store-pedido-informacion');
Route::get('/lista-usuarios/{id}', [BandejasAJAXController::class, 'listaUsuarios'])->name('lista-usuarios');


//referencias

Route::get('/registrar-pi-referencias', [RequerimientosController::class, 'createPIReferencias'])->name('registrar-pi-referencias');
Route::post('/pi', [RequerimientosController::class, 'storePIReferencias'])->name('store-pi-referencias');


//rgistro contancia

Route::get('/registrar-constancia', [RequerimientosController::class, 'createConstancia'])->name('registrar-contancia');
Route::post('/constancia', [RequerimientosController::class, 'storeConstancia'])->name('store-contancia');



//servicios
Route::get("/busqueda-cip/{cip}", [ServiciosAJAXController::class, 'ServicioMaspol'])->name('busqueda-maspol');





//PETICIONES AJAX PARA OBTENER EN UN DATA TABLE LAS BANDEJAS
//opciones de requerimientos
Route::get("/obtener-mostrar-requerimientos",[BandejasAJAXController::class, "obtenerRequerimientosReniecAJAX"])->name('datatable-requerimientos');
Route::get("/requerimiento/{id}/eliminar",[BandejasAJAXController::class, "eliminarRequerimientosReniecAJAX"])->name('eliminar-requerimientos');
Route::get("/requerimiento/{id}/mostrar", [BandejasAJAXController::class, 'mostrarRequerimientosReniecAJAX'])->name('detalle-requerimientos');
Route::get("/requerimiento/editar/{id}", [BandejasAJAXController::class, 'editarRequerimientosReniecAJAX'])->name('editar-requerimientos');
Route::get("/guardar-editar", [BandejasAJAXController::class, 'guardareditaAJAX'])->name('guardar-modificacions');
Route::get("/requerimiento/editar/unidad/{id}", [BandejasAJAXController::class, 'editarUnidadReniecAJAX'])->name('editar-unidad');
Route::get("/guardar-unidad", [BandejasAJAXController::class, 'guardareditarUnidadReniecAJAX'])->name('guardar-editar');

Route::get('/calificacion_usuarios/{id}', [BandejasAJAXController::class, 'calificarUsuarioRequerimientoAJAX'])->name('calificar-usuario-requerimiento');
Route::get('/mostrar/calificacion/{id}', [BandejasAJAXController::class, 'mostrarCalificarUsuarioAJAX'])->name('mostrar-calificar-usuario');
Route::get('/editar/calificacion', [BandejasAJAXController::class, 'editarCalificarUsuarioAJAX'])->name('editar-calificar-usuario');
Route::post("/subir-informe", [BandejasAJAXController::class, 'subirInformeRequerimientosReniecAJAX'])->name('subir-informe');
Route::post("/subir-ht", [BandejasAJAXController::class, 'subirHtRequerimientosReniecAJAX'])->name('subir-ht');
Route::post("/subir-oficio", [BandejasAJAXController::class, 'subirOficioRequerimientosReniecAJAX'])->name('subir-oficio');


//opciones de usuarios en el requerimientos
Route::get("/mostrar-requerimientos-usuarios-solicitantes",[BandejasAJAXController::class, "obtenerUsuariosReniecAJAX"])->name('datatable-solicitantes-usuarios');
Route::get("/usuario/requerimiento/{id}/editar",[BandejasAJAXController::class, "editarUsuarioRequerimientosReniecAJAX"])->name('editar-usuario-requerimientos');
Route::get("/sr-update",[BandejasAJAXController::class, "updateUsuarioRequerimientosReniecAJAX"])->name('usuario.update');

Route::get("/usuario/requerimiento/{id}/eliminar",[BandejasAJAXController::class, "eliminarUsuarioRequerimientosReniecAJAX"])->name('eliminar-usuario-requerimientos');
Route::get("/usuario/requerimiento/{id}/mostrar", [BandejasAJAXController::class, 'mostrarUsuarioRequerimientosReniecAJAX'])->name('detalle-usuario-requerimientos');
Route::get("/usuario/requerimiento/historial/{cip}", [BandejasAJAXController::class, 'mostrarHistorialUsuarioRequerimientosReniecAJAX'])->name('historial-usuario');
//Route::get("/usuario/historial", [App\Http\Controllers\BandejasAJAXController::class, 'dataHistorialUsuarioRequerimientosReniecAJAX'])->name('data-historial');
Route::post("/subir-acta", [BandejasAJAXController::class, 'subirActaRequerimientosReniecAJAX'])->name('subir-acta');
Route::get('/habilitar-usuario', [BandejasAJAXController::class, 'editarHabilitarUsuarioAJAX'])->name('editar-habilitar-usuario');


//opciones de pedido de infomracion
Route::get("/mostrar-pedido-informacion",[BandejasAJAXController::class, "obtenerPedidosInformacionReniecAJAX"])->name('datatable-pedido-informacion');
Route::get("/pedido/{id}/eliminar",[BandejasAJAXController::class, "eliminarPedidoReniecAJAX"])->name('eliminar-pedido');
Route::get("/pedido/{id}/mostrar", [BandejasAJAXController::class, 'mostrarPedidoReniecAJAX'])->name('detalle-pedido');
Route::get("/pedido/{id}/editar", [BandejasAJAXController::class, 'editarPedidoReniecAJAX'])->name('editar-pedido');


//opciones de pedido de infomracion (usuarios)
Route::get("/mostrar-pedido-informacion-usuarios",[BandejasAJAXController::class, "obtenerPedidosInformacionAccesoUsuariosReniecAJAX"])->name('datatable-pedido-informacion-usuarios');


//opciones de pedido de infomracion REFERENCIAS
Route::get("/mostrar-pedido-referencia",[BandejasAJAXController::class, "obtenerPedidosInformacionReferenciaAJAX"])->name('datatable-pedido-informacion-referencia');
Route::get("/referencia/{id}/eliminar",[BandejasAJAXController::class, "eliminarPedidoReferenciaAJAX"])->name('eliminar-pedido-referencia');
Route::get("/referencia/{id}/mostrar", [BandejasAJAXController::class, 'mostrarPedidoReferenciaAJAX'])->name('detalle-pedido-referencia');


//opciones de pedido de infomracion REFERENCIAS
Route::get("/mostrar-lista-constancias",[BandejasAJAXController::class, "mostrarListaConstanciaAJAX"])->name('datatable-lista-constancias');
Route::get("/constancias/{id}/eliminar",[BandejasAJAXController::class, "eliminarConstanciaAJAX"])->name('eliminar-constancias');
Route::get("/constancias/{id}/mostrar", [BandejasAJAXController::class, 'mostrarConstanciaAJAX'])->name('detalle-constancias');
Route::get('/constancias/{id}/ver-oficios', [BandejasAJAXController::class, 'oficiosConstancia'])->name('oficios-constancia');
Route::get('/constancias/{id}/ver-usuarios', [BandejasAJAXController::class, 'usuariosConstancia'])->name('usuarios-constancia');

//mandar correos

Route::get("/correopnp/{correo_institucional}", [CorreosController::class, 'actaCreacion'])->name('acta-cre');


//exportar documentos en word
//Route::get("/crear-oficio", [ExportarController::class, 'crearOficio'])->name('crear-oficio');
Route::get("/exportar-pedido-word", [ExportarController::class, 'exportarPedido'])->name('exportar-pedido');

Route::get("/exportar-usuarios", [ExportarController::class, 'exportarUsuarios'])->name('exportar-usuarios');
Route::get("/exportar-usuarios-excel", [ExportarController::class, 'exportarUsu'])->name('exportar-usuarios-excel');

//exportar usuarios en excel por oficios
Route::get("/exportar-pedido-excel", [ExportarController::class, 'exportarPedidoExcel'])->name('exportar-pedido-excel');
Route::post("/exportar-usuarios-de-un-requerimiento-excel", [ExportarController::class, 'exportarUsuExcel'])->name('exportar-usu-oficio-excel');

//BUSQUEDA POR DNI
Route::get("/historial-usuario", [BandejasController::class, 'busquedausuario'])->name('historico-reniec');
Route::post("/historial-excel", [BandejasController::class, 'busquedaHojasdeExcel'])->name('historial-excel');


//agregar usuario

Route::post("/agregar-usu", [BandejasController::class, 'agreUsu'])->name('agregar-usuarios');

//busqueda en la base de datos

Route::get("/busqueda-bd-dirtic/{id}", [BandejasController::class, 'busquedaDirtic'])->name('bd-dirtic');
Route::get("/busqueda-bd-antigua/{id}", [BandejasController::class, 'busquedaAntigua'])->name('bd-antigua');
Route::get("/busqueda-bd-veintediecinueve/{id}", [BandejasController::class, 'veintediecinueve'])->name('bd-veintediecinueve');
Route::get("/busqueda-bd-diecinueve-po/{id}", [BandejasController::class, 'diecinuevepo'])->name('bd-diecinueve-po');
Route::get("/busqueda-bd-desactivacion-veintediecinueve/{id}", [BandejasController::class, 'desactivacionveintediecinueve'])->name('bd-desactivacion-veintediecinueve');
Route::get("/busqueda-bd-cancelacion/{id}", [BandejasController::class, 'cancelacionveinteveinte'])-> name('bd-cancelacion-2020');
Route::get("/busqueda-respaldo-nov/{id}", [BandejasController::class, 'repaldonov'])-> name('bd-respaldo-nov-2021');
Route::get("/busqueda-cancelacion-veinteveintiuno/{id}", [BandejasController::class, 'cancelacionveinteveintiuno'])-> name('bd-cancelacion-veinteveintiuno');
Route::get("/busqueda-cancelacion-veinteveintidos/{id}", [BandejasController::class, 'cancelacionveinteveintidos'])-> name('bd-cancelacion-veinteveintidos');
Route::get("/busqueda-reniec-veinteveintidos/{id}", [BandejasController::class, 'reniecveinteveintidos'])-> name('bd-reniec-veinteveintidos');



//subri actas historial
Route::post("/subir-acta-historial", [BandejasController::class, 'subirActaHistorial'])->name('subir-acta-historial');

//maximo de 5 usurios - bandeja de unidades maspol
Route::get("/usuarios-unidades-mapsol/{codunimaspol}", [BandejasController::class, 'usuariosmaspol'])->name('usuarios.maspol');
Route::get("/usuarios-unidades", [BandejasController::class, 'usuariosmaspolvista'])->name('usuarios.maspol.vista');

