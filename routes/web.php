<?php

use App\Http\Controllers\BuzonesController;
use App\Http\Controllers\ComiteController;
use Rap2hpoutre\LaravelLogViewer\LogViewerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\UsuariosController;
use App\Http\Controllers\MunicipioController;
use App\Http\Controllers\EnteController;
use App\Http\Controllers\IntegrantesComiteController;
use App\Http\Controllers\DocumentacionGeneradaController;
use App\Http\Controllers\EntregaReportesController;
use App\Http\Controllers\ReportesComiteController;
use App\Http\Controllers\ObrasController;
use App\Http\Controllers\LineaAnticorrupcionController;
use App\Http\Controllers\LocalidadController;

//RUTAS MICROSITIO
Route::get('/', [WelcomeController::class, 'index']);
Route::view('contraloria', '/micrositio/contraloriasocial')->name('contraloriasocial');
Route::view('formatos', '/micrositio/formatos')->name('formatos');
Route::view('presupuesto2023', '/micrositio/presupuesto2023')->name('presupuesto2023');
Route::view('presupuesto2024', '/micrositio/presupuesto2024')->name('presupuesto2024');
Route::view('buzones', '/micrositio/buzones')->name('buzones');
Route::get('/buzon_publico/{id}', [BuzonesController::class, 'buzonPublico'])->name('buzonPublico');
Route::post('/buzon_publico', [BuzonesController::class, 'ComentarioBuzonPublico'])->name('buzon.publico');

//RUTAS GENERALES DEL SISTEMA
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [WelcomeController::class, 'dashboard'])->name('dashboard');

    //INTEGRANTES DE COMITES (accede CM y SPS)
    Route::get('/registrar_integrantes/{id}', [IntegrantesComiteController::class, 'index'])->name('integrantes.index');

    //LOG
    Route::get('log', [LogViewerController::class, 'index'])->name('log-viewer');

    //USUARIOS
    Route::resource('usuarios', UsuariosController::class);
    Route::get('usuarios/toggleStatus/{id}', [UsuariosController::class, 'toggleStatus'])->name('usuarios.toggleStatus');
    Route::get('ver_permisos', [UsuariosController::class, 'permisos'])->name('ver.permisos');
    Route::post('asignar_permiso', [UsuariosController::class, 'assignPermissions'])->name('permissions.assign');
    Route::post('permissions/store', [UsuariosController::class, 'agregarPermiso'])->name('permissions.agregar');
    Route::get('/roles/{role}/permissions', [UsuariosController::class, 'getRolePermissions']);

    // Rutas AJAX para cargar distritos y municipios
    Route::get('/regiones/{regionId}/distritos', [ObrasController::class, 'getDistritos'])->name('regiones.distritos');
    Route::get('/distritos/{distritoId}/municipios', [ObrasController::class, 'getMunicipios'])->name('distritos.municipios');
    Route::get('/municipios/{municipioId}/localidades', [ObrasController::class, 'getLocalidades'])->name('municipio.localidades');
});

//RUTAS DEL DEPARTAMENTO DE CAPACITACION A MUNICIPIOS
Route::group(['middleware' => ['auth', 'department.access:CM']], function () {
    //MUNICIPIOS
    Route::get('/municipios', [MunicipioController::class, 'index'])->name('municipios.index');
    Route::put('/actualizar_municipios/{id}', [MunicipioController::class, 'update'])->name('municipios.update');

    //comites
    Route::get('/comites', [ComiteController::class, 'index'])->name('comites.index');
    Route::get('/registrar_comite/{id}/{year}', [ComiteController::class, 'crearComite'])->name('crearComite');
    Route::post('/guardar_comite', [ComiteController::class, 'store'])->name('comites.store');
    Route::put('/editar_comites/{id}', [ComiteController::class, 'update'])->name('comites.update');
    Route::post('/subir_documentacion/{fileType}', [ComiteController::class, 'uploadDocumentacion'])->name('comites.documentacion');
    Route::delete('/comites/eliminar-documento', [ComiteController::class, 'eliminarDocumento'])->name('comites.eliminarDocumento');
    Route::get('/comites/{id}/documentacion', [ComiteController::class, 'obtenerEstadoDocumentacion'])->name('comites.obtenerEstadoDocumentacion');
    Route::put('/comite_capacitado/{id}', [ComiteController::class, 'comitesCapacitados'])->name('comites.capacitados');
    Route::post('/comite/validacion/{id}', [ComiteController::class, 'validarComite'])->name('comite.validacion');

    //integrantes
   // Route::get('/registrar_integrantes/{id}', [IntegrantesComiteController::class, 'index'])->name('integrantes.index');
    Route::post('/guardar_integrante', [IntegrantesComiteController::class, 'store'])->name('integrantes.store');
    Route::put('/integrantes/{id}', [IntegrantesComiteController::class, 'update'])->name('integrantes.update');
    Route::delete('/eliminar_integrantes/{id}', [IntegrantesComiteController::class, 'destroy'])->name('integrantes.destroy');
    Route::post('/integrantes/{fileType}/documentacion', [IntegrantesComiteController::class, 'uploadDocument'])->name('integrantes.documentacion');
    Route::delete('/integrantes/eliminar-documento', [IntegrantesComiteController::class, 'deleteDocument'])->name('integrantes.deleteDocument');
    Route::get('/integrantes/{id}/documentacion', [IntegrantesComiteController::class, 'getDocumentStatus'])->name('integrantes.getDocumentStatus');

    //documentos
    Route::get('/constancia_integrante/{id}', [DocumentacionGeneradaController::class, 'constanciaIntegrante'])->name('constancia_integrante');
    Route::get('/credenciales/{id}', [DocumentacionGeneradaController::class, 'credencialIntegrante'])->name('credencial_integrante');
    Route::get('/constancia_municipio/{id}', [DocumentacionGeneradaController::class, 'constanciaMunicipio'])->name('constancia_municipio');

    //reportes
    Route::get('/resumen_acreditaciones', [ReportesComiteController::class, 'index'])->name('resumen.index');
    Route::get('/detalle-municipios/{tipo}/{anio}', [ReportesComiteController::class, 'detalleMunicipios'])->name('detalle.municipios');
    Route::get('/detalle-integrantes/{anio}', [ReportesComiteController::class, 'detalleIntegrantes']);
    Route::get('/export-to-excel/{reportType}/{selectedYear}', [ReportesComiteController::class, 'exportToExcel'])->name('export.to.excel');
    Route::get('/exportar-acreditacion-comites/{anio}', [ReportesComiteController::class, 'exportExcelComites'])->name('export.excel.comites');
    Route::get('/export-to-excel/integrantes/{selectedYear}/{region}', [ReportesComiteController::class, 'exportToExcelIntegrantes'])
    ->name('export.excel.integrantes');
    Route::get('/exportar-municipios', [MunicipioController::class, 'export'])->name('exportar.municipios');
    
});

//RUTAS DEL DEPARTAMENTO DE ATENCION CIUDADANA
Route::group(['middleware' => ['auth', 'department.access:AC']], function () {
    //ENTES
    Route::get('/entes', [EnteController::class, 'index'])->name('entes.index');
    Route::post('/registrar_ente', [EnteController::class, 'registrarEnte'])->name('registrar_ente');
    Route::post('/registrar_tramite', [EnteController::class, 'registrarTramite'])->name('registrar_tramite');
    Route::put('/editar_ente/{id}', [EnteController::class, 'editarEnte'])->name('editar_ente');
    Route::delete('/eliminar_ente/{id}', [EnteController::class, 'eliminarEnte'])->name('eliminar_ente');
    Route::get('/tramites-dependencia/{id}', [EnteController::class, 'obtenerTramites'])->name('tramites.dependencia');
    Route::delete('/eliminar-tramite/{id}', [EnteController::class, 'eliminarTramite'])->name('eliminar.tramite');

    //buzones
    Route::get('/catalogo_buzones', [BuzonesController::class, 'index'])->name('buzon.index');
    Route::get('/informes_uzones', [BuzonesController::class, 'informes'])->name('buzon.informes');
    Route::get('/obtener-dependencias/{tipo}', [EnteController::class, 'obtenerDependencias']);
    Route::post('/buzones', [BuzonesController::class, 'store'])->name('buzones.store');
    Route::get('/descargarQR/{id}', [BuzonesController::class, 'descargarQR'])->name('buzones.descargarQR');
    Route::get('/formato_queja/{id}', [DocumentacionGeneradaController::class, 'formatoQueja'])->name('buzones.formatoQueja');
    Route::get('/buzones/{id}/editar', [BuzonesController::class, 'edit'])->name('buzones.edit');
    Route::post('/buzones/{id}/actualizar', [BuzonesController::class, 'update'])->name('buzones.update');
    Route::delete('/buzones/{id}/eliminar', [BuzonesController::class, 'destroy'])->name('buzones.destroy');
    Route::get('/buzon/{id}/comentarios', [BuzonesController::class, 'verComentarios'])->name('buzon.comentarios');
    Route::get('/comentario/{id}', [BuzonesController::class, 'verComentario'])->name('comentario.verComentarios');
    Route::delete('/comentario/{id}', [BuzonesController::class, 'eliminarComentario'])->name('comentario.eliminarComentario');
    Route::post('/comentario/marcar-abierto/{id}', [BuzonesController::class, 'marcarComoAbierto'])->name('comentario.marcarAbierto');
    Route::get('/linea_anticorrupcion', [LineaAnticorrupcionController::class, 'index'])->name('linea.index');
    Route::post('/linea_anticorrupcion', [LineaAnticorrupcionController::class, 'store'])->name('linea.store');
    Route::get('/lista_anticorrupcion', [LineaAnticorrupcionController::class, 'show'])->name('lista.show');
});

//RUTAS DEL DEPARTAMENTO DE SEGUIMIENTO A PROGRAMAS SOCIALES
Route::group(['middleware' => ['auth', 'department.access:SPS']], function () {
    //LOCALIDADES
    Route::get('/localidades', [LocalidadController::class, 'index'])->name('localidades.index');
    Route::post('/localidades', [LocalidadController::class, 'store'])->name('localidades.store');
    Route::post('/localidades/{id}/update', [LocalidadController::class, 'update'])->name('localidades.update');
    Route::delete('/localidades/{id}', [LocalidadController::class, 'destroy'])->name('localidades.destroy');

    //PROGRAMAS SOCIALES
    Route::get('/reportes_obra', [EntregaReportesController::class, 'indexObra'])->name('entregaReportes.indexObra');
    Route::post('/reporte_obras', [EntregaReportesController::class, 'store'])->name('reporte_obras.store');
    Route::get('/reportes/{id}', [EntregaReportesController::class, 'obtenerReporte'])->name('reportes.obtener');
    Route::get('/obras-disponibles/{municipioId}', [ObrasController::class, 'obrasDisponibles'])->name('obras.disponibles');
    Route::get('/reportes_programas', [EntregaReportesController::class, 'indexProgramas'])->name('reportes_programas.index');
    Route::post('/reporte_programas/store', [EntregaReportesController::class, 'storeProgramas'])->name('reportes_programas.store');
    Route::get('/reportes_programas/{id}', [EntregaReportesController::class, 'showProgramas'])->name('reportes_programas.show');
    Route::get('/informe_reportes', [EntregaReportesController::class, 'indexinforme'])->name('reportes.informes');

    Route::delete('/_eliminar_reportes_obra/{id}', [EntregaReportesController::class, 'destroyObra'])->name('reportes_obra.destroy');
    Route::delete('/_eliminar_reportes_programas/{id}', [EntregaReportesController::class, 'destroyPrograma'])->name('reportes_programas.destroy');
    Route::post('/observaciones_relevantes', [EntregaReportesController::class, 'ObservacionesRelevantes'])->name('observaciones_relevantes.store');
    Route::get('/validar-acreditacion-municipio/{id}', [EntregaReportesController::class, 'validarMunicipio']);
    Route::put('/reportes/programas/{id}', [EntregaReportesController::class, 'updatePrograma'])->name('reportes.programa.update');

    //OBRAS
    Route::get('/obras', [ObrasController::class, 'index'])->name('obras.index');
    Route::post('/guardar_obras', [ObrasController::class, 'store'])->name('obras.store');
    Route::get('/ver_obras/{id}', [ObrasController::class, 'show'])->name('obras.show');
    Route::put('/reportes/obra/{id}', [EntregaReportesController::class, 'updateObra'])->name('reportes.obra.update');







    Route::delete('/eliminar_obra/{id}', [ObrasController::class, 'destroy'])->name('obras.destroy');
    Route::post('/agregar_tipo_obra', [ObrasController::class, 'agregarTipo'])->name('obras.agregarTipo');
    Route::get('/localidades/{localidadId}/obras', [ObrasController::class, 'getObras'])->name('localidad.obras');
    Route::get('/obras/{obraId}/gastos', [ObrasController::class, 'getGastosObra'])->name('obras.gastos');
    Route::get('/exportar-reporte-obra/{anio}', [ObrasController::class, 'exportObra'])->name('exportar.reporteObras');
    Route::get('/exportar-programas-obras', [EntregaReportesController::class, 'exportarProgramasObras'])->name('exportar.programas.obras');
    Route::get('/exportar-obras-total', [EntregaReportesController::class, 'exportarObrasTotalregion'])->name('exportar.obras.total');
    Route::get('/exportar-obrasProgramas-total', [EntregaReportesController::class, 'exportarObrasProgramasTotalregion'])->name('exportar.obrasprogramas.total');
    Route::get('/exportar-trimestral', [EntregaReportesController::class, 'exportarTrimestral'])->name('exportar.trimestral');
    Route::get('/exportar-municipios-capacitados', [EntregaReportesController::class, 'exportarMunicipiosCappacitadosDirectorio'])->name('exportar.municipiosCapacitados');

});

require __DIR__ . '/auth.php';
