<x-app-layout>
    <div class="container-fluid">
        <x-slot name="header">
            <h3>Programa <span class="text-primary">¡800 Línea Anticorrupción!</span>
            </h3>
            <br>
        </x-slot>
        <form id="miFormulario" method="POST" action="{{ route('linea.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Tipo de comentario -->
            <div class="form-floating mb-4">
                <select class="form-select" name="tipo_comentario" aria-label="Tipo de comentario" required>
                    <option value="">Seleccione una opción</option>
                    <option value="Queja y/o denuncia">Queja y/o denuncia</option>
                    <option value="Sugerencia">Sugerencia</option>
                    <option value="Inconformidad">Inconformidad</option>
                    <option value="Felicitacion">Felicitación</option>
                    <option value="Peticion">Petición</option>
                </select>
                <label for="tipo_comentario">Tipo de comentario</label>
            </div>

            <!-- Dependencia/Entidad -->
            <div class="form-floating mb-4">
                <select class="form-select" name="id_ente" aria-label="Dependencia/Entidad" required>
                    <option value="">Seleccione una opción</option>
                    @foreach ($entes as $ente)
                        <option value="{{ $ente->id_catalogo_dependencias }}">{{ $ente->nombre_dependencia_programa }}
                        </option>
                    @endforeach
                </select>
                <label for="id_ente">Dependencia/Entidad</label>
            </div>

            <!-- Trámite realizado -->
            <div class="mb-4">
                <label for="tramite_realizado">Trámite realizado</label>
                <input type="text" class="form-control" name="tramite_realizado" required />
            </div>

            <!-- Nombre completo -->
            <div class="mb-4">
                <label for="nombre">Su nombre completo</label>
                <input type="text" class="form-control" name="nombre" required />
            </div>

            <!-- Campos adicionales -->
            <div id="campos-adicionales">
                <div class="mb-4">
                    <label for="domicilio" class="form-label">Domicilio para notificaciones</label>
                    <input type="text" class="form-control" name="domicilio" />
                </div>

                <div class="mb-4">
                    <label for="telefono">Teléfono de contacto</label>
                    <input type="text" class="form-control" name="telefono" pattern="\d{10}" maxlength="10" />
                </div>

                <div class="mb-4">
                    <label for="correo">Correo electrónico</label>
                    <input type="email" class="form-control" name="correo" />
                </div>

                <div class="mb-4">
                    <label for="fecha">Fecha de los hechos ocurridos</label>
                    <input type="date" class="form-control" name="fecha" />
                </div>
            </div>

            <!-- Nombre del servidor público -->
            <div class="mb-4">
                <label for="nombre_SP">Nombre del servidor público que lo atendió y cargo</label>
                <input type="text" class="form-control" name="nombre_SP" required />
            </div>

            <!-- Comentario -->
            <div class="mb-4">
                <label for="comentario">Narración de los hechos / Comentarios</label>
                <textarea class="form-control" name="comentario" required style="height: 150px"></textarea>
            </div>

            <!-- Observaciones -->
            <div class="mb-4">
                <label for="observaciones">Observaciones</label>
                <textarea class="form-control" name="observaciones" required style="height: 100px"></textarea>
            </div>

            <!-- Botón de envío -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg"><strong>Enviar</strong></button>
            </div>
        </form>
    </div>
</x-app-layout>
