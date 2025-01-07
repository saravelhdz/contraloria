<x-app-layout>
    <x-slot name="header">
        {{ $comite ? 'Actualizar' : 'Registrar' }} comité para {{ $municipio->Nombre }}
    </x-slot>

    <div class="row">
        <div class="col-sm-12">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card widget-flat">
                        <div class="card-body">
                            <form method="POST"
                                action="{{ $comite ? route('comites.update', $comite->id_acreditacion) : route('comites.store') }}">
                                @csrf
                                @if ($comite)
                                    @method('PUT') <!-- Usamos PUT para actualizar si existe un comité -->
                                @endif

                                <input type="hidden" name="id_catalogo_municipio_fk" value="{{ $municipio->ID }}">

                                <h4>FECHAS Y LUGAR DE ACREDITACIÓN</h4> <br>
                                <div class="row g-2">
                                    <div class="mb-3 col-md-6">
                                        <label for="inputDate" class="form-label">Nombramiento en el acta de
                                            asamblea</label>
                                        <input type="date" class="form-control" name="nombramiento"
                                            value="{{ $comite->nombramiento ?? '' }}">
                                    </div>
                                    <div class="mb-3 col-md-6">
                                        <label for="inputDate" class="form-label">Elaboración de acreditación</label>
                                        <input type="date" class="form-control" name="elaboracion_acreditacion"
                                            value="{{ $comite->elaboracion_acreditacion ?? '' }}">
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="inputDate" class="form-label">Se acreditó en</label>
                                    <select class="form-control" name="acredito_en">
                                        <option
                                            {{ ($comite->acredito_en ?? '') == 'Departamento de Capacitación a Municipios' ? 'selected' : '' }}>
                                            Departamento de Capacitación a Municipios</option>
                                        <option
                                            {{ ($comite->acredito_en ?? '') == 'Oficina Regional' ? 'selected' : '' }}>
                                            Oficina Regional</option>
                                    </select>
                                </div>
                                <br>

                                <div class="row g-2">
                                    <div class="mb-3 col-md-6">
                                        <h4>OBSERVACIONES</h4> <br>
                                        <div class="mb-3">
                                            <label for="simpleinput" class="form-label">Acta de asamblea</label>
                                            <input type="text" class="form-control" name="acta_asamblea"
                                                value="{{ $comite->acta_asamblea ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="simpleinput" class="form-label">Lista de asistencia</label>
                                            <input type="text" class="form-control" name="lista_asistencia"
                                                value="{{ $comite->lista_asistencia ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="inputDate" class="form-label">Organo interno de control
                                                municipal</label>
                                            <select class="form-control" name="oicm">
                                                <option
                                                    {{ ($comite->oicm ?? '') == 'Organo Interno De Control Municipal' ? 'selected' : '' }}>
                                                    Organo Interno De Control Municipal</option>
                                                <option
                                                    {{ ($comite->oicm ?? '') == 'Comisión de Rendición de Cuentas, Transparencia y Acceso a la Información' ? 'selected' : '' }}>
                                                    Comisión de Rendición de Cuentas, Transparencia y Acceso a la
                                                    Información</option>
                                                <option
                                                    {{ ($comite->oicm ?? '') == 'Ninguno' ? 'selected' : '' }}>
                                                    Ninguno</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-3 col-md-6">
                                        <h4>DATOS DEL MUNICIPIO</h4> <br>
                                        <div class="mb-3">
                                            <label for="simpleinput" class="form-label">Nombre del presidente
                                                municipal</label>
                                            <input type="text" class="form-control" name="nombre_presidente"
                                                value="{{ $municipio->nombre_presidente ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="simpleinput" class="form-label">Telefono</label>
                                            <input type="numeric" class="form-control" name="telefono"
                                                value="{{ $municipio->telefono ?? '' }}">
                                        </div>
                                        <div class="mb-3">
                                            <label for="simpleinput" class="form-label">Correo electronico</label>
                                            <input type="text" class="form-control" name="correo"
                                                value="{{ $municipio->correo ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                                <!-- Cambiar el texto del botón de acuerdo a la acción -->
                                @if (
                                    !$comite ||
                                        (($comite->estatus !== 3 && $comite->estatus !== 4 && $comite->estatus !== 6) ||
                                            auth()->user()->can('editar comite')))
                                    <button type="submit"
                                        class="btn btn-primary">{{ $comite ? 'Actualizar' : 'Registrar' }}</button>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
