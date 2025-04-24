{{-- @extends('errors::minimal')


@section('code', '404')
@section('message', __('holis')) --}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-layout="topnav" data-topbar-color="dark">

<head>
    <meta charset="utf-8" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @section('title', __('Not Found'))

    <!-- App favicon -->
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <!-- Theme Config Js -->
    <script src="{{ asset('assets/js/hyper-config.js') }}"></script>
    <!-- App css -->
    <link href="{{ asset('assets/css/app-saas.css') }}" rel="stylesheet" type="text/css" id="app-style" />
    <!-- Icons css -->
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
</head>

<body class="authentication-bg">
    <div class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-6 col-lg-5">
                    <div class="card">

                        <!-- Logo -->
                        <div class="card-header py-3 text-center bg-primary">
                            <a href="index.html">
                                <span><img src="{{ asset('img/CS-hz.svg') }}" style="filter: grayscale(100%) brightness(500%)" 
                                         height="90px"
                                        alt="logo"></span>
                            </a>
                        </div>

                        <div class="card-body p-5 shadow-sm rounded bg-white">
                            <div class="text-center">
                                <h1 class="display-1 text-error mb-0">
                                    4<i class="mdi mdi-emoticon-sad"></i>4
                                </h1>
                                <h3 class="text-uppercase text-primary mt-4 fw-bold">
                                    Página no encontrada
                                </h3><br>
                                <h5 class="text-secondary mt-4 fw-bold">
                                    Ups... Esta página ya no está, cambió de lugar o simplemente decidió tomarse el día libre.
                                </h5>
                                
                        
                                <a href="/dashboard" class="btn btn-info mt-4 px-4 py-2">
                                    <i class="mdi mdi-reply"></i> Regresar
                                </a>
                            </div>
                        </div>
                        
                    </div>


                    <div class="row justify-content-center mt-4">
                        <div class="col-10 text-center">
                            <span><img src="{{ asset('img/logo_uie.svg') }}" alt="logo"></span>
                        </div> <!-- end col -->
                    </div>
                    <!-- end row -->

                </div> <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <!-- end page -->
{{--     <script src="{{ asset('js/vendor.min.js') }}"></script>
    <script src="{{ asset('js/app.min.js') }}"></script> --}}

</body>

</html>