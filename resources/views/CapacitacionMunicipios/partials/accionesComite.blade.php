    @if ($municipio->comites->isEmpty())
    @can('crear comite')
    <a type="button" class="btn btn-secondary" title="Registrar" href="{{ route('crearComite', ['id' => $municipio->ID, 'year' => $añoSeleccionado]) }}">
        <i class="ri-file-edit-fill"></i>
    </a>   
        @endcan
    @else
        <a type="button" class="btn btn-secondary" title="Editar" href="{{ route('crearComite', ['id' => $municipio->ID, 'year' => $añoSeleccionado]) }}">
            <i class="ri-pencil-fill"></i>
        </a>
    @endif

    @if ($comite)
        <!-- Botón para abrir el modal de carga de archivos -->
        <button type="button" class="btn btn-primary" title="Cargar Archivos" data-bs-toggle="modal"
            data-bs-target="#uploadModal" data-id="{{ $comite->id_acreditacion ?? '' }}"
            data-archivo-acta="{{ $comite->archivo_acta ?? '' }}"
            data-archivo-lista="{{ $comite->archivo_lista ?? '' }}"
            data-archivo-datosmuni="{{ $comite->archivo_datos_municipio ?? '' }}"
            data-comite-estatus="{{ $comite->estatus ?? '' }}">
            <i class="ri-upload-cloud-2-fill" title="Cargar documentacion comite"></i>
        </button>

        <!-- Botón para abrir el modal de integrantes -->
        <a type="button" class="btn btn-secondary" title="Integrantes Comite"
            href="{{ route('integrantes.index', $comite->id_acreditacion) }}">
            <i class="ri-team-fill"></i>
        </a>

        @if ($comite->estatus == 4 or $comite->estatus == 6)
            <!-- Botón para abrir el pdf de constancia del municipio -->
            <a type="button" class="btn btn-primary" title="Constancia" target="_blank"
                href="{{ route('constancia_municipio', $comite->id_acreditacion ?? '') }}">
                <i class="ri-profile-line"></i>
            </a>
        @endif

        @if (auth()->user()->can('marcar como comite capacitado') && $comite->estatus == 4)
            <!-- Botón para dar estatus de comite validado y capacitado -->
            <button type="button" class="btn btn-info" title="Comité Capacitado"
                onclick="openCapacitadosModal({{ $comite->id_acreditacion ?? 'null' }})">
                <i class="ri-user-voice-line"></i>
            </button>
        @endif

        @if (auth()->user()->can('marcar comite con promocion y difusion') && $comite->promocion_difusion == 'NO')
            <!-- Botón de promocion y diusion -->
            <a type="button" class="btn btn-success"
                href="{{ route('comite.togglePromocion', $comite->id_acreditacion) }}" class="action-icon"
                title="Promocion y Difusión">
                <i class="ri-open-arm-line"></i>
            </a>
        @endif

        @if (auth()->user()->can('validar comite') && ($comite->estatus == 3 or $comite->estatus == 5))
            <!-- Botón para validar -->
            <a type="button" class="btn btn-success" href="javascript:void(0);"
                data-id="{{ $comite->id_acreditacion }}" data-bs-toggle="modal" data-bs-target="#fechaModal"
                onclick="openModal({{ $comite->id_acreditacion }})">
                <i class="ri-thumb-up-fill" title="validar comite"></i>
            </a>
        @endif

    @endif
