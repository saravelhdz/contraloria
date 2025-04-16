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
                <BR><BR>
                <div class="accordion accordion-flush" id="accordionFlushExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingOne">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseOne" aria-expanded="false"
                                aria-controls="flush-collapseOne">
                                <strong>
                                    <h4><span class="text-primary">TOTAL DE MUNICIPOS CON REPORTES OBRAS Y PROGRAMAS
                                        </span>
                                    </h4>
                                </strong>
                            </button>
                        </h2>
                        <div id="flush-collapseOne" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="text-end mb-3">
                                </div>
                                <a id="exportarExcelBtn" href="#" class="btn btn-outline-success"
                                    title="Exportar a Excel">
                                    <i class="ri-file-excel-2-line"></i>
                                </a>
                                <br>
                                <br>
                                <div class="table-responsive">
                                    <table id="datatable" class="table">
                                        <thead class="text-center table-dark">
                                            <tr>
                                                <th>REGIÓN</th>
                                                <th>MUNICIPIOS</th>
                                                <th>NUM. MUNICIPIOS ACREDITADOS</th>
                                                <th>COMITÉS CON ENTREGA DE REPORTES</th>
                                                <th>1ER TRIMESTRE</th>
                                                <th>1ER PORCENTAJE</th>
                                                <th>2DO TRIMESTRE</th>
                                                <th>2DO PORCENTAJE</th>
                                                <th>3ER TRIMESTRE</th>
                                                <th>3ER PORCENTAJE</th>
                                                <th>4TO TRIMESTRE</th>
                                                <th>4TO PORCENTAJE</th>
                                                <th>NUM. REPORTES RECIBIDOS</th>
                                                <th>NUM. DE PROGRAMAS SOCIALES</th>
                                                <th>NUM REPORTES DE OBRAS</th>
                                                <th>TOTAL MUNICIPIOS PENDIENTES DE REPORTES</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($reporteTotales as $reporteTotal)
                                                <tr class="text-center">
                                                    <td>{{ $reporteTotal->region }}</td>
                                                    <td>{{ $reporteTotal->num_municipios }}</td>
                                                    <td>{{ $reporteTotal->total_acreditados }}</td>
                                                    <td>{{ $reporteTotal->comites_con_reporte }}</td>
                                                    <td>{{ $reporteTotal->trim1_total }}</td>
                                                    <td>{{ $reporteTotal->trim1_porcentaje }}</td>
                                                    <td>{{ $reporteTotal->trim2_total }}</td>
                                                    <td>{{ $reporteTotal->trim2_porcentaje }}</td>
                                                    <td>{{ $reporteTotal->trim3_total }}</td>
                                                    <td>{{ $reporteTotal->trim3_porcentaje }}</td>
                                                    <td>{{ $reporteTotal->trim4_total }}</td>
                                                    <td>{{ $reporteTotal->trim4_porcentaje }}</td>
                                                    <td>{{ $reporteTotal->total_reportes }}</td>
                                                    <td>{{ $reporteTotal->total_reportes_programas }}</td>
                                                    <td>{{ $reporteTotal->total_reportes_obra }}</td>
                                                    <td>{{ $reporteTotal->municipios_faltantes }}</td>
                                                </tr>
                                            @empty
                                                <tr class="text-center">
                                                    <td colspan="12">No se encontraron reportes para este filtro.</td>
                                                </tr>
                                            @endforelse

                                        </tbody>
                                    </table>
                                    <div class="d-flex justify-content-center mt-4">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- Montos totales por obra --}}
                <div class="accordion accordion-flush" id="accordionFlushExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingTwo">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseTwo" aria-expanded="false"
                                aria-controls="flush-collapseTwo">
                                <strong>
                                    <h4><span class="text-primary">COSTOS DE VIGILANCIA POR REGIÓN</span>
                                    </h4>
                                </strong>
                            </button>
                        </h2>
                        <div id="flush-collapseTwo" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="text-end mb-3">
                                </div>
                                <a id="exportarObraExcelBtn" href="#" class="btn btn-outline-success"
                                    title="Exportar a Excel">
                                    <i class="ri-file-excel-2-line"></i>
                                </a>
                                <br><br>

                                <div class="table-responsive">
                                    <table id="datatable" class="table">
                                        <thead class="text-center table-dark">
                                            <tr>
                                                <th>REGIÓN</th>
                                                <th>IMPORTE</th>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($montosPorRegion as $region)
                                                <tr class="text-center">
                                                    <td>{{ $region->region_nombre }}</td>
                                                    <td>{{ $region->total_monto }}</td>
                                                </tr>
                                            @empty
                                                <tr class="text-center">
                                                    <td colspan="12">No se encontraron reportes para este filtro.</td>
                                                </tr>
                                            @endforelse

                                        </tbody>
                                    </table>
                                    <div class="d-flex justify-content-center mt-4">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion accordion-flush" id="accordionFlushExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingThree">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseThree" aria-expanded="false"
                                aria-controls="flush-collapseThree">
                                <strong>
                                    <h4><span class="text-primary">TOTAL GENERAL</span>
                                    </h4>
                                </strong>
                            </button>
                        </h2>
                        <div id="flush-collapseThree" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="text-end mb-3">
                                </div>
                                <a id="exportarObraProgramaExcelBtn" href="#" class="btn btn-outline-success"
                                    title="Exportar a Excel">
                                    <i class="ri-file-excel-2-line"></i>
                                </a>
                                <br><br>

                                <div class="table-responsive">
                                    <table id="datatable" class="table">
                                        <thead class="text-center table-dark">
                                            <tr>
                                                <th>REGIÓN</th>
                                                <td>TOTAL PROGRAMAS SOCIALES</td>
                                                <td>TOTAL REPORTE DE OBRAS</td>
                                                <td>TOTAL GENERAL</td>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($reporteTotales as $reporteTotal)
                                                <tr class="text-center">
                                                    <td>{{ $reporteTotal->region }}</td>
                                                    <td>{{ $reporteTotal->total_reportes_programas }}</td>
                                                    <td>{{ $reporteTotal->total_reportes_obra }}</td>
                                                    <td>{{ $reporteTotal->total_reportes }}</td>
                                                </tr>
                                            @empty
                                                <tr class="text-center">
                                                    <td colspan="12">No se encontraron reportes para este filtro.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                    <div class="d-flex justify-content-center mt-4">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Reporte de obra y programas separaddos --}}
                <div class="accordion accordion-flush" id="accordionFlushExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingFour">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseFour" aria-expanded="false"
                                aria-controls="flush-collapseFour">
                                <strong>
                                    <h4><span class="text-primary">REPORTE DE OBRA Y REPORTE DE PROGRAMAS POR
                                            REGIÓN</span>
                                    </h4>
                                </strong>
                            </button>
                        </h2>
                        <div id="flush-collapseFour" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingFour" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="text-end mb-3">
                                </div>
                                <a id="exportarObraProgramaTrimestre" href="#" class="btn btn-outline-success"
                                    title="Exportar a Excel">
                                    <i class="ri-file-excel-2-line"></i>
                                </a>
                                <br><br>

                                <div class="table-responsive">
                                    <table id="datatable" class="table">
                                        <thead class="text-center table-dark">
                                            <tr>
                                                <th>REGIÓN</th>
                                                <td>1ER TRIM PROGRAMAS SOCIALES</td>
                                                <td>2DO TRIM PROGRAMAS SOCIALES</td>
                                                <td>3ER TRIM PROGRAMAS SOCIALES</td>
                                                <td>4TO TRIM PROGRAMAS SOCIALES</td>
                                                <td>TOTAL PROGRAMAS SOCIALES</td>
                                                <td>1ER TRIM OBRA</td>
                                                <td>2DO TRIM OBRA</td>
                                                <td>3ER TRIM OBRA</td>
                                                <td>4TO TRIM OBRA</td>
                                                <td>TOTAL OBRA</td>

                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($reporteVistas as $reporteVista)
                                                <tr class="text-center">
                                                    <td>{{ $reporteVista->region }}</td>
                                                    <td>{{ $reporteVista->programas_1er_trim }}</td>
                                                    <td>{{ $reporteVista->programas_2do_trim }}</td>
                                                    <td>{{ $reporteVista->programas_3er_trim }}</td>
                                                    <td>{{ $reporteVista->programas_4to_trim }}</td>
                                                    <td>{{ $reporteVista->total_programas }}</td>
                                                    <td>{{ $reporteVista->obras_1er_trim }}</td>
                                                    <td>{{ $reporteVista->obras_2do_trim }}</td>
                                                    <td>{{ $reporteVista->obras_3er_trim }}</td>
                                                    <td>{{ $reporteVista->obras_4to_trim }}</td>
                                                    <td>{{ $reporteVista->total_obras }}</td>
                                                </tr>
                                            @empty
                                                <tr class="text-center">
                                                    <td colspan="12">No se encontraron reportes para este filtro.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                    <div class="d-flex justify-content-center mt-4">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const exportBtn = document.getElementById('exportarExcelBtn');
                const añoSelect = document.getElementById('año');
                const semanaSelect = document.getElementById('semana');

                function getExportUrl() {
                    const año = añoSelect.value;
                    const semana = semanaSelect.value;
                    return `{{ route('exportar.programas.obras') }}?ejercicio=${año}&semana=${semana}`;
                }

                exportBtn.addEventListener('click', function() {
                    const url = getExportUrl();
                    window.location.href = url;
                });
            });
            document.addEventListener('DOMContentLoaded', function() {
                const exportBtn = document.getElementById('exportarObraProgramaTrimestre');
                const añoSelect = document.getElementById('año');
                const semanaSelect = document.getElementById('semana');

                function getExportUrl() {
                    const año = añoSelect.value;
                    const semana = semanaSelect.value;
                    return `{{ route('exportar.trimestral') }}?ejercicio=${año}&semana=${semana}`;
                }

                exportBtn.addEventListener('click', function() {
                    const url = getExportUrl();
                    window.location.href = url;
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                const exportBtn = document.getElementById('exportarObraExcelBtn');
                const añoSelect = document.getElementById('año');
                const semanaSelect = document.getElementById('semana');

                function updateExportLink() {
                    const año = añoSelect.value;
                    const semana = semanaSelect.value;
                    const url = `{{ route('exportar.obras.total') }}?ejercicio=${año}&semana=${semana}`;
                    exportBtn.setAttribute('href', url);
                }

                añoSelect.addEventListener('change', updateExportLink);
                semanaSelect.addEventListener('change', updateExportLink);

                updateExportLink(); // Para inicializar
            });

            document.addEventListener('DOMContentLoaded', function() {
                const exportBtn = document.getElementById('exportarObraProgramaExcelBtn');
                const añoSelect = document.getElementById('año');
                const semanaSelect = document.getElementById('semana');

                function updateExportLink() {
                    const año = añoSelect.value;
                    const semana = semanaSelect.value;
                    const url = `{{ route('exportar.obrasprogramas.total') }}?ejercicio=${año}&semana=${semana}`;
                    exportBtn.setAttribute('href', url);
                }

                añoSelect.addEventListener('change', updateExportLink);
                semanaSelect.addEventListener('change', updateExportLink);

                updateExportLink(); // Para inicializar
            });
            document.addEventListener('DOMContentLoaded', function() {
                const exportBtn = document.getElementById('exportarObraProgramaExcelBtn');
                const añoSelect = document.getElementById('año');
                const semanaSelect = document.getElementById('semana');

                function updateExportLink() {
                    const año = añoSelect.value;
                    const semana = semanaSelect.value;
                    const url = `{{ route('exportar.trimestral') }}?ejercicio=${año}&semana=${semana}`;
                    exportBtn.setAttribute('href', url);
                }

                añoSelect.addEventListener('change', updateExportLink);
                semanaSelect.addEventListener('change', updateExportLink);

                updateExportLink(); // Para inicializar
            });
        </script>

</x-app-layout>
