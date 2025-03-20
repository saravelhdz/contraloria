// Declaración de la variable global para almacenar el ID del reporte actual
let currentReporteId = null;

// Función para cargar información del reporte y mostrar en el modal
function cargarReporte(id) {
    currentReporteId = id;
    document.getElementById('reporteModalBody').innerHTML = '<p>Cargando...</p>';

    // Llamada AJAX para obtener los datos del reporte
    fetch(`/reportes/${id}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`Error ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            const modalBody = `
                <p><strong>Fecha Recibido:</strong> ${data.fecha_recibido}</p>
                <p><strong>Fecha Captura:</strong> ${data.fecha_captura}</p>
                <p><strong>Gastos:</strong> $${parseFloat(data.gastos).toFixed(2)}</p>
                <p><strong>Trimestre:</strong> ${data.trimestre}</p>
                <p><strong>Forma de Recepción:</strong> ${data.forma_recepcion}</p>
                <p><strong>Detalles Recepción:</strong> ${data.detalles_recepcion || 'N/A'}</p>
                <p><strong>Observaciones Relevantes:</strong> ${data.observaciones_relevantes || 'N/A'}</p>
                <p><strong>Tratamiento Observaciones:</strong> ${data.tratamiento_observaciones || 'N/A'}</p>
                <p><strong>Enlace:</strong> ${data.enlace ? data.enlace.name : 'Sin enlace'}</p>
                <p><strong>Archivo:</strong> ${data.archivo_reporte ?
                    `<a href="/storage/${data.archivo_reporte}" target="_blank">Ver archivo</a>` : 'No disponible'}
                </p>`;
            document.getElementById('reporteModalBody').innerHTML = modalBody;

            // Mostrar el modal usando Bootstrap 5
            new bootstrap.Modal(document.getElementById('reporteModal')).show();
        })
        .catch(error => {
            console.error('Error al cargar el reporte:', error);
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
            fetch(`/eliminar_reportes_obra/${id}`, {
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

// Actualizar estatus y gastos restantes cuando se selecciona una obra
document.getElementById('obra').addEventListener('change', function () {
    const obraId = this.value;
    const estatusSelect = document.getElementById('estatus');
    const gastosInput = document.getElementById('gastos');

    if (obraId) {
        fetch(`/obras/${obraId}/gastos`)
            .then(response => response.json())
            .then(data => {
                const montoTotalObra = data.monto_obra || 0;
                const totalGastosPrevios = data.gastos_acumulados || 0;
                const montoRestante = montoTotalObra - totalGastosPrevios;

                gastosInput.placeholder = `Saldo restante: $${montoRestante.toFixed(2)}`;
                estatusSelect.disabled = false;
                estatusSelect.value = data.estatus_actual || "";

                if (!estatusSelect.value) {
                    estatusSelect.selectedIndex = 0;
                }
            })
            .catch(error => console.error('Error al cargar los datos de la obra:', error));
    }
});


// Cargar distritos en función de la región seleccionada
document.getElementById('region').addEventListener('change', function () {
    const regionId = this.value;
    const distritoSelect = document.getElementById('distrito');
    const municipioSelect = document.getElementById('municipio');
    const localidadSelect = document.getElementById('localidad');
    const obraSelect = document.getElementById('obra');

    // Deshabilitar y limpiar select dependientes
    distritoSelect.disabled = true;
    municipioSelect.disabled = true;
    localidadSelect.disabled = true;
    obraSelect.disabled = true;
    distritoSelect.innerHTML = '<option selected disabled>Cargando distritos...</option>';
    municipioSelect.innerHTML = '<option selected disabled>Selecciona un municipio</option>';
    localidadSelect.innerHTML = '<option selected disabled>Selecciona una localidad</option>';
    obraSelect.innerHTML = '<option selected disabled>Selecciona una obra</option>';

    fetch(`/regiones/${regionId}/distritos`)
        .then(response => response.json())
        .then(data => {
            distritoSelect.innerHTML = '<option selected disabled>Selecciona un distrito</option>';
            data.forEach(distrito => {
                const option = document.createElement('option');
                option.value = distrito.ID;
                option.text = distrito.Nombre;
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
    const localidadSelect = document.getElementById('localidad');
    const obraSelect = document.getElementById('obra');

    municipioSelect.disabled = true;
    localidadSelect.disabled = true;
    obraSelect.disabled = true;
    municipioSelect.innerHTML = '<option selected disabled>Cargando municipios...</option>';
    localidadSelect.innerHTML = '<option selected disabled>Selecciona una localidad</option>';
    obraSelect.innerHTML = '<option selected disabled>Selecciona una obra</option>';

    fetch(`/distritos/${distritoId}/municipios`)
        .then(response => response.json())
        .then(data => {
            municipioSelect.innerHTML = '<option selected disabled>Selecciona un municipio</option>';
            data.forEach(municipio => {
                const option = document.createElement('option');
                option.value = municipio.ID;
                option.text = municipio.Nombre;
                municipioSelect.appendChild(option);
            });
            municipioSelect.disabled = false;
        })
        .catch(error => {
            console.error('Error al cargar municipios:', error);
            municipioSelect.innerHTML = '<option selected disabled>Error al cargar municipios</option>';
        });
});

// Cargar localidades en función del municipio seleccionado
document.getElementById('municipio').addEventListener('change', function () {
    const municipioId = this.value;
    const localidadSelect = document.getElementById('localidad');
    const obraSelect = document.getElementById('obra');

    localidadSelect.disabled = true;
    obraSelect.disabled = true;
    localidadSelect.innerHTML = '<option selected disabled>Cargando localidades...</option>';
    obraSelect.innerHTML = '<option selected disabled>Selecciona una obra</option>';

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
});


document.addEventListener('DOMContentLoaded', function () {
    const municipioSelect = document.getElementById('municipio');
    const localidadSelect = document.getElementById('localidad');
    const obraSelect = document.getElementById('obra');

    municipioSelect.addEventListener('change', function () {
        const municipioId = this.value;

        if (!municipioId) return;

        // Validar si el municipio está acreditado
        fetch(`/validar-acreditacion-municipio/${municipioId}`)
            .then(response => response.json())
            .then(data => {
                if (!data.acreditado) {
                    alert('El municipio no fue acreditado.');
                    municipioSelect.value = ''; // Resetear selección
                    localidadSelect.disabled = true;
                    obraSelect.disabled = true;
                    localidadSelect.innerHTML = '<option value="" selected disabled>Selecciona una localidad</option>';
                    obraSelect.innerHTML = '<option value="" selected disabled>Selecciona una obra</option>';
                } else {
                    // Si está acreditado, cargar localidades
                    cargarLocalidades(municipioId);
                }
            })
            .catch(error => console.error('Error en la validación:', error));
    });

    function cargarLocalidades(municipioId) {
        localidadSelect.disabled = true;
        obraSelect.disabled = true;
        localidadSelect.innerHTML = '<option selected disabled>Cargando localidades...</option>';
        obraSelect.innerHTML = '<option selected disabled>Selecciona una obra</option>';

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


document.getElementById('localidad').addEventListener('change', function () {
    const localidadId = this.value;
    console.log('Localidad seleccionada:', localidadId);

    if (!localidadId) {
        console.error('No se ha seleccionado una localidad válida');
        return;
    }

    const obraSelect = document.getElementById('obra');
    obraSelect.disabled = true;
    obraSelect.innerHTML = '<option selected disabled>Cargando obras...</option>';

    fetch(`/localidades/${localidadId}/obras`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('Obras cargadas:', data);
            obraSelect.innerHTML = '';

            // 1️⃣ Agregar la opción "Selecciona una obra"
            const defaultOption = document.createElement('option');
            defaultOption.value = "";
            defaultOption.text = "Selecciona una obra";
            defaultOption.disabled = true;
            defaultOption.selected = true;
            obraSelect.appendChild(defaultOption);

            // 2️⃣ Agregar la opción "Sin obras realizadas, durante el trimestre"
            const sinObraOption = document.createElement('option');
            sinObraOption.value = null;
            sinObraOption.text = "SIN OBRAS REALIZADAS, DURANTE EL TRIMESTRE ";
            obraSelect.appendChild(sinObraOption);

            // 3️⃣ Agregar la lista de obras disponibles
            data.forEach(obra => {
                const option = document.createElement('option');
                option.value = obra.id_catalogo_obras;
                option.text = obra.nombre_obra;
                obraSelect.appendChild(option);
            });

            obraSelect.disabled = false;
        })
        .catch(error => {
            console.error('Error al cargar obras:', error);
            obraSelect.innerHTML = '<option selected disabled>Error al cargar obras</option>';
        });
});


// document.addEventListener('DOMContentLoaded', function () {
//     const municipioSelect = document.getElementById('municipio');
//     const localidadSelect = document.getElementById('localidad');

//     municipioSelect.addEventListener('change', function () {
//         let municipioId = this.value;

//         if (!municipioId) return;

//         fetch(`/validar-acreditacion-municipio/${municipioId}`)
//             .then(response => response.json())
//             .then(data => {
//                 if (!data.acreditado) {
//                     alert('El municipio no fue acreditado.');
//                     municipioSelect.value = ''; // Resetear selección
//                     localidadSelect.disabled = true; // Deshabilitar localidad
//                     localidadSelect.innerHTML = '<option value="" selected disabled>Selecciona una localidad</option>';
//                 } else {
//                     localidadSelect.disabled = false; // Habilitar localidad si está acreditado
//                 }
//             })
//             .catch(error => console.error('Error en la validación:', error));
//     });
// });
