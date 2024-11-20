<x-guest-layout>
    <section class="container mt-5 mb-5">
        <div class="text-center mb-4">
            <h3>¡Bienvenido al <span class="text-primary">Buzón Digital</span>
                @if ($id == 139)
                    del programa <span class="text-primary">"Instalación, Apertura y Seguimiento de Buzones"</span>
                @else
                    de <span class="text-primary">Contraloría Social</span>!
                @endif
            </h3>
            <p class="text-muted mt-2">
                @if ($id == 139)
                    Aquí puedes presentar tu queja, denuncia, peticiones, sugerencias, inconformidades y reconocimientos
                    ciudadanos.
                @else
                    Estamos encantados de darte la bienvenida a nuestro espacio para escuchar tus comentarios,
                    sugerencias, quejas, denuncias y felicitaciones. Queremos brindarte una plataforma segura y
                    confidencial para que compartas tus experiencias con nosotros.
                @endif
            </p>
        </div>

        <!-- Mensajes de éxito y error -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="miFormulario" method="POST" action="{{ route('buzon.publico') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="nBuzon" value="{{ $id }}" />

            <!-- Tipo de comentario -->
            <div class="form-floating mb-4">
                <select class="form-select" name="tipo_comentario" aria-label="Tipo de comentario"
                    onchange="mostrarCamposAdicionales(this.value)">
                    <option value="Queja y/o denuncia">Queja y/o denuncia</option>
                    <option value="Sugerencia">Sugerencia</option>
                    <option value="Inconformidad">Inconformidad</option>
                    <option value="Felicitacion">Felicitación</option>
                    <option value="Peticion">Petición</option>
                </select>
                <label for="tipo_comentario">Tipo de comentario</label>
            </div>

            <!-- Trámite realizado -->
            <div class="form-floating mb-4">
                <input type="text" class="form-control" name="tramite_realizado" required />
                <label for="tramite_realizado">Trámite realizado</label>
            </div>

            <!-- Nombre completo -->
            <div class="form-floating mb-4">
                <input type="text" class="form-control" name="nombre" required />
                <label for="nombre">Su nombre completo</label>
            </div>

            <!-- Campos adicionales -->
            <div id="campos-adicionales">
                <div class="form-floating mb-4">
                    <input type="text" class="form-control" name="domicilio" />
                    <label for="domicilio">Domicilio para notificaciones</label>
                </div>
                <div class="form-floating mb-4">
                    <input type="number" class="form-control" name="telefono" />
                    <label for="telefono">Teléfono de contacto</label>
                </div>
                <div class="form-floating mb-4">
                    <input type="email" class="form-control" name="correo" />
                    <label for="correo">Correo electrónico</label>
                </div>
                <div class="form-floating mb-4">
                    <input type="date" class="form-control" name="fecha" />
                    <label for="fecha">Fecha de los hechos ocurridos</label>
                </div>
            </div>

            <!-- Nombre del servidor público -->
            <div class="form-floating mb-4">
                <input type="text" class="form-control" name="nombre_SP" required />
                <label for="nombre_SP">Nombre del servidor público que lo atendió y cargo (en caso de no contar describe sus rasgos físicos)</label>
            </div>

            <!-- Comentario -->
            <div class="form-floating mb-4">
                <textarea class="form-control" placeholder="Describe aquí los hechos" required name="comentario" style="height: 150px"></textarea>
                <label for="comentario">Narración de los hechos / Comentarios</label>
            </div>

            <!-- Multimedia -->
            <div class="form-floating mb-4">
                <input type="file" class="form-control" name="multimedia">
                <label for="multimedia">Adjuntar archivo multimedia</label>
            </div>

            <!-- Botón de envío -->
            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg"><strong>Enviar</strong></button>
            </div>
        </form>
    </section>
</x-guest-layout>
