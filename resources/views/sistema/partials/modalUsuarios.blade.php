 <!-- Modal para Editar Usuario -->
 <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editUserModalLabel">Editar Usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editUserForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="edit-name" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="edit-name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-email" class="form-label">Correo Electrónico</label>
                        <input type="email" class="form-control" id="edit-email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="edit-password" class="form-label">Nueva Contraseña </label>
                        <input type="password" class="form-control" id="edit-password" name="password"
                            placeholder="Dejar en blanco si no quieres cambiar">
                    </div>
                    <div class="mb-3">
                        <label for="edit-role" class="form-label">Rol</label>
                        <select class="form-select" id="edit-role" name="role">
                            @foreach ($roles as $role)
                                <option value="{{ $role->name }}">{{ $role->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="edit-department" class="form-label">Departamento</label>
                        <select class="form-select" id="edit-department" name="department"
                            @if ($userRole === 'Jefe de Departamento') readonly @endif>
                            @foreach ($departments as $code => $department)
                                <option value="{{ $code }}">{{ $department }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Actualizar Usuario</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Fin modal para Editar Usuario -->

<!-- Modal para Crear Usuario -->
<x-modal id="createUserModal" title="Crear Nuevo Usuario" form-action="{{ route('usuarios.store') }}">
    <div class="mb-3">
        <label for="name" class="form-label">Nombre</label>
        <input type="text" class="form-control" id="name" name="name" required value="{{ old('name') }}">
        @if ($errors->has('name'))
            <div class="text-danger">{{ $errors->first('name') }}</div>
        @endif
    </div>
    
    <div class="mb-3">
        <label for="email" class="form-label">Correo Electrónico</label>
        <input type="email" class="form-control" id="email" name="email" required value="{{ old('email') }}">
        @if ($errors->has('email'))
            <div class="text-danger">{{ $errors->first('email') }}</div>
        @endif
    </div>

    <div class="mb-3">
        <label for="password" class="form-label">Contraseña</label>
        <input type="password" class="form-control" id="password" name="password" required>
        @if ($errors->has('password'))
            <div class="text-danger">{{ $errors->first('password') }}</div>
        @endif
    </div>

    <div class="mb-3">
        <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
        @if ($errors->has('password_confirmation'))
            <div class="text-danger">{{ $errors->first('password_confirmation') }}</div>
        @endif
    </div>

    <div class="mb-3">
        <label for="role" class="form-label">Rol</label>
        <select class="form-select" id="role" name="role">
            @foreach ($roles as $role)
                <option value="{{ $role->name }}" {{ old('role') == $role->name ? 'selected' : '' }}>
                    {{ $role->name }}
                </option>
            @endforeach
        </select>
        @if ($errors->has('role'))
            <div class="text-danger">{{ $errors->first('role') }}</div>
        @endif
    </div>

    <div class="mb-3">
        <label for="department" class="form-label">Departamento</label>
        <select class="form-select" id="department" name="department" required>
            @foreach ($departments as $code => $department)
                <option value="{{ $code }}">{{ $department }}</option>
            @endforeach
        </select>
        @if ($errors->has('department'))
            <div class="text-danger">{{ $errors->first('department') }}</div>
        @endif
    </div>
</x-modal>
<!-- Fin modal para Crear Usuario -->