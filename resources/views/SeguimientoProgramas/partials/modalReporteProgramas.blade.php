 <!-- Modal para mostrar información detallada del reporte (modal único) -->
 <div class="modal fade" id="reporteModal" tabindex="-1" aria-labelledby="reporteModalLabel" aria-hidden="true">
     <div class="modal-dialog modal-lg">
         <div class="modal-content">
             <div class="modal-header bg-primary text-white">
                 <h5 class="modal-title" id="reporteModalLabel">Detalles del Reporte</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body" id="reporteModalBody">
                 <!-- Detalles del reporte cargados dinámicamente -->
                 <p>Cargando...</p>
             </div>
             <div class="modal-footer">
                 <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                 @can('eliminar reporte seguimiento')
                     <button type="button" class="btn btn-danger"
                         onclick="eliminarReporte(currentReporteId)">Eliminar</button>
                 @endcan
             </div>
         </div>
     </div>
 </div>


 <x-modal id="programaModal" title="Agregar Nuevo Reporte de Programa"
     form-action="{{ route('reportes_programas.store') }}" enctype="multipart/form-data">
     @csrf
     <input type="hidden" name="programa_id" id="programa_id">

     <!-- Región, Distrito, Municipio en una fila de tres columnas -->
     <div class="row">
         <div class="col-md-4 mb-3">
             <label for="region" class="form-label">Región</label>
             <select class="form-select" name="region" id="region" required>
                 <option value="" selected disabled>Selecciona una región</option>
                 @foreach ($regiones as $region)
                     <option value="{{ $region->ID }}">{{ $region->Nombre }}</option>
                 @endforeach
             </select>
         </div>
         <div class="col-md-4 mb-3">
             <label for="distrito" class="form-label">Distrito</label>
             <select class="form-select" name="distrito" id="distrito" required disabled>
                 <option value="" selected disabled>Selecciona un distrito</option>
             </select>
         </div>
         <div class="col-md-4 mb-3">
             <label for="municipio" class="form-label">Municipio</label>
             <select class="form-select" name="id_municipio_fk" id="municipio" required disabled>
                 <option value="" selected disabled>Selecciona un municipio</option>
             </select>
         </div>
         <div class="col-md-4 mb-3">
            <label for="localidad" class="form-label">Localidad</label>
            <select class="form-select" name="id_localidad" id="localidad" required disabled>
                <option value="" selected disabled>Selecciona una localidad</option>
            </select>
        </div>
     </div>

     <!-- Selector de Programa -->
     <div class="mb-3">
         <label for="programa" class="form-label">Programas Disponibles</label>
         <select class="form-select" name="id_programa_fk" id="programa" required>
             <option value="" selected disabled>Selecciona un programa social</option>
             <option value="50">Sin programas sociales en el municipio</option>
             @foreach ($programas as $programa)
                 <option value="{{ $programa->id_catalogo_dependencias }}">{{ $programa->nombre_dependencia_programa }}
                 </option>
             @endforeach
         </select>
     </div>

     <!-- Fecha de Recepción y Trimestre -->
     <div class="row">
         <div class="col-md-6 mb-3">
             <label for="fecha_recibido" class="form-label">Fecha Recibido</label>
             <input type="date" class="form-control" name="fecha_recibido" id="fecha_recibido" required>
         </div>
         <div class="col-md-6 mb-3">
             <label class="form-label">Trimestre</label>
             <div>
                 @for ($i = 1; $i <= 4; $i++)
                     <div class="form-check form-check-inline">
                         <input class="form-check-input" type="radio" name="trimestre"
                             id="trimestre{{ $i }}" value="{{ $i }}" required>
                         <label class="form-check-label" for="trimestre{{ $i }}">{{ $i }}</label>
                     </div>
                 @endfor
             </div>
         </div>
     </div>

     <div class="row mb-4">
         <!-- Tipo de Apoyo e Importe -->
         <div class="col-md-6">
             <label class="form-label fw-bold mb-2"></label>
             <div class="mb-3">
                 <label for="forma_recepcion" class="form-label fw-bold">Tipo de apoyo entregado</label>
                 <select class="form-select" name="tipo_apoyo" id="tipo_apoyo" required>
                     <option value="NINGUNO">Ninguno</option>
                     <option value="EFECTIVO">Efectivo</option>
                     <option value="TARJETA">Tarjeta</option>
                     <option value="VALES">Vales</option>
                     <option value="ESPECIE">Especie</option>
                 </select>
             </div>
             <div class="mb-3">
                 <label for="importe" class="form-label fw-bold">Importe entregado</label>
                <input type="number" class="form-control" name="importe_entregado" placeholder="$0.00" step="0.01" min="0" lang="es" >
             </div>
         </div>

         <!-- Beneficiados -->
         <div class="col-md-6">
             <label class="form-label fw-bold mb-2">Beneficiados</label>
             <div class="row g-3">
                 <div class="col-6">
                     <label for="beneficiarios_hombres" class="form-label">Hombres</label>
                     <input type="number" class="form-control" name="beneficiarios_hombres"
                         id="beneficiarios_hombres" placeholder="Cantidad" >
                 </div>
                 <div class="col-6">
                     <label for="beneficiarios_mujeres" class="form-label">Mujeres</label>
                     <input type="number" class="form-control" name="beneficiarios_mujeres"
                         id="beneficiarios_mujeres" placeholder="Cantidad" >
                 </div>
                 <div class="col-6">
                     <label for="beneficiarios_ninos" class="form-label">Niños</label>
                     <input type="number" class="form-control" name="beneficiarios_ninos" id="beneficiarios_ninos"
                         placeholder="Cantidad" >
                 </div>
                 <div class="col-6">
                     <label for="beneficiarios_ninas" class="form-label">Niñas</label>
                     <input type="number" class="form-control" name="beneficiarios_ninas" id="beneficiarios_ninas"
                         placeholder="Cantidad" >
                 </div>
             </div>
         </div>
     </div>

     <!-- Forma de Recepción y Detalles -->
     <div class="row mb-3">
         <div class="col-md-6">
             <label for="forma_recepcion" class="form-label">Forma de Recepción</label>
             <select class="form-select" name="forma_recepcion" id="forma_recepcion" required
                 onchange="toggleRecepcionInput(this)">
                 <option value="" selected disabled>Selecciona una opción</option>
                 <option value="Recibido en archivo digital">Recibido en archivo digital</option>
                 <option value="Recibido los originales y anexos">Recibido los originales y anexos</option>
             </select>
         </div>
         <div class="col-md-6" id="detallesRecepcionDigital" style="display: none;">
             <label for="detalles_recepcion" class="form-label">Detalles de Recepción Digital</label>
             <input type="text" class="form-control" name="detalles_recepcion" id="detalles_recepcion"
                 placeholder="Especifique detalles de la recepción digital">
         </div>
     </div>

     <!-- Observaciones y Archivo -->
     <div class="mb-3">
         <label for="observaciones_programa" class="form-label">Observaciones al Programa</label>
         <textarea class="form-control" name="observaciones_programa" id="observaciones_programa" rows="3"></textarea>
     </div>
     <div class="mb-3">
         <label for="observaciones_relevantes" class="form-label">Observaciones Relevantes</label>
         <select class="form-select" name="observaciones_relevantes" id="observaciones_relevantes" required>
             @foreach ($observaciones as $key => $value)
                 <option value="{{ $value }}">{{ $value }}</option>
             @endforeach
         </select>
     </div>
     <div class="mb-3">
         <label for="tratamiento_observaciones" class="form-label">Tratamiento de Observaciones</label>
         <textarea class="form-control" name="tratamiento_observaciones" id="tratamiento_observaciones" maxlength="160" rows="3"></textarea>
     </div>
     <div class="mb-3">
         <label for="archivo_reporte" class="form-label">Subir formato de reporte de programa</label>
         <input type="file"  class="form-control" accept=".pdf" name="archivo_reporte"
             id="archivo_reporte">
     </div>
 </x-modal>

 <!-- Modal para agregar observaciones relevantes -->
 <x-modal id="observacionesModal" title="Agregar Observaciones Relevantes"
     form-action="{{ route('observaciones_relevantes.store') }}" enctype="multipart/form-data">
     @csrf
     <label for="observaciones_relevantes" class="form-label">Observaciones Relevantes</label>
               <input type="text" class="form-control" name="observaciones_relevantes" id="observaciones_relevantes">
               <br>
 </x-modal>


