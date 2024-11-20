<div class="col-md-6 col-xl-3">
    <div class="card">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-6">
                    <h5 class="text-muted fw-normal mt-0" title="Campaign Sent">Comites acreditados</h5>
                    <h3 class="my-2 py-1">{{ $comitesAcreditados }}</h3>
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
                <div class="col-6">
                    <h5 class="text-muted fw-normal mt-0" title="New Leads">Comites capacitados</h5>
                    <h3 class="my-2 py-1">{{ $comitesCapacitados }}</h3>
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
                <div class="col-6">
                    <h5 class="text-muted fw-normal mt-0" title="Deals">Total de integrantes</h5>
                    <h3 class="my-2 py-1">{{ $totalIntegrantes }}</h3>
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

<div class="col-md-6 col-xl-3">
    <div class="card">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-6">
                    <h5 class="text-muted fw-normal mt-0" title="Booked Revenue">Con promocion y difusión</h5>
                    <h3 class="my-2 py-1">{{ $comitesPromocion }}</h3>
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
</div>

<div class="row">
    <div class="col-xl-5 col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="header-title">Ultimos movimientos</h4>
            </div>
            <div class="card-body pt-0">
                <div class="table-responsive">
                    <table class="table table-striped table-sm table-nowrap table-centered mb-0">
                        <thead>
                            <tr>
                                <th>Comite</th>
                                <th>Estatus</th>
                                <th>Ultima actualizacion</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ultimosmovimientos as $uM)
                                <tr>
                                    <td>
                                        <h5 class="font-15 mb-1 fw-normal">{{ $uM->folio_comite }}</h5>
                                    </td>
                                    <td> <a href="#"
                                            class="{{ $uM ? $uM->estatus_info['badge'] : 'badge bg-danger' }}">
                                            {{ $uM ? $uM->estatus_info['texto'] : 'Sin comité' }}
                                        </a> </td>
                                    <td>{{ $uM->updated_at }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="header-title">Acreditaciones</h4>
            </div>
            <div class="card-body pt-0">
                <div dir="ltr">
                    <canvas id="conteoMensualChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const conteoMensual = @json($conteoMensual);
    const labels = conteoMensual.map(data => new Date(0, data.mes - 1).toLocaleString('es', {
        month: 'long'
    }));
    const totalComites = conteoMensual.map(data => data.total_comites);
    const totalIntegrantes = conteoMensual.map(data => data.total_integrantes);

    const ctx = document.getElementById('conteoMensualChart').getContext('2d');
    const conteoMensualChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                    label: 'Total Comités',
                    data: totalComites,
                    borderColor: 'rgba(75, 192, 192, 1)',
                    fill: false,
                },
                {
                    label: 'Total Integrantes',
                    data: totalIntegrantes,
                    borderColor: 'rgba(255, 99, 132, 1)',
                    fill: false,
                }
            ]
        },
        options: {
            responsive: true,
            title: {
                display: true,
                text: 'Conteo Mensual de Comités e Integrantes del Año Actual'
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Mes'
                    }
                },
                y: {
                    title: {
                        display: true,
                        text: 'Total'
                    },
                    beginAtZero: true
                }
            }
        }
    });
</script>
