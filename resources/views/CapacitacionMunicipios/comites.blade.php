<x-app-layout>
    <x-slot name="header"> Comités </x-slot>
    @include('partials.loader')
    <!-- Selector de año -->
    <div class="mb-4">
        <form method="GET" action="{{ route('comites.index') }}">
            <div class="row align-items-center">
                <div class="col-auto">
                    <label for="año" class="form-label">Selecciona Año:</label>
                </div>
                <div class="col-auto">
                    <select name="año" id="año" class="form-select">
                        @for ($year = \Carbon\Carbon::now()->year; $year >= 2019; $year--)
                            <option value="{{ $year }}" {{ $year == $añoSeleccionado ? 'selected' : '' }}>
                                {{ $year }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Consultar</button>
                    <button id="exportTableToExcel" class="btn btn-outline-success" title="Exportar a Excel"><i class="ri-file-excel-2-line"></i></button>
                </div>
            </div>
        </form>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card widget-flat">
                        <div class="card-body">
                            <table id="state-saving-datatable" class="table activate-select dt-responsive  w-100">
                                <thead>
                                    <tr class="text-center">
                                        <th>Folio</th>
                                        <th>Municipio</th>
                                        <th>Acreditación y Capacitación</th>
                                        <th>Estatus</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($municipios as $municipio)
                                        @php
                                            $comite = $municipio->comites->first();
                                        @endphp
                                        <tr>
                                            <td align="center" class="align-middle" class="text-center">
                                                <strong
                                                    class="text-primary">{{ $comite->folio_comite ?? 'S/F' }}</strong>
                                            </td>
                                            <td>
                                                <h5 class="my-0 text-primary" data-bs-toggle="popover"
                                                    data-bs-trigger="hover" data-bs-html="true"
                                                    data-bs-content="<strong>Presidente municipal:</strong> {{ $municipio->nombre_presidente }} <br> <strong>Teléfono:</strong> {{ $municipio->telefono }} <br> <strong>Correo:</strong>{{ $municipio->correo }}"
                                                    title="DATOS DEL MUNICIPIO">
                                                    {{ $municipio->Nombre }}
                                                </h5>
                                                <p class="mb-0 txt-muted">{{ $municipio->distrito->Nombre }}</p>
                                                <p class="mb-0 txt-muted">{{ $municipio->distrito->region->Nombre }}
                                                </p>
                                                <p class="mb-0 "><span
                                                        class="badge badge-outline-info rounded-pill">{{ $municipio->sistema_electoral }}</span>
                                                </p>
                                            </td>
                                            <td>
                                                <h5 class="my-0">Acreditación</h5>
                                                <p class="mb-0 txt-muted"><small class="me-2"><b>Fecha:</b>
                                                        {{ $comite && $comite->elaboracion_acreditacion ? \Carbon\Carbon::parse($comite->fecha_validado)->format('d/m/Y') : 'S/A' }}</small>
                                                    <small><b>Enlace:</b>
                                                        {{ $comite->usuarioRegistro->name ?? '-' }} </small>
                                                </p>
                                                <p></p>
                                                <h5 class="my-0">Capacitación</h5>
                                                <p class="mb-0 txt-muted"><small class="me-2"><b>Fecha:</b>
                                                        {{ $comite && $comite->fecha_capacitado ? \Carbon\Carbon::parse($comite->fecha_capacitado)->format('d/m/Y') : 'S/C' }}</small>
                                                    <small><b>Capacitó:</b> {{ $comite->usuarioCapacito->name ?? '-' }}
                                                    </small>
                                                </p>
                                            </td>
                                            <td align="center" class="align-middle">
                                                <h4>
                                                    <a href="#"
                                                        class="{{ $comite ? $comite->estatus_info['badge'] : 'badge bg-danger' }}">
                                                        {{ $comite ? $comite->estatus_info['texto'] : 'Sin comité' }}
                                                    </a>
                                                </h4>
                                            </td>
                                            {{-- BOTONES DE ACCION --}}
                                            <td>
                                                @include('CapacitacionMunicipios.partials.accionesComite')
                                            </td>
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
    @include('CapacitacionMunicipios.partials.modalComites')


<script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>

    <script>
        function openModal(comiteId) {
            document.getElementById("comiteId").value = comiteId;
            const form = document.getElementById("fechaForm");
            form.action = `/comite/validacion/${comiteId}`;
        }
    
        function openCapacitadosModal(comiteId) {
            const form = document.getElementById('capacitadosForm');
            form.action = `{{ route('comites.capacitados', ':id') }}`.replace(':id', comiteId);
            form.reset();
            $('#capacitadosModal').modal('show');
        }
    
        const hasDeletePermission = @json(auth()->user()->can('eliminar documentacion comite'));
    
        document.addEventListener('DOMContentLoaded', function() {
            var uploadModal = document.getElementById('uploadModal');
            uploadModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;
                var comiteId = button.getAttribute('data-id');
                const comiteEstatus = parseInt(button.getAttribute('data-comite-estatus'), 10);
                const canDeleteFile = hasDeletePermission || (comiteEstatus !== 3 && comiteEstatus !== 4 && comiteEstatus !== 6);
    
                fetch(`/comites/${comiteId}/documentacion`)
                    .then(response => response.json())
                    .then(data => {
                        updateSection('uploadSection1', 'Acta de Asamblea', 'acta_asamblea', data.archivo_acta, comiteId, canDeleteFile);
                        updateSection('uploadSection2', 'Lista de Asistencia', 'lista_asistencia', data.archivo_lista, comiteId, canDeleteFile);
                        updateSection('uploadSection3', 'Datos del Municipio', 'datos_municipio', data.archivo_datos_municipio, comiteId, canDeleteFile);
                    })
                    .catch(error => console.error('Error al obtener el estado de la documentación:', error));
            });
        });
    
        function updateSection(sectionId, label, fileType, fileUrl, comiteId, canDeleteFile) {
            const sectionElement = document.getElementById(sectionId);
            if (fileUrl) {
                sectionElement.innerHTML = `
                    <div class="d-flex align-items-center border p-3 rounded justify-content-between">
                        <h6 class="mb-1">${label}</h6>
                        <a href="${fileUrl}" class="btn btn-outline-success me-2" target="_blank">
                            <i class="ri-download-2-line"></i> Descargar
                        </a>
                        ${canDeleteFile ? `
                            <button class="btn btn-outline-danger" onclick="eliminarArchivo('${comiteId}', '${fileType}', '${sectionId}')">
                                <i class="ri-delete-bin-2-line"></i> Eliminar
                            </button>` : ''}
                    </div>
                `;
            } else {
                sectionElement.innerHTML = `
                    <form id="uploadForm${fileType}" action="/subir_documentacion/${fileType}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="comite_id" value="${comiteId}">
                        <div class="border p-3 rounded">
                            <label class="form-label">${label}</label>
                            <input type="file" class="form-control" name="file" accept=".pdf" required onchange="uploadFile('uploadForm${fileType}', '${sectionId}')">
                        </div>
                    </form>
                `;
            }
        }
    
        function mostrarLoader() {
            document.getElementById('overlay').style.display = 'block';
            document.getElementById('loader').style.display = 'block';
        }
    
        function ocultarLoader() {
            document.getElementById('overlay').style.display = 'none';
            document.getElementById('loader').style.display = 'none';
        }
    
        function uploadFile(formId, sectionId) {
            var form = document.getElementById(formId);
            var formData = new FormData(form);
    
            mostrarLoader();
    
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                ocultarLoader();
                if (data.success) {
                    updateSection(sectionId, sectionId === 'uploadSection1' ? 'Acta de Asamblea' : sectionId === 'uploadSection2' ? 'Lista de Asistencia' : 'Datos del Municipio', data.fileType, data.fileUrl, data.comite_id, true);
                } else {
                    alert(data.message || "Error al cargar el archivo");
                }
            })
            .catch(error => {
                ocultarLoader();
                console.error('Error:', error);
                alert("Hubo un problema al cargar el archivo. Revisa los logs.");
            });
        }
    
        function eliminarArchivo(comiteId, fileType, sectionId) {
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción eliminará el archivo de forma permanente.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminarlo',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    mostrarLoader();
                    fetch(`/comites/eliminar-documento`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            comite_id: comiteId,
                            fileType: fileType
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        ocultarLoader();
                        if (data.success) {
                            Swal.fire('Eliminado!', data.message, 'success');
                            updateSection(sectionId, sectionId === 'uploadSection1' ? 'Acta de Asamblea' : sectionId === 'uploadSection2' ? 'Lista de Asistencia' : 'Datos del Municipio', fileType, null, comiteId, true);
                        } else {
                            Swal.fire('Error', data.message || "Error al eliminar el archivo", 'error');
                        }
                    })
                    .catch(error => {
                        ocultarLoader();
                        console.error('Error:', error);
                        Swal.fire('Error', "Hubo un problema al eliminar el archivo. Revisa los logs.", 'error');
                    });
                }
            });
        }

        document.getElementById('exportTableToExcel').addEventListener('click', async () => {
    const workbook = new ExcelJS.Workbook();
    const worksheet = workbook.addWorksheet('Datos Municipios');

    // Agregar encabezados a la hoja de Excel
    worksheet.columns = [
        { header: 'Folio', key: 'folio', width: 15 },
        { header: 'Municipio', key: 'municipio', width: 50 },
        { header: 'Acreditación y Capacitación', key: 'acreditacion', width: 50 },
        { header: 'Estatus', key: 'estatus', width: 20 },
    ];

    // Usar DataTables para obtener TODOS los datos, incluyendo los ocultos
    const dataTable = $('#state-saving-datatable').DataTable();
    const allData = dataTable.rows({ search: 'applied' }).data().toArray();

    // Agregar filas de datos al archivo Excel
    allData.forEach((row, index) => {
        // Depurar el valor de la celda "Municipio"
        console.log(`Fila ${index + 1} - HTML de "Municipio":`, row[1]);

        // Extraer y limpiar datos de las celdas
        const folio = $(row[0]).text().trim(); // Celda "Folio"

        // Procesar columna "Municipio"
        let municipio = '';
        try {
            const municipioElement = $(row[1]);

            // Extraer el nombre del municipio, que está en el <h5> dentro de la celda
            const tituloMunicipio = municipioElement.find('h5').text().trim(); // Extrae el texto de <h5>
            console.log(`Fila ${index + 1} - Nombre del municipio extraído:`, tituloMunicipio);

            // Si no encontramos el <h5> correctamente, muestra un mensaje de error
            if (!tituloMunicipio) {
                console.log(`Error: No se pudo encontrar el nombre del municipio en la fila ${index + 1}`);
            }

            // Extraer los detalles dentro de los <p> (detalles adicionales)
            const detallesMunicipio = municipioElement.find('p').map((_, p) => $(p).text().trim()).get().join(', ');

            // Concatenar el nombre del municipio y los detalles
            municipio = `${tituloMunicipio} ${detallesMunicipio ? `(${detallesMunicipio})` : ''}`;
        } catch (error) {
            console.error(`Error al procesar la columna Municipio en la fila ${index + 1}:`, error);
            municipio = 'Error al extraer datos';
        }

        // Procesar columna "Acreditación y Capacitación"
        let acreditacion = '';
        try {
            const acreditacionElement = $(row[2]);
            const acreditacionTitulo = acreditacionElement.find('h5').first().text().trim();
            const acreditacionDetalles = acreditacionElement.find('small').map((_, small) => $(small).text().trim()).get().join(', ');

            acreditacion = `${acreditacionTitulo} ${acreditacionDetalles ? `(${acreditacionDetalles})` : ''}`;
        } catch (error) {
            console.error(`Error al procesar la columna Acreditación en la fila ${index + 1}:`, error);
            acreditacion = 'Error al extraer datos';
        }

        // Procesar columna "Estatus"
        const estatus = $(row[3]).text().trim(); // Celda "Estatus"

        // Verificar los valores antes de agregarlos
        console.log(`Fila ${index + 1} - Valores procesados:`, { folio, municipio, acreditacion, estatus });

        // Agregar fila al archivo Excel
        worksheet.addRow({
            folio,
            municipio,
            acreditacion,
            estatus,
        });
    });

    // Descargar el archivo Excel
    const buffer = await workbook.xlsx.writeBuffer();
    const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'Municipios.xlsx';
    link.click();
});


    </script>
    
    
</x-app-layout>
