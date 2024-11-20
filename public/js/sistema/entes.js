
/* MODAL DE EDITAR */
function openEditModal(id, nombre, tipo) {
    document.getElementById('editNombre').value = nombre;
    document.getElementById('editTipo').value = tipo;
    document.getElementById('editForm').action = '/editar_ente/' + id;

    var modal = new bootstrap.Modal(document.getElementById('modalEditarEnte'));
    modal.show();
}

/* MENSAJE DE CONFIRMACION DE ELIMINACION */
function confirmDelete(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡No podrás revertir esta acción!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminarlo',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}

/* MODAL PARA VER LOS TRAMITES DE UNA DEPENDENCIA */
let currentDependenciaId = null;

function verTramites(dependenciaId) {
    currentDependenciaId = dependenciaId;
    const canDeleteTramite = !!document.querySelector('meta[name="can-delete-tramite"]').content;

    fetch(`/tramites-dependencia/${dependenciaId}`)
        .then(response => response.json())
        .then(data => {
            const listaTramites = document.getElementById('listaTramites');
            listaTramites.innerHTML = '';

            if (data.length > 0) {
                data.forEach(tramite => {
                    const li = document.createElement('li');
                    li.className = 'list-group-item d-flex justify-content-between align-items-center';
                    li.innerHTML = `
                        <div>
                            <strong>${tramite.nombre_tramite}</strong> 
                            <span class="badge bg-primary">${tramite.tipo === 'tramite' ? 'Trámite' : 'Servicio'}</span>
                        </div>
                    `;
                    if (canDeleteTramite) {
                        const deleteButton = document.createElement('button');
                        deleteButton.className = 'btn btn-sm btn-danger';
                        deleteButton.textContent = 'Eliminar';
                        deleteButton.setAttribute('onclick', `confirmDeleteTramite(${tramite.id_catalogo_tramites})`);
                        li.appendChild(deleteButton);
                    }
                    listaTramites.appendChild(li);
                });
            } else {
                const li = document.createElement('li');
                li.className = 'list-group-item';
                li.textContent = 'No hay trámites disponibles para esta dependencia.';
                listaTramites.appendChild(li);
            }

            var modal = new bootstrap.Modal(document.getElementById('modalVerTramites'));
            modal.show();
        })
        .catch(error => console.error('Error al obtener los trámites:', error));
}

function confirmDeleteTramite(tramiteId) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡No podrás revertir esta acción!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`/eliminar-tramite/${tramiteId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.ok ? response.json() : Promise.reject('Error de red'))
            .then(data => {
                if (data.success) {
                    Swal.fire('Eliminado', data.message, 'success');
                    verTramites(currentDependenciaId);

                    const modal = bootstrap.Modal.getInstance(document.getElementById('modalVerTramites'));
                    if (modal) {
                        modal.hide();
                    }
                } else {
                    Swal.fire('Error', data.message || 'No se pudo eliminar el trámite/servicio.', 'error');
                }
            })
            .catch(error => {
                Swal.fire('Error', 'Hubo un problema al intentar eliminar el trámite/servicio.', 'error');
                console.error('Error en la solicitud de eliminación:', error);
            });
        }
    });
}

window.openEditModal = openEditModal;
window.confirmDelete = confirmDelete;
window.verTramites = verTramites;
window.confirmDeleteTramite = confirmDeleteTramite;
