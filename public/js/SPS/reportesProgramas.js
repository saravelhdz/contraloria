// Declaración de la variable global para almacenar el ID del reporte actual
let currentReporteId = null;

// Función para cargar información del reporte y mostrar en el modal `reporteModal`
function cargarReporte(id) {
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
            const modalBody = `
                <p><strong>Municipio:</strong> ${data.municipio.Nombre}</p>
                <p><strong>Programa:</strong> ${data.programa.nombre_dependencia_programa}</p>
                <p><strong>Fecha Recibido:</strong> ${data.fecha_recibido}</p>
                <p><strong>Fecha Captura:</strong> ${data.fecha_captura}</p>
                <p><strong>Trimestre:</strong> ${data.trimestre}</p>
                <p><strong>Forma de Recepción:</strong> ${data.forma_recepcion}</p>
                <p><strong>Detalles Recepción:</strong> ${data.detalles_recepcion || 'N/A'}</p>
                <p><strong>Observaciones Relevantes:</strong> ${data.observaciones_relevantes || 'N/A'}</p>
                <p><strong>Tratamiento Observaciones:</strong> ${data.tratamiento_observaciones || 'N/A'}</p>
                <p><strong>Observaciones Programa:</strong> ${data.observaciones_programa || 'N/A'}</p>
                <p><strong>Enlace:</strong> ${data.enlace ? data.enlace.name : 'Sin enlace'}</p>
                <p><strong>Archivo:</strong> ${
                    data.archivo_reporte 
                        ? `<a href="/storage/${data.archivo_reporte}" target="_blank">Ver archivo</a>` 
                        : 'No disponible'
                }</p>`;
            document.getElementById('reporteModalBody').innerHTML = modalBody;

            // Mostrar el modal usando Bootstrap 5
            new bootstrap.Modal(document.getElementById('reporteModal')).show();
        })
        .catch(error => {
            console.error('Error al cargar los datos del reporte:', error);
            document.getElementById('reporteModalBody').innerHTML = '<p>Error al cargar los datos.</p>';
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
document.getElementById('region').addEventListener('change', function() {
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
document.getElementById('distrito').addEventListener('change', function() {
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
