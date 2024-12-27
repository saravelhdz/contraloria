<x-guest-layout>

    <!-- START CARRUSEL -->
    <section class="py-5 bg-light-lighten border-top border-bottom border-light">
        <div class="container">
            <div class="row">
                <div id="carouselExampleInterval" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img class="d-block w-100 img-fluid" src="{{ asset('img/slide1.png') }}" alt="First slide">
                        </div>
                        <div class="carousel-item">
                            <img class="d-block w-100 img-fluid" src="{{ asset('img/slide2.png') }}"
                                alt="Second slide">
                        </div>
                        <div class="carousel-item">
                            <img class="d-block w-100 img-fluid" src="{{ asset('img/slide3.png') }}"
                                alt="Third slide">
                        </div>
                        <div class="carousel-item">
                            <a href="{{ asset('files/CONVOCATORIA_CONT_SOC.pdf') }}" target="_blank">
                                <img class="d-block img-fluid" src="{{ asset('img/slide4.jpeg') }}" alt="fourth slide">
                        </div>
                        <div class="carousel-item">
                            <a href="{{ asset('files/CONVOCATORIA_PNAVS2024OK.pdf') }}" target="_blank">
                                <img class="d-block img-fluid" src="{{ asset('img/slide5.jpg') }}" alt="fourth slide">
                        </div>
                    </div>
                    <a class="carousel-control-prev" href="#carouselExampleInterval" role="button"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </a>
                    <a class="carousel-control-next" href="#carouselExampleInterval" role="button"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <!-- END CARRUSEL -->

    <!-- START INFO -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="text-center p-2 p-sm-3">
                        <div class="m-auto">
                            <img class="mx-auto d-block" style="width: 30%;" src="{{ asset('img/Acreditacion.svg') }}"
                                alt="">
                        </div>
                        <h4 class="mt-3">ACREDITACIÓN</h4>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/COMITES DE CONTRALORIA SOCIAL 2024.pdf') }}">
                            <span class="text-muted mt-2 mb-0">COMITÉS DE CONTRALORÍA SOCIAL 2024</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/COMITES DE CONTRALORIA SOCIAL 2023.pdf') }}">
                            <span class="text-muted mt-2 mb-0">COMITÉS DE CONTRALORÍA SOCIAL 2023</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/COMITES DE CONTRALORIA SOCIAL 2022.pdf') }}">
                            <span class="text-muted mt-2 mb-0">COMITÉS DE CONTRALORÍA SOCIAL 2022</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/COMITES DE CONTRALORIA SOCIAL 2021.pdf') }}">
                            <span class="text-muted mt-2 mb-0">COMITÉS DE CONTRALORÍA SOCIAL 2021</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/COMITES DE CONTRALORIA SOCIAL 2020.pdf') }}">
                            <span class="text-muted mt-2 mb-0">COMITÉS DE CONTRALORÍA SOCIAL 2020</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/COMITES DE CONTRALORIA SOCIAL 2019.pdf') }}">
                            <span class="text-muted mt-2 mb-0">COMITÉS DE CONTRALORÍA SOCIAL 2019</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="https://www.oaxaca.gob.mx/sctg/wp-content/uploads/sites/40/2016/02/ACREDITACION-DE-COMITES-DE-CONTRALORIA-SOCIAL-2018-1.pdf">
                            <span class="text-muted mt-2 mb-0">COMITÉS DE CONTRALORÍA SOCIAL 2018</span>
                        </a>

                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="text-center p-2 p-sm-3">
                        <div class="m-auto">
                            <img class="mx-auto d-block" style="width: 30%;" src="{{ asset('img/seguimiento.svg') }}"
                                alt="">
                        </div>
                        <h4 class="mt-3">SEGUIMIENTO A ACCIONES</h4>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/REPORTE DE VIGILANCIA RECIBIDOS 2024.pdf') }}">
                            <span class="text-muted mt-2 mb-0">REPORTE DE VIGILANCIA RECIBIDOS 2024</span>
                        </a><br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/REPORTE DE VIGILANCIA RECIBIDOS 2023.pdf') }}">
                            <span class="text-muted mt-2 mb-0">REPORTE DE VIGILANCIA RECIBIDOS 2023</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/REPORTE DE VIGILANCIA RECIBIDOS 2022.pdf') }}">
                            <span class="text-muted mt-2 mb-0">REPORTE DE VIGILANCIA RECIBIDOS 2022</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/REPORTE DE VIGILANCIA RECIBIDOS 2021.pdf') }}">
                            <span class="text-muted mt-2 mb-0">REPORTE DE VIGILANCIA RECIBIDOS 2021</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/REPORTE DE VIGILANCIA RECIBIDOS 2020.pdf') }}">
                            <span class="text-muted mt-2 mb-0">REPORTE DE VIGILANCIA RECIBIDOS 2020</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/REPORTE DE VIGILANCIA RECIBIDOS 2019.pdf') }}">
                            <span class="text-muted mt-2 mb-0">REPORTE DE VIGILANCIA RECIBIDOS 2019</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="https://www.oaxaca.gob.mx/sctg/wp-content/uploads/sites/40/2016/02/ACREDITACION-DE-COMITES-DE-CONTRALORIA-SOCIAL-2018-1.pdf">
                            <span class="text-muted mt-2 mb-0">REPORTE DE VIGILANCIA RECIBIDOS 2018</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/RESUMEN DE REPORTES RECIBIDOS 2018.pdf') }}">
                            <span class="text-muted mt-2 mb-0">RESUMEN DE REPORTES RECIBIDOS 2018</span>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="text-center p-2 p-sm-3">
                        <div class="m-auto">
                            <img class="mx-auto d-block" style="width: 30%;" src="{{ asset('img/Talleres.svg') }}"
                                alt="">
                        </div>
                        <h4 class="mt-3">TALLERES</h4>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/TALLERES IMPARTIDOS 2024.pdf') }}">
                            <span class="text-muted mt-2 mb-0">TALLERES IMPARTIDOS 2024</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/TALLERES IMPARTIDOS 2023.pdf') }}">
                            <span class="text-muted mt-2 mb-0">TALLERES IMPARTIDOS 2023</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/TALLERES IMPARTIDOS 2022.pdf') }}">
                            <span class="text-muted mt-2 mb-0">TALLERES IMPARTIDOS 2022</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/TALLERES IMPARTIDOS 2021.pdf') }}">
                            <span class="text-muted mt-2 mb-0">TALLERES IMPARTIDOS 2021</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/TALLERES IMPARTIDOS 2020.pdf') }}">
                            <span class="text-muted mt-2 mb-0">TALLERES IMPARTIDOS 2020</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/TALLERES IMPARTIDOS 2019.pdf') }}">
                            <span class="text-muted mt-2 mb-0">TALLERES IMPARTIDOS 2019</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="https://www.oaxaca.gob.mx/sctg/wp-content/uploads/sites/40/2016/02/ACREDITACION-DE-COMITES-DE-CONTRALORIA-SOCIAL-2018-1.pdf">
                            <span class="text-muted mt-2 mb-0">TALLERES IMPARTIDOS 2018</span>
                        </a>


                    </div>
                </div>


            </div>
            <div class="row justify-content-center">
                <div class="col-lg-4 col-md-6">
                    <div class="text-center p-2 p-sm-3">
                        <div class=" m-auto">
                            <img class="mx-auto d-block" style="width: 30%;"
                                src="{{ asset('img/eje-buzones.png') }}" alt="">
                        </div>
                        <h4 class="mt-3">BUZONES DE ATENCIÓN CIUDADANA</h4>
                        <a target="_blank" class="text-center" href="{{ asset('files/RESULTADOS.pdf') }}">
                            <span class="text-muted mt-2 mb-0">RESULTADOS 2024</span>
                            <br>
                            <a target="_blank" class="text-center"
                                href="{{ asset('files/RESULTADOS EVALUAR PARA MEJORAR.pdf') }}">
                                <span class="text-muted mt-2 mb-0">RESULTADOS 2023</span>
                            </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="text-center p-2 p-sm-3">
                        <div class="m-auto">
                            <img class="mx-auto d-block" style="width: 30%;"
                                src="{{ asset('img/eje-evaluar-para-mejorar.png') }}" alt="">
                        </div>
                        <h4 class="mt-3">EVALUAR PARA MEJORAR</h4>
                        <a target="_blank" class="text-center" href="{{ asset('files/EVALUAR PARA MEJORAR.pdf') }}">
                            <span class="text-muted mt-2 mb-0">EVALUAR PARA MEJORAR</span>
                        </a>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="text-center p-2 p-sm-3">
                        <div class="m-auto">
                            <img class="mx-auto d-block" style="width: 30%;" src="{{ asset('img/Talleres.svg') }}"
                                alt="">
                        </div>
                        <h4 class="mt-3">GUÍA CONTRALORES LENGUA INDIGENA</h4>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/MAZATECO ALTA-HUAUTLA.pdf') }}">
                            <span class="text-muted mt-2 mb-0">MAZATECO ALTA-HUAUTLA</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/MIXE ALTA MEDIA-AYUTLA.pdf') }}">
                            <span class="text-muted mt-2 mb-0">MIXE ALTA MEDIA - AYUTLA</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/MIXTECO ALTA 2-TLAXIACO.pdf') }}">
                            <span class="text-muted mt-2 mb-0">MIXTECO ALTA 2 - TLAXIACO</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/MIXTECO ALTA 3-HUAJUAPAN.pdf') }}">
                            <span class="text-muted mt-2 mb-0">MIXTECO ALTA 3 - HUAJUAPAN</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/MIXTECO ALTA 3-NOCHIXTLÁN.pdf') }}">
                            <span class="text-muted mt-2 mb-0">MIXTECO ALTA 3 - NOCHIXTLÁN</span>
                        </a>
                        <br>
                        <a target="_blank" class="text-center"
                            href="{{ asset('files/ZAPOTECO DE LA SIERRA JUÁREZ-DIDZA XHIDZA.pdf') }}">
                            <span class="text-muted mt-2 mb-0">ZAPOTECO DE LA SIERRA JUÁREZ - DIDZA XHIDZA</span>
                        </a>
                    </div>
                    <small style="color: red; text-align: justify; display: block;">
                        Como medida de inclusión, la Guía Práctica para Contraloras y Contralores Sociales se encuentra disponible en Sistema Braille en las Oficinas de la Dirección de Contraloría Social.
                    </small>
                    
                </div>

    </section>
    <!-- END INFO -->

    <!-- START GUIA -->
    <section class="py-5 bg-light-lighten border-top border-bottom border-light">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="text-center">
                        <h3>Guía práctica para <span class="text-primary">Contraloras y Contralores Sociales</span>
                        </h3>
                        <embed src="files/GUIA2023.pdf" loading="lazy" type="application/pdf" width="100%" height="500px" />
                        <br>
                        <h3>
                            <span class="badge badge-outline-primary">
                                <div class="audio-guide" onclick="toggleAudio()" style="cursor: pointer;">
                                    <i class="ri-voiceprint-fill"></i> Da clic aquí para reproducir la audioguía
                                </div>
                            </span>
                        </h3>
                        <audio id="audioGuide" src="files/audioguia.mp3" loading="lazy"></audio>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="text-center">
                        <h3>Verificación de control de calidad de obras públicas por los <span
                                class="text-primary">Comités
                                de Contraloría Social</span></h3>
                        <br><br><br>
                        <video width="100%" height="100%" controls>
                            <source src="files/video verificacion de control de calidad.mp4" type="video/mp4" loading="lazy">
                            Video verificación de control de calidad de obras públicas.
                        </video>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- END START GUIA -->
    <p class="text-center">Eres la visita #{{ $uniqueVisitsCount }}</p>
    <script>
        function toggleAudio() {
            var audio = document.getElementById('audioGuide');
            if (audio.paused) {
                audio.play();
            } else {
                audio.pause();
            }
        }
    </script>
</x-guest-layout>
