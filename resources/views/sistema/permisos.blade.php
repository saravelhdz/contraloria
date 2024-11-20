<x-app-layout>
    <x-slot name="header">Asignación de Permisos a Roles</x-slot>

    <div class="row">
        <div class="col-xl-12 col-lg-12">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card widget-flat">
                        <div class="card-body">
                            <div class="text-xl-end mt-xl-0 mt-2">
                                <button type="button" class="btn btn-danger mb-2 me-2" data-bs-toggle="modal"
                                    data-bs-target="#createPermissionModal">
                                    <i class="mdi mdi-account-plus me-1"></i> Nuevo Permiso
                                </button>
                            </div>

                            <form action="{{ route('permissions.assign') }}" method="POST">
                                @csrf
                                <!-- Selección de Rol -->
                                <div class="mb-4">
                                    <label for="role" class="form-label">Seleccionar Rol</label>
                                    <select name="role" id="role" class="form-select" required>
                                        <option value="">-- Selecciona un rol --</option>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->name }}">{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Lista de Permisos -->
                                <div class="mb-4">
                                    <label for="permissions" class="form-label">Permisos</label>
                                    <div class="form-check">
                                        @foreach ($permissions as $permission)
                                            <div class="mb-2">
                                                <input class="form-check-input permission-checkbox" type="checkbox" name="permissions[]"
                                                    id="perm_{{ $permission->id }}" value="{{ $permission->name }}">
                                                <label class="form-check-label" for="perm_{{ $permission->id }}">
                                                    {{ $permission->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary">Asignar Permisos</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Crear Permiso -->
    <div class="modal fade" id="createPermissionModal" tabindex="-1" aria-labelledby="createPermissionModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="createPermissionModalLabel">Crear Nuevo Permiso</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('permissions.agregar') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="permission-name" class="form-label">Nombre del Permiso</label>
                            <input type="text" class="form-control" id="permission-name" name="name" required>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">Guardar Permiso</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('role').addEventListener('change', function () {
            const role = this.value;

            // Reiniciar los checkboxes
            document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = false);

            // Solicitar permisos asignados al rol seleccionado
            fetch(`/roles/${role}/permissions`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(permissionName => {
                        const checkbox = document.querySelector(`input[value="${permissionName}"]`);
                        if (checkbox) checkbox.checked = true;
                    });
                })
                .catch(error => console.error('Error al cargar permisos:', error));
        });
    </script>
</x-app-layout>
