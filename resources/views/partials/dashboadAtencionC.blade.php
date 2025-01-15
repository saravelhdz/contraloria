<div class="col-md-6 col-xl-3">
    <div class="card">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-6">
                    <h5 class="text-muted fw-normal mt-0" title="Campaign Sent">Total Buzones</h5>
                    <h3 class="my-2 py-1">{{ $totalBuzones }}</h3>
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
                    <h5 class="text-muted fw-normal mt-0" title="New Leads">Comentarios recibidos</h5>
                    <h3 class="my-2 py-1">{{ $comentariosBuzones }}</h3>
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
                    <h5 class="text-muted fw-normal mt-0" title="Deals">Evaluaciones realizadas</h5>
                    <h3 class="my-2 py-1"></h3>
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
                    <h5 class="text-muted fw-normal mt-0" title="Booked Revenue">Cuestionarios realizados</h5>
                    <h3 class="my-2 py-1"></h3>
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
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                         
                                <tr>
                                    <td> </td>
                                    <td> </td>
                                    <td> </td>
                                    <td> </td>
                                </tr>
                           
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="header-title">Actividad buzones</h4>
            </div>
            <div class="card-body pt-0">
                <div dir="ltr">
                    <canvas id="solicitudesMesAnoChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const solicitudesMesAno = @json($solicitudesPorMesAno);
    new Chart(document.getElementById('solicitudesMesAnoChart').getContext('2d'), {
        type: 'line',
        data: {
            labels: solicitudesMesAno.map(item => `${item.month}-${item.year}`),
            datasets: [{
                label: 'Total Solicitudes',
                data: solicitudesMesAno.map(item => item.total_solicitudes),
                backgroundColor: 'rgba(75, 192, 192, 0.6)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 2,
                fill: true
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
