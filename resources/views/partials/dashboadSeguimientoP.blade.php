<div class="col-md-6 col-xl-3">
    <div class="card">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-12">
                    <h5 class="text-muted fw-normal mt-0" title="Booked Revenue">Municipios capacitados</h5>
                    <h3 class="my-2 py-1 text-primary" data-bs-toggle="modal" data-bs-target="#ModalCapacitados"
                        style="cursor: pointer;">
                        {{ $numCapacitados }}
                    </h3>
                </div>
                <div class="col-6">
                    <div class="text-end">
                        <div id="booked-revenue-chart" data-colors="#0acf97"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-md-6 col-xl-3">
    <div class="card">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-12">
                    <h5 class="text-muted fw-normal mt-0" title="Campaign Sent">Reportes recibidos</h5>
                    <h3 class="my-2 py-1">{{ $totalReportes }}</h3>
                </div>
                <div class="col-6">
                    <div class="text-end">
                        <div id="campaign-sent-chart" data-colors="#727cf5"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-md-6 col-xl-3">
    <div class="card">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-12">
                    <h5 class="text-muted fw-normal mt-0" title="New Leads">Reportes de obra</h5>
                    <h3 class="my-2 py-1">{{ $totalObra }}</h3>
                </div>
                <div class="col-6">
                    <div class="text-end">
                        <div id="new-leads-chart" data-colors="#0acf97"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="col-md-6 col-xl-3">
    <div class="card">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-12">
                    <h5 class="text-muted fw-normal mt-0" title="Deals">Reportes de programas sociales</h5>
                    <h3 class="my-2 py-1">{{ $totalProgramas }}</h3>
                </div>
                <div class="col-6">
                    <div class="text-end">
                        <div id="deals-chart" data-colors="#727cf5"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="row">
    <div class="col-xl-6 col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="header-title">Reportes Programas</h4>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-striped table-sm table-nowrap table-centered mb-0">
                        <thead>
                            <tr>
                                <th>Region</th>
                                <th>1er trim.</th>
                                <th>2do trim.</th>
                                <th>3er trim.</th>
                                <th>4to trim.</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tabla as $item)
                                <tr>
                                    <td>{{ $item->region }}</td>
                                    <td>{{ $item->programas_1er_trim }}</td>
                                    <td>{{ $item->programas_2do_trim }}</td>
                                    <td>{{ $item->programas_3er_trim }}</td>
                                    <td>{{ $item->programas_4to_trim }}</td>
                                    <td>{{ $item->total_programas }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="header-title">Reportes Obra</h4>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-striped table-sm table-nowrap table-centered mb-0">
                        <thead>
                            <tr>
                                <th>Region</th>
                                <th>1er trim.</th>
                                <th>2do trim.</th>
                                <th>3er trim.</th>
                                <th>4to trim.</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tabla as $item)
                                <tr>
                                    <td>{{ $item->region }}</td>
                                    <td>{{ $item->obras_1er_trim }}</td>
                                    <td>{{ $item->obras_2do_trim }}</td>
                                    <td>{{ $item->obras_3er_trim }}</td>
                                    <td>{{ $item->obras_4to_trim }}</td>
                                    <td>{{ $item->total_obras }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>



<div class="row">
    <div class="col-xl-12 col-lg-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="header-title">Avance</h4>
            </div>
            <canvas id="avanceGeneralChart"></canvas>

        </div>
        <!-- end card-->
    </div>
    <!-- end col -->
</div>

<!-- Modal para ver la información del comentario -->
<x-modal id="ModalCapacitados" title="Municipios capacitados" size="xl" method="none">
    <a id="exportarExcelMunCap" href="{{ route('exportar.municipiosCapacitados') }}" class="btn btn-outline-success" title="Exportar a Excel">
        <i class="ri-file-excel-2-line"></i>
    </a>
    <br><br>
    <div class="table-responsive">
        <table id="datatable-buttons" class="table table-striped dt-responsive w-100">
            <thead class="text-center table-dark">
                <tr>
                    <th>Folio comite</th>
                    <th>Municipio</th>
                    @role(['Director', 'Jefe de Departamento'])
                        <th>Nombre del presidente</th>
                        <th>Telefono</th>
                        <th>Correo</th>
                        <th>Integrantes</th>
                    @endrole
                </tr>
            </thead>
            <tbody>
                @foreach ($municipiosCapacitados as $comite)
                    <tr>
                        <td>{{ $comite->folio_comite }}</td>
                        <td>{{ $comite->municipio->Nombre }} </td>
                        @role(['Director', 'Jefe de Departamento'])
                            <td>{{ $comite->municipio->nombre_presidente }} </td>
                            <td>{{ $comite->municipio->telefono }} </td>
                            <td>{{ $comite->municipio->correo }} </td>
                            <td class="text-center"> <a type="button" class="btn btn-secondary" title="Integrantes Comite"
                                    href="{{ route('integrantes.index', $comite->id_acreditacion) }}">
                                    <i class="ri-team-fill"></i>
                                </a></td>
                        @endrole
                    </tr>
                @endforeach
        </table>
    </div>
</x-modal>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const avanceData = @json($avance);

    const ctx = document.getElementById('avanceGeneralChart').getContext('2d');
    const avanceGeneralChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['1° Trimestre', '2° Trimestre', '3° Trimestre', '4° Trimestre'],
            datasets: [{
                label: 'Avance por Trimestre (%)',
                data: [
                    avanceData.trimestre_1,
                    avanceData.trimestre_2,
                    avanceData.trimestre_3,
                    avanceData.trimestre_4
                ],
                backgroundColor: 'rgba(75, 192, 192, 0.6)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    title: {
                        display: true,
                        text: 'Avance (%)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Trimestre'
                    }
                }
            },
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });
</script>
