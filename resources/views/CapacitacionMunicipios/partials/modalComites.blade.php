  <!-- Modal para cargar archivos -->
  <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="uploadModalLabel">Documentación de Comité</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="uploadSection1"></div><br>
                <div id="uploadSection2"></div><br>
                <div id="uploadSection3"></div><br>
            </div>
        </div>
    </div>
</div>
<!-- Fin modal para cargar archivos -->

<!-- Modal de comité capacitado -->
<div class="modal fade" id="capacitadosModal" tabindex="-1" aria-labelledby="capacitadosModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="capacitadosModalLabel">Actualizar Comité Capacitado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="capacitadosForm" method="POST">
                @method('PUT')
                @csrf
                <div class="modal-body">
                    <!-- Selección de Fecha -->
                    <div class="mb-3">
                        <label for="fecha" class="form-label">Fecha</label>
                        <input type="date" id="fecha" name="fecha" class="form-control" required>
                    </div>
                    <!-- Selección de Usuario del Departamento -->
                    <div class="mb-3">
                        <label for="usuario" class="form-label">Usuario del Departamento</label>
                        <select id="usuario" name="usuario" class="form-select" required>
                            <option value="">Seleccione un usuario</option>
                            @foreach ($usuariosDepartamento as $usuario)
                                <option value="{{ $usuario->id }}">{{ $usuario->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Actualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!--Fin modal de comité capacitado -->

<!-- Modal validar comite -->
<div class="modal fade" id="fechaModal" tabindex="-1" aria-labelledby="fechaModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="fechaModalLabel">Seleccionar Fecha para el Comité</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="fechaForm" action="" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="fecha">Fecha</label>
                        <input type="date" class="form-control" id="fecha" name="fecha" required>
                    </div>
                    <input type="hidden" id="comiteId" name="comite_id" value=""><br>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Validar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Fin modal validar comite -->