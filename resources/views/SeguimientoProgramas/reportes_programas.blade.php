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
                <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#programaModal">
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
                                        <th>Region</th>
                                        <th>Programa</th>
                                        <th>Enlace</th>
                                        <th>Trimestres</th>
                                        <th>Progreso</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reportes as $grupo => $reportesPorProgramaYAño)
                                        <tr>
                                            <td>
                                                <h5 class="my-0 text-primary" data-bs-toggle="popover"
                                                    data-bs-trigger="hover" data-bs-html="true"
                                                    data-bs-content="<strong>Presidente municipal:</strong> {{ $reportesPorProgramaYAño->first()->localidad->municipio->nombre_presidente }} <br> <strong>Teléfono:</strong> {{ $reportesPorProgramaYAño->first()->localidad->municipio->telefono }} <br> <strong>Correo:</strong>{{ $reportesPorProgramaYAño->first()->localidad->municipio->correo }}"
                                                    title="DATOS DEL MUNICIPIO">
                                                    {{ $reportesPorProgramaYAño->first()->localidad->localidad_nombre }}
                                                <p class="mb-0 txt-muted">
                                                    {{ $reportesPorProgramaYAño->first()->localidad->municipio->Nombre }}
                                                </p>
                                                </h5>
                                                <p class="mb-0 txt-muted">
                                                    {{ $reportesPorProgramaYAño->first()->localidad->municipio->distrito->Nombre }}
                                                </p>
                                                <p class="mb-0 txt-muted">
                                                    {{ $reportesPorProgramaYAño->first()->localidad->municipio->distrito->region->Nombre }}
                                                </p>
                                            </td>

                                            <td>
                                                {{ $reportesPorProgramaYAño->first()->programa->nombre_dependencia_programa }}
                                            </td>

                                            <td>{{ $reportesPorProgramaYAño->first()->enlace->name }}</td>
                                            <td>
                                                <div class="btn-group mb-2">
                                                    @foreach ($reportesPorProgramaYAño as $reporte)
                                                        <a type="button" class="btn btn-light"
                                                            href="javascript:void(0);"
                                                            onclick="cargarReporte({{ $reporte->id_reportes_programas }})">
                                                            {{ $reporte->trimestre }}
                                                        </a>
                                                    @endforeach
                                                </div>
                                            </td>
                                            <td class="text-center fw-bold">
                                                {{ count($reportesPorProgramaYAño) * 25 }}%
                                                <div class="progress progress-sm">
                                                    <div class="progress-bar" role="progressbar"
                                                        aria-valuenow="{{ count($reportesPorProgramaYAño) * 25 }}"
                                                        aria-valuemin="0" aria-valuemax="100"
                                                        style="width: {{ count($reportesPorProgramaYAño) * 25 }}%;">
                                                    </div>
                                                </div>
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
    @include('SeguimientoProgramas.partials.modalReporteProgramas')
</x-app-layout>

<script src="{{ asset('js/SPS/reportesProgramas.js') }}"></script>
<meta name="csrf-token" content="{{ csrf_token() }}">
