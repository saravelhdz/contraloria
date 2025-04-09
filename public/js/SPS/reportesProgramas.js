// Declaración de la variable global para almacenar el ID del reporte actual
let currentReporteId = null;

// Función para cargar información del reporte y mostrar en el modal `reporteModal`
function cargarReporte(id) {
    console.log('Que imprime id: ', id)
    currentReporteId = id;
    document.getElementById('reporteModalBody').innerHTML = '<p>Cargando...</p>';

    // Realizar la solicitud AJAX para obtener los detalles del reporte
    fetch(`/reportes_programas/${id}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`Error ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('que imprime data: ', data);
            const totalBeneficiarios = (data.beneficiarios_hombres || 0) + (data.beneficiarios_mujeres || 0) + (data.beneficiarios_ninos || 0) + (data.beneficiarios_ninas || 0);

            const modalBody = `
                <div class="container">
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Localidad:</strong></div>
                        <div class="col-sm-6">${data.localidad.localidad_nombre}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Programa:</strong></div>
                        <div class="col-sm-6">${data.programa.nombre_dependencia_programa}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Fecha Recibido:</strong></div>
                        <div class="col-sm-6">${data.fecha_recibido}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Fecha Captura:</strong></div>
                        <div class="col-sm-6">${data.fecha_captura}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Trimestre:</strong></div>
                        <div class="col-sm-6">${data.trimestre}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Forma de Recepción:</strong></div>
                        <div class="col-sm-6">${data.forma_recepcion}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Detalles Recepción:</strong></div>
                        <div class="col-sm-6">${data.detalles_recepcion || 'N/A'}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Observaciones Relevantes:</strong></div>
                        <div class="col-sm-6">${data.observaciones_relevantes || 'N/A'}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Tratamiento Observaciones:</strong></div>
                        <div class="col-sm-6">${data.tratamiento_observaciones || 'N/A'}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Observaciones Programa:</strong></div>
                        <div class="col-sm-6">${data.observaciones_programa || 'N/A'}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Tipo de apoyo:</strong></div>
                        <div class="col-sm-6">${data.tipo_apoyo || 'N/A'}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Importe entregado:</strong></div>
                        <div class="col-sm-6">${data.importe_entregado || 'N/A'}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Beneficiarios hombres:</strong></div>
                        <div class="col-sm-6">${data.beneficiarios_hombres || 'N/A'}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Beneficiarios mujeres:</strong></div>
                        <div class="col-sm-6">${data.beneficiarios_mujeres || 'N/A'}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Beneficiarios niños:</strong></div>
                        <div class="col-sm-6">${data.beneficiarios_ninos || 'N/A'}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Beneficiarios niñas:</strong></div>
                        <div class="col-sm-6">${data.beneficiarios_ninas || 'N/A'}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Total de beneficiarios:</strong></div>
                        <div class="col-sm-6">${totalBeneficiarios}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Enlace:</strong></div>
                        <div class="col-sm-6">${data.enlace ? data.enlace.name : 'Sin enlace'}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-sm-6"><strong>Archivo:</strong></div>
                        <div class="col-sm-6">${data.archivo_reporte
                    ? `<a href="/storage/${data.archivo_reporte}" target="_blank">Ver archivo</a>`
                    : 'No disponible'
                }</div>
                    </div>
                </div>`;
            document.getElementById('reporteModalBody').innerHTML = modalBody;

            // Mostrar el modal usando Bootstrap 5
            new bootstrap.Modal(document.getElementById('reporteModal')).show();
        })
        .catch(error => {
            console.error('Error al cargar los datos del reporte:', error);
            document.getElementById('reporteModalBody').innerHTML = '<p>Error al cargar los datos.</p>';
        });
}

function editarReporte(id) {
    fetch(`/reportes_programas/${id}`)
        .then(response => {
            if (!response.ok) throw new Error("Error al cargar datos para edición.");
            return response.json();
        })
        .then(data => {
            const formHtml = `
    <form id="formEditarReporte" method="POST" action="/reportes/programas/${id}" enctype="multipart/form-data">
        <input type="hidden" name="_method" value="PUT">
        <input type="hidden" name="_token"
            value="${document.querySelector('meta[name="csrf-token"]').getAttribute('content')}">
    
        <div class="mb-3">
            <label for="fecha_recibido" class="form-label">Fecha Recibido</label>
            <input type="date" name="fecha_recibido" class="form-control" value="${data.fecha_recibido}">
        </div>

        <div class="mb-3">
            <label for="trimestre" class="form-label">Trimestre</label>
            <input type="number" min="1" max="4" class="form-control" name="trimestre" id="trimestre"
                placeholder="1" value="${data.trimestre}" step="1">
        </div>
        <div class="mb-3">
            <label for="fecha_recibido" class="form-label">Observaciones relevantes</label>
            <input type="text" name="observaciones_relevantes" class="form-control"
                value="${data.observaciones_relevantes}">
        </div>
        <div class="mb-3">
            <label for="fecha_recibido" class="form-label">Tratamiento observaciones</label>
            <input type="text" name="tratamiento_observaciones" class="form-control"
                value="${data.tratamiento_observaciones}">
        </div>

        <div class="mb-3">
            <label for="fecha_recibido" class="form-label">Observaciones programa</label>
            <input type="text" name="observaciones_programa" class="form-control"
                value="${data.observaciones_programa}">
        </div>
        <div class="mb-3">
            <label for="fecha_recibido" class="form-label">Tipo de apoyo entregado</label>
            <input type="text" name="tipo_apoyo" class="form-control"
                value="${data.tipo_apoyo}">
        </div>
        <div class="mb-3">
            <label for="fecha_recibido" class="form-label">Importe entregado</label>
            <input type="decimal" name="importe_entregado" class="form-control"
                value="${data.importe_entregado}">
        </div>
        <div class="mb-3">
            <label for="fecha_recibido" class="form-label">Beneficiarios hombres</label>
            <input type="number" name="beneficiarios_hombres" class="form-control"
                value="${data.beneficiarios_hombres}">
        </div>
        <div class="mb-3">
            <label for="fecha_recibido" class="form-label">Beneficiarios mujeres</label>
            <input type="number" name="beneficiarios_mujeres" class="form-control"
                value="${data.beneficiarios_mujeres}">
        </div>
         <div class="mb-3">
            <label for="fecha_recibido" class="form-label">Beneficiarios niños</label>
            <input type="number" name="beneficiarios_ninos" class="form-control"
                value="${data.beneficiarios_ninos}">
        </div>
         <div class="mb-3">
            <label for="fecha_recibido" class="form-label">Beneficiarios niñas</label>
            <input type="number" name="beneficiarios_ninas" class="form-control"
                value="${data.beneficiarios_ninas}">
        </div>
        <div class="mb-3">
            <label for="fecha_recibido" class="form-label">Archivo reporte</label>
            <input type="file" name="archivo_reporte" class="form-control" value="${data.archivo_reporte}">
        </div>
    
        <button type="submit" class="btn btn-success">Guardar Cambios</button>
    </form>
    `;
            document.getElementById('reporteModalBody').innerHTML = formHtml;

            new bootstrap.Modal(document.getElementById('reporteModal')).show();
        })
        .catch(error => {
            console.error("Error al cargar reporte para edición:", error);
        });
}

// Función para eliminar un reporte con confirmación
function eliminarReporte(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "No podrás deshacer esta acción.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/_eliminar_reportes_programas/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
                .then(response => {
                    if (response.ok) {
                        Swal.fire('Eliminado', 'El reporte ha sido eliminado.', 'success').then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Error', 'No se pudo eliminar el reporte.', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error al eliminar el reporte:', error);
                    Swal.fire('Error', 'Ocurrió un error al intentar eliminar el reporte.', 'error');
                });
        }
    });
}

// Mostrar campo de detalles si la recepción es en archivo digital
function toggleRecepcionInput(select) {
    const detallesContainer = document.getElementById('detallesRecepcionDigital');
    detallesContainer.style.display = select.value === 'Recibido en archivo digital' ? 'block' : 'none';
}

// Cargar distritos en función de la región seleccionada
document.getElementById('region').addEventListener('change', function () {
    const regionId = this.value;
    const distritoSelect = document.getElementById('distrito');
    const municipioSelect = document.getElementById('municipio');

    // Limpiar opciones de distrito y municipio
    distritoSelect.disabled = true;
    distritoSelect.innerHTML = '<option selected disabled>Cargando distritos...</option>';
    municipioSelect.innerHTML = '<option selected disabled>Selecciona un municipio</option>';
    municipioSelect.disabled = true;

    fetch(`/regiones/${regionId}/distritos`)
        .then(response => response.json())
        .then(data => {
            distritoSelect.innerHTML = '<option selected disabled>Selecciona un distrito</option>';
            data.forEach(distrito => {
                const option = document.createElement('option');
                option.value = distrito.ID;
                option.textContent = distrito.Nombre;
                distritoSelect.appendChild(option);
            });
            distritoSelect.disabled = false;
        })
        .catch(error => {
            console.error('Error al cargar distritos:', error);
            distritoSelect.innerHTML = '<option selected disabled>Error al cargar distritos</option>';
        });
});

// Cargar municipios en función del distrito seleccionado
document.getElementById('distrito').addEventListener('change', function () {
    const distritoId = this.value;
    const municipioSelect = document.getElementById('municipio');

    municipioSelect.disabled = true;
    municipioSelect.innerHTML = '<option selected disabled>Cargando municipios...</option>';

    fetch(`/distritos/${distritoId}/municipios`)
        .then(response => response.json())
        .then(data => {
            municipioSelect.innerHTML = '<option selected disabled>Selecciona un municipio</option>';
            data.forEach(municipio => {
                const option = document.createElement('option');
                option.value = municipio.ID;
                option.textContent = municipio.Nombre;
                municipioSelect.appendChild(option);
            });
            municipioSelect.disabled = false;
        })
        .catch(error => {
            console.error('Error al cargar municipios:', error);
            municipioSelect.innerHTML = '<option selected disabled>Error al cargar municipios</option>';
        });
});

document.addEventListener('DOMContentLoaded', function () {
    const municipioSelect = document.getElementById('municipio');
    const localidadSelect = document.getElementById('localidad');
    const anioSelect = document.getElementById('año');

    // Escuchar cambios en el select del año
    anioSelect.addEventListener('change', function () {
        const anioSeleccionado = this.value;
    });

    municipioSelect.addEventListener('change', function () {
        const municipioId = this.value;
        const anioSeleccionado = anioSelect.value;

        if (!municipioId) return;

        // Validar si el municipio está acreditado
        fetch(`/validar-acreditacion-municipio/${municipioId}?anio=${anioSeleccionado}`)
            .then(response => response.json())
            .then(data => {
                if (!data.acreditado) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'El municipio no se encuentra capacitado.',
                        confirmButtonText: 'Aceptar'
                    });
                    municipioSelect.value = ''; // Resetear selección
                    localidadSelect.disabled = true;
                    localidadSelect.innerHTML = '<option value="" selected disabled>Selecciona una localidad</option>';
                } else {
                    // Si está acreditado, cargar localidades
                    cargarLocalidades(municipioId);
                }
            })
            .catch(error => console.error('Error en la validación:', error));
    });

    function cargarLocalidades(municipioId) {
        localidadSelect.disabled = true;
        localidadSelect.innerHTML = '<option selected disabled>Cargando localidades...</option>';

        fetch(`/municipios/${municipioId}/localidades`)
            .then(response => response.json())
            .then(data => {
                localidadSelect.innerHTML = '<option selected disabled>Selecciona una localidad</option>';
                data.forEach(localidad => {
                    const option = document.createElement('option');
                    option.value = localidad.id_localidad;
                    option.text = localidad.localidad_nombre;
                    localidadSelect.appendChild(option);
                });
                localidadSelect.disabled = false;
            })
            .catch(error => {
                console.error('Error al cargar localidades:', error);
                localidadSelect.innerHTML = '<option selected disabled>Error al cargar localidades</option>';
            });
    }
});

