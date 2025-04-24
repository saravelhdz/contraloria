<x-app-layout>
    <x-slot name="header">
        {{ __('Municipios  ')   }}   

        @role(['Superusuario', 'Director', 'Jefe de Departamento'])
         <a href="{{ route('exportar.municipios') }}" class="btn btn-outline-success" title="Exportar a Excel">
            <i class="ri-file-excel-2-line"></i>
        </a>
        @endrole
    </x-slot>
        
    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card widget-flat">
                        <div class="card-body">
                            <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Folio</th>
                                        <th>Municipio</th>
                                        <th>Directorio</th>
                                        <th>Distrito</th>
                                        <th>Región</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($municipios as $municipio)
                                        <tr>
                                            <td>{{ $municipio->Folio }}</td>
                                            <td>{{ $municipio->Nombre }}</td>
                                            <td>
                                                <strong>Nombre:</strong> {{ $municipio->nombre_presidente }} <br>
                                                <strong>Teléfono:</strong> {{ $municipio->telefono }} <br>
                                                <strong>Correo:</strong> {{ $municipio->correo }}
                                            </td>
                                            <td>{{ $municipio->distrito->Nombre }}</td>
                                            <td>{{ $municipio->distrito->region->Nombre }}</td>
                                            <td>
                                                @can('editar municipio')
                                                <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                                                    data-bs-target="#editModal" data-id="{{ $municipio->ID }}"
                                                    data-folio="{{ $municipio->Folio }}"
                                                    data-nombre="{{ $municipio->Nombre }}"
                                                    data-nombre_presidente="{{ $municipio->nombre_presidente }}"
                                                    data-telefono="{{ $municipio->telefono }}"
                                                    data-correo="{{ $municipio->correo }}">
                                                    <i class="ri-edit-2-fill" title="Editar"></i>
                                                </button>
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <!-- Modal para editar el municipio -->
                            <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel"
                                aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title" id="editModalLabel">Editar Municipio</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form id="editMunicipioForm" method="POST"
                                                action="{{ route('municipios.update', ':id') }}">
                                                @csrf
                                                @method('PUT')
                                                <div class="mb-3">
                                                    <label for="nombre" class="form-label">Nombre del
                                                        Municipio</label>
                                                    <p id="nombre" class="form-control-plaintext"></p>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="folio" class="form-label">Folio</label>
                                                    <input type="text" class="form-control" id="folio"
                                                        name="folio" value="" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="nombre_presidente" class="form-label">Nombre del
                                                        Presidente municipal</label>
                                                    <input type="text" class="form-control" id="nombre_presidente"
                                                        name="nombre_presidente" value="">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="telefono" class="form-label">Telefono</label>
                                                    <input type="text" class="form-control" id="telefono"
                                                        name="telefono" value="">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="correo" class="form-label">correo electronico</label>
                                                    <input type="text" class="form-control" id="correo"
                                                        name="correo" value="">
                                                </div>
                                                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Fin de modal -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script para manejar el modal -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var editModal = document.getElementById('editModal');
            editModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget; // Botón que activó el modal
                var id = button.getAttribute('data-id'); // Aquí se obtiene el 'ID'
                var folio = button.getAttribute('data-folio');
                var nombre_presidente = button.getAttribute('data-nombre_presidente');
                var telefono = button.getAttribute('data-telefono');
                var correo = button.getAttribute('data-correo');
                var nombre = button.getAttribute('data-nombre');

                // Actualizamos los valores del formulario dentro del modal
                var modalFolioInput = editModal.querySelector('#folio');
                var modalNombrePresidenteInput = editModal.querySelector('#nombre_presidente');
                var modalTelefonoInput = editModal.querySelector('#telefono');
                var modalCorreoInput = editModal.querySelector('#correo');
                var modalNombreText = editModal.querySelector('#nombre');
                var form = document.getElementById('editMunicipioForm');

                modalFolioInput.value = folio;
                modalNombrePresidenteInput.value = nombre_presidente;
                modalTelefonoInput.value = telefono;
                modalCorreoInput.value = correo;
                modalNombreText.textContent = nombre;

                // Reemplazamos :id en la URL con el ID correcto
                var action = form.getAttribute('action');
                form.setAttribute('action', action.replace(':id', id));

                // Debug: muestra la URL generada en la consola
                //console.log('URL generada:', form.getAttribute('action'));
            });
        });
    </script>
</x-app-layout>
