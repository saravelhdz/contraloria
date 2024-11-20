<x-app-layout>
    <x-slot name="header">
        {{ __('Entes') }}
    </x-slot>
    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card widget-flat">
                        <div class="card-body">
                            <div align="right">
                                @can('crear ente')
                                    <button type="button" class="btn btn-primary mb-2 me-2" data-bs-toggle="modal"
                                        data-bs-target="#modalRegistrarEnte">
                                        <i class="ri-pantone-line"></i> Registrar Dependencia/Programa
                                    </button>
                                @endcan
                                @can('crear tramite/servicio')
                                    <button type="button" class="btn btn-secondary mb-2 me-2" data-bs-toggle="modal"
                                        data-bs-target="#modalRegistrarTramite">
                                        <i class="ri-pantone-line"></i> <span> Registrar Tramite o Servicio</span>
                                    </button>
                                @endcan
                            </div>
                            <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Depedendencia/Programa</th>
                                        <th>Tipo</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($entes as $ente)
                                        <tr>
                                            <td>{{ $ente->nombre_dependencia_programa }}</td>
                                            <td>
                                                @switch($ente->tipo)
                                                    @case(1)
                                                        <span class="badge badge-outline-primary">Dependencia/Entidad</span>
                                                    @break

                                                    @case(2)
                                                        <span class="badge badge-outline-secondary">Programa Federal</span>
                                                    @break

                                                    @case(3)
                                                        <span class="badge badge-outline-secondary">Programa Social</span>
                                                    @break
                                                @endswitch
                                            </td>
                                            <td>
                                                <!-- Botón Editar -->
                                                @can('editar ente')
                                                    <button type="button" class="btn btn-sm btn-primary"
                                                        onclick="openEditModal({{ $ente->id_catalogo_dependencias }}, '{{ $ente->nombre_dependencia_programa }}', {{ $ente->tipo }})">
                                                        <i class="ri-edit-2-fill" title="Editar"></i>
                                                    </button>
                                                @endcan

                                                <!-- Botón Ver Trámites -->
                                                <button type="button" class="btn btn-sm btn-info"
                                                    onclick="verTramites({{ $ente->id_catalogo_dependencias }})">
                                                    <i class="ri-list-settings-fill" title="Ver tramites"></i>
                                                </button>

                                                <!-- Botón Eliminar -->
                                                @can('eliminar ente')
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                        onclick="confirmDelete({{ $ente->id_catalogo_dependencias }})">
                                                        <i class="mdi mdi-delete" title="Eliminar"></i>
                                                    </button>

                                                    <form id="delete-form-{{ $ente->id_catalogo_dependencias }}"
                                                        action="{{ route('eliminar_ente', $ente->id_catalogo_dependencias) }}"
                                                        method="POST" style="display: none;">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                @endcan
                                            </td>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('sistema.partials.modalEntes')
</x-app-layout>

<script src="{{ asset('js/sistema/entes.js') }}"></script>
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="can-delete-tramite" content="{{ auth()->user()->can('eliminar tramite/servicio') }}">
