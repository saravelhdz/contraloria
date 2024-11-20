 <!-- Botón para editar -->
 @can('editar usuario')
 <a href="javascript:void(0);" class="btn btn-secondary btn-sm edit-user"
     data-id="{{ $user->id }}" data-name="{{ $user->name }}"
     data-email="{{ $user->email }}"
     data-role="{{ $user->roles->pluck('name')->first() }}"
     data-department="{{ $user->department_code }}">
     <i class="mdi mdi-square-edit-outline"></i>
 </a>
@endcan

<!-- Botón para habilitar/deshabilitar -->
@can('habilitar/deshabilitar usuario')
 <a href="{{ route('usuarios.toggleStatus', $user->id) }}"
     class="btn btn-secondary btn-sm">
     @if ($user->status == 'activo')
         <i class="mdi mdi-account-off" title="Deshabilitar Usuario"></i>
     @else
         <i class="mdi mdi-account-check" title="Habilitar Usuario"></i>
     @endif
 </a>
@endcan

<!-- Botón para eliminar -->
@can('eliminar usuario')
 <a href="javascript:void(0);" class="btn btn-danger btn-sm delete-user"
     data-id="{{ $user->id }}" title="Eliminar">
     <i class="mdi mdi-delete"></i>
 </a>
 <form id="delete-form-{{ $user->id }}"
     action="{{ route('usuarios.destroy', $user->id) }}" method="POST"
     style="display: none;">
     @csrf
     @method('DELETE')
 </form>
@endcan