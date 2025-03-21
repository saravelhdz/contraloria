function toggleRecursoInput(select) {
    const recursoDetailsContainer = document.getElementById('recursoDetailsContainer');
    const selectedValue = select.value;

    if (selectedValue === 'Mezcla de recursos' || selectedValue === 'Ramo 33 (fondo lll)' || selectedValue === 'Otro') {
        recursoDetailsContainer.style.display = 'block';
    } else {
        recursoDetailsContainer.style.display = 'none';
        document.getElementById('porcentajes_recurso').value = ''; // Clear the input field if hidden
    }
}

function formatMontoObra(input) {
    input.value = input.value.replace(/[^0-9.]/g, '');
    const parts = input.value.split('.');
    if (parts[1]) parts[1] = parts[1].slice(0, 2);
    input.value = parts.join('.');
}

document.getElementById('region').addEventListener('change', function() {
    const regionId = this.value;
    const distritoSelect = document.getElementById('distrito');
    distritoSelect.innerHTML = '<option value="" selected disabled>Selecciona un distrito</option>';
    distritoSelect.disabled = true;
    const municipioSelect = document.getElementById('municipio');
    municipioSelect.innerHTML = '<option value="" selected disabled>Selecciona un municipio</option>';
    municipioSelect.disabled = true;
    if (regionId) {
        fetch(`/regiones/${regionId}/distritos`)
            .then(response => response.json())
            .then(distritos => {
                distritoSelect.disabled = false;
                distritos.forEach(distrito => {
                    const option = document.createElement('option');
                    option.value = distrito.ID;
                    option.textContent = distrito.Nombre;
                    distritoSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error al cargar distritos:', error));
    }
});

document.getElementById('distrito').addEventListener('change', function() {
    const distritoId = this.value;
    const municipioSelect = document.getElementById('municipio');
    municipioSelect.innerHTML = '<option value="" selected disabled>Selecciona un municipio</option>';
    municipioSelect.disabled = true;
    if (distritoId) {
        fetch(`/distritos/${distritoId}/municipios`)
            .then(response => response.json())
            .then(municipios => {
                municipioSelect.disabled = false;
                municipios.forEach(municipio => {
                    const option = document.createElement('option');
                    option.value = municipio.ID;
                    option.textContent = municipio.Nombre;
                    municipioSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error al cargar municipios:', error));
    }
});

document.getElementById('municipio').addEventListener('change', function() {
    const municipioId = this.value;
    const localidadSelect = document.getElementById('localidad');

    localidadSelect.innerHTML = '<option value="" selected disabled>Selecciona una localidad</option>';
    localidadSelect.disabled = true;

    if (municipioId) {
        fetch(`/municipios/${municipioId}/localidades`)
            .then(response => response.json())
            .then(localidades => {
                localidadSelect.disabled = false;
                localidades.forEach(localidad => {
                    const option = document.createElement('option');
                    option.value = localidad.id_localidad;
                    option.textContent = localidad.localidad_nombre;
                    localidadSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error al cargar localidades:', error));
    }
});


function cargarRegionesDistritosYMunicipios(regionId, distritoId, municipioId, localidadId) {
    document.getElementById('region').value = regionId;
    fetch(`/regiones/${regionId}/distritos`)
        .then(response => response.json())
        .then(distritos => {
            const distritoSelect = document.getElementById('distrito');
            distritoSelect.innerHTML = '<option value="" selected disabled>Selecciona un distrito</option>';
            distritos.forEach(distrito => {
                const option = document.createElement('option');
                option.value = distrito.ID;
                option.textContent = distrito.Nombre;
                if (distrito.ID === distritoId) {
                    option.selected = true;
                }
                distritoSelect.appendChild(option);
            });
            distritoSelect.disabled = false;
            return fetch(`/distritos/${distritoId}/municipios`);
        })
        .then(response => response.json())
        .then(municipios => {
            const municipioSelect = document.getElementById('municipio');
            municipioSelect.innerHTML = '<option value="" selected disabled>Selecciona un municipio</option>';
            municipios.forEach(municipio => {
                const option = document.createElement('option');
                option.value = municipio.ID;
                option.textContent = municipio.Nombre;
                if (municipio.ID === municipioId) {
                    option.selected = true;
                }
                municipioSelect.appendChild(option);
            });
            municipioSelect.disabled = false;
            return fetch(`/municipios/${municipioId}/localidades`);
        })
        .then(response => response.json())
        .then(localidades => {
            const localidadSelect = document.getElementById('localidad');
            localidadSelect.innerHTML = '<option value="" selected disabled>Selecciona una localidad</option>';
            localidades.forEach(localidad => {
                const option = document.createElement('option');
                option.value = localidad.id_localidad;
                option.textContent = localidad.localidad_nombre;
                if (localidad.id_localidad === localidadId) {
                    option.selected = true;
                }
                localidadSelect.appendChild(option);
            });
            localidadSelect.disabled = false;
        })
        .catch(error => console.error('Error al cargar los datos:', error));
    }

    function editObra(obraId) {
        fetch(`/ver_obras/${obraId}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`Error ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                document.getElementById('obraModalLabel').textContent = 'Editar Obra';
                // Seleccionar el formulario dinámicamente
                const obraForm = document.getElementById('obraModalForm');
                if (obraForm) {
                    obraForm.action = `/obras_actualizar/${obraId}`;
                    obraForm.method = 'POST';
                    document.getElementById('obra_id').value = obraId;
    
                    // Asignar valores a los campos del formulario
                    document.getElementById('nombre_obra').value = data.nombre_obra;
                    document.getElementById('monto_obra').value = data.monto_obra;
                    document.getElementById('estatus').value = data.estatus;
                    document.getElementById('fecha_inicio').value = data.fecha_inicio;
                    document.getElementById('fecha_termino').value = data.fecha_termino;
                    document.getElementById('tipo_obra').value = data.id_tipoObra_fk;
                    document.getElementById('recurso_obra').value = data.recurso_obra;
                    document.getElementById('porcentajes_recurso').value = data.porcentajes_recurso || '100%';
    
                    // Verificar si la obra tiene una localidad asociada
                    if (data.localidad) {
                        document.getElementById('localidad').value = data.localidad.id_localidad;
                    
                        // Verifica si la localidad tiene municipio antes de acceder a sus propiedades
                        if (data.localidad.municipio) {
                            cargarRegionesDistritosYMunicipios(
                                data.localidad.municipio.distrito?.region?.ID || '', 
                                data.localidad.municipio.distrito?.ID || '',       
                                data.localidad.municipio.ID,
                                data.localidad.id_localidad,
                            );
                            console.log('localidad:',data )
                        } else {
                            console.warn("La localidad no tiene municipio asociado.");
                        }
                    } else {
                        console.warn("La obra no tiene localidad asociada.");
                        document.getElementById('id_localidad_fk').value = ''; // Resetear select
                    }
    
                    // Ajustar la visibilidad del input de porcentaje de recursos
                    toggleRecursoInput(document.getElementById('recurso_obra'));
    
                    // Mostrar el modal
                    new bootstrap.Modal(document.getElementById('obraModal')).show();
                } else {
                    console.error("Formulario no encontrado en el modal.");
                }
            })
            .catch(error => console.error('Error al cargar los datos de la obra:', error));
    }
    
    

    function resetModal() {
        document.getElementById('obraModalLabel').textContent = 'Agregar Nueva Obra dos';

        const obraForm = document.getElementById('obraModalForm'); // ID dinámico
        if (obraForm) {
            obraForm.reset();
            obraForm.action = '/guardar_obras';
            document.getElementById('obra_id').value = '';
        } else {
            console.error("Formulario no encontrado en el modal.");
        }
    }


function deleteObra(obraId) {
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
            fetch(`/eliminar_obra/${obraId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                Swal.fire('Eliminado', data.success, 'success').then(() => {
                    location.reload();
                });
            })
            .catch(error => console.error('Error al eliminar la obra:', error));
        }
    });
}
