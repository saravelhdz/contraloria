<x-app-layout>
    <x-slot name="header">Informes de Buzones</x-slot>

    <div class="container-fluid">
        <div class="row">
            <!-- Resumen de Buzones -->
            <div class="col-md-12 col-xl-12 mb-12">
                <div class="card shadow-sm h-100">
                    <div class="card-header text-center bg-primary text-white">
                        <strong>Resumen de Buzones por Dependencia/Programa</strong>
                    </div>
                    <div class="card-body p-2">
                        <table id="datatable-buttons" class="table table-striped dt-responsive w-100">
                            <thead class="table-primary">
                                <tr>
                                    <th>#</th>
                                    <th>Tipo</th>
                                    <th>Dependencia/Programa</th>
                                    <th># Buzones</th>
                                    <th># Comentarios</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($informesBuzones as $index => $informe)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            @switch($informe->tipo)
                                                @case(1)
                                                    <span class="badge badge-outline-primary">Dependencia/Entidad</span>
                                                @break

                                                @case(2)
                                                    <span class="badge badge-outline-secondary">Programa Federal</span>
                                                @break

                                                @case(3)
                                                    <span class="badge badge-outline-secondary">Programa Social</span>
                                                @break
                                            @endswitch
                                        </td>
                                        <td>{{ $informe->dependencia_programa }}</td>
                                        <td>{{ $informe->total_buzones }}</td>
                                        <td>{{ $informe->total_comentarios }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Gráfica de Actividad en Buzones por Región -->
            <div class="col-md-6 col-xl-6 mb-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header text-center bg-primary text-white">
                        <strong>Actividad en Buzones por Región</strong>
                    </div>
                    <div class="card-body">
                        <canvas id="actividadRegionChart" style="max-height: 300px;"></canvas>
                    </div>
                </div>
            </div>

            <!-- Gráfica de Comentarios por Tipo de Comentario -->
            <div class="col-md-6 col-xl-6 mb-6">
                <div class="card shadow-sm h-100">
                    <div class="card-header text-center bg-primary text-white">
                        <strong>Comentarios por Tipo de Comentario</strong>
                    </div>
                    <div class="card-body">
                        <canvas id="comentariosTipoChart" style="max-height: 300px;"></canvas>
                    </div>
                </div>
            </div>

            <!-- Gráfica de Solicitudes por Mes y Año -->
        </div>
    </div>
</x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Datos para la gráfica de Actividad en Buzones por Región
        const actividadRegion = @json($actividadPorRegion);
        new Chart(document.getElementById('actividadRegionChart').getContext('2d'), {
            type: 'bar',
            data: {
                labels: actividadRegion.map(item => item.region),
                datasets: [{
                        label: 'Total Buzones',
                        data: actividadRegion.map(item => item.total_buzones),
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Total Comentarios',
                        data: actividadRegion.map(item => item.total_comentarios),
                        backgroundColor: 'rgba(255, 99, 132, 0.6)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }
                ]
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

        // Datos para la gráfica de Comentarios por Tipo de Comentario
        const comentariosTipo = @json($comentariosPorTipo);
        new Chart(document.getElementById('comentariosTipoChart').getContext('2d'), {
            type: 'pie',
            data: {
                labels: comentariosTipo.map(item => item.tipo_comentario),
                datasets: [{
                    data: comentariosTipo.map(item => item.total_comentarios),
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF']
                }]
            },
            options: {
                responsive: true
            }
        });
    });
</script>
