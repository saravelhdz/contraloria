<x-guest-layout>

    <style>
        /* Asegura que el body y el html ocupen el 100% de la altura */
        html, body {
            margin: 0;
            padding: 0;
            height: 100%;
        }
    
        /* Sección principal con altura dinámica */
        section.row {
            margin: 0;
            padding: 0;
            min-height: calc(100vh - 100px); /* Ajusta 100px al tamaño de tu footer */
        }
    
        /* El contenedor del iframe también debe ocupar el 100% de la sección */
        .iframe-container {
            width: 100%;
            height: 100%;
        }
    
        /* El iframe ocupa todo el contenedor */
        .iframe-container iframe {
            width: 100%;
            height: 100%;
            border: none; /* Opcional: elimina el borde del iframe */
        }
    </style>
    
    @section('content')
        <section class="row">
            <div class="col-sm-1"></div>
            <div class="col-sm-10">
                <div class="iframe-container">
                    <iframe src="https://sig.oaxaca.gob.mx/uie/mapa2024/" allowfullscreen></iframe>
                </div>
            </div>
            <div class="col-sm-1"></div>
        </section>
    </x-guest-layout>