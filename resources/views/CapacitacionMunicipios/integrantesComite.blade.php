<x-app-layout>
    @include('partials.loader')
    <x-slot name="header"> Integrantes del Comité </x-slot>

    <div class="text-xl-end mt-xl-0 mt-2">
        <!-- Botón para abrir el modal de nuevo integrantes -->
        @if (!in_array($comite->estatus, [3, 4, 6]) || auth()->user()->can('agregar integrante comite'))
            <button type="button" class="btn btn-primary mb-2 me-2" onclick="createIntegrante()">
                <i class="mdi mdi-account-plus me-1"></i> Nuevo Integrante
            </button>
        @endif
        <!-- Botón para abrir la generacion del pdf de credenciales -->
        @if ($comite->estatus == 4 or $comite->estatus == 6)
            <a type="button" class="btn btn-secondary mb-2 me-2" title="Credencial"
                href="{{ route('credencial_integrante', $id) }}" target="_blank"><i
                    class="ri-contacts-book-2-line"></i>Credenciales</a>
        @endif
    </div>
    <div class="row">
        @foreach ($comite->integrantes as $integrante)
            <div class="col-md-6 col-xxl-3">
                <div class="card">
                    <div class="card-body">
                        <div class="text-center">
                            <img src="{{ $integrante->archivo_fotografia ? Storage::url($integrante->archivo_fotografia) : asset('img/CS.svg') }}"
                                class="rounded-circle avatar-md img-thumbnail" alt="friend">
                            <h4 class="mt-3 my-1">{{ $integrante->nombre_completo }} </h4>
                            <p class="mb-0 text-muted"><i
                                    class="mdi mdi-email-outline me-1"></i>{{ $integrante->correo }}</p>
                            <p class="mb-0 text-muted"><i class="ri-phone-line me-1"></i>{{ $integrante->telefono }} |
                                {{ $integrante->celular }}</p>
                            <hr class="bg-dark-lighten my-3">
                            <div class="row mt-3">
                                <!-- Botón para abrir el modal de documentación -->
                                <div class="col-3">
                                    <button type="button" class="btn w-100 btn-light" data-bs-toggle="modal"
                                        data-id="{{ $integrante->id_integrante_comite }}" data-bs-target="#uploadModal"
                                        title="Documentación">
                                        <i class="ri-file-text-line"></i>
                                    </button>
                                </div>
                                <!-- Botón para abrir el modal el pdf de constancia -->
                                <div class="col-3">
                                    <a href="{{ route('constancia_integrante', $integrante->id_integrante_comite) }} "
                                        target="_blank" class="btn w-100 btn-light" data-bs-toggle="tooltip"
                                        data-bs-placement="top" title="Constancia"><i class="ri-task-line"></i></a>
                                </div>
                                <!-- Botón para abrir el modal en modo "Editar" -->
                                <div class="col-3">
                                    <a href="javascript:void(0)" class="btn w-100 btn-light"
                                        onclick="editIntegrante({{ json_encode($integrante) }})" title="Ver/Editar">
                                        <i class="ri-edit-2-line"></i>
                                    </a>
                                </div>
                                <!-- Botón para eliminar el integrante -->
                                @if (!in_array($comite->estatus, [3, 4, 6]) || auth()->user()->can('eliminar integrante comite'))
                                    <div class="col-3">
                                        <button type="button" class="btn w-100 btn-light" data-bs-toggle="tooltip"
                                            data-bs-placement="top" title="Eliminar"
                                            onclick="confirmDelete({{ $integrante->id_integrante_comite }})">
                                            <i class="ri-delete-bin-line" style="color: red;"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- End col -->
        @endforeach
    </div> <!-- End row -->

    <!-- Modal para cargar archivos de Integrantes -->
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="uploadModalLabel">Documentación de Integrante</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="uploadSectioncredencial" class="mb-4"></div>
                    <div id="uploadSectioncarta_protesta" class="mb-4"></div>
                    <div id="uploadSectionconstancia_autoridad" class="mb-4"></div>
                    <div id="uploadSectionfotografia"></div>
                </div>
            </div>
        </div>
    </div>
    <!-- Fin de Modal para cargar archivos de Integrantes -->


    <!-- Modal de Registro/Edición de Integrante -->
    <div class="modal fade" id="bs-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header bg-primary text-white">
                    <h4 class="modal-title" id="modal-title">Registro de integrante de comité</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                </div>

                <!-- Modal Body -->
                <div class="modal-body">
                    <!-- Formulario -->
                    <form id="integranteForm" method="POST" action="{{ route('integrantes.store') }}">
                        @csrf
                        <input type="hidden" name="_method" value="POST" id="form-method">
                        <input type="hidden" name="id_comite" value="{{ $comite->id_acreditacion }}">
                        <input type="hidden" name="id_integrante" id="id_integrante">

                        <!-- Sección: Datos Personales -->
                        <div class="section-title">
                            <h4>Datos Personales</h4>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nombre" class="form-label">Nombre Completo</label>
                                <input type="text" class="form-control" id="nombre" name="nombre" required
                                    maxlength="100">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="domicilio" class="form-label">Domicilio</label>
                                <input type="text" class="form-control" id="domicilio" name="domicilio" required
                                    maxlength="120">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="telefono_fijo" class="form-label">Teléfono fijo</label>
                                <input type="number" class="form-control" id="telefono_fijo" name="telefono_fijo"
                                    maxlength="10">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="telefono_celular" class="form-label">Teléfono celular</label>
                                <input type="number" class="form-control" id="telefono_celular"
                                    name="telefono_celular" maxlength="10">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="correo" class="form-label">Correo electrónico</label>
                                <input type="email" class="form-control" id="correo" name="correo"
                                    maxlength="60">
                            </div>
                        </div>

                        <!-- Sección: Información de Contacto -->
                        <div class="section-title">
                            <h4>Fecha de nacimiento</h4>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
                                <input type="date" class="form-control" id="fecha_nacimiento"
                                    name="fecha_nacimiento" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="sexo" class="form-label">Sexo</label>
                                <select class="form-control" id="sexo" name="sexo">
                                    <option value="HOMBRE">Hombre</option>
                                    <option value="MUJER">Mujer</option>
                                </select>
                            </div>
                        </div>

                        <!-- Sección: Información Adicional -->
                        <div class="section-title">
                            <h4>Ocupación</h4>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="ocupacion" class="form-label">Ocupación</label>
                                <input type="text" class="form-control" id="ocupacion" name="ocupacion" required
                                    maxlength="70">
                            </div>
                        </div>

                        <div class="section-title">
                            <h4>Escolaridad</h4>
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="escolaridad" class="form-label">Escolaridad</label>
                                <select class="form-control" id="escolaridad" name="escolaridad">
                                    <option>PRIMARIA</option>
                                    <option>SECUNDARIA</option>
                                    <option>BACHILLERATO</option>
                                    <option>CARRERA TÉCNICA O COMERCIAL</option>
                                    <option>LICENCIATURA</option>
                                    <option>DIPLOMADO</option>
                                    <option>MAESTRÍA</option>
                                    <option>DOCTORADO</option>
                                    <option>POSGRADO</option>
                                    <option>SIN ESCOLARIDAD</option>
                                </select>
                            </div>
                        </div>

                        <div class="section-title">
                            <h4>Preguntas complementarias</h4>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="lengua_indigena" class="form-label">¿Habla lengua indígena?</label>
                                <select class="form-control" id="lengua_indigena" name="lengua_indigena">
                                    <option>NINGUNO</option>
                                    <option>AMUZGO</option>
                                    <option>CHATINO</option>
                                    <option>CHINANTECO</option>
                                    <option>CHOCHOLTECO</option>
                                    <option>CHONTAL</option>
                                    <option>CUICATECO</option>
                                    <option>HUAVE</option>
                                    <option>IXCATECO</option>
                                    <option>MAZATECO</option>
                                    <option>MIXE</option>
                                    <option>MIXTECO</option>
                                    <option>NÁHUATL</option>
                                    <option>POPOLACO</option>
                                    <option>TRIQUI</option>
                                    <option>ZAPOTECO</option>
                                    <option>ZOQUE</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="usa_computadora" class="form-label">¿Sabe usar computadora?</label>
                                <select class="form-control" id="usa_computadora" name="usa_computadora">
                                    <option value="SI">Sí</option>
                                    <option value="NO">No</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="acceso_internet" class="form-label">¿Dónde se puede acceder a Internet en
                                    su municipio?</label>
                                <input type="text" class="form-control" id="acceso_internet"
                                    name="acceso_internet" required maxlength="100">
                            </div>
                        </div>

                        <!-- Observaciones -->
                        <div class="section-title">
                            <h4>Observaciones</h4>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="obs_identificacion" class="form-label">Observaciones
                                    identificación</label>
                                <input type="text" class="form-control" id="obs_identificacion"
                                    name="obs_identificacion" maxlength="200">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="obs_fotografia" class="form-label">Observaciones fotografía</label>
                                <input type="text" class="form-control" id="obs_fotografia" name="obs_fotografia"
                                    maxlength="200">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="obs_carta" class="form-label">Observaciones carta bajo protesta</label>
                                <input type="text" class="form-control" id="obs_carta" name="obs_carta"
                                    maxlength="200">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="obs_constancia" class="form-label">Observaciones constancia</label>
                                <input type="text" class="form-control" id="obs_constancia" name="obs_constancia"
                                    maxlength="200">
                            </div>
                        </div>

                        <!-- Botón de Envío -->
                        <button type="submit" class="btn btn-primary w-100 mt-3"
                            id="form-submit-btn">Registrar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Fin de Modal de Registro/Edición de Integrante -->



    <script>
        const canEditIntegrante =
            {{ ($comite->estatus !== 3 && $comite->estatus !== 4 && $comite->estatus !== 6) || auth()->user()->can('eliminar documentacion integrante comite') ? 'true' : 'false' }};



        // Función para abrir el modal en modo de edición
        function editIntegrante(integrante) {
            // Cambia el título y el método del formulario para edición
            document.getElementById('modal-title').innerText = 'Editar Integrante';
            document.getElementById('integranteForm').action = '/integrantes/' + integrante
                .id_integrante_comite; // Ruta de edición
            document.getElementById('form-method').value = 'PUT'; // Cambia a método PUT
            document.getElementById('form-submit-btn').innerText = 'Guardar Cambios';

            // Llena los campos con los datos del integrante
            document.getElementById('id_integrante').value = integrante.id_integrante_comite;
            document.getElementById('nombre').value = integrante.nombre_completo;
            document.getElementById('fecha_nacimiento').value = integrante.fecha_nacimiento;
            document.getElementById('sexo').value = integrante.sexo;
            document.getElementById('ocupacion').value = integrante.ocupacion;
            document.getElementById('domicilio').value = integrante.domicilio;
            document.getElementById('telefono_fijo').value = integrante.telefono;
            document.getElementById('telefono_celular').value = integrante.celular;
            document.getElementById('correo').value = integrante.correo;
            document.getElementById('escolaridad').value = integrante.escolaridad;
            document.getElementById('lengua_indigena').value = integrante.lengua_indigena;
            document.getElementById('usa_computadora').value = integrante.usa_computadora;
            document.getElementById('acceso_internet').value = integrante.acceso_internet;
            document.getElementById('obs_identificacion').value = integrante.observacion_identificacion;
            document.getElementById('obs_fotografia').value = integrante.observacion_fotografia;
            document.getElementById('obs_carta').value = integrante.observacion_carta;
            document.getElementById('obs_constancia').value = integrante.observacion_constancia;

            // Mostrar o ocultar el botón "Guardar Cambios" basado en canEditIntegrante
            document.getElementById('form-submit-btn').style.display = canEditIntegrante ? 'inline-block' : 'none';


            // Abre el modal en modo edición
            new bootstrap.Modal(document.getElementById('bs-example-modal-lg')).show();
        }

        // Función para abrir el modal en modo de creación
        function createIntegrante() {
            // Cambia el título y el método del formulario para creación
            document.getElementById('modal-title').innerText = 'Registrar Integrante';
            document.getElementById('integranteForm').action = '{{ route('integrantes.store') }}'; // Ruta de creación
            document.getElementById('form-method').value = 'POST'; // Cambia a método POST
            document.getElementById('form-submit-btn').innerText = 'Registrar';

            // Forzar el reinicio del formulario completo
            document.getElementById('integranteForm').reset();

            // Limpia los campos del formulario explícitamente
            document.getElementById('id_integrante').value = '';
            document.getElementById('nombre').value = '';
            document.getElementById('fecha_nacimiento').value = '';
            document.getElementById('sexo').value = 'HOMBRE';
            document.getElementById('ocupacion').value = '';
            document.getElementById('domicilio').value = '';
            document.getElementById('telefono_fijo').value = '';
            document.getElementById('telefono_celular').value = '';
            document.getElementById('correo').value = '';
            document.getElementById('escolaridad').value = 'PRIMARIA';
            document.getElementById('lengua_indigena').value = 'NINGUNO';
            document.getElementById('usa_computadora').value = 'SI';
            document.getElementById('acceso_internet').value = '';
            document.getElementById('obs_identificacion').value = '';
            document.getElementById('obs_fotografia').value = '';
            document.getElementById('obs_carta').value = '';
            document.getElementById('obs_constancia').value = '';

            // Abre el modal en modo creación
            new bootstrap.Modal(document.getElementById('bs-example-modal-lg')).show();
        }

        function confirmDelete(integranteId) {
            // Configuración de SweetAlert para confirmar eliminación
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción no se puede deshacer",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Crear un formulario dinámico para enviar la solicitud de eliminación
                    let form = document.createElement('form');
                    form.action = `/eliminar_integrantes/${integranteId}`;
                    form.method = 'POST';

                    // Añadir el token CSRF y el método DELETE
                    form.innerHTML = `
               @csrf
               @method('DELETE')
           `;

                    document.body.appendChild(form);
                    form.submit(); // Enviar el formulario
                }
            });
        }


        document.addEventListener('DOMContentLoaded', function() {
            var uploadModal = document.getElementById('uploadModal');
            uploadModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;
                var comiteId = button.getAttribute('data-id');

                // Llamada AJAX para obtener el estado actualizado de los archivos
                fetch(`/integrantes/${comiteId}/documentacion`)
                    .then(response => response.json())
                    .then(data => {
                        var section1 = document.getElementById('uploadSectioncredencial');
                        var section2 = document.getElementById('uploadSectioncarta_protesta');
                        var section3 = document.getElementById('uploadSectionconstancia_autoridad');
                        var section4 = document.getElementById('uploadSectionfotografia');

                        if (section1) {
                            section1.innerHTML = generateFileSection(data, comiteId, 'credencial',
                                'Credencial de Elector', '.pdf');
                        } else {
                            console.error("Elemento con ID 'uploadSectioncredencial' no encontrado.");
                        }

                        if (section2) {
                            section2.innerHTML = generateFileSection(data, comiteId, 'carta_protesta',
                                'Carta Bajo Protesta', '.pdf');
                        } else {
                            console.error(
                                "Elemento con ID 'uploadSectioncarta_protesta' no encontrado.");
                        }

                        if (section3) {
                            section3.innerHTML = generateFileSection(data, comiteId,
                                'constancia_autoridad',
                                'Constancia Emitida por la Autoridad Municipal', '.pdf');
                        } else {
                            console.error(
                                "Elemento con ID 'uploadSectionconstancia_autoridad' no encontrado."
                            );
                        }

                        if (section4) {
                            section4.innerHTML = generateFileSection(data, comiteId, 'fotografia',
                                'Fotografía Tamaño Infantil', 'image/*');
                        } else {
                            console.error("Elemento con ID 'uploadSectionfotografia' no encontrado.");
                        }
                    })
                    .catch(error => console.error('Error al obtener el estado de la documentación:',
                        error));
            });
        });


        function generateFileSection(data, integranteId, fileType, label, accept) {
            const sectionId = `uploadSection${fileType}`; // Concatena `uploadSection` con el `fileType`

            return data[fileType] ? `
       <div class="d-flex align-items-center border p-3 rounded justify-content-between">
           <h6 class="mb-1">${label}</h6>
           <a href="${data[fileType]}" class="btn btn-outline-success me-2" Target="_blank">
               <i class="ri-download-2-line"></i> Descargar
           </a>
           ${canEditIntegrante ? `
                     <button class="btn btn-outline-danger" onclick="eliminarArchivo('${integranteId}', '${fileType}', '${sectionId}')">
                         <i class="ri-delete-bin-2-line"></i> Eliminar
                     </button>` : ''}
       </div>
   ` : `
       <form id="uploadForm_${fileType}" action="/integrantes/${fileType}/documentacion" method="POST" enctype="multipart/form-data">
           @csrf
           <input type="hidden" name="integrante_id" value="${integranteId}">
           <div class="border p-3 rounded">
               <label for="${fileType}" class="form-label">${label}</label>
               <input type="file" class="form-control" accept="${accept}" name="file" required onchange="uploadFile('uploadForm_${fileType}', '${sectionId}')">
           </div>
       </form>
   `;
        }



        function uploadFile(formId, sectionId) {
            var form = document.getElementById(formId);
            var formData = new FormData(form);

            // Mostrar el loader al iniciar la carga
            showLoader();

            fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}' // Token CSRF correcto
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const integranteId = form.querySelector('input[name="integrante_id"]').value;

                        // Llamar a la función de fetch para actualizar el estado de los documentos
                        return fetch(`/integrantes/${integranteId}/documentacion`)
                            .then(response => response.json())
                            .then(updatedData => {
                                var section1 = document.getElementById('uploadSectioncredencial');
                                var section2 = document.getElementById('uploadSectioncarta_protesta');
                                var section3 = document.getElementById('uploadSectionconstancia_autoridad');
                                var section4 = document.getElementById('uploadSectionfotografia');

                                if (section1) {
                                    section1.innerHTML = generateFileSection(updatedData, integranteId,
                                        'credencial', 'Credencial de Elector');
                                }

                                if (section2) {
                                    section2.innerHTML = generateFileSection(updatedData, integranteId,
                                        'carta_protesta', 'Carta Bajo Protesta');
                                }

                                if (section3) {
                                    section3.innerHTML = generateFileSection(updatedData, integranteId,
                                        'constancia_autoridad', 'Constancia Emitida por la Autoridad Municipal');
                                }

                                if (section4) {
                                    section4.innerHTML = generateFileSection(updatedData, integranteId,
                                        'fotografia', 'Fotografía Tamaño Infantil');
                                }
                            });
                    } else {
                        alert(data.message || "Error al cargar el archivo");
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert("Hubo un problema al cargar el archivo. Revisa los logs.");
                })
                .finally(() => {
                    // Ocultar el loader al finalizar la carga
                    hideLoader();
                });
        }

        function eliminarArchivo(integranteId, fileType, sectionId) {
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
                    fetch(`/integrantes/eliminar-documento`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                integrante_id: integranteId,
                                fileType: fileType
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire(
                                    'Eliminado!',
                                    data.message,
                                    'success'
                                );
                                // Actualizar el modal para mostrar el campo de carga después de eliminar el archivo
                                var sectionElement = document.getElementById(sectionId);
                                if (sectionElement) {
                                    sectionElement.innerHTML = generateFileSection({}, integranteId, fileType,
                                        data.label);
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


        function showLoader() {
            document.getElementById('overlay').style.display = 'block';
            document.getElementById('loader').style.display = 'block';
        }

        function hideLoader() {
            document.getElementById('overlay').style.display = 'none';
            document.getElementById('loader').style.display = 'none';
        }
    </script>

</x-app-layout>
