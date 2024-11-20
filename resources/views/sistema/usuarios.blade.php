<x-app-layout>
    <x-slot name="header">
        {{ __('Usuarios') }}
    </x-slot>
    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card widget-flat">
                        <div class="card-body">
                            <div class="text-xl-end mt-xl-0 mt-2">
                                <!-- Botón para abrir el modal de nuevo usuario -->
                                @can('crear usuario')
                                    <button type="button" class="btn btn-primary mb-2 me-2" data-bs-toggle="modal"
                                        data-bs-target="#createUserModal">
                                        <i class="mdi mdi-account-plus me-1"></i> Nuevo Usuario
                                    </button>
                                @endcan
                            </div>

                            <table id="basic-datatable" class="table dt-responsive w-100">
                                <thead>
                                    <tr class="text-center">
                                        <th>Nombre</th>
                                        <th>Rol</th>
                                        <th>Departamento</th>
                                        <th>Status</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $user)
                                        <tr>
                                            <td class="table-user">
                                                <h5 class="my-0 text-primary">{{ $user->name }}</h5>
                                                <p class="mb-0 txt-muted"><i
                                                        class="mdi mdi-email-outline me-1"></i>{{ $user->email }}</p>
                                            </td>
                                            <td class="text-center">
                                                @if ($user->roles->isNotEmpty())
                                                    <span class="badge badge-outline-info">
                                                        {{ $user->getRoleNames()->implode(', ') }}</span>
                                                @else
                                                    Rol no asignado
                                                @endif
                                            </td>
                                            <td>
                                                {{ config('departamentos.departments')[$user->department_code] ?? 'Departamento no asignado' }}
                                            </td>
                                            <td class="text-center">
                                                @if ($user->status == 'activo')
                                                    <span class="badge badge-success-lighten">Activo</span>
                                                @else
                                                    <span class="badge badge-danger-lighten">Inactivo</span>
                                                @endif
                                            </td>
                                            <td>
                                                @include('sistema.partials.accionesUsuarios')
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
    @include('sistema.partials.modalUsuarios')
</x-app-layout>
<script src="{{ asset('js\sistema\usuarios.js') }}"></script>
