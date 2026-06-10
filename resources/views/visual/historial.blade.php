<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Planta vida</title>
    <meta content="" name="description">
    <meta content="" name="keywords">

    <!-- Favicons -->
    <link href="assets/img/favicon.png" rel="icon">
    <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Roboto:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{asset('css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{asset('css/icofont.min.css')}}" rel="stylesheet">
    <link href="{{asset('css/boxicons.min.css')}}" rel="stylesheet">
    <link href="{{asset('css/animate.min.css')}}" rel="stylesheet">
    <link href="{{asset('css/venobox.css')}}" rel="stylesheet">
    <link href="{{asset('css/owl.carousel.min.css')}}" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="{{asset('css/style.css')}}" rel="stylesheet">

    <style>
    ul.timeline {
        list-style-type: none;
        position: relative;
    }

    ul.timeline:before {
        content: ' ';
        background: #d4d9df;
        display: inline-block;
        position: absolute;
        left: 29px;
        width: 2px;
        height: 100%;
        z-index: 400;
    }

    ul.timeline>li {
        margin: 20px 0;
        padding-left: 20px;
    }

    ul.timeline>li:before {
        content: ' ';
        background: white;
        display: inline-block;
        position: absolute;
        border-radius: 50%;
        border: 3px solid #22c0e8;
        left: 20px;
        width: 20px;
        height: 20px;
        z-index: 400;
    }


    .img_planta {
        width: 30%;
        display: block;
        margin: auto;
    }

    #hero {
        height: 70vh;
    }

    #hero .carousel-content {
        margin-bottom: 15%;
    }

    #hero .carousel-control-next-icon,
    #hero .carousel-control-prev-icon {
        margin-bottom: 315%;
    }

    @media only screen and (max-width: 600px) {

        #logo_camara {
            width: 40% !important;
        }

        #hero .carousel-content {
            margin-bottom: 44%;
        }

        #hero {
            height: 600px !important;
        }
    }
    </style>

    <!-- =======================================================
  * Template Name: Groovin - v2.2.1
  * Template URL: https://bootstrapmade.com/groovin-free-bootstrap-theme/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body id="contenido">

    <!-- ======= Header ======= -->
    <header>
        <div id="header" class="fixed-top" style="">
            <!-- Uncomment below if you prefer to use an image logo -->
            <!-- <a href="/" class="logo mr-auto"><img src="{{ asset('img/logo1.png')}}" alt="" class="img-fluid"></a> -->

            <nav class="nav-menu d-none d-lg-block">
                <ul>
                    <li><a href="/">Inicio</a></li>

                </ul>
            </nav><!-- .nav-menu -->

        </div>
    </header><!-- End Header -->


    <section id="sectionNosotros">

        <div id="sectionNosotros" class="sectionNosotros"
            style="background: url({{ asset('img/Header_01.jpg')}});     background-repeat: no-repeat;">
            <div>
               <a href="/"><img  src="/img/logoPlantaVida.png" width="" alt=""></a>
            </div>
            <div class="programa">
                <h1>Un programa liderado por la Cámara de Comercio de Armenia y del Quindío</h1>
                <nav>

                    <a class="adquirirheader" href="/#services">ADQUIRIR BONO</a>

                </nav>
            </div>
        </div>
    </section>


    <section style="background: url({{ asset('img/2fondo.png')}});">
        <nav id="dates">
            <div>

                <ul class="list-group">
                    <div class="rowdates">
                        <div class="col-md-6 ">
                            <li id="tittle" class="list-group-item active">Datos del Usuarios</li>
                            <li class="list-group-item"> <strong>Nombre:</strong>  {{$solicitud->nombre_apellido}}</li>
                            <li class="list-group-item"> <strong> Correo: </strong> {{$solicitud->correo_electronico}}</li>
                            <li class="list-group-item"> <strong> Motivo:</strong> {{$solicitud->motivo}}</li>
                            <li class="list-group-item"> <strong> Beneficiario:</strong> {{$solicitud->dirigido}}</li>
                        </div>

                        @if(isset($solicitud->arbol))
                        <div class="col-md-6 ">
                            <li id="tittle" class="list-group-item active">Datos del Árbol </li>
                            <li class="list-group-item"><strong>Tipo de árbol: </strong>{{$solicitud->arbol->titulo}}</li>
                            <li class="list-group-item"> <strong> Ecología: </strong>{!!$solicitud->arbol->ecologia!!}</li>
                            <li class="list-group-item"> <strong> Importancia:</strong> {!!$solicitud->arbol->importancia!!}</li>
                        </div>
                        @else
                        <div class="col-md-6 ">
                            <li id="tittle" class="list-group-item active">Datos del Árbol </li>
                            <li class="list-group-item"> <strong> Titulo:</strong> </li>
                            <li class="list-group-item"> <strong> Descripción:</strong></li>
                        </div>
                        @endif

                    </div>
                </ul>



                <div class="container mt-5 mb-5">
                    <div class="row">
                        <div class="col-md-6 offset-md-3">
                            <ul class="timeline">
                                @foreach($seguimientos as $seguimiento)
                                <li>
                                    <a href="#" class="float-right">Seguimiento: {{$seguimiento->fecha}}</a>
                                    <img style="width: 80%;" class="box"
                                        src="{{ asset('storage/seguimiento/miniatura/'.$seguimiento->imagen) }}"
                                        alt="{{$seguimiento->id}}" title="">
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </nav>
    </section>
    <footer id="footer" style="background: rgb(0, 46, 59, 0.8)">
        <nav>

            <div class="container">
                <div class="copyright">
                    &copy; Copyright <strong><span>Planta Vida</span></strong>. All Rights Reserved
                </div>
            </div>
        </nav>

    </footer><!-- End Footer -->

    <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>

    <!-- Vendor JS Files -->
    <script src="{{asset('js/jquery.min.js')}}"></script>
    <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('js/jquery.easing.min.js')}}"></script>
    <script src="{{asset('js/jquery.waypoints.min.js')}}"></script>
    <script src="{{asset('js/counterup.min.js')}}"></script>
    <script src="{{asset('js/isotope.pkgd.min.js')}}"></script>
    <script src="{{asset('js/venobox.min.js')}}"></script>
    <script src="{{asset('js/owl.carousel.min.js')}}"></script>

    <!-- Template Main JS File -->
    <script src="{{asset('js/main.js')}}"></script>

    <script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    window.addEventListener('scroll', function() {
        var header = document.getElementById('header');
        if (window.scrollY > 50) { // Cambia el valor de 50 si quieres que el efecto ocurra antes o después
            header.classList.add('solid');
        } else {
            header.classList.remove('solid');
        }
    });
    </script>


</body>

</html>