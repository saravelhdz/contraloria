<!-- Modal para agregar/editar obra -->
<x-modal id="obraModal" title="Agregar Nueva Obra" form-action="{{ route('obras.store') }}">
    <input type="hidden" name="obra_id" id="obra_id">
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
    <div class="mb-3">
        <label for="nombre_obra" class="form-label">Nombre de la Obra</label>
        <textarea class="form-control" name="nombre_obra" id="nombre_obra" rows="3" required></textarea>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="monto_obra" class="form-label">Monto de la Obra</label>
            <input type="text" class="form-control" name="monto_obra" id="monto_obra" required placeholder="$00.00" oninput="formatMontoObra(this)">
        </div>
        <div class="col-md-6 mb-3">
            <label for="estatus" class="form-label">Estatus</label>
            <select class="form-select" name="estatus" id="estatus">
                <option value="No iniciada">No iniciada</option>
                <option value="En proceso">En proceso</option>
                <option value="Terminada">Terminada</option>
                <option value="Cancelada">Cancelada</option>
                <option value="Suspendida">Suspendida</option>
                <option value="Otro">Otro</option>
            </select>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="fecha_inicio" class="form-label">Fecha de Inicio</label>
            <input type="date" class="form-control" name="fecha_inicio" id="fecha_inicio" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="fecha_termino" class="form-label">Fecha de Término</label>
            <input type="date" class="form-control" name="fecha_termino" id="fecha_termino" required>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="tipo_obra" class="form-label">Tipo de Obra</label>
            <select class="form-select" name="id_tipoObra_fk" id="tipo_obra" required>
                <option value="" selected disabled>Selecciona el tipo de obra</option>
                @foreach ($tiposObra as $tipo)
                    <option value="{{ $tipo->id_tipo_obra }}">{{ $tipo->tipo_obra }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 mb-3">
            <label for="recurso_obra" class="form-label">Recurso de la Obra</label>
            <select class="form-select" name="recurso_obra" id="recurso_obra" required onchange="toggleRecursoInput(this)">
                <option value="" selected disabled>Selecciona el recurso de la obra</option>
                <option value="Federal">Federal</option>
                <option value="Estatal">Estatal</option>
                <option value="Mezcla de recursos">Mezcla de recursos</option>
                <option value="Propio">Propio</option>
                <option value="Ramo 33 (fondo lll)">Ramo 33 (fondo lll)</option>
                <option value="Otro">Otro</option>
            </select>
        </div>
    </div>
    <div class="mb-3" id="recursoDetailsContainer" style="display: none;">
        <label for="porcentajes_recurso" class="form-label">Observaciones a los recursos (porcentajes)</label>
        <input type="text" class="form-control" name="porcentajes_recurso" id="porcentajes_recurso" placeholder="Describa el recurso">
    </div>
</x-modal>
<!-- Fin Modal para agregar/editar obra -->



<!-- Modal para agregar tipo de  obra -->
<x-modal id="tipoObraModal" title="Agregar Tipo de Obra" form-action="{{ route('obras.agregarTipo') }}">
    <div class="mb-3">
        <label for="tipo_obra" class="form-label">Tipo de Obra</label>
        <input type="text" class="form-control" name="tipo_obra" id="tipo_obra" required>
    </div>
</x-modal>
<!--Fin Modal para agregar tipo de  obra -->
