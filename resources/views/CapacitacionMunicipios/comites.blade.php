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
                                        <th>Promoción y difusión</th>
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
                                                @if (isset($comite->promocion_difusion) && $comite->promocion_difusion == 'SI')
                                                    <h3 style="color:green;"><i class="ri-thumb-up-fill"></i></h3>
                                                @elseif(isset($comite->promocion_difusion) && $comite->promocion_difusion == 'NO')
                                                    <h3 style="color:red;"><i class="ri-thumb-down-fill"></i></h3>
                                                @endif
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


    <script>
        function openModal(comiteId) {
            // Asigna el ID del comité al campo oculto en el formulario del modal
            document.getElementById("comiteId").value = comiteId;

            // Cambia la acción del formulario a la ruta del comité seleccionado
            const form = document.getElementById("fechaForm");
            form.action = `/comite/validacion/${comiteId}`;
        }

        function openCapacitadosModal(comiteId) {
            const form = document.getElementById('capacitadosForm');

            form.action = `{{ route('comites.capacitados', ':id') }}`.replace(':id', comiteId);

            // Limpiar el formulario cada vez que se abre
            form.reset();

            // Muestra el modal
            $('#capacitadosModal').modal('show');
        }


        const hasDeletePermission = @json(auth()->user()->can('eliminar documentacion comite'));

        document.addEventListener('DOMContentLoaded', function() {
            var uploadModal = document.getElementById('uploadModal');
            uploadModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;
                var comiteId = button.getAttribute('data-id');
                const comiteEstatus = parseInt(button.getAttribute('data-comite-estatus'),
                    10); // Asegúrate de que es un número

                // Definir `canDeleteFile` en JavaScript usando el estatus del comité y el permiso del usuario
                const canDeleteFile = hasDeletePermission || (comiteEstatus !== 3 && comiteEstatus !== 4 &&
                    comiteEstatus !== 6);

                // Llamada a AJAX para obtener el estado actualizado de los archivos
                fetch(`/comites/${comiteId}/documentacion`)
                    .then(response => response.json())
                    .then(data => {
                        var section1 = document.getElementById('uploadSection1');
                        var section2 = document.getElementById('uploadSection2');

                        // Actualizar Acta de Asamblea en el modal
                        section1.innerHTML = data.archivo_acta ? `
    <div class="d-flex align-items-center border p-3 rounded justify-content-between">
        <div>
            <h6 class="mb-1">Acta de Asamblea</h6>
        </div>
        <div>
            <a href="${data.archivo_acta}" class="btn btn-outline-success me-2" Target="_blank">
                <i class="ri-download-2-line"></i> Descargar
            </a>
            ${canDeleteFile ? `
                <button class="btn btn-outline-danger" onclick="eliminarArchivo('${comiteId}', 'acta_asamblea', 'uploadSection1')">
                    <i class="ri-delete-bin-2-line"></i> Eliminar
                </button>` : ''}
        </div>
    </div>
` : `
    <form id="uploadForm1" action="{{ route('comites.documentacion', ['fileType' => 'acta_asamblea']) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="comite_id" value="${comiteId}">
        <div class="border p-3 rounded">
            <label for="file1" class="form-label">Acta de Asamblea</label>
            <input type="file" class="form-control" accept=".pdf" name="file" required onchange="uploadFile('uploadForm1', 'uploadSection1')">
        </div>
    </form>
`;

                        // Actualizar Lista de Asistencia en el modal
                        section2.innerHTML = data.archivo_lista ? `
                <div class="d-flex align-items-center border p-3 rounded mt-4 justify-content-between">
                    <div>
                        <h6 class="mb-1">Lista de Asistencia</h6>
                    </div>
                    <div>
                        <a href="${data.archivo_lista}" class="btn btn-outline-success me-2" Target="_blank">
                            <i class="ri-download-2-line"></i> Descargar
                        </a>
                        ${canDeleteFile ? `
                            <button class="btn btn-outline-danger" onclick="eliminarArchivo('${comiteId}', 'lista_asistencia', 'uploadSection2')">
                                <i class="ri-delete-bin-2-line"></i> Eliminar
                            </button>` : ''}
                    </div>
                </div>
            ` : `
                <form id="uploadForm2" action="{{ route('comites.documentacion', ['fileType' => 'lista_asistencia']) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="comite_id" value="${comiteId}">
                    <div class="border p-3 rounded mt-4">
                        <label for="file2" class="form-label">Lista de Asistencia</label>
                        <input type="file" class="form-control" name="file" accept=".pdf" required onchange="uploadFile('uploadForm2', 'uploadSection2')">
                    </div>
                </form>
            `;
                    })
                    .catch(error => console.error('Error al obtener el estado de la documentación:',
                        error));
            });
        });

        // Función para mostrar el loader
        function mostrarLoader() {
            document.getElementById('overlay').style.display = 'block';
            document.getElementById('loader').style.display = 'block';
        }

        // Función para ocultar el loader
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
                        var sectionElement = document.getElementById(sectionId);
                        if (sectionElement) {
                            sectionElement.innerHTML = `
                        <div class="d-flex align-items-center border p-3 rounded justify-content-between">
                            <h6 class="mb-1">${sectionId === 'uploadSection1' ? 'Acta de Asamblea' : 'Lista de Asistencia'}</h6>
                            <a href="${data.fileUrl}" class="btn btn-outline-success me-2" Target="_blank">
                                <i class="ri-download-2-line"></i> Descargar
                            </a>
                            <button class="btn btn-outline-danger" onclick="eliminarArchivo('${data.comite_id}', '${data.fileType}', '${sectionId}')">
                                <i class="ri-delete-bin-2-line"></i> Eliminar
                            </button>
                        </div>
                    `;
                        }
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
            // Confirmación de eliminación usando SweetAlert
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
                                Swal.fire(
                                    'Eliminado!',
                                    data.message,
                                    'success'
                                );
                                // Actualizar el modal para mostrar el campo de carga después de eliminar el archivo
                                var sectionElement = document.getElementById(sectionId);
                                if (sectionElement) {
                                    sectionElement.innerHTML = `
                        <form id="uploadForm${fileType === 'acta_asamblea' ? '1' : '2'}" action="/subir_documentacion/${fileType}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="comite_id" value="${comiteId}">
                            <div class="border p-3 rounded">
                                <label class="form-label">${fileType === 'acta_asamblea' ? 'Acta de Asamblea' : 'Lista de Asistencia'}</label>
                                <input type="file" class="form-control" name="file" required onchange="uploadFile('uploadForm${fileType === 'acta_asamblea' ? '1' : '2'}', '${sectionId}')">
                            </div>
                        </form>
                    `;
                                }
                            } else {
                                Swal.fire(
                                    'Error',
                                    data.message || "Error al eliminar el archivo",
                                    'error'
                                );
                            }
                        })
                        .catch(error => {
                            ocultarLoader();
                            console.error('Error:', error);
                            Swal.fire(
                                'Error',
                                "Hubo un problema al eliminar el archivo. Revisa los logs.",
                                'error'
                            );
                        });
                }
            });
        }
    </script>
</x-app-layout>
