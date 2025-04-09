@php
    use Carbon\Carbon;
@endphp
<x-app-layout>
    <x-slot name="header">
        {{ __('Reportes de obras') }}
    </x-slot>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <!-- Selector de año y botón Consultar -->
        <form method="GET" action="{{ route('entregaReportes.indexObra') }}" class="d-flex align-items-center">
            <div class="row align-items-center">
                <div class="col-auto">
                    <label for="año" class="form-label">Selecciona Año:</label>
                </div>
                <div class="col-auto">
                    <select name="año" id="año" class="form-select">
                        @for ($year = \Carbon\Carbon::now()->year; $year >= 2023; $year--)
                            <option value="{{ $year }}" {{ $year == $añoSeleccionado ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Consultar</button>
                    <a href="{{ route('exportar.reporteObras', ['anio' => $añoSeleccionado]) }}"
                        class="btn btn-outline-success" title="Exportar a Excel">
                        <i class="ri-file-excel-2-line"></i>
                    </a>
                </div>
            </div>
        </form>
        <div>
            @can('crear reporte seguimiento')
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#obraModal">
                    Agregar reporte
                </button>
            @endcan
            @can('agregar observaciones relevantes')
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#observacionesModal">
                    Agregar Observación relevante
                </button>
            @endcan
        </div>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card widget-flat">
                        <div class="card-body">
                            <table id="state-saving-datatable" class="table activate-select dt-responsive w-100">
                                <thead>
                                    <tr>
                                        <th>Localidad</th>
                                        <th>Reporte</th>
                                        <th>Obra</th>
                                        <th>Fecha Captura</th>
                                        <th>Enlace</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($agrupados as $grupo)
                                        @php $localidad = $grupo['localidad']; @endphp
                                        @foreach ($grupo['trimestres'] as $index => $trimestre)
                                            <tr data-localidad="{{ $localidad->id_localidad }}">
                                                <td class="localidad">
                                                    <h5 class="my-0 text-primary">{{ $localidad->localidad_nombre }}
                                                    </h5>
                                                    <p class="mb-0 txt-muted">{{ $localidad->municipio->Nombre }}</p>
                                                    <p class="mb-0 txt-muted">
                                                        {{ $localidad->municipio->distrito->Nombre }}</p>
                                                    <p class="mb-0 txt-muted">
                                                        {{ $localidad->municipio->distrito->region->Nombre }}</p>
                                                </td>
                                                <td class="align-middle">
                                                    <span class="badge bg-primary">
                                                        Trimestre {{ $trimestre['trimestre'] }}
                                                    </span>
                                                </td>
                                                <td>{{ $trimestre['obra']->nombre_obra ?? 'SIN OBRA REALIZADA DURANTE EL TRIMESTRE' }}
                                                </td>
                                                <td>{{ $trimestre['reporte']->fecha_captura }}</td>
                                                <td>{{ $trimestre['reporte']->enlace->name }}</td>
                                                <td>
                                                    <a href="javascript:void(0);"
                                                        onclick="cargarReporte({{ $trimestre['reporte']->id_reportes_obra }})"
                                                        class="btn btn-primary btn-sm">
                                                        <i class="ri-eye-fill" title="Ver Reporte"></i>
                                                    </a>
                                                    @can('editar reporte seguimiento')
                                                    <a href="javascript:void(0);" class="btn btn-secondary btn-sm"
                                                        onclick="editarReporte({{ $trimestre['reporte']->id_reportes_obra }})">
                                                        <i class="ri-file-edit-fill" title="Editar Reporte"></i>
                                                    </a>
                                                    @endcan
                                                    @can('eliminar reporte seguimiento')
                                                    <a href="#"  onclick="eliminarReporte(currentReporteId)" class="btn btn-danger btn-sm">
                                                        <i class="ri-delete-bin-2-fill" title="Eliminar Reporte"></i>
                                                    </a>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('SeguimientoProgramas.partials.modalReporteObras')
</x-app-layout>

<script src="{{ asset('js/SPS/reportesObra.js') }}"></script>
