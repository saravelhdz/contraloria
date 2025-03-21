<style>
    table {
        width: 100%;
        table-layout: auto;
        border-collapse: collapse;
    }

    td,
    th {
        padding: 10px;
        vertical-align: middle;
        border: 1px solid #ddd;
        text-align: left;
    }

    .nombre-obra,
    .municipio {
        white-space: normal;
        overflow-wrap: break-word;
        word-wrap: break-word;
    }

    .estatus,
    .monto,
    .acciones {
        width: 1%;
        white-space: nowrap;
    }
</style>

<x-app-layout>
    <x-slot name="header">
        {{ __('Obras') }}
    </x-slot>
    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card widget-flat">
                        <div class="card-body">
                            <div align="right">
                                @can('crear obra')
                                    <button type="button" class="btn btn-primary mb-2 me-2" data-bs-toggle="modal"
                                        data-bs-target="#obraModal" onclick="resetModal()">
                                        <i class="ri-barricade-fill"></i> Agregar Nueva Obra
                                    </button>
                                @endcan
                                @can('crear tipo obra')
                                    <button type="button" class="btn btn-primary mb-2 me-2" data-bs-toggle="modal"
                                        data-bs-target="#tipoObraModal">
                                        <i class="ri-flag-2-fill"></i> Tipo de Obra
                                    </button>
                                @endcan
                            </div>
                            <table id="basic-datatable" class="table dt-responsive w-100">
                                <thead>
                                    <tr>
                                        <th class="municipio">Localidad</th>
                                        <th class="nombre-obra">Nombre de la Obra</th>
                                        <th class="monto">Monto</th>
                                        <th class="estatus">Estatus</th>
                                        <th class="acciones">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($obras as $obra)
                                        <tr>
                                            <td class="municipio">
                                                <h5 class="my-0 text-primary">
                                                    {{ $obra->localidad->localidad_nombre ?? 'Sin localidad' }}</h5>
                                                <p class="mb-0 txt-muted">
                                                    Municipio: {{ $obra->localidad->municipio->Nombre ?? 'Sin municipio' }}</p>
                                                <p class="mb-0 txt-muted">
                                                    Distrito: {{ $obra->localidad->municipio->distrito->Nombre ?? 'Sin Distrito' }}</p>
                                                <p class="mb-0 txt-muted">
                                                    Región: {{ $obra->localidad->municipio->distrito->region->Nombre ?? 'Sin Región'}}</p>
                                            </td>
                                            <td class="nombre-obra">{{ $obra->nombre_obra }}</td>
                                            <td class="monto">${{ $obra->monto_obra ?? '00.00' }}</td>
                                            <td class="estatus"> @switch($obra->estatus)
                                                    @case('En proceso')
                                                        <span class="badge bg-success">En proceso</span>
                                                    @break

                                                    @case('Terminada')
                                                        <span class="badge bg-success">Terminada</span>
                                                    @break

                                                    @case('Cancelada')
                                                        <span class="badge bg-danger">Cancelada</span>
                                                    @break

                                                    @case('Suspendida')
                                                        <span class="badge bg-warning">Suspendida</span>
                                                    @break

                                                    @case('Otro')
                                                        <span class="badge bg-dark text-light">Otro</span>
                                                    @break

                                                    @case('No iniciada')
                                                        <span class="badge bg-info">No iniciada</span>
                                                    @break
                                                @endswitch
                                            </td>
                                            <td class="acciones">
                                                @can('editar obra')
                                                    <button class="btn btn-secondary btn-sm"
                                                        onclick="editObra({{ $obra->id_catalogo_obras }})" title="Editar"><i
                                                            class="ri-pencil-fill"></i></button>
                                                @endcan
                                                @can('eliminar obra')
                                                    <button class="btn btn-danger btn-sm"
                                                        onclick="deleteObra({{ $obra->id_catalogo_obras }})"
                                                        title="Eliminar"><i class="ri-delete-bin-fill"></i></button>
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
    @include('sistema.partials.modalObras')
</x-app-layout>
<script src="{{ asset('js/sistema/obras.js') }}"></script>
