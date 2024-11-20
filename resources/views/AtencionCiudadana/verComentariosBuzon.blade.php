<x-app-layout>
    <x-slot name="header"> Comentarios para el Buzón: {{ $buzon->numero_buzon }} </x-slot>
    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card widget-flat">
                        <div class="card-body">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th scope="col">Tipo</th>
                                        <th scope="col">Abierto por</th>
                                        <th scope="col">Creado</th>
                                        <th scope="col">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($buzon->comentarios as $comentario)
                                        <tr>
                                            <th>
                                                @switch($comentario->tipo_comentario)
                                                    @case($comentario->tipo_comentario == 'Felicitacion')
                                                        <span class="badge bg-success">Felicitación</span>
                                                    @break

                                                    @case($comentario->tipo_comentario == 'Inconformidad')
                                                        <span class="badge bg-danger">Inconformidad</span>
                                                    @break

                                                    @case($comentario->tipo_comentario == 'Peticion')
                                                        <span class="badge bg-primary">Petición</span>
                                                    @break

                                                    @case($comentario->tipo_comentario == 'Queja y/o denuncia')
                                                        <span class="badge bg-warning">Queja y/o denuncia</span>
                                                    @break

                                                    @case($comentario->tipo_comentario == 'Sugerencia')
                                                        <span class="badge bg-info">Sugerencia</span>
                                                    @break

                                                    @default
                                                @endswitch
                                            </th>
                                            <td>{{ $comentario->usuario->name ?? 'Sin abrir' }}</td>
                                            <td>{{ $comentario->created_at->format('d-m-Y H:i') }}</td>
                                            <td>
                                                <button type="button" class="btn btn-primary"
                                                    onclick="verComentario({{ $comentario->id_comentario_buzon }}, {{ $comentario->abierto_por ?? 'null' }})"
                                                    title="Ver comentario">
                                                    <i class="ri-eye-fill"></i>
                                                </button>
                                                @can('eliminar comentario buzon')
                                                    <button type="button" class="btn btn-warning"
                                                        onclick="eliminarComentario({{ $comentario->id_comentario_buzon }})"
                                                        title="Eliminar comentario">
                                                        <i class="ri-delete-bin-5-fill"></i>
                                                    </button>
                                                @endcan
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('AtencionCiudadana.partials.modalComentarios')
</x-app-layout>

<script src="{{ asset('js/AC/buzones.js') }}"></script>
<meta name="csrf-token" content="{{ csrf_token() }}">
