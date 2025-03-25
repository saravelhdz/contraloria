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
                            </div>
                            
                            <form id="autoSubmitForm" method="GET" action="{{ route('localidades.index') }}">
                                <input type="hidden" name="municipioID" id="municipioInput">
                            </form>

                            <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                                <thead>
                                    <tr align="center">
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
                                            <td>{{ $localidad->municipio->Nombre }}</td>
                                            <td>{{ $localidad->localidad_nombre }}</td>
                                            <td align="center">
                                                <span class="badge bg-info">
                                                    @switch($localidad->ambito)
                                                        @case('U')
                                                            <span class="badge bg-info">URBANO</span>
                                                        @break

                                                        @case('R')
                                                            <span class="badge bg-info">RURAL</span>
                                                        @break

                                                        @default
                                                            <span class="badge bg-info">{{ $localidad->ambito }}</span>
                                                    @endswitch
                                                </span>
                                            </td>

                                            <td align="center">
                                                <!-- Botón para Editar -->
                                                @can('editar localidad')
                                                <button type="button" class="btn btn-primary btn-sm edit-button"
                                                    data-bs-toggle="modal" data-bs-target="#editModal"
                                                    data-id="{{ $localidad->id_localidad }}"
                                                    data-nombre="{{ $localidad->localidad_nombre }}"
                                                    data-action="{{ route('localidades.update', $localidad->id_localidad) }}">
                                                    <i class="ri-edit-2-fill" title="Editar"></i>
                                                </button>
                                                @endcan
                                                <!-- Botón para Eliminar -->
                                                @can('eliminar localidad')
                                                <form
                                                    action="{{ route('localidades.destroy', $localidad->id_localidad) }}"
                                                    method="POST" style="display:inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('¿Seguro que deseas eliminar esta localidad?')"
                                                        title="Eliminar"><i class="ri-delete-bin-fill"></i></button>
                                                </form>
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal para Editar Localidad -->
    <x-modal id="editModal" title="Editar Localidad" size="lg" form-action="">
        <div class="mb-3">
            <label for="localidad_nombre" class="form-label">Nombre de la Localidad</label>
            <input type="text" class="form-control" name="localidad_nombre" id="localidad_nombre" required>
        </div>
    </x-modal>
    <!-- fIN Modal para Editar Localidad -->
</x-app-layout>


<script src="{{ asset('js/SPS/catalogoLocalidad.js') }}"></script>
