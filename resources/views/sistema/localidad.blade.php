<x-app-layout>
    <x-slot name="header">
        {{ __('Localidades') }}
    </x-slot>

    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card widget-flat">
                        <div class="card-body">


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
                                    <select class="form-select" name="municipio" id="municipio" required disabled>
                                        <option value="" selected disabled>Selecciona un municipio</option>
                                    </select>
                                </div>

                                <!-- Botón para consultar localidades -->
                                <form method="GET" action="{{ route('localidades.index') }}">
                                    <input type="hidden" name="municipioID" id="municipioInput">
                                    <div class="text-center">
                                        <button type="submit" id="consultar" class="btn btn-primary"
                                            disabled>Consultar</button>
                                    </div>
                                </form>
                            </div>

                            <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Municipio</th>
                                        <th>Nombre de Localidad</th>
                                        <th>Ámbito</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($localidades as $localidad)
                                        <tr>
                                            <td>{{ $localidad->id_localidad }}</td>
                                            <td>{{ $localidad->municipio->Nombre}}</td>
                                            <td>{{ $localidad->localidad_nombre }}</td>
                                            <td>{{ $localidad->ambito }}</td>
                                            <td>

                                                <!-- Botón para Editar -->
                                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                                    data-bs-target="#editModal{{ $localidad->id_localidad }}">Editar</button>

                                                <!-- Botón para Eliminar -->
                                                <form
                                                    action="{{ route('localidades.destroy', $localidad->id_localidad) }}"
                                                    method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('¿Seguro que deseas eliminar esta localidad?')">Eliminar</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <!-- Modal para Editar Localidad -->
                                        <div class="modal fade" id="editModal{{ $localidad->id_localidad }}"
                                            tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Editar Localidad</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="Cerrar"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <form
                                                            action="{{ route('localidades.update', $localidad->id_localidad) }}"
                                                            method="POST">
                                                            @csrf
                                                            <div class="mb-3">
                                                                <label for="localidad_nombre" class="form-label">Nombre
                                                                    de la Localidad</label>
                                                                <input type="text" class="form-control"
                                                                    name="localidad_nombre"
                                                                    value="{{ $localidad->localidad_nombre }}"
                                                                    required>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="submit" class="btn btn-success">Guardar
                                                                    cambios</button>
                                                                <button type="button" class="btn btn-secondary"
                                                                    data-bs-dismiss="modal">Cerrar</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>


<script src="{{ asset('js/SPS/catalogoLocalidad.js') }}"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const municipioSelect = document.getElementById("municipio");
        const consultarButton = document.getElementById("consultar");
        const municipioInput = document.getElementById("municipioInput");

        municipioSelect.addEventListener("change", function() {
            municipioInput.value = municipioSelect.value;
            consultarButton.disabled = !municipioSelect.value;
        });
    });
</script>
