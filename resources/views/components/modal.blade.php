<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true">
    <div class="modal-dialog modal-{{ $size }}">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="{{ $id }}Label">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="{{ $id }}Form" method="POST" action="{{ $formAction }}" enctype="multipart/form-data">
                    @csrf
                    @if($method !== 'POST')
                        @method($method)
                    @endif

                    <!-- Contenido personalizado para el formulario -->
                    {{ $slot }}

                    <div class="text-end">
                        @if($method === 'NONE')
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        @else
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">{{ $method === 'POST' ? 'Guardar' : 'Actualizar' }}</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
