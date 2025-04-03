<x-app-layout>
    <x-slot name="header"> Resumen de acreditaciones </x-slot>
    Este apartado es un Concentrado de Información de las Acreditaciones de los Comités de Contraloría Social que
    realizarán los trabajos de supervisión y vigilancia de recursos públicos en sus municipios.
    <br><br><br>
    <div class="mb-4">
        <form method="GET" action="{{ route('resumen.index') }}">
            <div class="row align-items-center">
                <div class="col-auto">
                    <label for="anio" class="form-label">Selecciona Año:</label>
                </div>
                <div class="col-auto">
                    <select name="anio" id="anio" class="form-select">
                        @for ($year = now()->year; $year >= 2019; $year--)
                            <option value="{{ $year }}" {{ $year == $selectedYear ? 'selected' : '' }}>
                                {{ $year }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Consultar</button>
                </div>
            </div>
        </form>
    </div>

    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <div class="accordion accordion-flush" id="accordionFlushExample">
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="flush-headingOne">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                data-bs-target="#flush-collapseOne" aria-expanded="false"
                                aria-controls="flush-collapseOne">
                                <strong>
                                    <h4><span class="text-primary">Resumen de Comités de Contraloría Social</span></h4>
                                </strong>
                            </button>
                        </h2>
                        <div id="flush-collapseOne" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="text-end mb-3">
                                    <a href="{{ route('export.to.excel', ['reportType' => 'reporte_comites', 'selectedYear' => $selectedYear]) }}"
                                        class="btn btn-outline-success">
                                        <i class="ri-file-excel-2-line" title="Exportar a Excel"></i> Exportar a Excel
                                    </a>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-centered mb-0">
                                        <thead class="text-center table-dark">
                                            <tr>
                                                <th>Región</th>
                                                <th>Total de Comités</th>
                                                <th>Total de Integrantes</th>
                                                <th>Integrantes Hombres</th>
                                                <th>Integrantes Mujeres</th>
                                                <th>Hablan lengua indígena</th>
                                                <th>Municipios con solo mujeres</th>
                                                <th>Municipios con solo hombres</th>
                                                <th>Municipios con al menos una mujer</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($reporte as $region)
                                                <tr>
                                                    <td class="text-center align-middle">{{ $region->region }}</td>
                                                    <td class="text-center align-middle">{{ $region->total_comites }}
                                                    </td>
                                                    <td class="text-center align-middle">
                                                        @if ($region->total_integrantes > 0)
                                                            <a href="#"
                                                                class="btn btn-outline-primary rounded-pill integrantes-link"
                                                                data-anio="{{ $selectedYear }}"
                                                                data-region="{{ $region->region }}">
                                                                {{ $region->total_integrantes }}
                                                            </a>
                                                        @else
                                                            {{ $region->total_integrantes }}
                                                        @endif
                                                    </td>
                                                    <td class="text-center align-middle">
                                                        {{ $region->integrantes_hombre }}</td>
                                                    <td class="text-center align-middle">
                                                        {{ $region->integrantes_mujer }}</td>
                                                    <td class="text-center align-middle">
                                                        {{ $region->hablan_lengua_indigena }}</td>
                                                    <td class="text-center align-middle">
                                                        @if ($region->municipios_solo_mujeres > 0)
                                                            <a href="#"
                                                                class="btn btn-outline-primary rounded-pill detalle-link"
                                                                data-tipo="municipios_solo_mujeres"
                                                                data-anio="{{ $selectedYear }}"
                                                                data-region="{{ $region->region }}">
                                                                {{ $region->municipios_solo_mujeres }}
                                                            </a>
                                                        @else
                                                            {{ $region->municipios_solo_mujeres }}
                                                        @endif
                                                    </td>
                                                    <td class="text-center align-middle">
                                                        @if ($region->municipios_solo_hombres > 0)
                                                            <a href="#"
                                                                class="btn btn-outline-primary rounded-pill detalle-link"
                                                                data-tipo="municipios_solo_hombres"
                                                                data-anio="{{ $selectedYear }}"
                                                                data-region="{{ $region->region }}">
                                                                {{ $region->municipios_solo_hombres }}
                                                            </a>
                                                        @else
                                                            {{ $region->municipios_solo_hombres }}
                                                        @endif
                                                    </td>
                                                    <td class="text-center align-middle">
                                                        @if ($region->municipios_con_al_menos_1_mujer > 0)
                                                            <a href="#"
                                                                class="btn btn-outline-primary rounded-pill detalle-link"
                                                                data-tipo="municipios_con_al_menos_1_mujer"
                                                                data-anio="{{ $selectedYear }}"
                                                                data-region="{{ $region->region }}">
                                                                {{ $region->municipios_con_al_menos_1_mujer }}
                                                            </a>
                                                        @else
                                                            {{ $region->municipios_con_al_menos_1_mujer }}
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td class="text-center font-weight-bold">TOTALES</td>
                                                <td class="text-center font-weight-bold">
                                                    {{ $totales['total_comites'] }}</td>
                                                <td class="text-center font-weight-bold">
                                                    {{ $totales['total_integrantes'] }}</td>
                                                <td class="text-center font-weight-bold">
                                                    {{ $totales['integrantes_hombre'] }}</td>
                                                <td class="text-center font-weight-bold">
                                                    {{ $totales['integrantes_mujer'] }}</td>
                                                <td class="text-center font-weight-bold">
                                                    {{ $totales['hablan_lengua_indigena'] }}</td>
                                                <td class="text-center font-weight-bold">
                                                    {{ $totales['municipios_solo_mujeres'] }}</td>
                                                <td class="text-center font-weight-bold">
                                                    {{ $totales['municipios_solo_hombres'] }}</td>
                                                <td class="text-center font-weight-bold">
                                                    {{ $totales['municipios_con_al_menos_1_mujer'] }}</td>
                                            </tr>
                                        </tfoot>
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
                                    <h4><span class="text-primary">Resumen de Comités y Contralores por Mes</span></h4>
                                </strong>
                            </button>
                        </h2>
                        <div id="flush-collapseTwo" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingTwo" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="text-end mb-3">
                                    <a href="{{ route('export.to.excel', ['reportType' => 'conteo_mensual', 'selectedYear' => $selectedYear]) }}"
                                        class="btn btn-outline-success">
                                        <i class="ri-file-excel-2-line" title="Exportar a Excel"></i> Exportar a Excel
                                    </a>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-centered mb-0">
                                        <thead class="text-center table-dark">
                                            <tr>
                                                <th rowspan="2">Región</th>
                                                @for ($i = 1; $i <= 12; $i++)
                                                    <th colspan="2">
                                                        {{ strtoupper(\Carbon\Carbon::createFromDate(null, $i, 1)->locale('es')->isoFormat('MMMM')) }}
                                                    </th>
                                                @endfor
                                                <th colspan="2"><strong>Total</strong></th>
                                            </tr>
                                            <tr>
                                                @for ($i = 1; $i <= 12; $i++)
                                                    <th>Comités</th>
                                                    <th>Integrantes</th>
                                                @endfor
                                                <th>Comités</th>
                                                <th>Integrantes</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($conteoPorMes as $region => $meses)
                                                <tr>
                                                    <td class="text-center">{{ $region }}</td>
                                                    @php
                                                        $totalComitesFila = 0;
                                                        $totalIntegrantesFila = 0;
                                                    @endphp
                                                    @for ($i = 1; $i <= 12; $i++)
                                                        <td class="text-center">{{ $meses[$i]['total_comites'] ?? 0 }}
                                                        </td>
                                                        <td class="text-center">
                                                            {{ $meses[$i]['total_integrantes'] ?? 0 }}
                                                        </td>
                                                        @php
                                                            $totalComitesFila += $meses[$i]['total_comites'] ?? 0;
                                                            $totalIntegrantesFila +=
                                                                $meses[$i]['total_integrantes'] ?? 0;
                                                        @endphp
                                                    @endfor
                                                    <td class="text-center font-weight-bold">{{ $totalComitesFila }}
                                                    </td>
                                                    <td class="text-center font-weight-bold">
                                                        {{ $totalIntegrantesFila }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td class="text-center font-weight-bold"><strong>TOTAL</strong>
                                                </td>
                                                @for ($i = 1; $i <= 12; $i++)
                                                    @php
                                                        $totalComitesMes = array_sum(
                                                            array_map(
                                                                fn($mes) => $mes[$i]['total_comites'] ?? 0,
                                                                $conteoPorMes,
                                                            ),
                                                        );
                                                        $totalIntegrantesMes = array_sum(
                                                            array_map(
                                                                fn($mes) => $mes[$i]['total_integrantes'] ?? 0,
                                                                $conteoPorMes,
                                                            ),
                                                        );
                                                    @endphp
                                                    <td class="text-center font-weight-bold">
                                                        <strong>{{ $totalComitesMes }}</strong>
                                                    </td>
                                                    <td class="text-center font-weight-bold">
                                                        <strong>{{ $totalIntegrantesMes }}</strong>
                                                    </td>
                                                @endfor
                                                <td class="text-center font-weight-bold">
                                                    {{ array_sum(array_map(fn($region) => array_sum(array_column($region, 'total_comites')), $conteoPorMes)) }}
                                                </td>
                                                <td class="text-center font-weight-bold">
                                                    {{ array_sum(array_map(fn($region) => array_sum(array_column($region, 'total_integrantes')), $conteoPorMes)) }}
                                                </td>
                                            </tr>
                                        </tfoot>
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
                                    <h4><span class="text-primary">Resumen de Contralores Hombres y Mujeres por Mes</span></h4>
                                </strong>
                            </button>
                        </h2>
                        <div id="flush-collapseThree" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="text-end mb-3">
                                    <a href="{{ route('export.to.excel', ['reportType' => 'conteo_mensual_genero', 'selectedYear' => $selectedYear]) }}"
                                        class="btn btn-outline-success">
                                        <i class="ri-file-excel-2-line" title="Exportar a Excel"></i> Exportar a Excel
                                    </a>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-centered mb-0">
                                        <thead class="text-center table-dark">
                                            <tr>
                                                <th rowspan="2">Región</th>
                                                @for ($i = 1; $i <= 12; $i++)
                                                    <th colspan="2">
                                                        {{ strtoupper(\Carbon\Carbon::createFromDate(null, $i, 1)->locale('es')->isoFormat('MMMM')) }}
                                                    </th>
                                                @endfor
                                                <th colspan="2"><strong>Total</strong></th>
                                            </tr>
                                            <tr>
                                                @for ($i = 1; $i <= 12; $i++)
                                                    <th>Hombres</th>
                                                    <th>Mujeres</th>
                                                @endfor
                                                <th>Hombres</th>
                                                <th>Mujeres</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($conteoPorGenero as $region => $meses)
                                                <tr>
                                                    <td class="text-center">{{ $region }}</td>
                                                    @php
                                                        $totalHombresFila = 0;
                                                        $totalMujeresFila = 0;
                                                    @endphp
                                                    @for ($i = 1; $i <= 12; $i++)
                                                        <td class="text-center">{{ $meses[$i]['total_hombres'] ?? 0 }}
                                                        </td>
                                                        <td class="text-center">{{ $meses[$i]['total_mujeres'] ?? 0 }}
                                                        </td>
                                                        @php
                                                            $totalHombresFila += $meses[$i]['total_hombres'] ?? 0;
                                                            $totalMujeresFila += $meses[$i]['total_mujeres'] ?? 0;
                                                        @endphp
                                                    @endfor
                                                    <td class="text-center font-weight-bold">{{ $totalHombresFila }}
                                                    </td>
                                                    <td class="text-center font-weight-bold">{{ $totalMujeresFila }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td class="text-center font-weight-bold"><strong>TOTAL</strong>
                                                </td>
                                                @for ($i = 1; $i <= 12; $i++)
                                                    @php
                                                        $totalHombresMes = array_sum(
                                                            array_map(
                                                                fn($mes) => $mes[$i]['total_hombres'] ?? 0,
                                                                $conteoPorGenero,
                                                            ),
                                                        );
                                                        $totalMujeresMes = array_sum(
                                                            array_map(
                                                                fn($mes) => $mes[$i]['total_mujeres'] ?? 0,
                                                                $conteoPorGenero,
                                                            ),
                                                        );
                                                    @endphp
                                                    <td class="text-center font-weight-bold">
                                                        <strong>{{ $totalHombresMes }}</strong>
                                                    </td>
                                                    <td class="text-center font-weight-bold">
                                                        <strong>{{ $totalMujeresMes }}</strong>
                                                    </td>
                                                @endfor
                                                <td class="text-center font-weight-bold">
                                                    {{ array_sum(array_map(fn($region) => array_sum(array_column($region, 'total_hombres')), $conteoPorGenero)) }}
                                                </td>
                                                <td class="text-center font-weight-bold">
                                                    {{ array_sum(array_map(fn($region) => array_sum(array_column($region, 'total_mujeres')), $conteoPorGenero)) }}
                                                </td>
                                            </tr>
                                        </tfoot>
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
                                    <h4><span class="text-primary">Resumen Estadistico Acreditados y Capacitados</span></h4>
                                </strong>
                            </button>
                        </h2>
                        <div id="flush-collapseFour" class="accordion-collapse collapse"
                            aria-labelledby="flush-headingThree" data-bs-parent="#accordionFlushExample">
                            <div class="accordion-body">
                                <div class="text-end mb-3">
                                    <a href="{{ route('export.to.excel', ['reportType' => 'resumen_estadistico', 'selectedYear' => $selectedYear]) }}"
                                        class="btn btn-outline-success">
                                        <i class="ri-file-excel-2-line" title="Exportar a Excel"></i> Exportar a Excel
                                    </a>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-centered mb-0">
                                        <thead class="text-center table-dark">
                                            <tr>
                                                <th>Región</th>
                                                <th>Total Sistema Normativo Indígena</th>
                                                <th>Total Sistema Partidos Políticos</th>
                                                <th>Total Municipios</th>
                                                <th>Municipios Acreditados</th>
                                                <th>Hombres (Acreditados)</th>
                                                <th>Mujeres (Acreditados)</th>
                                                <th>Total (Acreditados)</th>
                                                <th>Municipios Capacitados</th>
                                                <th>Hombres (Capacitados)</th>
                                                <th>Mujeres (Capacitados)</th>
                                                <th>Total (Capacitados)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($resumenCompleto as $resumen)
                                                <tr>
                                                    <td class="text-center">{{ $resumen->region }}</td>
                                                    <td class="text-center">
                                                        {{ $resumen->total_sistema_normativo_indigena }}</td>
                                                    <td class="text-center">
                                                        {{ $resumen->total_sistema_partidos_politicos }}</td>
                                                    <td class="text-center">{{ $resumen->total_municipios }}</td>
                                                    <td class="text-center">{{ $resumen->municipios_acreditados }}
                                                    </td>
                                                    <td class="text-center">{{ $resumen->hombres_acreditados }}</td>
                                                    <td class="text-center">{{ $resumen->mujeres_acreditados }}</td>
                                                    <td class="text-center font-weight-bold">
                                                        {{ $resumen->total_acreditados }}</td>
                                                    <td class="text-center">{{ $resumen->municipios_capacitados }}
                                                    </td>
                                                    <td class="text-center">{{ $resumen->hombres_capacitados }}</td>
                                                    <td class="text-center">{{ $resumen->mujeres_capacitados }}</td>
                                                    <td class="text-center font-weight-bold">
                                                        {{ $resumen->total_capacitados }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr class="font-weight-bold">
                                                <td class="text-center"><strong>TOTAL</strong></td>
                                                <td class="text-center">
                                                    {{ $totalesVerticales['total_sistema_normativo_indigena'] }}</td>
                                                <td class="text-center">
                                                    {{ $totalesVerticales['total_sistema_partidos_politicos'] }}</td>
                                                <td class="text-center">{{ $totalesVerticales['total_municipios'] }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $totalesVerticales['municipios_acreditados'] }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $totalesVerticales['hombres_acreditados'] }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $totalesVerticales['mujeres_acreditados'] }}
                                                </td>
                                                <td class="text-center">{{ $totalesVerticales['total_acreditados'] }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $totalesVerticales['municipios_capacitados'] }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $totalesVerticales['hombres_capacitados'] }}
                                                </td>
                                                <td class="text-center">
                                                    {{ $totalesVerticales['mujeres_capacitados'] }}
                                                </td>
                                                <td class="text-center">{{ $totalesVerticales['total_capacitados'] }}
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal para mostrar los municipios -->
    <div class="modal fade modal-lg" id="detalleModal" tabindex="-1" role="dialog"
        aria-labelledby="detalleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="detalleModalTitle">Detalles</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="detalleModalBody">
                    <!-- Aquí se carga el contenido dinámico -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>


    <!-- JavaScript para manejar la solicitud AJAX y el modal -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Manejo de enlaces para municipios
            document.querySelectorAll('.detalle-link').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    e.preventDefault();

                    const tipo = link.getAttribute('data-tipo');
                    const anio = link.getAttribute('data-anio');
                    const region = link.getAttribute('data-region'); // Captura la región

                    // Configurar título y mensaje de carga
                    document.getElementById('detalleModalTitle').textContent =
                        'Detalles de Municipios';
                    document.getElementById('detalleModalBody').innerHTML =
                        "<p>Cargando municipios...</p>";
                    $('#detalleModal').modal('show');

                    // Solicitud AJAX para municipios
                    fetch(
                            `/detalle-municipios/${tipo}/${anio}?region=${encodeURIComponent(region)}`)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`Error HTTP! Status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            const municipios = data.municipios || [];
                            let html = `
                    <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Región</th>
                                <th>Municipio</th>
                                <th>Folio Comité</th>
                            </tr>
                        </thead>
                        <tbody>
                    `;

                            municipios.forEach(item => {
                                const folio = item.folio_comite ? item.folio_comite :
                                    "Sin comité acreditado";
                                html += `
                        <tr>
                            <td>${item.region}</td>
                            <td>${item.municipio}</td>
                            <td>${folio}</td>
                        </tr>
                        `;
                            });

                            html += `</tbody></table>`;
                            document.getElementById('detalleModalBody').innerHTML = html;

                            // Inicializar DataTable después de cargar la tabla
                            $('#basic-datatable').DataTable({
                                responsive: true,
                                language: {
                                    url: '//cdn.datatables.net/plug-ins/1.10.21/i18n/Spanish.json'
                                }
                            });
                        })
                        .catch(error => {
                            console.error('Error detectado en la solicitud:', error);
                            alert(
                                'Hubo un error al cargar los detalles de municipios. Por favor, inténtalo de nuevo.');
                        });
                });
            });

            // Manejo de enlaces para integrantes
            document.querySelectorAll('.integrantes-link').forEach(function(link) {
                link.addEventListener('click', function(e) {
                    e.preventDefault();

                    const anio = link.getAttribute('data-anio');
                    const region = link.getAttribute('data-region'); // Captura la región

                    // Configurar título y mensaje de carga
                    document.getElementById('detalleModalTitle').textContent =
                        'Detalles de Integrantes';
                    document.getElementById('detalleModalBody').innerHTML =
                        "<p>Cargando integrantes...</p>";
                    $('#detalleModal').modal('show');

                    // Solicitud AJAX para integrantes
                    fetch(`/detalle-integrantes/${anio}?region=${encodeURIComponent(region)}`)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`Error HTTP! Status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            const integrantes = data.integrantes || [];
                            let html = `
                            <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5>Integrantes (${region} - ${anio})</h5>
                    <a href="/export-to-excel/integrantes/${anio}/${encodeURIComponent(region)}" 
                       class="btn btn-outline-success" target="_blank">
                        <i class="ri-file-excel-2-line"></i> Exportar
                    </a>
                </div>
                    <table id="basic-datatable" class="table dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>Distrito</th>
                                <th>Municipio</th>
                                <th>Folio Comité</th>
                                <th>Integrante</th>
                                <th>Celular</th>
                                <th>Sexo</th>
                                <th>Lengua indígena</th>
                            </tr>
                        </thead>
                        <tbody>
                    `;

                            integrantes.forEach(item => {
                                html += `
                        <tr>
                            <td>${item.distrito}</td>
                            <td>${item.municipio}</td>
                            <td>${item.folio_comite ? item.folio_comite : "Sin comité acreditado"}</td>
                            <td>${item.integrante}</td>
                            <td>${item.celular}</td>
                            <td>${item.sexo}</td>
                            <td>${item.lengua_indigena}</td>
                        </tr>
                        `;
                            });

                            html += `</tbody></table>`;
                            document.getElementById('detalleModalBody').innerHTML = html;

                            // Inicializar DataTable después de cargar la tabla
                            $('#basic-datatable').DataTable({
                                responsive: true,
                                language: {
                                    url: '//cdn.datatables.net/plug-ins/1.10.21/i18n/Spanish.json'
                                }
                            });
                        })
                        .catch(error => {
                            console.error('Error detectado en la solicitud:', error);
                            alert(
                                'Hubo un error al cargar los detalles de los integrantes. Por favor, inténtalo de nuevo.');
                        });
                });
            });
        });
    </script>

</x-app-layout>
