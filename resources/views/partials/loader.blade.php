<!-- resources/views/partials/loader.blade.php -->

<style>
    .centered-link {
        text-align: center;
        font-size: 1.4em;
    }
    .overlay,
    .loader {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        display: none; /* Oculto por defecto */
    }

    .overlay {
        background: rgba(0,0,0,0.5);
        z-index: 2000; /* Justo debajo del loader */
    }

    .loader {
        border: 16px solid #f3f3f3;
        border-radius: 50%;
        border-top: 16px solid #9d2449;
        width: 120px;
        height: 120px;
        animation: spin 2s linear infinite;
        z-index: 2050; /* Asegúrate de que el loader esté por encima del overlay */
        margin: auto; /* Centrado */
       
        transform: translate(-50%, -50%);
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
</style>

 <!-- Overlay y Loader START -->
    <div class="overlay" id="overlay"></div>
    <div id="loader" class="loader"></div>
    <!-- Overlay y Loader  END -->
