    document.addEventListener("DOMContentLoaded", function () {
        const regionSelect = document.getElementById("region");
        const distritoSelect = document.getElementById("distrito");
        const municipioSelect = document.getElementById("municipio");
        const tablaLocalidades = document.querySelector("#basic-datatable tbody");; // Referencia a la tabla
        const consultarBtn = document.getElementById("consultar");

        // Escuchar cambios en la región
        regionSelect.addEventListener("change", function () {
            const regionId = this.value;
            distritoSelect.innerHTML = '<option value="" selected disabled>Cargando...</option>';
            distritoSelect.disabled = true;
            municipioSelect.innerHTML = '<option value="" selected disabled>Selecciona un municipio</option>';
            municipioSelect.disabled = true;

            fetch(`/regiones/${regionId}/distritos`)
                .then(response => response.json())
                .then(data => {
                    distritoSelect.innerHTML = '<option value="" selected disabled>Selecciona un distrito</option>';
                    data.forEach(distrito => {
                        distritoSelect.innerHTML += `<option value="${distrito.ID}">${distrito.Nombre}</option>`;
                    });
                    distritoSelect.disabled = false;
                })
                .catch(error => console.error("Error al cargar distritos:", error));
        });

        // Escuchar cambios en el distrito
        distritoSelect.addEventListener("change", function () {
            const distritoId = this.value;
            municipioSelect.innerHTML = '<option value="" selected disabled>Cargando...</option>';
            municipioSelect.disabled = true;

            fetch(`/distritos/${distritoId}/municipios`)
                .then(response => response.json())
                .then(data => {
                    municipioSelect.innerHTML = '<option value="" selected disabled>Selecciona un municipio</option>';
                    data.forEach(municipio => {
                        municipioSelect.innerHTML += `<option value="${municipio.ID}">${municipio.Nombre}</option>`;
                    });
                    municipioSelect.disabled = false;
                })
                .catch(error => console.error("Error al cargar municipios:", error));
        });


        // Habilitar el botón cuando se seleccione un municipio
    municipioSelect.addEventListener("change", function() {
        consultarBtn.disabled = !this.value;
    });

    // Realizar la consulta al presionar el botón
    consultarBtn.addEventListener("click", function() {
        const municipioID = municipioSelect.value;
        
        if (!municipioID) return;

        fetch(`/getLocalidades/${municipioID}`)
            .then(response => response.json())
            .then(data => {
                localidadSelect.innerHTML = '<option value="" selected disabled>Selecciona una localidad</option>';
                data.forEach(localidad => {
                    localidadSelect.innerHTML += `<option value="${localidad.ID}">${localidad.Nombre}</option>`;
                });
                localidadSelect.disabled = false;
            })
            .catch(error => console.error("Error al obtener localidades:", error));
    });
});


document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.edit-button').forEach(button => {
        button.addEventListener('click', function () {
            let id = this.getAttribute('data-id');
            let nombre = this.getAttribute('data-nombre');
            let action = this.getAttribute('data-action');

            document.getElementById('localidad_nombre').value = nombre;
            document.getElementById('editModalForm').action = action;
        });
    });
});

document.addEventListener("DOMContentLoaded", function() {
    const municipioSelect = document.getElementById("municipio");
    const consultarButton = document.getElementById("consultar");
    const municipioInput = document.getElementById("municipioInput");

    municipioSelect.addEventListener("change", function() {
        municipioInput.value = municipioSelect.value;
        consultarButton.disabled = !municipioSelect.value;
    });
});


document.addEventListener('DOMContentLoaded', function () {
    let municipioSelect = document.getElementById('municipio');
    let form = document.getElementById('autoSubmitForm');
    let municipioInput = document.getElementById('municipioInput');

    municipioSelect.addEventListener('change', function () {
        if (this.value) {
            municipioInput.value = this.value; 
            form.submit(); 
        }
    });
});