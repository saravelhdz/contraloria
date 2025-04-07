@include('layouts.topbar')
<!-- ========== Horizontal Menu Start ========== -->
<div class="topnav">
    <div class="container-fluid">
        <nav class="navbar navbar-expand-lg">
            <div class="collapse navbar-collapse" id="topnav-menu-content">
                <ul class="navbar-nav">
                    <!-- menu catalogo COMITES -->

                    @if (in_array(Auth::user()->department_code, ['CS', 'UIE', 'CM']))
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboards"
                                role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ri-bubble-chart-fill"></i>Comités <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-dashboards">
                                <a href="{{ route('comites.index') }}" class="dropdown-item">Comités</a>
                                @can('ver reportes')
                                <a href=" {{ route('resumen.index') }}" class="dropdown-item">Resumen
                                    de Acreditaciones</a>
                                    @endcan
                            </div>
                        </li>
                    @endif

                    @if (in_array(Auth::user()->department_code, ['CS', 'UIE', 'AC']))
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboards"
                                role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ri-inbox-fill"></i>Buzón Digital <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-dashboards">
                                <a href="{{ route('buzon.index') }}" class="dropdown-item">Buzones</a>
                                @can('ver reportes')
                                <a href="{{ route('buzon.informes') }}" class="dropdown-item">Informes</a>
                                @endcan
                            </div>
                        </li>
                    @endif
                    {{--  <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#"
                                id="topnav-dashboards" role="button" data-bs-toggle="dropdown"
                                aria-haspopup="true" aria-expanded="false">
                                <i class="ri-file-chart-fill"></i>Evaluaciones <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-dashboards">

                                <a href=""
                                    class="dropdown-item">Programación</a>
                                <a href="" class="dropdown-item">Evaluar
                                    P/Mejorar</a>
                                <a href=""
                                    class="dropdown-item">Verificación Física</a>
                            </div>
                        </li> --}}
                    @if (in_array(Auth::user()->department_code, ['CS', 'UIE', 'SPS']))
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboards"
                                role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="ri-folder-chart-fill"></i>Entrega de reportes <div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-dashboards">
                                <a href="{{route('reportes_programas.index')}}" class="dropdown-item">Reportes de Programas sociales</a>
                                <a href="{{route('entregaReportes.indexObra')}}" class="dropdown-item">Reportes de obras</a>
                                @can('ver reportes')
                                {{-- <a href="{{route('reportes.informes')}}" class="dropdown-item">Informes</a> --}}
                                @endcan
                            </div>
                        </li>
                    @endif
                    
                    @if (in_array(Auth::user()->department_code, ['CS', 'UIE', 'AC']))
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboards"
                                role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="mdi mdi-phone-sync"></i>Linea<div class="arrow-down"></div>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="topnav-dashboards">
                                <a href=" {{ route('linea.store') }}" class="dropdown-item">Captura Linea Anticorrupción</a>
                                <a href="{{ route('lista.show') }}" class="dropdown-item">Lista</a>
                            </div>
                        </li>
                    @endif

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboards"
                            role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ri-booklet-fill"></i>Catalogos <div class="arrow-down"></div>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="topnav-dashboards">
                            <a href=" {{ route('entes.index') }}" class="dropdown-item">Entes</a>
                            <a href="{{ route('municipios.index') }}" class="dropdown-item">Municipios</a>
                            <a href="{{ route('localidades.index') }}" class="dropdown-item">Localidades</a>
                            <a href="{{ route('obras.index') }}" class="dropdown-item">Obras</a>
                        </div>
                    </li>

                    <!-- menu catalogo usuarios -->
                    @role(['Superusuario', 'Director', 'Jefe de Departamento'])
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle arrow-none" href="#" id="topnav-dashboards"
                            role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ri-group-fill"></i>Usuarios <div class="arrow-down"></div>
                        </a>
                        <div class="dropdown-menu" aria-labelledby="topnav-dashboards">
                            <a href="{{ route('usuarios.index') }}" class="dropdown-item">Usuarios</a>
                            @role('Superusuario')
                                <a href="{{ route('ver.permisos') }}" class="dropdown-item">Permisos</a>
                            @endrole
                        </div>
                    </li>
                    @endrole

                    @role('Superusuario')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle arrow-none" href="{{ route('log-viewer') }}">
                                <i class="ri-bug-fill"></i>Log
                            </a>
                        </li>
                    @endrole
                </ul>
            </div>
        </nav>
    </div>
</div>
