<!-- Modal para ver la información del comentario -->
<x-modal id="comentarioModal" title="Detalles del Comentario">
    <div class="mb-3">
        <h6><strong>Tipo de Comentario:</strong></h6>
        <p id="tipoComentario" class="text-muted"></p>
    </div>

    <div class="mb-3">
        <h6><strong>Trámite Realizado:</strong></h6>
        <p id="tramiterealizado" class="text-muted"></p>
    </div>

    <div class="mb-3">
        <h6><strong>Nombre del Promovente:</strong></h6>
        <p id="nombrepromovente" class="text-muted"></p>
    </div>

    <div class="mb-3">
        <h6><strong>Nombre del Servidor Público que Atendió:</strong></h6>
        <p id="servidoratendio" class="text-muted"></p>
    </div>

    <div class="mb-3">
        <h6><strong>Comentario:</strong></h6>
        <p id="comentarioTexto" class="text-muted"></p>
    </div>

    <div id="multimediaContainer" class="mb-3" style="display: none;">
        <h6><strong>Multimedia:</strong></h6>
        <a id="multimediaLink" href="#" target="_blank" class="btn btn-primary">Descargar</a>
    </div>

    <button type="button" id="descargarFormatoBtn" class="btn btn-info" style="display: none;" onclick="descargarFormato()">
        Descargar Formato de Queja
    </button>
</x-modal>