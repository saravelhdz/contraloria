<x-app-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="row">
                    <x-slot name="header">
                        <h3>Lista <span class="text-primary">¡800 Línea Anticorrupción!</span>
                        </h3>
                        <br>
                    </x-slot>
                    <div class="col-sm-12">
                        <div class="card widget-flat">
                            <div class="card-body">
                                <table id="basic-datatable" class="table dt-responsive w-100">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Ente</th>
                                            <th>Tipo</th>
                                            <th>Nombre</th>
                                            <th>Fecha hechos</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($registroLinea as $lista)
                                            <tr>
                                                <td>
                                                    <h5>{{ $lista->id_linea }}</h5>
                                                </td>
                                                <td>
                                                    <p class="my-0 fw-bold">
                                                        {{ $lista->ente->nombre_dependencia_programa }}</p>
                                                </td>
                                                <td>{{ $lista->tipo_comentario }}</td>
                                                <td>{{ $lista->nombre_persona }}</td>
                                                <td>{{ $lista->fecha_hechos }}</td>
                                                <td>
                                                    @can('ver linea')
                                                        <!-- Botón para abrir el modal -->
                                                        <a href="#" class="btn btn-secondary" title="Ver Línea"
                                                            data-bs-toggle="modal" data-bs-target="#verLinea-{{$lista->id_linea}}">
                                                            <i class="mdi mdi-eye"></i>
                                                        </a>
                                                    @endcan
                                                </td>
                                            </tr>
                                            <!-- Modal -->
                                            <x-modal id="verLinea-{{$lista->id_linea}}" title="Detalles del Comentario">
                                                <p>{{$lista->id_linea}}</p>
                                                <div class="form-floating mb-4">
                                                    <select class="form-select" name="tipo_comentario"
                                                        aria-label="Tipo de comentario" required>
                                                        <option value="">{{ $lista->tipo_comentario }}</option>
                                                    </select>
                                                    <label for="tipo_comentario">Tipo de comentario</label>
                                                </div>

                                                <!-- Dependencia/Entidad -->
                                                <div class="form-floating mb-4">
                                                    <select class="form-select" name="id_ente"
                                                        aria-label="" required>
                                                        <option value="{{ $lista->ente->id_catalogo_dependencias }}">
                                                            {{ $lista->ente->nombre_dependencia_programa }}
                                                    </select>
                                                    <label for="id_ente">Dependencia/Entidad</label>
                                                </div>

                                                <!-- Trámite realizado -->
                                                <div class="mb-4">
                                                    <label for="tramite_realizado">Trámite realizado</label>
                                                    <input type="text" class="form-control" value="{{$lista->tipo_comentario}}"
                                                        required />
                                                </div>

                                                <!-- Nombre completo -->
                                                <div class="mb-4">
                                                    <label for="nombre">Su nombre completo</label>
                                                    <input type="text" class="form-control" value="{{$lista->nombre_persona}}"/>
                                                </div>

                                                <!-- Campos adicionales -->
                                                <div id="campos-adicionales">
                                                    <div class="mb-4">
                                                        <label for="domicilio" class="form-label">Domicilio para
                                                            notificaciones</label>
                                                        <input type="text" class="form-control" value="{{$lista->domicilio_promovente}}"/>
                                                    </div>

                                                    <div class="mb-4">
                                                        <label for="telefono">Teléfono de contacto</label>
                                                        <input type="text" class="form-control" value="{{$lista->telefono}}"/>
                                                    </div>

                                                    <div class="mb-4">
                                                        <label for="correo">Correo electrónico</label>
                                                        <input type="email" class="form-control" value="{{$lista->correo}}" />
                                                    </div>

                                                    <div class="mb-4">
                                                        <label for="fecha">Fecha de los hechos ocurridos</label>
                                                        <input type="date" class="form-control" value="{{$lista->fecha_echos}}" />
                                                    </div>
                                                </div>

                                                <!-- Nombre del servidor público -->
                                                <div class="mb-4">
                                                    <label for="nombre_SP">Nombre del servidor público que lo atendió y
                                                        cargo</label>
                                                    <input type="text" class="form-control" value="{{$lista->nombre_servidor}}"/>
                                                </div>

                                                <!-- Comentario -->
                                                <div class="mb-4">
                                                    <label for="comentario">Narración de los hechos /
                                                        Comentarios</label>
                                                    <textarea class="form-control" style="height: 150px">value="{{$lista->comentario}}</textarea>
                                                </div>

                                                <!-- Observaciones -->
                                                <div class="mb-4">
                                                    <label for="observaciones">Observaciones</label>
                                                    <textarea class="form-control" style="height: 100px">{{$lista->observacion}}</textarea>
                                                </div>
                                            </x-modal>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
