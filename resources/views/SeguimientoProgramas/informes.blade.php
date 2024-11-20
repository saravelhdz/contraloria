<x-app-layout>
    <x-slot name="header">Informe de entrega de reportes </x-slot>
    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <form method="GET" action="{{ route('reportes.informes') }}" class="mb-2 p-2 bg-light ">
                    <div class="row align-items-center">
                        <!-- Selección del Año -->
                        <div class="col-md-4">
                            <label for="año" class="form-label fw-bold">Selecciona el Año:</label>
                            <select name="año" id="año" class="form-select">
                                @for ($year = 2024; $year <= date('Y'); $year++)
                                    <option value="{{ $year }}" {{ $year == $currentYear ? 'selected' : '' }}>
                                        {{ $year }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <!-- Selección de la Semana -->
                        <div class="col-md-4">
                            <label for="semana" class="form-label fw-bold">Selecciona la Semana:</label>
                            <select name="semana" id="semana" class="form-select">
                                <option value="Todo" {{ $weekNumber === 'Todo' ? 'selected' : '' }}>Todo el año
                                </option>
                                @for ($week = 1; $week <= 52; $week++)
                                    <option value="{{ $week }}" {{ $week == $weekNumber ? 'selected' : '' }}>
                                        Semana {{ $week }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <!-- Botón de Filtrar -->
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100 fw-bold">Filtrar</button>
                        </div>
                    </div>
                </form>
                <div class="accordion accordion-flush" id="accordionFlushExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingOne">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseOne" aria-expanded="false"
                                aria-controls="flush-collapseOne">
                                <strong>
                                    <h4><span class="text-primary">Reporte General {{ $currentYear }}</span></h4>
                                </strong>
                            </button>
                        </h2>

                        <div id="flush-collapseOne" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="text-end mb-3">
                                    {{--  <a href="{{ route('export.to.excel', ['reportType' => 'reporte_comites']) }}"
                                        class="btn btn-outline-success">
                                        <i class="ri-file-excel-2-line" title="Exportar a Excel"></i> Exportar a Excel
                                    </a> --}}
                                </div>
                                <div class="table-responsive">
                                    <table id="datatable-buttons"
                                        class="table table-striped dt-responsive nowrap w-100">
                                        <thead class="text-center table-dark">
                                            <tr class="text-center">
                                                <th colspan="3">Datos de Municipio</th>
                                                <th colspan="5">Programas Sociales</th>
                                                <th colspan="5">Obra</th>
                                                <th rowspan="2"><strong>Total reportes</strong></th>
                                            </tr>
                                            <tr class="text-center">
                                                <!-- Subencabezados de Datos de Municipio -->
                                                <th>Región</th>
                                                <th>Distrito</th>
                                                <th>Municipio</th>

                                                <!-- Subencabezados de Reportes de Programas Sociales -->
                                                <th>1er trimestre</th>
                                                <th>2do trimestre</th>
                                                <th>3er trimestre</th>
                                                <th>4to trimestre</th>
                                                <th>Total reportes</th>

                                                <!-- Subencabezados de Reportes de Obra -->
                                                <th>1er trimestre</th>
                                                <th>2do trimestre</th>
                                                <th>3er trimestre</th>
                                                <th>4to trimestre</th>
                                                <th>Total reportes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($reportes as $reporte)
                                                <tr class="text-center">
                                                    <td>{{ $reporte->region }}</td>
                                                    <td>{{ $reporte->distrito }}</td>
                                                    <td>{{ $reporte->municipio }}</td>

                                                    <!-- Datos de Programas Sociales -->
                                                    <td>{{ $reporte->programas_1er_trim }}</td>
                                                    <td>{{ $reporte->programas_2do_trim }}</td>
                                                    <td>{{ $reporte->programas_3er_trim }}</td>
                                                    <td>{{ $reporte->programas_4to_trim }}</td>
                                                    <td>{{ $reporte->total_programas }}</td>

                                                    <!-- Datos de Obras -->
                                                    <td>{{ $reporte->obras_1er_trim }}</td>
                                                    <td>{{ $reporte->obras_2do_trim }}</td>
                                                    <td>{{ $reporte->obras_3er_trim }}</td>
                                                    <td>{{ $reporte->obras_4to_trim }}</td>
                                                    <td>{{ $reporte->total_obras }}</td>

                                                    <!-- Total de Reportes -->
                                                    <td><strong>{{ $reporte->total_reportes }}</trong>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <!-- Fila de Totales Generales -->
                                            <tr class="text-center font-weight-bold bg-light">
                                                <td colspan="3"><strong>Totales Generales</strong></td>

                                                <td><strong>{{ $totals['programas_1er_trim'] }}</strong></td>
                                                <td><strong>{{ $totals['programas_2do_trim'] }}</strong></td>
                                                <td><strong>{{ $totals['programas_3er_trim'] }}</strong></td>
                                                <td><strong>{{ $totals['programas_4to_trim'] }}</strong></td>
                                                <td><strong>{{ $totals['total_programas'] }}</strong></td>

                                                <td><strong>{{ $totals['obras_1er_trim'] }}</strong></td>
                                                <td><strong>{{ $totals['obras_2do_trim'] }}</strong></td>
                                                <td><strong>{{ $totals['obras_3er_trim'] }}</strong></td>
                                                <td><strong>{{ $totals['obras_4to_trim'] }}</strong></td>
                                                <td><strong>{{ $totals['total_obras'] }}</strong></td>

                                                <td><strong>{{ $totals['total_reportes'] }}</strong></td>


                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseTwo" aria-expanded="false"
                                aria-controls="flush-collapseTwo">
                                <strong>
                                    <h4><span class="text-primary">Reporte General Obra</span></h4>
                                </strong>
                            </button>
                        </h2>
                        <div id="flush-collapseTwo" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="text-end mb-3">
                                    {{-- <a href="{{ route('export.to.excel', ['reportType' => 'conteo_mensual']) }}"
                                        class="btn btn-outline-success">
                                        <i class="ri-file-excel-2-line" title="Exportar a Excel"></i> Exportar a Excel
                                    </a> --}}
                                </div>


                                <div class="table-responsive">
                                    <table id="datatable-buttons"
                                        class="table table-striped dt-responsive nowrap w-100">
                                        <thead class="text-center table-dark">
                                            <tr>
                                                <th>Municipio</th>
                                                <th>Fecha de inicio</th>
                                                <th>Fecha de termino</th>
                                                <th>Nombre de la obra</th>
                                                <th>Tipo de obra</th>
                                                <th>Monto total de la obra</th>
                                                <th>Gastos</th>
                                                <th>Recurso</th>
                                                <th>Observaciones a los recursos</th>
                                                <th>Estatus de la obra</th>
                                                <th>1er trimestre</th>
                                                <th>2do trimestre</th>
                                                <th>3er trimestre</th>
                                                <th>4to trimestre</th>
                                                <th>Total reportes</th>
                                                <th>Fecha recepcion</th>
                                                <th>Fecha captura</th>
                                                <th>Forma de recepcion</th>
                                                <th>Detalles de recepcion</th>
                                                <th>Observaciones relevantes</th>
                                                <th>Tratamiento de observaciones</th>
                                                <th>Enlace</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($reportesObra as $reporte)
                                                <tr class="text-center">
                                                    <td>{{ $reporte->municipio }}</td>
                                                    <td>{{ $reporte->fecha_inicio }}</td>
                                                    <td>{{ $reporte->fecha_termino }}</td>
                                                    <td>{{ $reporte->nombre_obra }}</td>
                                                    <td>{{ $reporte->tipo_de_obra }}</td>
                                                    <td>${{ $reporte->monto_total_obra }}</td>
                                                    <td>${{ $reporte->gastos }}</td>
                                                    <td>{{ $reporte->recurso }}</td>
                                                    <td>{{ $reporte->observaciones_recursos }}</td>
                                                    <td>
                                                        @switch($reporte->estatus_obra)
                                                            @case('No iniciada')
                                                                <span class="badge bg-secondary text-light rounded-pill">No
                                                                    iniciada</span>
                                                            @break

                                                            @case('En proceso')
                                                                <span class="badge bg-primary rounded-pill">En proceso</span>
                                                            @break

                                                            @case('Terminada')
                                                                <span class="badge bg-success rounded-pill">Terminada</span>
                                                            @break

                                                            @case('Cancelada')
                                                                <span class="badge bg-danger rounded-pill">Cancelada</span>
                                                            @break

                                                            @case('Suspendida')
                                                                <span class="badge bg-warning rounded-pill">Suspendida</span>
                                                            @break

                                                            @case('Otro')
                                                                <span class="badge bg-info rounded-pill">Otro</span>
                                                            @break
                                                        @endswitch
                                                    </td>
                                                    <td>{{ $reporte->trimestre_1 }}</td>
                                                    <td>{{ $reporte->trimestre_2 }}</td>
                                                    <td>{{ $reporte->trimestre_3 }}</td>
                                                    <td>{{ $reporte->trimestre_4 }}</td>
                                                    <td>{{ $reporte->total_reportes }}</td>
                                                    <td>{{ $reporte->fecha_recibido }}</td>
                                                    <td>{{ $reporte->fecha_captura }}</td>
                                                    <td>{{ $reporte->forma_recepcion }}</td>
                                                    <td>{{ $reporte->detalles_recepcion }}</td>
                                                    <td>{{ $reporte->observaciones_relevantes }}</td>
                                                    <td>{{ $reporte->tratamiento_observaciones }}</td>
                                                    <td>{{ $reporte->enlace }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseThree" aria-expanded="false"
                                aria-controls="flush-collapseThree">
                                <strong>
                                    <h4><span class="text-primary">Reporte General Programas sociales</span></h4>
                                </strong>
                            </button>
                        </h2>
                        <div id="flush-collapseThree" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="text-end mb-3">
                                    {{--  <a href="{{ route('export.to.excel', ['reportType' => 'conteo_mensual_genero']) }}"
                                        class="btn btn-outline-success">
                                        <i class="ri-file-excel-2-line" title="Exportar a Excel"></i> Exportar a Excel
                                    </a> --}}
                                </div>


                                <div class="table-responsive">
                                    <table id="datatable-buttons"
                                        class="table table-striped dt-responsive nowrap w-100">
                                        <thead class="text-center table-dark">
                                            <tr>
                                                <th>Municipio</th>
                                                <th>Nombre del programa</th>
                                                <th>Observaciones al programa</th>
                                                <th>1er trimestre</th>
                                                <th>2do trimestre</th>
                                                <th>3er trimestre</th>
                                                <th>4to trimestre</th>
                                                <th>Total reportes</th>
                                                <th>Forma de recepcion</th>
                                                <th>Detalles de recepcion</th>
                                                <th>Observaciones relevantes</th>
                                                <th>Tratamiento de observaciones</th>
                                                <th>Enlace</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($reportesProgramas as $reporte)
                                                <tr class="text-center">
                                                    <td>{{ $reporte->municipio }}</td>
                                                    <td>{{ $reporte->nombre_programa }}</td>
                                                    <td>{{ $reporte->observaciones_programa }}</td>
                                                    <td>{{ $reporte->trimestre_1 }}</td>
                                                    <td>{{ $reporte->trimestre_2 }}</td>
                                                    <td>{{ $reporte->trimestre_3 }}</td>
                                                    <td>{{ $reporte->trimestre_4 }}</td>
                                                    <td>{{ $reporte->total_reportes }}</td>
                                                    <td>{{ $reporte->forma_recepcion }}</td>
                                                    <td>{{ $reporte->detalles_recepcion }}</td>
                                                    <td>{{ $reporte->observaciones_relevantes }}</td>
                                                    <td>{{ $reporte->tratamiento_observaciones }}</td>
                                                    <td>{{ $reporte->enlace }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseFour" aria-expanded="false"
                                aria-controls="flush-collapseFour">
                                <strong>
                                    <h4><span class="text-primary">Reportes de avance</span></h4>
                                </strong>
                            </button>
                        </h2>
                        <div id="flush-collapseFour" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="text-end mb-3">
                                    {{--  <a href="{{ route('export.to.excel', ['reportType' => 'resumen_estadistico']) }}"
                                        class="btn btn-outline-success">
                                        <i class="ri-file-excel-2-line" title="Exportar a Excel"></i> Exportar a Excel
                                    </a> --}}
                                </div>
                                <div class="table-responsive">
                                    <table id="datatable-buttons"
                                        class="table table-striped dt-responsive nowrap w-100">
                                        <thead class="table-dark text-center">
                                            <tr>
                                                <th>Región</th>
                                                <th># Municipios</th>
                                                <th># Municipios Acreditados</th>
                                                <th># Comités con Entrega de Reportes</th>
                                                <th>% Avance</th>
                                                <th># Reportes Recibidos</th>
                                                <th># Reportes de Programas Sociales</th>
                                                <th># Reportes de Obras</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($reporteGeneral as $reporte)
                                                <tr class="text-center">
                                                    <td>{{ $reporte->region }}</td>
                                                    <td>{{ $reporte->num_municipios }}</td>
                                                    <td>{{ $reporte->num_municipios_acreditados }}</td>
                                                    <td>{{ $reporte->num_comites_con_reportes }}</td>
                                                    <td>
                                                        <div class="progress">
                                                            <div class="progress-bar" role="progressbar"
                                                                style="width: {{ $reporte->porcentaje_avance }}%;"
                                                                aria-valuenow="{{ $reporte->porcentaje_avance }}"
                                                                aria-valuemin="0" aria-valuemax="100">
                                                                {{ $reporte->porcentaje_avance }}%</div>
                                                        </div>
                                                    </td>
                                                    <td>{{ $reporte->total_reportes_recibidos }}</td>
                                                    <td>{{ $reporte->reportes_programas_sociales }}</td>
                                                    <td>{{ $reporte->reportes_obras }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseFive" aria-expanded="false"
                                aria-controls="flush-collapseFive">
                                <strong>
                                    <h4><span class="text-primary">Reporte por tipo de obra</span></h4>
                                </strong>
                            </button>
                        </h2>
                        <div id="flush-collapseFive" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="text-end mb-3">
                                    {{--  <a href="{{ route('export.to.excel', ['reportType' => 'resumen_estadistico']) }}"
                                        class="btn btn-outline-success">
                                        <i class="ri-file-excel-2-line" title="Exportar a Excel"></i> Exportar a Excel
                                    </a> --}}
                                </div>
                                <div class="table-responsive">
                                    <table id="datatable-buttons"
                                        class="table table-striped dt-responsive nowrap w-100">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Región</th>
                                                <th># de Registros</th>
                                                <th># de Obras</th>
                                                <!-- Encabezados dinámicos para cada tipo de obra -->
                                                @foreach ($tiposObra as $tipo)
                                                    <th>{{ $tipo }}</th>
                                                @endforeach
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Filas de datos para cada región -->
                                            @foreach ($reporteObrasPorRegion as $fila)
                                                <tr>
                                                    <td>{{ $fila->region }}</td>
                                                    <td>{{ $fila->num_registros }}</td>
                                                    <td>{{ $fila->num_obras }}</td>
                                                    <!-- Valores dinámicos para cada tipo de obra -->
                                                    @foreach ($tiposObra as $tipo)
                                                        @php
                                                            // Generar el nombre de la columna dinámico
                                                            $columnName = Str::slug($tipo, '_');
                                                        @endphp
                                                        <td>{{ $fila->$columnName ?? 0 }}</td>
                                                    @endforeach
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
        </div>
    </div>

</x-app-layout>
