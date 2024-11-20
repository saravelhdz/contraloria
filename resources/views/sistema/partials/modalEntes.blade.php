<!-- Modal Registrar Dependencia/Programa -->
<x-modal id="modalRegistrarEnte" title="Registrar Dependencia/Programa" form-action="{{ route('registrar_ente') }}">
    <div class="mb-3">
        <label for="txtAgregarTipo" class="form-label">Tipo</label>
        <select class="form-control form-control-sm" name="txtAgregarTipo" id="txtAgregarTipo" required>
            <option value="1">Dependencia/Entidad</option>
            <option value="2">Programa Federal</option>
            <option value="3">Programa Social</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="nombre_dpm" class="form-label">Nombre de la Dependencia, Programa o Municipio</label>
        <input type="text" class="form-control form-control-sm" name="nombre_dpm" id="nombre_dpm" required>
    </div>
</x-modal>

<!-- Fin Modal Registrar Dependencia/Programa -->

<!-- Modal Editar Dependencia/Programa -->
<div id="modalEditarEnte" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title">Editar Dependencia/Programa</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Tipo</label>
                        <select class="form-control form-control-sm" name="txtAgregarTipo" id="editTipo" required>
                            <option value="1">Dependencia/Entidad</option>
                            <option value="2">Programa Federal</option>
                            <option value="3">Programa Social</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Nombre de la Dependencia, Programa o Municipio</label>
                        <input class="form-control form-control-sm" id="editNombre" name="nombre_dpm" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Fin Modal Editar Dependencia/Programa -->

<!-- Modal Registrar Tramite/Servicio -->
<x-modal id="modalRegistrarTramite" title="Registrar Trámite/Servicio" form-action="{{ route('registrar_tramite') }}">
    <div class="mb-3">
        <label for="txtAgregarTipo" class="form-label">Tipo</label>
        <select class="form-control form-control-sm" name="tipo_tramite" id="txtAgregarTipo">
            <option value="tramite">Trámite</option>
            <option value="servicio">Servicio</option>
        </select>
    </div>

    <div class="mb-3">
        <label for="ente" class="form-label">Dependencia o Programa</label>
        <select class="form-control form-control-sm" name="ente" id="ente">
            @foreach ($entes as $dep)
                <option value="{{ $dep->id_catalogo_dependencias }}">{{ $dep->nombre_dependencia_programa }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="nombre_tramite" class="form-label">Nombre del Trámite o Servicio</label>
        <input type="text" class="form-control form-control-sm" name="nombre_tramite" id="nombre_tramite">
    </div>
</x-modal>

<!-- Fin Modal Registrar Tramite/Servicio -->

<!-- Modal para mostrar Trámites de una Dependencia -->
<div id="modalVerTramites" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h4 class="modal-title">Trámites/Servicios de la Dependencia</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Aquí se llenará la lista de trámites -->
                <ul id="listaTramites" class="list-group">
                    <!-- Lista de trámites irá aquí -->
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
