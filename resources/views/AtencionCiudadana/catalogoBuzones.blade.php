<x-app-layout>
    <style>
        .text-truncate {
            display: inline-block;
            max-width: 100%;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .truncate-medium {
            max-width: 150px;
        }
    </style>
    <x-slot name="header"> Buzones Digitales </x-slot>
    @can('crear buzon')
        <div class="text-xl-end mt-xl-0 mt-2">
            <!-- Botón para abrir el modal de nuevo buzón -->
            <button type="button" class="btn btn-primary mb-2 me-2" data-bs-toggle="modal" data-bs-target="#newBuzonModal">
                <i class="ri-inbox-line me-1"></i> Nuevo Buzón
            </button>
        </div>
    @endcan
    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card widget-flat">
                        <div class="card-body">
                            <table id="basic-datatable" class="table dt-responsive w-100">
                                <thead>
                                    <tr>
                                        <th>Buzon</th>
                                        <th>Region</th>
                                        <th>Ubicacion</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($buzones as $buzon)
                                        <tr>
                                            <td>
                                                <h5>{{ $buzon->numero_buzon }}</h5>
                                            </td>
                                            <td>{{ $buzon->region->Nombre ?? 'N/A' }}</td>
                                            <td>
                                                <p class="my-0 fw-bold">
                                                    {{ $buzon->ente->nombre_dependencia_programa ?? 'N/A' }}</p>
                                                <p class="mb-0 txt-muted">{{ $buzon->ubicacion ?? 'N/A' }}</p>
                                            </td>
                                            <td>
                                                <a href="{{ url('descargarQR/' . $buzon->id_buzon) }}"
                                                    class="btn btn-info" title="Descargar QR"><i
                                                        class="ri-qr-code-fill"></i></a>
                                                <button type="button" class="btn btn-primary position-relative"
                                                    onclick="window.location='{{ route('buzon.comentarios', $buzon->id_buzon) }}'"
                                                    title="Ver Comentarios">
                                                    <i class="ri-mail-fill"></i>
                                                    @if ($buzon->comentarios_no_leidos > 0)
                                                        <span
                                                            class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                                            style="font-size: 0.7em; padding: 3px 6px;">
                                                            {{ $buzon->comentarios_no_leidos }}
                                                        </span>
                                                    @endif
                                                </button>
                                                @can('editar buzon')
                                                    <a href="javascript:void(0);"
                                                        onclick="editarBuzon({{ $buzon->id_buzon }})"
                                                        class="btn btn-secondary" title="Editar Buzón"><i
                                                            class="mdi mdi-pencil"></i></a>
                                                @endcan
                                                @can('eliminar buzon')
                                                    <a href="javascript:void(0);"
                                                        onclick="eliminarBuzon({{ $buzon->id_buzon }})"
                                                        class="btn btn-warning" title="Eliminar Buzón"><i
                                                            class="ri-delete-bin-5-fill"></i></a>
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
    @include('AtencionCiudadana.partials.modalBuzones')
</x-app-layout>

<script src="{{ asset('js/AC/buzones.js') }}"></script>
<meta name="csrf-token" content="{{ csrf_token() }}">
