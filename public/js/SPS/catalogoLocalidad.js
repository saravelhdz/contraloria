    document.addEventListener("DOMContentLoaded", function () {
        const regionSelect = document.getElementById("region");
        const distritoSelect = document.getElementById("distrito");
        const municipioSelect = document.getElementById("municipio");
        const tablaLocalidades = document.querySelector("#basic-datatable tbody");; // Referencia a la tabla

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

        // Escuchar cambios en el municipio
        municipioSelect.addEventListener("change", function () {
            const municipioId = this.value;

            fetch(`/municipios/${municipioId}/localidades`)
                .then(response => response.json())
                .then(data => {
                    console.log(data);
                    tablaLocalidades.innerHTML = ""; // Limpiar tabla antes de agregar nuevos datos
                    data.forEach(localidad => {
                        tablaLocalidades.innerHTML += `
                            <tr>
                                <td>${localidad.id_localidad}</td>
                                <td>${localidad.localidad_nombre}</td>
                                <td>${localidad.ambito}</td>
                                <td></td>
                            </tr>
                        `;
                    });
                })
                .catch(error => console.error("Error al cargar localidades:", error));
        });
        
    });
