<!-- Modal para agregar Localidades -->
<x-modal id="createLocalidadModal" title="Agregar Nueva Localidad" form-action="{{ route('localidades.store') }}">
    <input type="hidden" name="localidad_id" id="localidad_id">
    <div class="row">
        <div class="mb-3 col-md-4">
            <label for="region" class="form-label">Región</label>
            <select class="form-select" name="region" id="modal-region" required>
                <option value="" selected disabled>Selecciona una región</option>
                @foreach ($regiones as $region)
                    <option value="{{ $region->ID }}">{{ $region->Nombre }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3 col-md-4">
            <label for="distrito" class="form-label">Distrito</label>
            <select class="form-select" name="distrito" id="modal-distrito" required disabled>
                <option value="" selected disabled>Selecciona un distrito</option>
            </select>
        </div>
        <div class="mb-3 col-md-4">
            <label for="municipio" class="form-label">Municipio</label>
            <select class="form-select" name="municipio" id="modal-municipio" required disabled>
                <option value="" selected disabled>Selecciona un municipio</option>
            </select>
        </div>
        <div class="mb-3 col-md-4">
            <label for="ambito" class="form-label">Ambito</label>
            <select class="form-select" name="ambito" id="modal-ambito" required>
                <option value="" selected disabled>Selecciona un ambito</option>
                <option value="R">Rural</option>
                <option value="U">Urbano</option>
            </select>
        </div>
    </div>
    <div class="mb-3">
        <label for="nombre_localidad" class="form-label">Nombre de la localidad</label>
        <textarea class="form-control" name="nombre_localidad" id="nombre_localidad" rows="1" required></textarea>
    </div>
</x-modal>
<!-- Fin Modal para agregar Localidad -->


<!-- Modal para Editar Localidad -->
<x-modal id="editModal" title="Editar Localidad" size="lg" form-action="">
    <div class="mb-3">
        <label for="localidad_nombre" class="form-label">Nombre de la Localidad</label>
        <input type="text" class="form-control" name="localidad_nombre" id="localidad_nombre" required>
    </div>
</x-modal>
<!-- fIN Modal para Editar Localidad -->
