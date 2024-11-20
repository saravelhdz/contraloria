<x-modal id="newBuzonModal" title="Agregar Nuevo Buzón" form-action="{{ route('buzones.store') }}">
    <div class="mb-3">
        <label for="numero_buzon" class="form-label">Número de Buzón</label>
        <input type="text" class="form-control" id="numero_buzon" name="numero_buzon" required>
    </div>

    <div class="mb-3">
        <label for="ubicacion" class="form-label">Ubicación</label>
        <input type="text" class="form-control" id="ubicacion" name="ubicacion" required>
    </div>

    <div class="mb-3">
        <label for="region_fk" class="form-label">Región</label>
        <select class="form-control" id="region_fk" name="region_fk" required>
            <option value="">Seleccionar Región</option>
            @foreach ($regiones as $region)
                <option value="{{ $region->ID }}">{{ $region->Nombre }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="tipo" class="form-label">Tipo</label>
        <select class="form-control" id="tipo" name="tipo" required>
            <option value="">Seleccionar Tipo</option>
            <option value="1">Dependencia/Entidad</option>
            <option value="2">Programa Federal</option>
            <option value="3">Programa Social</option>
            <!-- Agrega más opciones de tipo según tu base de datos -->
        </select>
    </div>

    <!-- Campo de selección de Dependencia -->
    <div class="mb-3">
        <label for="ente_fk" class="form-label">Dependencia</label>
        <select class="form-control" id="ente_fk" name="ente_fk" required>
            <option value="">Seleccionar Dependencia</option>
            <!-- Las dependencias se cargarán aquí dinámicamente -->
        </select>
    </div>
</x-modal>
