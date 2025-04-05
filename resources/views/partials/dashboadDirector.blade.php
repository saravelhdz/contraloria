<div class="row">
    <div class="col-xl-5 col-lg-6">

        <div class="row">
            <div class="col-sm-6">
                <div class="card widget-flat">
                    <div class="card-body">
                        <div class="float-end">
                            <i class="mdi mdi-account-multiple widget-icon"></i>
                        </div>
                        <h5 class="text-muted fw-normal mt-0" title="Number of Customers">Comites capacitados</h5>
                        <h3 class="mt-3 mb-3">{{ $comitesCapacitados->count() }}</h3>
                    </div> <!-- end card-body-->
                </div> <!-- end card-->
            </div> <!-- end col-->

            <div class="col-sm-6">
                <div class="card widget-flat">
                    <div class="card-body">
                        <div class="float-end">
                            <i class="mdi mdi-cart-plus widget-icon"></i>
                        </div>
                        <h5 class="text-muted fw-normal mt-0" title="Number of Orders">Buzones</h5>
                        <h3 class="mt-3 mb-3">{{ $totalBuzones }}</h3>
                    </div> <!-- end card-body-->
                </div> <!-- end card-->
            </div> <!-- end col-->
        </div> <!-- end row -->

        <div class="row">
            <div class="col-sm-6">
                <div class="card widget-flat">
                    <div class="card-body">
                        <div class="float-end">
                            <i class="mdi mdi-currency-usd widget-icon"></i>
                        </div>
                        <h5 class="text-muted fw-normal mt-0" title="Average Revenue">Reportes recibidos</h5>
                        <h3 class="mt-3 mb-3">{{ $totalReportes }}</h3>
                    </div> <!-- end card-body-->
                </div> <!-- end card-->
            </div> <!-- end col-->

            <div class="col-sm-6">
                <div class="card widget-flat">
                    <div class="card-body">
                        <div class="float-end">
                            <i class="mdi mdi-pulse widget-icon"></i>
                        </div>
                        <h5 class="text-muted fw-normal mt-0" title="Growth">Contralores sociales</h5>
                        <h3 class="mt-3 mb-3">{{ $totalIntegrantes }}</h3>
                    </div> <!-- end card-body-->
                </div> <!-- end card-->
            </div> <!-- end col-->
        </div> <!-- end row -->

    </div> <!-- end col -->

    <div class="col-xl-7 col-lg-6">
        <div class="card card-h-100">
            <div class="d-flex card-header justify-content-between align-items-center">
                <h4 class="header-title">Avance reportes</h4>
               
            </div>
            <div class="card-body pt-0">
                <div dir="ltr">
                    <canvas id="avanceGeneralChart"></canvas>
                </div>
                    
            </div> <!-- end card-body-->
        </div> <!-- end card-->

    </div> <!-- end col -->
</div>
<!-- end row -->



<div class="row">
    <div class="col-xl-6 col-lg-12 order-lg-2 order-xl-1">
        <div class="card">
            <div class="d-flex card-header justify-content-between align-items-center">
                <h4 class="header-title">Evaluaciones</h4>
            </div>

            <div class="card-body pt-0">
                <div class="table-responsive">
                    {{-- <table class="table table-centered table-nowrap table-hover mb-0">
                        <tbody>
                            <tr>
                                <td>
                                    <h5 class="font-14 my-1 fw-normal">ASOS Ridley High Waist</h5>
                                    <span class="text-muted font-13">07 April 2018</span>
                                </td>
                                <td>
                                    <h5 class="font-14 my-1 fw-normal">$79.49</h5>
                                    <span class="text-muted font-13">Price</span>
                                </td>
                                <td>
                                    <h5 class="font-14 my-1 fw-normal">82</h5>
                                    <span class="text-muted font-13">Quantity</span>
                                </td>
                                <td>
                                    <h5 class="font-14 my-1 fw-normal">$6,518.18</h5>
                                    <span class="text-muted font-13">Amount</span>
                                </td>
                            </tr>
                        </tbody>
                    </table> --}}
                </div> <!-- end table-responsive-->
            </div> <!-- end card-body-->
        </div> <!-- end card-->
    </div> <!-- end col-->

    <div class="col-xl-6 col-lg-6 order-lg-1">
        <div class="card">
            <div class="d-flex card-header justify-content-between align-items-center">
                <h4 class="header-title">Actividad buzones</h4>
            </div>
            <div class="card-body pt-0">
                <canvas id="solicitudesMesAnoChart"></canvas>
            </div> 
        </div>
    </div> 
</div>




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
