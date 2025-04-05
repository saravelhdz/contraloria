<nav class="navbar navbar-expand-lg py-lg-3 bg-primary navbar-dark">
    <div class="container">
        <!-- logo -->
        <a href="index.html" class="navbar-brand me-lg-5">
            <img src="{{ asset('img/Honestidad-CS.svg') }}" alt="logo" class="logo-dark" height="45" style="filter: grayscale(100%) brightness(500%);" />
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown"
            aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <i class="mdi mdi-menu"></i>
        </button>

        <!-- menus -->
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <!-- left menu -->
            <ul class="navbar-nav me-auto align-items-center">
                <li class="nav-item mx-lg-1">
                    <a class="nav-link active" href="/"><strong>Inicio</strong></a>
                </li>
                <li class="nav-item dropdown mx-lg-1">
                    <a class="nav-link dropdown-toggle arrow-none" href="#" role="button"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <strong>Contraloría Social</strong>
                        <div class="arrow-down"></div>
                    </a>
                    <div class="dropdown-menu">
                        <!-- Opción normal sin submenú -->
                        <a class="dropdown-item" href="{{ route('contraloriasocial') }}">
                            ¿Que es?
                        </a>
                        <!-- Submenú para "Requisitos para ser Integrante del Comité de Contraloría Social" -->
                        <div class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#">Requisitos</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" target="_blank"
                                        href="{{ asset('files/REQUISITOS PARA SER INTEGRANTE DEL COMITE DE CONTRALORIA SOCIAL.pdf') }}">Requisitos
                                        para ser integrante del comité de contraloría social</a></li>
                                <li><a class="dropdown-item" target="_blank"
                                        href="{{ asset('files/REQUISITOS PARA ACREDITAR AL COMITE DE CONTRALORIA SOCIAL  ANTE LA SHTFP.pdf') }}">Requisitos
                                        para acreditar al comité de la contraloría social ante la SHTFP</a></li>
                            </ul>
                        </div>
                        <!-- Submenú para "Capacitaciones" -->
                        <div class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#">Capacitaciones</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" target="_blank"
                                        href="{{ asset('files/CAPACITACIONES A COMITES DE CONTRALORIA SOCIAL.pdf') }}">Promoción
                                        de Contraloría Social</a></li>
                                <li><a class="dropdown-item" target="_blank"
                                        href="{{ asset('files/PROMOCION DE CONTRALORIA SOCIAL.pdf') }}">Capacitación
                                        a Comités de Contraloría Social</a></li>
                            </ul>
                        </div>
                        <!-- Opción normal sin submenú -->
                        <a class="dropdown-item" href="{{ route('formatos') }}">
                            Formatos
                        </a>
                    </div>
                </li>

                <li class="nav-item mx-lg-1">
                    <a class="nav-link dropdown-toggle arrow-none" purple role="button" aria-haspopup="true"
                        aria-expanded="false" target="_blank" href="https://sig.oaxaca.gob.mx/prontuario/"><strong>
                        Jurídico</strong></a>
                </li>

                <li class="nav-item dropdown mx-lg-1">
                    <a class="nav-link dropdown-toggle arrow-none" href="#" role="button"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <strong>Atención Ciudadana</strong>
                        <div class="arrow-down"></div>
                    </a>
                    <div class="dropdown-menu">
                        <!-- Submenú para "Buzones" -->
                        <div class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#">Buzones</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('buzones') }}">¿Qué es?</a></li>
                                <li><a class="dropdown-item" target="_blank"
                                        href="{{ asset('files/BUZONES DE ATENCION CIUDADANA.pdf') }}">Información</a>
                                </li>
                                <li><a class="dropdown-item" target="_blank"
                                        href="{{ asset('files/RESULTADOS BUZONES DE ATENCION CIUDADANA.pdf') }}">Resultados
                                        buzones de atención ciudadana</a></li>
                                <li><a class="dropdown-item" target="_blank"
                                    href="{{ asset('files/Reporte Evaluar para Mejorar 1er. trimestre 2025.pdf') }}">1er informe trimestral</a></li>
                            </ul>
                            <a class="dropdown-item" href="{{ asset('files/Reporte Evaluar para Mejorar 1er. trimestre 2025.pdf') }}">
                                Evaluar para Mejorar
                            </a>
                        </div>
                    </div>
                </li>

                <li class="nav-item dropdown mx-lg-1">
                    <a class="nav-link dropdown-toggle arrow-none" href="#" role="button"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <strong>Presupuesto Ciudadano</strong>
                        <div class="arrow-down"></div>
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ route('presupuesto2023') }}">
                            2023
                        </a>
                        <a class="dropdown-item" href="{{ route('presupuesto2024') }}">
                            2024
                        </a>
                    </div>
                </li>

                <li class="nav-item dropdown mx-lg-1">
                    <a class="nav-link dropdown-toggle arrow-none" href="#" role="button"
                        data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <strong>Secretaría de la Función Pública</strong>
                        <div class="arrow-down"></div>
                    </a>
                    <div class="dropdown-menu">
                        <!-- Opción normal sin submenú -->
                        <a class="dropdown-item" href="{{ asset('files/MECANISMOS CIUDADANOS.pdf') }}">
                            Mecanismos ciudadanos
                        </a>
                        <!-- Submenú para "Buzones" -->
                        <div class="dropdown-submenu">
                            <a class="dropdown-item dropdown-toggle" href="#">Programas de Trabajo</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" target="_blank"
                                        href="{{ asset('files/PATVS 2024 SUSCRITO.pdf') }}">Programa anual de
                                        trabajo de vinculación <br> con la sociedad 2024</a></li>
                                <li><a class="dropdown-item" target="_blank"
                                        href="{{ asset('files/PATCS 2023.pdf') }}">Programa anual de trabajo
                                        <br>de participación ciudadana y Contraloría Social 2023</a></li>
                                <li><a class="dropdown-item" target="_blank"
                                        href="{{ asset('files/PAET AS 2023.pdf') }}">Instancia ejecutora -
                                        Programa anual de trabajo <br> de Contraloria Social 2023-2024</a></li>
                                <li><a class="dropdown-item" target="_blank"
                                        href="{{ asset('files/PAET FAM 2023.pdf') }}">Instancia ejecutora -
                                        Programa anual de trabajo <br>de Contraloria Social 2023- FAM 2024</a></li>
                            </ul>
                        </div>

                        <!-- Opción normal sin submenú -->
                        <a class="dropdown-item"
                            href="{{ asset('files/PADRON DE INTEGRIDAD EMPRESARIAL FUNCION PUBLICA.pdf') }}">
                            Padrón de integridad empresarial
                        </a>
                    </div>
                </li>
            </ul>

            <!-- right menu -->
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item me-0">
                    <a href="{{ route('login') }}"
                         class="btn btn-sm btn-light rounded-pill d-none d-lg-inline-flex">
                        <i class="ri-key-fill"></i>  Iniciar Sesión
                    </a>
                </li>
            </ul>

        </div>
    </div>
</nav>