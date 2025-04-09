@php
    use Carbon\Carbon;
@endphp
<x-app-layout>
    <x-slot name="header">
        {{ __('Reportes de programas') }}
    </x-slot>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <form method="GET" action="{{ route('reportes_programas.index') }}" class="d-flex align-items-center">
            <div class="me-2">
                <label for="año" class="form-label">Selecciona Año:</label>
            </div>
            <div class="me-2">
                <select name="año" id="año" class="form-select">
                    @for ($year = \Carbon\Carbon::now()->year; $year >= 2000; $year--)
                        <option value="{{ $year }}" {{ $year == $añoSeleccionado ? 'selected' : '' }}>
                            {{ $year }}</option>
                    @endfor
                </select>
            </div>
            <div>
                <button type="submit" class="btn btn-primary">Consultar</button>
            </div>
        </form>
        <div>
            @can('crear reporte seguimiento')
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#programaModal">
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
                                        <th>Programa</th>
                                        <th>Fecha Captura</th>
                                        <th>Enlace</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reportes as $grupo => $reportesPorProgramaYAño)
                                        @php $localidad = $reportesPorProgramaYAño->first()->localidad; @endphp
                                        @foreach ($reportesPorProgramaYAño as $reporte)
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
                                                        Trimestre {{ $reporte->trimestre }}
                                                    </span>
                                                </td>
                                                <td>{{ $reporte->programa->nombre_dependencia_programa }}</td>
                                                <td>{{ $reporte->fecha_captura }}</td>
                                                <td>{{ $reporte->enlace->name }}</td>
                                                <td>
                                                    <a href="javascript:void(0);"
                                                        onclick="cargarReporte({{ $reporte->id_reportes_programas }})"
                                                        class="btn btn-primary btn-sm">
                                                        <i class="ri-eye-fill" title="Ver Reporte"></i>
                                                    </a>
                                                    @can('editar reporte seguimiento')
                                                        <a href="javascript:void(0);" class="btn btn-secondary btn-sm"
                                                             onclick="editarReporte({{ $reporte->id_reportes_programas }})" >
                                                            <i class="ri-file-edit-fill" title="Editar Reporte"></i>
                                                        </a>
                                                    @endcan
                                                    @can('eliminar reporte seguimiento')
                                                        <a href="#" onclick="eliminarReporte(currentReporteId)"
                                                            class="btn btn-danger btn-sm">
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
    @include('SeguimientoProgramas.partials.modalReporteProgramas')
</x-app-layout>

<script src="{{ asset('js/SPS/reportesProgramas.js') }}"></script>
<meta name="csrf-token" content="{{ csrf_token() }}">
