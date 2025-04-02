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
                    <a href="{{ route('exportar.reporteObras', ['anio' => $añoSeleccionado]) }}" class="btn btn-outline-success" title="Exportar a Excel">
                        <i class="ri-file-excel-2-line"></i>
                    </a>
                </div>
            </div>
        </form>
        @can('crear reporte seguimiento')
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#obraModal">
                Agregar reporte
            </button>
        @endcan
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
                                        <th>Estatus</th>
                                        <th>Obra</th>
                                        <th>Enlace</th>
                                        <th>Trimestres</th>
                                        <th>Progreso</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($reportes as $grupo => $reportesPorObraYAño)
                                        @foreach ($reportesPorObraYAño as $reporte)
                                            <tr>
                                                <td>
                                                    {{-- Mostrar información de la localidad --}}
{{--                                                     <h5 class="my-0 text-primary" data-bs-toggle="popover"
                                                        data-bs-trigger="hover" data-bs-html="true"
                                                        data-bs-content="<strong>Presidente municipal:</strong> {{ $reporte->localidad->municipio->nombre_presidente }} <br> <strong>Teléfono:</strong> {{ $reporte->localidad->municipio->telefono }} <br> <strong>Correo:</strong>{{ $reporte->localidad->municipio->correo }}"
                                                        title="DATOS DEL MUNICIPIO">
                                                        {{ $reporte->localidad->localidad_nombre }}
                                                    <p class="mb-0 txt-muted">
                                                        {{ $reporte->localidad->municipio->Nombre }}
                                                    </p>
                                                    </h5>
                                                    <p class="mb-0 txt-muted">
                                                        {{ $reporte->localidad->municipio->distrito->Nombre }}
                                                    </p>
                                                    <p class="mb-0 txt-muted">
                                                        {{ $reporte->localidad->municipio->distrito->region->Nombre }}
                                                    </p> --}}
                                                </td>
                                                <td>
                                                    <div class="badge bg-success">
                                                        {{ $reporte->obra->estatus ?? 'Sin estatus' }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <p class="mb-0 txt-muted">
                                                        <strong>Nombre:</strong>
                                                        {{ $reporte->obra->nombre_obra ?? 'SIN OBRAS REALIZADAS, DURANTE EL TRIMESTRE' }}<br>
                                                        <strong>Tipo:</strong>
                                                        {{ $reporte->obra->tipoObra->tipo_obra ?? 'N/A' }}
                                                    </p>
                                                </td>
                                                <td>{{ $reporte->enlace->name }}</td>
                                                <td>
                                                    <div class="btn-group mb-2">
                                                        <a type="button" class="btn btn-light"
                                                            href="javascript:void(0);"
                                                            onclick="cargarReporte({{ $reporte->id_reportes_obra }})">
                                                            {{ $reporte->trimestre }}
                                                        </a>
                                                    </div>
                                                </td>
                                                <td class="text-center fw-bold">
                                                    {{-- Progreso basado en la cantidad de reportes para la localidad --}}
                                                    {{ count($reportesPorObraYAño) * 25 }}%
                                                    <div class="progress progress-sm">
                                                        <div class="progress-bar" role="progressbar"
                                                            aria-valuenow="{{ count($reportesPorObraYAño) * 25 }}"
                                                            aria-valuemin="0" aria-valuemax="100"
                                                            style="width: {{ count($reportesPorObraYAño) * 25 }}%;">
                                                        </div>
                                                    </div>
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
<meta name="csrf-token" content="{{ csrf_token() }}">
