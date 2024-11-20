let comentarioIdGlobal = null;

// Eliminar Buzón con confirmación
function eliminarBuzon(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡No podrás revertir esto!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Solicitud de eliminación
            fetch(`/buzones/${id}/eliminar`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire('¡Eliminado!', 'El buzón ha sido eliminado.', 'success')
                            .then(() => {
                                location.reload(); // Recargar la página tras eliminar
                            });
                    } else {
                        Swal.fire('Error', 'Hubo un problema al eliminar el buzón.', 'error');
                    }
                })
                .catch(error => {
                    Swal.fire('Error', 'Hubo un problema en el servidor.', 'error');
                    console.error('Error al eliminar el buzón:', error);
                });
        }
    });
}

// Editar Buzón: mostrar modal con datos
function editarBuzon(id) {
    fetch(`/buzones/${id}/editar`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`Error ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            document.getElementById('newBuzonModalLabel').innerText = 'Editar Buzón';

            // Selecciona el formulario usando el ID dinámico
            const newBuzonForm = document.getElementById('newBuzonModalForm'); // ID dinámico
            if (newBuzonForm) {
                newBuzonForm.action = `/buzones/${id}/actualizar`;
                newBuzonForm.method = 'POST';

                // Llenar los campos con los datos recibidos
                document.getElementById('numero_buzon').value = data.numero_buzon;
                document.getElementById('ubicacion').value = data.ubicacion;
                document.getElementById('region_fk').value = data.region_fk;
                document.getElementById('tipo').value = data.tipo;

                // Cargar dependencias y seleccionar la correcta
                cargarDependencias(data.tipo, data.ente_fk);

                // Mostrar el modal
                new bootstrap.Modal(document.getElementById('newBuzonModal')).show();
            } else {
                console.error("Formulario no encontrado en el modal.");
            }
        })
        .catch(error => console.error('Error al cargar datos del buzón:', error));
}

// Cargar dependencias basado en tipo
function cargarDependencias(tipo, enteSeleccionado = null) {
    fetch(`/obtener-dependencias/${tipo}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`Error ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            const dependenciaSelect = document.getElementById('ente_fk');
            dependenciaSelect.innerHTML = '<option value="">Seleccionar Dependencia</option>';

            data.forEach(dependencia => {
                const option = document.createElement('option');
                option.value = dependencia.id_catalogo_dependencias;
                option.textContent = dependencia.nombre_dependencia_programa;
                if (dependencia.id_catalogo_dependencias === enteSeleccionado) {
                    option.selected = true;
                }
                dependenciaSelect.appendChild(option);
            });
        })
        .catch(error => console.error('Error al cargar dependencias:', error));
}


// Actualizar dependencias al cambiar el tipo de ente
document.getElementById('tipo').addEventListener('change', function () {
    const tipo = this.value;

    if (tipo) {
        fetch(`/obtener-dependencias/${tipo}`)
            .then(response => response.json())
            .then(data => {
                const dependenciaSelect = document.getElementById('ente_fk');
                dependenciaSelect.innerHTML = '<option value="">Seleccionar Dependencia</option>';

                data.forEach(dependencia => {
                    const option = document.createElement('option');
                    option.value = dependencia.id_catalogo_dependencias;
                    option.textContent = dependencia.nombre_dependencia_programa;
                    dependenciaSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error al cargar dependencias:', error));
    } else {
        document.getElementById('ente_fk').innerHTML = '<option value="">Seleccionar Dependencia</option>';
    }
});

// Función para eliminar un comentario
function eliminarComentario(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "No podrás deshacer esta acción",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/comentario/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
                .then(response => {
                    if (response.ok) {
                        Swal.fire(
                            'Eliminado',
                            'El comentario ha sido eliminado correctamente.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire(
                            'Error',
                            'Ocurrió un error al eliminar el comentario.',
                            'error'
                        );
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire(
                        'Error',
                        'Ocurrió un error inesperado.',
                        'error'
                    );
                });
        }
    });
}

// Función para mostrar el modal de comentarios
function showComentarioModal(id) {
    fetch(`/comentario/${id}`)
        .then(response => {
            if (!response.ok) {
                throw new Error(`Error ${response.status}: ${response.statusText}`);
            }
            return response.json();
        })
        .then(data => {
            comentarioIdGlobal = id;  // Asignar el ID del comentario

            // Asignar los datos a los elementos dentro del modal
            document.getElementById('tipoComentario').textContent = data.tipo_comentario;
            document.getElementById('tramiterealizado').textContent = data.tramite_realizado;
            document.getElementById('nombrepromovente').textContent = data.nombre;
            document.getElementById('servidoratendio').textContent = data.nombre_servidor;
            document.getElementById('comentarioTexto').textContent = data.comentario;

            // Manejo del campo multimedia
            const multimediaContainer = document.getElementById('multimediaContainer');
            const multimediaLink = document.getElementById('multimediaLink');
            if (data.multimedia) {
                multimediaContainer.style.display = 'block';
                multimediaLink.href = `/storage/${data.multimedia}`;
            } else {
                multimediaContainer.style.display = 'none';
            }

            // Mostrar el botón de descarga si es una queja/denuncia
            const descargarFormatoBtn = document.getElementById('descargarFormatoBtn');
            if (data.tipo_comentario === "Queja y/o denuncia") {
                descargarFormatoBtn.style.display = 'block';
            } else {
                descargarFormatoBtn.style.display = 'none';
            }

            // Mostrar el modal
            new bootstrap.Modal(document.getElementById('comentarioModal')).show();
        })
        .catch(error => console.error('Error al cargar datos del comentario:', error));
}

// Función para descargar el formato de queja
function descargarFormato() {
    if (comentarioIdGlobal) {
        window.location.href = `/formato_queja/${comentarioIdGlobal}`;
    }
}

// Función para ver quién abrió el comentario
function verComentario(comentarioId, abiertoPor) {
    if (abiertoPor === null) {
        fetch(`/comentario/marcar-abierto/${comentarioId}`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ comentarioId: comentarioId })
        })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    showComentarioModal(comentarioId);
                } else {
                    console.error('Error al actualizar el comentario');
                }
            })
            .catch(error => console.error('Error al actualizar el comentario:', error));
    } else {
        showComentarioModal(comentarioId);
    }
}
