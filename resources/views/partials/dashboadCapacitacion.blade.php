<div class="col-md-6 col-xl-4">
    <div class="card">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-6">
                    <h5 class="text-muted fw-normal mt-0" >Comites acreditados</h5>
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

<div class="col-md-6 col-xl-4">
    <div class="card">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-6">
                    <h5 class="text-muted fw-normal mt-0" >Comites capacitados</h5>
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

<div class="col-md-6 col-xl-4">
    <div class="card">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-6">
                    <h5 class="text-muted fw-normal mt-0" >Total de integrantes</h5>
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
                <div>
                    <button id="exportExcelWithChart" class="btn btn-outline-success" title="Exportar a Excel"><i class="ri-file-excel-2-line"></i></button>
                    <button id="exportChartPDF" class="btn btn-outline-warning" title="Exportar a PDF"><i class="ri-file-pdf-line"></i></button>
                </div>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>

<script>
    const conteoMensual = @json($conteoMensual);
    const labels = conteoMensual.map(data => new Date(0, data.mes - 1).toLocaleString('es', {
        month: 'long'
    }));
    const totalComites = conteoMensual.map(data => data.total_comites);
    const totalIntegrantes = conteoMensual.map(data => data.total_integrantes);

    // Configuración de la gráfica
    const ctx = document.getElementById('conteoMensualChart').getContext('2d');
    const conteoMensualChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Total Comités',
                data: totalComites,
                backgroundColor: 'rgba(75, 192, 192, 0.6)', // Color de las barras
                borderColor: 'rgba(75, 192, 192, 1)', // Color del borde
                borderWidth: 1 // Grosor del borde
                },
                {
                    label: 'Total Integrantes',
                data: totalIntegrantes,
                backgroundColor: 'rgba(255, 99, 132, 0.6)', // Color de las barras
                borderColor: 'rgba(255, 99, 132, 1)', // Color del borde
                borderWidth: 1 // Grosor del borde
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

    // Exportar a Excel con gráfica
    document.getElementById('exportExcelWithChart').addEventListener('click', async () => {
        const workbook = new ExcelJS.Workbook();
        const worksheet = workbook.addWorksheet('Conteo Mensual');

        // Agregar datos en formato tabular
        worksheet.columns = [
            { header: 'Mes', key: 'mes', width: 15 },
            { header: 'Total Comités', key: 'totalComites', width: 20 },
            { header: 'Total Integrantes', key: 'totalIntegrantes', width: 20 },
        ];

        conteoMensual.forEach(item => {
            worksheet.addRow({
                mes: new Date(0, item.mes - 1).toLocaleString('es', { month: 'long' }),
                totalComites: item.total_comites,
                totalIntegrantes: item.total_integrantes
            });
        });

        // Capturar la gráfica como imagen
        const chartCanvas = document.getElementById('conteoMensualChart');
        const chartImage = chartCanvas.toDataURL('image/png');

        // Agregar la imagen al archivo Excel
        const imageId = workbook.addImage({
            base64: chartImage,
            extension: 'png',
        });

        worksheet.addImage(imageId, {
            tl: { col: 0, row: conteoMensual.length + 2 },
            ext: { width: 500, height: 300 },
        });

        // Descargar el archivo Excel
        const buffer = await workbook.xlsx.writeBuffer();
        const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'ConteoMensualConGrafica.xlsx';
        link.click();
    });

    // Exportar datos y gráfica a PDF
    document.getElementById('exportChartPDF').addEventListener('click', () => {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        // Capturar el gráfico como imagen
        const chartCanvas = document.getElementById('conteoMensualChart');
        const chartImage = chartCanvas.toDataURL('image/png', 1.0); // Generar imagen de la gráfica

        // Agregar título
        doc.text('Conteo Mensual de Comités e Integrantes', 10, 10);

        // Insertar la imagen de la gráfica
        doc.addImage(chartImage, 'PNG', 10, 20, 180, 100);

        // Preparar los datos para la tabla
        const data = conteoMensual.map(item => [
            new Date(0, item.mes - 1).toLocaleString('es', { month: 'long' }),
            item.total_comites,
            item.total_integrantes
        ]);

        // Agregar tabla debajo de la gráfica
        doc.autoTable({
            startY: 130,
            head: [['Mes', 'Total Comités', 'Total Integrantes']],
            body: data
        });

        // Guardar el archivo PDF
        doc.save('ConteoMensual.pdf');
    });
</script>
