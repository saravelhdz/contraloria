<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Honestidad | Contraloría Social') }}</title>

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Theme Config Js -->
    <script src="{{ asset('assets/js/hyper-config.js') }}"></script>

    <!-- App css -->
    <link href="{{ asset('assets/css/app-saas.css') }}" rel="stylesheet" type="text/css" id="app-style" />

    <!-- Icons css -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
    <style>
        /* Ajuste de imágenes fijas y animadas */
        .fixed-image {
            position: fixed;
            bottom: 30px;
            right: 20px;
            width: 15%;
            /* Tamaño reducido para mejorar la visualización */
            animation: bounce 2s infinite;
            will-change: transform;
        }

        /* Animación de rebote */
        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* Tipografía y Colores */
        .font-head {
            color: #0a0a0a;
        }

        /* Justificación de texto */
        .justificado {
            text-align: justify;
        }

        /* Animación de desplazamiento */
        .desplazamiento {
            animation: desplazar 60s linear infinite;
            will-change: transform;
        }

        @keyframes desplazar {
            0% {
                transform: translateX(0);
            }

            50% {
                transform: translateX(200px);
            }

            100% {
                transform: translateX(0);
            }
        }

        /* Submenú Dropdown */
        .dropdown-submenu {
            position: relative;
            display: inline-block;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 0;
            left: 100%;
            margin-top: 0;
            background: white;
            border: 1px solid #ccc;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .dropdown-submenu:hover .dropdown-menu {
            display: block;
        }
    </style>
</head>

<body>

    <!-- NAVBAR START -->
    @include('layouts.menuMicrositio')
    <!-- NAVBAR END -->

    {{ $slot }}

    <div class="col-1">
        <a href="/buzon_publico/139">
            <img src="{{ asset('/img/micrositio/queja.png') }}" alt="Imagen fija" class="fixed-image animated"
                loading="lazy">
        </a>
    </div>

    <!-- START FOOTER -->
    <footer class="bg-dark py-3">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <img src="{{ asset('img/CS-hz.svg') }}" alt="logo" class="logo-dark" height="70"
                        style="filter: grayscale(100%) brightness(500%);" />
                    <p class="text-muted mt-4"><strong class="text-light">Dirección de Contraloria Social </strong>
                        <br><i class="ri-map-pin-line"></i> Ciudad Administrativa Benemérito de las Américas Edificio 3
                        «Andrés Henestrosa» Primer Nivel Carretera Oaxaca-Istmo Km. 11.5 Tlalixtac de Cabrera, Oaxaca
                        C.P. 68270
                        <br><i class="ri-phone-line"></i> Tel. Conmutador (951) 50 150 00 Extension 11700
                        <br><i class="ri-global-line"></i> www.oaxaca.gob.mx/honestidad
                    </p>
                </div>

                <div class="col-lg-2 col-md-2 mt-2 mt-lg-0">
                    <h5 class="text-light">Departamento de Capacitación a Municipios</h5>

                    <ul class="list-unstyled ps-0 mb-0 mt-3">
                        <li class="mt-2"><a href="#" class="text-muted"><i class="ri-phone-line"></i>
                                Extensiones: 10192, 11704, 10472</a></li>
                    </ul>

                </div>

                <div class="col-lg-2 col-md-2 mt-2 mt-lg-0">
                    <h5 class="text-light">Departamento de Seguimiento a Programas Sociales</h5>

                    <ul class="list-unstyled ps-0 mb-0 mt-3">
                        <li class="mt-2"><a href="#" class="text-muted"><i
                                    class="ri-phone-line"></i>Extensiones: 11702, 10493, 11706, 11703</a></li>

                    </ul>
                </div>

                <div class="col-lg-2 col-md-2 mt-3 mt-lg-0">
                    <h5 class="text-light">Departamento de Atención Ciudadana</h5>

                    <ul class="list-unstyled ps-0 mb-0 mt-3">
                        <li class="mt-2"><a href="#" class="text-muted"><i class="ri-phone-line"></i>
                                Extensiones: 10203, 10440</a></li>

                    </ul>
                </div>

            </div>

            <div class="row">
                <div class="col-lg-12">
                    <div class="mt-0">
                        <p class="text-muted mt-0 text-right mb-0">© 2024 - {{-- -
                            <script>
                                document.write(new Date().getFullYear())
                            </script> --}}<a style="color: white"
                                href="https://sig.oaxaca.gob.mx/uie/" target="_blank">Desarrollado por &nbsp;<img
                                    src="{{ asset('img/uie_hz.svg') }}" loading="lazy" height="22"
                                    style="filter: grayscale(100%) brightness(500%);" alt=""></a>
                        </p>
                    </div>
                </div>
            </div>

        </div>
    </footer>
    <!-- END FOOTER -->
    <!-- Vendor js -->
    <script src="{{ asset('assets/js/vendor.min.js') }}" defer></script>

    <!-- App js -->
    {{-- <script src="{{ asset('assets/js/app.min.js') }}"></script> --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.dropdown-submenu').forEach(function(submenu) {
                submenu.addEventListener('mouseenter', function() {
                    const dropdownMenu = submenu.querySelector('.dropdown-menu');
                    const rect = dropdownMenu.getBoundingClientRect();
                    const windowWidth = window.innerWidth;
                    if (rect.right > windowWidth) {
                        dropdownMenu.style.left = 'auto';
                        dropdownMenu.style.right = '100%';
                    } else {
                        dropdownMenu.style.left = '100%';
                        dropdownMenu.style.right = 'auto';
                    }
                });
            });
        });
    </script>
</body>

</html>
