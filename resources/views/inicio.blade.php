<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <title>Planta Vida</title>
    <link rel="icon" href="{{ asset('Perfilweb.png') }}" type="image/png" />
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
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/icofont.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/boxicons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/animate.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/venobox.css') }}" rel="stylesheet">
    <link href="{{ asset('css/owl.carousel.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">


    <!-- Template Main CSS File -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">

    <style>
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

            .img_planta {
                width: 60%;

            }

            #logo_camara {
                width: 40% !important;
            }

            #hero .carousel-content {
                margin-bottom: 5%;
            }

            #hero {
                height: 600px !important;
            }
        }

        @media (min-width: 1200px) {

            .container,
            .container-lg,
            .container-md,
            .container-sm,
            .container-xl {
                max-width: 1395px !important;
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
            <nav class="nav-menu d-none d-lg-block">
                <ul>
                    <li><a href="#sectionNosotros">Nosotros</a></li>
                    <li><a class="navA" href="#services">Bono</a></li>
                    <li><a class="navA" href="#faq">Preguntas</a></li>
                    <li><a class="navA" href="#contact">Contacto</a></li>
                </ul>
            </nav><!-- .nav-menu -->
        </div>
    </header><!-- End Header -->


    <!-- ======= Hero Section ======= -->
    <section id="sectionNosotros">

        <div id="sectionNosotros" class="sectionNosotros" style="background: url({{ asset('img/Header_01.jpg') }});">
            <div>
                <a href="/"><img src="/img/logoPlantaVida.png" width="" alt=""></a>
            </div>
            <div class="programa">
                <h1>Un programa liderado por la Cámara de Comercio de Armenia y del Quindío</h1>
                <nav>

                    <a class="adquirirheader" href="#services">ADQUIRIR BONO</a>

                </nav>
            </div>
        </div>
    </section>


    <!-- Modal Bono Aporte Ambiental -->
    <div class="modal fade" id="modal_bono_aporte" role="dialog">
        <div class="modal-dialog modal-lg">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">

                    <h5 class="modal-title" style="color:red">Precio del Bono 100.000</h5>

                    <button type="button" class="close" data-dismiss="modal">&times;</button>

                </div>
                <div class="modal-body">

                    <form id="formulario_solicitud_aporte" name="formulario_solicitud" class="form-horizontal"
                        enctype="multipart/form-data" action="{{ route('solicitud.store') }}" method="POST">
                        @csrf

                        <input type="hidden" value="si" name="web">
                        <input type="hidden" name="tipo_bono" id="tipo_bono" value="aporte">

                        <div class="form-row">

                            <!-- SELECTOR DE TIPO DE SOLICITANTE -->
                            <div class="col-md-6 form-group">
                                <div class="form-group">
                                    <label for="solicitante_aporte">Solicitante</label>
                                    <select class="form-control" id="solicitante_aporte" name="solicitante">
                                        <option value="">Elija una opción</option>
                                        <option value="pn">Persona Natural</option>
                                        <option value="pj">Persona Jurídica</option>
                                    </select>
                                </div>
                            </div>

                        </div>

                        <!-- PERSONA NATURAL -->
                        <div class="container" id='aporte_persona_natural'
                            style="border: solid; padding: 3%; margin-bottom: 3%; display:none">

                            <h2 style="text-align:center">Datos del Solicitante Persona Natural</h2>

                            <div class="form-row">
                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="nombre_apellido">Nombre(s) y Apellido(s)</label>
                                        <input type="text" class="form-control" name="nombre_apellido"
                                            id="nombre_apellido_aporte" placeholder="" required="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="identificacion">Identificación</label>
                                        <input type="text" class="form-control" name="identificacion"
                                            id="identificacion_aporte" placeholder="" required="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="direccion">Dirección</label>
                                        <input type="text" class="form-control" name="direccion_pn"
                                            id="direccion_pn_aporte" placeholder="" required="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="departamento">Departamento</label>
                                        <input type="text" class="form-control" id="departamento_pn_aporte"
                                            name="departamento_pn" placeholder="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="municipio">Municipio</label>
                                        <input type="text" class="form-control" id="municipio_pn_aporte"
                                            name="municipio_pn" placeholder="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="telefono">Teléfono</label>
                                        <input type="text" class="form-control" name="telefono_pn"
                                            id="telefono_pn_aporte" placeholder="" required="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="correo_electronico">Correo Electrónico</label>
                                        <input type="email" class="form-control" id="correo_pn_aporte"
                                            name="correo_pn" placeholder="name@example.com">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="cantidad_arboles">Fecha de expedición del certificado</label>
                                        <input type="date" class="form-control" name="fecha_expedicion"
                                            id="fecha_expedicion_aporte" placeholder="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="cantidad_arboles">Cantidad Árboles</label>
                                        <input type="number" class="form-control" name="cantidad_arboles"
                                            id="cantidad_arboles_aporte" placeholder="">
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- PERSONA JURIDICA -->
                        <div class="container" id='aporte_persona_juridica'
                            style="border: solid; padding: 3%; margin-bottom: 3%; display:none">

                            <h2 style="text-align:center">Datos del Solicitante Persona Jurídica</h2>

                            <div class="form-row">
                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="razon_social">Razón Social</label>
                                        <input type="text" class="form-control" name="razon_social"
                                            id="razon_social_aporte" placeholder="" required="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="nit">Nit</label>
                                        <input type="text" class="form-control" name="nit" id="nit_aporte"
                                            placeholder="" required="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="direccion">Dirección</label>
                                        <input type="text" class="form-control" name="direccion_pj"
                                            id="direccion_pj_aporte" placeholder="" required="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="departamento">Departamento</label>
                                        <input type="text" class="form-control" id="departamento_pj_aporte"
                                            name="departamento_pj" placeholder="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="municipio">Municipio</label>
                                        <input type="text" class="form-control" id="municipio_pj_aporte"
                                            name="municipio_pj" placeholder="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="telefono">Teléfono</label>
                                        <input type="text" class="form-control" name="telefono_pj"
                                            id="telefono_pj_aporte" placeholder="" required="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="correo_electronico">Correo Electrónico</label>
                                        <input type="email" class="form-control" id="correo_pj_aporte"
                                            name="correo_pj" placeholder="name@example.com">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="cantidad_arboles">Fecha de expedición del certificado</label>
                                        <input type="date" class="form-control" name="fecha_expedicion_pj"
                                            id="fecha_expedicion_pj_aporte" placeholder="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="cantidad_arboles">Cantidad Árboles</label>
                                        <input type="number" class="form-control" name="cantidad_arboles_pj"
                                            id="cantidad_arboles_pj_aporte" placeholder="">
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- SECCION FACTURAR -->
                        <div class="container" id='aporte_facturar'
                            style="border: solid; padding: 3%; margin-bottom: 3%; display:none">

                            <h2 style="text-align:center">FACTURAR</h2>

                            <div class="form-row">

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="identificacion">Nit o Cédula</label>
                                        <input type="text" class="form-control" name="identificacion_facturar"
                                            id="identificacion_facturar_aporte" placeholder="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="nombre">Nombre</label>
                                        <input type="text" class="form-control" name="nombre_facturar"
                                            id="nombre_facturar_aporte" placeholder="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="correo">Correo</label>
                                        <input type="mail" class="form-control" name="correo_facturar"
                                            id="correo_facturar_aporte" placeholder="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="direccion">Dirección</label>
                                        <input type="text" class="form-control" name="direccion_facturar"
                                            id="direccion_facturar_aporte" placeholder="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="telefono">Teléfono</label>
                                        <input type="text" class="form-control" name="telefono_facturar"
                                            id="telefono_facturar_aporte" placeholder="">
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="ciudad">Ciudad</label>
                                        <input type="text" class="form-control" name="ciudad_facturar"
                                            id="ciudad_facturar_aporte" placeholder="">
                                    </div>
                                </div>

                            </div>

                            <div class="form-group">
                                <label for="observaciones">Observaciones</label>
                                <textarea class="form-control" id="observaciones_aporte" name="observaciones" rows="3"></textarea>
                            </div>

                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12 form-group" id="aporte_politicas"
                            style="display:none">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="aceptado" name="politicas"
                                    id="politicas_aporte" required="">
                                <label class="form-check-label" for="defaultCheck1" style="text-align: justify;">
                                    En mi calidad de titular de los datos suministrados en el presente formulario,
                                    AUTORIZO a la Cámara de Comercio de Armenia y del Quindío para que éstos sean
                                    incorporados en una base de datos y sean tratados con las finalidades descritas en
                                    el Manual de Políticas de Protección de Datos de la entidad, el cual puede ser
                                    consultado a través de www.camaraarmenia.org.co. De igual modo, declaro que conozco
                                    tener derecho al acceso, corrección, supresión, revocación o reclamo por infracción
                                    sobre mis datos, derechos que puedo ejercer remitiendo un mensaje a
                                    juridico@camaraarmenia.org.co.<br><br>

                                </label>
                            </div>
                        </div>

                        <div class="col-sm-offset-2 col-sm-10">
                            <button type="submit" class="btn btn-primary" id="saveBtnAporte" value="create"
                                style="display:none">Enviar Información</button>
                        </div>

                        <br>

                    </form>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>

            </div>

        </div>
    </div>

    <!-- -->


    <!-- Modal -->
    <div class="modal fade" id="modal_bono" role="dialog">
        <div class="modal-dialog modal-lg">

            <!-- Modal content-->
            <div class="modal-content">
                <div class="modal-header">

                    <h5 class="modal-title" style="color:red">Precio del Bono 100.000</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>

                </div>
                <div class="modal-body">

                    <!-- BONO EXEQUIAL PLANTA VIDA Y CELEBRACIÓN PLANTA VIDA -->

                    <form id="formulario_solicitud" name="formulario_solicitud" class="form-horizontal"
                        enctype="multipart/form-data">

                        <input type="hidden" value="si" name="web">
                        <input type="hidden" class="tipo_bono" name="tipo_bono" id="tipo_bono">

                        <div class="form-group">
                            <label for="exampleFormControlSelect1">Solicitante</label>
                            <select class="form-control" id="solicitante" name="solicitante">
                                <option value="">Elija una opcion</option>
                                <option value="pn">Persona Natural</option>
                                <option value="pj">Persona Jurídica</option>
                            </select>

                            @error('solicitante')
                                <div>{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="container" id='persona_natural'
                            style="border: solid;padding: 3%;margin-bottom: 3%; display:none">



                            <h2 style="text-align:center">Datos del Solicitante Persona Natural</h2>

                            <div class="form-row">
                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="nombre_apellido">Nombre(s) y Apellido(s)</label>
                                        <input type="text" class="form-control" name="nombre_apellido"
                                            id="nombre_apellido" placeholder=""
                                            oninput="this.value = this.value.toUpperCase()">
                                    </div>

                                    @error('nombre_apellido')
                                        <div>{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="identificacion">Identificación</label>
                                        <input type="number" class="form-control" name="identificacion"
                                            id="identificacion" placeholder="">


                                        @error('identificacion')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="direccion">Dirección</label>
                                        <input type="text" class="form-control" name="direccion_pn"
                                            id="direccion_pn" placeholder=""
                                            oninput="this.value = this.value.toUpperCase()">


                                        @error('direccion_pn')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="telefono">Teléfono</label>
                                        <input type="number" class="form-control" name="telefono_pn"
                                            id="telefono_pn" placeholder="">


                                        @error('telefono_pn')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="correo electronico">Correo Electrónico</label>
                                        <input type="email" class="form-control" id="correo_pn" name="correo_pn"
                                            placeholder="name@example.com" required
                                            pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
                                            title="Por favor ingrese una dirección de correo válida.">

                                        @error('correo_pn')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>



                                <div class="col-md-6 form-group motivo">
                                    <div class="form-group">
                                        <label for="motivo">Motivo</label>

                                        <select class="form-control " id="motivo_pn" name="motivo_pn">
                                            <option value="">Elija una opcion</option>
                                            <option value="Nacimiento">Nacimiento</option>
                                            <option value="Boda">Boda</option>
                                            <option value="Cumpleaños">Cumpleaños</option>
                                            <option value="Grado">Grado</option>
                                        </select>


                                        @error('motivo_pn')
                                            <div>{{ $message }}</div>
                                        @enderror

                                    </div>
                                </div>


                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="departamento">Departamento</label>
                                        <input type="text" class="form-control" id="departamento_pn"
                                            name="departamento_pn" placeholder=""
                                            oninput="this.value = this.value.toUpperCase()">


                                        @error('departamento_pn')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="municipio">Municipio</label>
                                        <input type="text" class="form-control" id="municipio_pn"
                                            name="municipio_pn" placeholder=""
                                            oninput="this.value = this.value.toUpperCase()">


                                        @error('municipio_pn')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group quien">
                                    <div class="form-group">
                                        <label for="quien">Fallecido</label>
                                        <input type="text" class="form-control" id="quien_pn" name="quien_pn"
                                            placeholder="" oninput="this.value = this.value.toUpperCase()">


                                        @error('quien_pn')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                            </div>
                        </div>


                        <!-- SI ES PERSONA JURIDICA -->
                        <div class="container" id='persona_juridica'
                            style="border: solid;padding: 3%;margin-bottom: 3%; display:none">

                            <h2 style="text-align:center">Datos del Solicitante Persona Jurídica</h2>

                            <div class="form-row">
                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="nombre_apellido">Razón Social</label>
                                        <input type="text" class="form-control" name="razon_social"
                                            id="razon_social" placeholder=""
                                            oninput="this.value = this.value.toUpperCase()">

                                        @error('razon_social')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="identificacion">Nit</label>
                                        <input type="number" class="form-control" name="nit" id="nit"
                                            placeholder="">

                                        @error('nit')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="direccion">Dirección</label>
                                        <input type="text" class="form-control" name="direccion_pj"
                                            id="direccion_pj" placeholder=""
                                            oninput="this.value = this.value.toUpperCase()">

                                        @error('direccion_pj')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="telefono">Teléfono</label>
                                        <input type="number" class="form-control" name="telefono_pj"
                                            id="telefono_pj" placeholder="">

                                        @error('telefono_pj')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="correo electronico">Correo Electrónico</label>
                                        <input type="email" class="form-control" id="correo_pj" name="correo_pj"
                                            placeholder="name@example.com" required
                                            pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
                                            title="Por favor ingrese una dirección de correo válida.">

                                        @error('correo_pj')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group motivo">
                                    <div class="form-group">
                                        <label for="motivo">Motivo</label>
                                        <select class="form-control " id="motivo_pj" name="motivo_pj">
                                            <option value="">Elija una opcion</option>
                                            <option value="Nacimiento">Nacimiento</option>
                                            <option value="Boda">Boda</option>
                                            <option value="Cumpleaños">Cumpleaños</option>
                                            <option value="Grado">Grado</option>
                                        </select>

                                        @error('motivo_pj')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>


                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="departamento">Departamento</label>
                                        <input type="text" class="form-control" id="departamento_pj"
                                            name="departamento_pj" placeholder=""
                                            oninput="this.value = this.value.toUpperCase()">

                                        @error('departamento_pj')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="municipio">Municipio</label>
                                        <input type="text" class="form-control" id="municipio_pj"
                                            name="municipio_pj" placeholder=""
                                            oninput="this.value = this.value.toUpperCase()">

                                        @error('municipio_pj')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group quien">
                                    <div class="form-group">
                                        <label for="quien">Fallecido</label>
                                        <input type="text" class="form-control" id="quien_pj" name="quien_pj"
                                            placeholder="" oninput="this.value = this.value.toUpperCase()">

                                        @error('quien_pj')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="container" id='beneficiario'
                            style="border: solid;padding: 3%;margin-bottom: 3%;display:none">

                            <h2 style="text-align:center">Beneficiario(s)</h2>


                            <div class="form-row">
                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="dirigido">Dirigido a : </label>
                                        <input required type="text" class="form-control" name="dirigido"
                                            id="dirigido" placeholder=""
                                            oninput="this.value = this.value.toUpperCase()">

                                        @error('dirigido')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="direccion">Dirección</label>
                                        <input required type="text" class="form-control"
                                            name="direccion_beneficiario" id="direccion_beneficiario" placeholder=""
                                            oninput="this.value = this.value.toUpperCase()">

                                        @error('direccion_beneficiario')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="direccion">Municipio</label>
                                        <input required="" type="text" class="form-control"
                                            name="municipio_beneficiario" id="municipio_beneficiario" placeholder=""
                                            oninput="this.value = this.value.toUpperCase()">

                                        @error('municipio_beneficiario')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="direccion">Departamento</label>
                                        <input required="" type="text" class="form-control"
                                            name="departamento_beneficiario" id="departamento_beneficiario"
                                            placeholder="" oninput="this.value = this.value.toUpperCase()">

                                        @error('departamento_beneficiario')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="telefono">Teléfono</label>
                                        <input required type="number" class="form-control"
                                            name="telefono_beneficiario" id="telefono_beneficiario" placeholder="">

                                        @error('telefono_beneficiario')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>


                            </div>

                        </div>



                        <div class="container" id='pago'
                            style="border: solid;padding: 3%;margin-bottom: 3%;display:none">

                            <h2 style="text-align:center">FACTURAR</h2>

                            <div class="form-row">

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="identificacion">Nit o Cedula</label>
                                        <input required="" type="text" class="form-control"
                                            name="identificacion_facturar" id="identificacion_facturar"
                                            placeholder="">

                                        @error('identificacion_facturar')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="nombre">Nombre</label>
                                        <input required="" type="text" class="form-control"
                                            name="nombre_facturar" id="nombre_facturar" placeholder=""
                                            oninput="this.value = this.value.toUpperCase()">


                                        @error('nombre_facturar')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="correo">Correo</label>
                                        <input type="mail" class="form-control" name="correo_facturar"
                                            id="correo_facturar" placeholder="">


                                        @error('correo_facturar')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="direccion">Dirección</label>
                                        <input required="" type="text" class="form-control"
                                            name="direccion_facturar" id="direccion_facturar" placeholder=""
                                            oninput="this.value = this.value.toUpperCase()">


                                        @error('direccion_facturar')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="telefono">Teléfono</label>
                                        <input required="" type="text" class="form-control"
                                            name="telefono_facturar" id="telefono_facturar" placeholder="">


                                        @error('telefono_facturar')
                                            <div>{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6 form-group">
                                    <div class="form-group">
                                        <label for="ciudad">Ciudad</label>
                                        <input required="" type="text" class="form-control"
                                            name="ciudad_facturar" id="ciudad_facturar" placeholder=""
                                            oninput="this.value = this.value.toUpperCase()">

                                        @error('ciudad_facturar')
                                            <div>{{ $message }}</div>
                                        @enderror

                                    </div>
                                </div>

                            </div>

                            <!--
          <div class="form-group">
              <label for="forma de pago">Elija un medio de pago</label>
                <select required class="form-control" id="medio_pago" name="medio_pago">
                  <option value=""></option>
                  <option value="bancolombia">Ahorros bancolombia 72471440993</option>
                  <option value="davivienda"> Corriente davivienda 136269997062</option>
                </select>
          </div> -->


                        </div>


                        <div class="col-lg-12 col-md-12 col-sm-12 form-group" data-for="politicas" id="politicas"
                            style="display:none">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="aceptado" name="politicas"
                                    id="politicas" required="">
                                <label class="form-check-label" for="defaultCheck1" style="text-align: justify;">
                                    En mi calidad de titular de los datos suministrados en el presente formulario,
                                    AUTORIZO a la Cámara de Comercio de Armenia y del Quindío para que éstos sean
                                    incorporados en una base de datos y sean tratados con las finalidades descritas en
                                    el Manual de Políticas de Protección de Datos de la entidad, el cual puede ser
                                    consultado a través de www.camaraarmenia.org.co. De igual modo, declaro que conozco
                                    tener derecho al acceso, corrección, supresión, revocación o reclamo por infracción
                                    sobre mis datos, derechos que puedo ejercer remitiendo un mensaje a
                                    juridico@camaraarmenia.org.co.<br><br>

                                </label>
                            </div>
                        </div>


                        <div class="col-sm-offset-2 col-sm-10">
                            <button style="display:none" type="submit" class="btn btn-primary" id="enviar_info"
                                value="create">Enviar Solicitud
                            </button>
                        </div>

                    </form>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                </div>
            </div>

        </div>
    </div>



    <!-- ======= Services Section ======= -->
    <section id="services" class="services" style="background: url({{ asset('img/2fondo.png') }});">
        <div id="row">

            <div class="row">
                <div id="celebraciones" class="col-lg-4 col-md-4 icon-box">
                    <!-- <div class="icon"><i class="icofont-birthday-cake"></i></div> -->
                    <h4 class="title">Bono Celebración</h4>
                    <h6>Nacimientos, cumpleaños, grados y bodas.</h6>

                    <p style="">
                        Este bono simboliza la plantación y cuidado de un árbol nativo
                        en áreas ecológicas del Quindío, perfecto para conmemorar eventos especiales.
                    </p>

                    <a id="celebracion" class="btn-get-started animate__animated animate__fadeInUp scrollto bono">
                        ADQUIERE TU BONO
                    </a>


                </div>

                <div id="bonoExequial" class="col-lg-4 col-md-4 icon-box">
                    <h4 class="title">Bono Exequial</h4>

                    <p style="margin-top: 35px;">
                        Este bono es destinado a homenajear a una persona fallecida y recordar su existencia con la
                        siembra de un árbol.</p>


                    <a href="#about" id="condolencias"
                        class="btn-get-started animate__animated animate__fadeInUp scrollto bono">ADQUIERE TU
                        BONO</a>
                </div>




                <div id="bonoAporteAmbiental" class="col-lg-4 col-md-4 icon-box">
                    <h4 class="title">Bono Aporte Ambiental</h4>

                    <p style="margin-top: 35px;">
                        Con este bono apoya la conservación y recuperación de los bosques de las zonas urbanas y
                        rurales
                        del departamento del Quindío.</p>


                    <a href="#about" id="aporte"
                        class="btn-get-started animate__animated animate__fadeInUp scrollto bono">ADQUIERE TU
                        BONO</a>
                </div>
            </div>

        </div>
    </section>
    <div class="contenidobono">
        <p>
            <strong>Todos los bonos incluyen:</strong> Siembra de un árbol nativo, mantenimiento por 18 meses, reporte
            de
            seguimiento del árbol por medio de la página web <strong>www.plantavida.camaraarmenia.org.co</strong>,
            numeración del árbol, envío de bono físico a la persona a quien está dirigido (terrirorio nacional).
        </p>
    </div>
    <!-- End Services Section -->

    <!-- count section -->
    <!-- <div id="pay" style="background: url({{ asset('img/Pagos_03.jpg') }}); no-repeat center center; background-size: cover;">
            <div class="paypse">
                <h2>Paga facilmente a través de PSE</h2>
                <a href="https://payco.link/2555308" target="_blank"><img src="img/pse-seeklogo.png" href="" alt=""></a>
                <a href="">Click para ir a la plataforma de pagos</a>
            </div>
            
            <div class="paycash">
            <a href="javascript:void(0)" class="enlace" id="enlace">Transferencia bancaria</a>
            <div class="mensaje" id="mensaje">Su transferencia está en proceso</div>
            <a>Pago efectivo en las oficinas de la Cámara de Comercio</a>
            </div>
        </div> -->

    <div id="pay" style="background: url('img/Pagos_03.jpg') no-repeat center center; background-size: cover;">

        <!-- <div class="paypse">
            <a href="https://payco.link/2555308" target="_blank">
                <h2>Paga fácilmente a través de PSE</h2>
            </a>
            <a href="https://payco.link/2555308" target="_blank">
                <img src="img/pse-seeklogo.png" alt="PSE Logo">
            </a>
            <div class="paypseclick">
                <a class="hola" href="https://payco.link/2555308" target="_blank">Click para ir a la plataforma
                    de pagos</a>
            </div>
        </div> -->
        <!-- =====================================================================
          ///////////   Este es su botón de Botón de pago ePayco   ///////////
         ===================================================================== -->
        <form>
            <script src='https://checkout.epayco.co/checkout.js' data-epayco-key='50de1fa7490fc8e9d9166c56a73cc2a3'
                class='epayco-button' data-epayco-amount='100000' data-epayco-tax='0.00' data-epayco-tax-ico='0.00'
                data-epayco-tax-base='100000' data-epayco-name='Planta Vida' data-epayco-description='Planta Vida'
                data-epayco-currency='cop' data-epayco-country='CO' data-epayco-test='false' data-epayco-external='true'
                data-epayco-response='' data-epayco-confirmation=''
                data-epayco-button='https://multimedia.epayco.co/dashboard/btns/btn7.png'></script>
        </form> <!-- ================================================================== -->

        <div class="paycash">
            <a href="javascript:void(0)" class="enlace" data-target="mensaje">Transferencia bancaria</a>
            <div class="mensaje" id="mensaje">
                <div class="mensajepays">
                    <img src="img/pngegg.png" alt="Bancolombia" width="150px">
                    <p>N° 06924196995 cuenta corriente</p>
                    <img src="img/davivienda.png" alt="Davivienda" width="150px">
                    <p>N° 136269997062 cuenta corriente</p>
                </div>

            </div>

            <a href="javascript:void(0)" class="enlace" data-target="mensaje2">Pago efectivo en las oficinas de la
                Cámara de Comercio</a>
            <div class="mensaje" id="mensaje2">
                <div class="mensajepayperson">
                    <br>
                    <p>Sede principal en Armenia Quindío <br> Carrera 14 N° 23-15 <br> 4° Piso | 3174007132</p>
                    <p><strong>También en las sedes municipales.</strong> </p>
                </div>
            </div>
        </div>

    </div>

    <!-- End count Section -->

    <!--
    <div id="alerta">
    </div> -->

    <section id="pricing" class="pricing"
        style="background: url('img/Sigue_04.jpg') no-repeat center center; background-size: cover; ">
        <div class="container">

            <div class="section-title1">
                <h2>Sigue tu árbol</h2>
            </div>

            <div class="form-group">
                <label for="exampleInputEmail1" class="searchbutton">Buscar historial con el código del bono</label>
                <div class="searchtree">
                    <input type="text" class="form-control" id="busqueda" name="busqueda"
                        placeholder="Busca con el codigo del Bono">
                    <button type="submit" onclick="enviar()" class="btn btn-primary">Buscar</button>
                </div>
            </div>



            <div id="map" style="height: 400px; width: 100%;"></div>
        </div>
    </section>




    <!-- End Contact Section -->



    <!-- <section id="portfolio" class="portfolio">
        <div class="container">

            <div class="section-title">
                <h2>Formas de adquirir tu bono</h2>
            </div>


            <div class="row portfolio-container" style="position: relative; height: 1025.96px;">

                <div class="col-lg-4 col-md-6 portfolio-item filter-app"
                    style="position: absolute; left: 0px; top: 0px;">
                    <div class="">
                        portfolio-wrap
                        <img src="{{ asset('img/Cuentas.jpeg') }}" class="img-fluid" alt="">

                    </div>
                </div>

                <div class="col-lg-4 col-md-6 portfolio-item filter-web"
                    style="position: absolute; left: 439.987px; top: 0px;">
                    <div class="">
                        <img src="{{ asset('img/portfolio-2.png') }}" class="img-fluid" alt="">

                    </div>
                </div>

                <div class="col-lg-4 col-md-6 portfolio-item filter-app"
                 
                    style="position: absolute; left: 879.974px; top: 0px;">
                    <div class="">
                        <img src="{{ asset('img/portfolio.jpg') }}" class="img-fluid" alt="">

                    </div>
                </div>


            </div>

        </div>
    </section> -->


    <!-- ======= Galery section ======== -->

    <section></section>


    <!-- ======== End galery section ========= -->

    <section id="sectiongalery">
        <div class="grid-container">
            <div class="grid-item item1"><img src="/img/img1.jpeg" alt="Imagen1"></div>
            <div class="grid-item item2"><img src="/img/img2.jpeg" alt="Imagen2"></div>
            <div class="grid-item item3"><img src="/img/img8.jpeg" alt="Imagen3"></div>
            <div class="grid-item item4"><img src="/img/img4.jpeg" alt="Imagen4"></div>
            <div class="grid-item item5"><img src="/img/img5.jpeg" alt="Imagen5"></div>
            <div class="grid-item item6"><img src="/img/img6.jpeg" alt="Imagen6"></div>
            <div class="grid-item item7"><img src="/img/img7.jpeg" alt="Imagen7"></div>
            <div class="grid-item item8"><img src="/img/img3.jpeg" alt="Imagen8"></div>
        </div>
    </section>



    <main id="main">

        <!-- ======= Frequently Asked Questions Section ======= -->
        <section id="faq" class="faq section-bg" style="background: url({{ asset('img/2fondo.png') }});">
            <div class="faqcontainer">
                <div class="container">

                    <div class="section-title">
                        <h2>Preguntas frecuentes</h2>
                    </div>

                    <div class="faq-list">
                        <ul>
                            <li data-aos="fade-up">
                                <i class="bx bx-help-circle icon-help"></i> <a data-toggle="collapse"
                                    class="collapse" href="#faq-list-1">¿Cómo se dónde está ubicado mi árbol? <i
                                        class="bx bx-chevron-down icon-show"></i><i
                                        class="bx bx-chevron-up icon-close"></i></a>
                                <div id="faq-list-1" class="collapse show" data-parent=".faq-list">
                                    <p>
                                        En la parte interna del bono, donde dice ubicación, se encuentran las
                                        coordenadas y
                                        nombre del predio y municipio donde se encuentra el árbol. </p>
                                </div>
                            </li>

                            <li data-aos="fade-up" data-aos-delay="100">
                                <i class="bx bx-help-circle icon-help"></i> <a data-toggle="collapse"
                                    href="#faq-list-2" class="collapsed">¿Con cuántas personas puedo ir a visitar el
                                    árbol? <i class="bx bx-chevron-down icon-show"></i><i
                                        class="bx bx-chevron-up icon-close"></i></a>
                                <div id="faq-list-2" class="collapse" data-parent=".faq-list">
                                    <p>
                                        No hay límite de personas.
                                    </p>
                                </div>
                            </li>

                            <li data-aos="fade-up" data-aos-delay="200">
                                <i class="bx bx-help-circle icon-help"></i> <a data-toggle="collapse"
                                    href="#faq-list-3" class="collapsed">¿Qué tengo que llevar para entrar al sitio
                                    donde se encuentra
                                    ubicado
                                    el árbol? <i class="bx bx-chevron-down icon-show"></i><i
                                        class="bx bx-chevron-up icon-close"></i></a>
                                <div id="faq-list-3" class="collapse" data-parent=".faq-list">
                                    <p>
                                        Su bono en físico. En caso de no tenerlo escriba a
                                        plantavida@camaraarmenia.org.co
                                        para coordinar su entrada.
                                    </p>
                                </div>
                            </li>

                            <li data-aos="fade-up" data-aos-delay="300">
                                <i class="bx bx-help-circle icon-help"></i> <a data-toggle="collapse"
                                    href="#faq-list-4" class="collapsed">¿Tiene algún costo la entrada a los sitios?
                                    <i class="bx bx-chevron-down icon-show"></i><i
                                        class="bx bx-chevron-up icon-close"></i></a>
                                <div id="faq-list-4" class="collapse" data-parent=".faq-list">
                                    <p>
                                        No tiene costo, pero debe presentar su bono.
                                    </p>
                                </div>
                            </li>

                            <li data-aos="fade-up" data-aos-delay="400">
                                <i class="bx bx-help-circle icon-help"></i> <a data-toggle="collapse"
                                    href="#faq-list-5" class="collapsed">¿Puedo ir a sembrar el árbol?<i
                                        class="bx bx-chevron-down icon-show"></i><i
                                        class="bx bx-chevron-up icon-close"></i></a>
                                <div id="faq-list-5" class="collapse" data-parent=".faq-list">
                                    <p>
                                        No, al adquirir su bono la Cámara de Comercio de Armenia y el Quindío se encarga
                                        de
                                        la siembra.
                                    </p>
                                </div>
                            </li>

                            <li data-aos="fade-up" data-aos-delay="400">
                                <i class="bx bx-help-circle icon-help"></i> <a data-toggle="collapse"
                                    href="#faq-list-6" class="collapsed">¿Puedo llevar las cenizas de mi ser
                                    querido?<i class="bx bx-chevron-down icon-show"></i><i
                                        class="bx bx-chevron-up icon-close"></i></a>
                                <div id="faq-list-6" class="collapse" data-parent=".faq-list">
                                    <p>
                                        No, esto no está permitido en zonas destinadas para las siembras.
                                    </p>
                                </div>
                            </li>



                        </ul>
                    </div>

                </div>
            </div>
        </section><!-- End Frequently Asked Questions Section -->

        <!-- ======= Contact Section ======= -->
        <section id="contact" class="contact">
            <div class="container">

                <div class="section-title2">
                    <h2>Contacto</h2>
                </div>

                <div class="rowcontact">

                    <div class="col-md-4">
                        <div class="contact-address">
                            <!-- <i class="icofont-google-map"></i> -->
                            <h3>Dirección</h3>
                            <address>Carrera 14 N° 23-15. Cámara de Comercio de Armenia </address>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="contact-phone">
                            <!-- <i class="icofont-phone"></i> -->
                            <h3>Teléfono</h3>
                            <p><a href="tel:+155895548855">3174007129 - 3174007132</a></p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="contact-email">
                            <!-- <i class="icofont-envelope"></i> -->
                            <h3>Correo Electrónico</h3>
                            <p><a href="mailto:info@example.com">plantavida@camaraarmenia.org.co</a></p>
                        </div>
                    </div>

                </div>

            </div>

            </div>
        </section>



    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    <footer id="footer" style="background: url({{ asset('img/2fondo.png') }});">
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
    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('js/counterup.min.js') }}"></script>
    <script src="{{ asset('js/isotope.pkgd.min.js') }}"></script>
    <script src="{{ asset('js/venobox.min.js') }}"></script>
    <script src="{{ asset('js/owl.carousel.min.js') }}"></script>

    <!-- Template Main JS File -->
    <script src="{{ asset('js/main.js') }}"></script>

    <script>
        window.addEventListener('scroll', function() {
            var header = document.getElementById('header');
            if (window.scrollY > 50) { // Cambia el valor de 50 si quieres que el efecto ocurra antes o después
                header.classList.add('solid');
            } else {
                header.classList.remove('solid');
            }
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });


        $(document).on('change', '#solicitante', function(event) {


            if ($("#solicitante option:selected").val() == 'pn') {
                $('#persona_natural').show();
                $('#beneficiario').show();
                $('#pago').show();
                $('#politicas').show();
                $('#persona_juridica').hide();
                $('#enviar_info').show();
                $("#nombre_apellido").prop('required', true);
                $("#identificacion").prop('required', true);
                $("#direccion_pn").prop('required', true);
                $("#telefono_pn").prop('required', true);
                $("#correo_pn").prop('required', true);
                $("#razon_social").prop('required', false);
                $("#nit").prop('required', false);
                $("#direccion_pj").prop('required', false);
                $("#telefono_pj").prop('required', false);
                $("#correo_pj").prop('required', false);



            }

            if ($("#solicitante option:selected").val() == 'pj') {

                $('#persona_juridica').show();
                $('#beneficiario').show();
                $('#politicas').show();
                $('#pago').show();
                $('#persona_natural').hide();
                $('#enviar_info').show();
                $("#nombre_apellido").prop('required', false);
                $("#identificacion").prop('required', false);
                $("#direccion_pn").prop('required', false);
                $("#telefono_pn").prop('required', false);
                $("#correo_pn").prop('required', false);
                $("#razon_social").prop('required', true);
                $("#nit").prop('required', true);
                $("#direccion_pj").prop('required', true);
                $("#telefono_pj").prop('required', true);
                $("#correo_pj").prop('required', true);
                $("#motivo_pj").prop('required', true);

            }

            if ($("#solicitante option:selected").val() == '') {

                $('#persona_juridica').hide();
                $('#beneficiario').hide();
                $('#persona_natural').hide();
                $('#politicas').hide();
                $('#pago').hide();
            }



        });



        function enviar() {
            var busqueda = $('#busqueda').val();

            // Verificar si el usuario no ingresó nada
            if (busqueda.trim() === '') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Campo vacío',
                    text: 'Por favor, escribe algo en el campo de búsqueda',
                    showConfirmButton: false,
                    timer: 3000 // Alerta desaparece después de 3 segundos
                });
                return; // Detener la ejecución de la función si no hay nada en la búsqueda
            }

            var url = "./buscar_seguimiento" + '/' + busqueda;

            // Mostrar una alerta de "Cargando" antes de realizar la búsqueda
            Swal.fire({
                title: 'Cargando...',
                text: 'Estamos procesando tu búsqueda',
                allowOutsideClick: false, // Evita que el usuario cierre la alerta haciendo clic fuera
                didOpen: () => {
                    Swal.showLoading(); // Mostrar un spinner de carga
                }
            });

            $('#alerta').html('');
            $.get(url, function(data) {

                // Cerrar la alerta de "Cargando" antes de mostrar el resultado
                Swal.close();

                if (data == 0) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'No hemos encontrado resultados para tu búsqueda',
                        showConfirmButton: false,
                        timer: 3000 // Alerta desaparece después de 3 segundos
                    });
                } else {
                    $(location).prop('href', url);
                }

            });
        }

        $("#formulario_solicitud").submit(function(e) {
            e.preventDefault();


            Swal.fire({
                title: 'Cargando...',
                text: 'Se estan enviando los datos.',
                allowOutsideClick: false, // Evita que el usuario cierre la alerta haciendo clic fuera
                didOpen: () => {
                    Swal.showLoading(); // Mostrar un spinner de carga
                }
            });

            var formData = new FormData(document.getElementById("formulario_solicitud"));

            $.ajax({
                url: "{{ route('solicitud.store') }}",
                type: "post",
                dataType: "html",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                destroy: true,
                success: function(data) {

                    Swal.fire({
                        title: '¡Enviado!',
                        text: 'Ya estás próximo a obtener tu bono. En el correo recibirás información para continuar el proceso.',
                        icon: 'success',
                        confirmButtonText: 'Aceptar'
                    });

                    $('#modal_bono').modal('hide');
                    $('#formulario_solicitud').trigger("reset");


                },
                error: function(data) {

                    Swal.fire({
                        title: 'Error',
                        text: 'Existen campos vacíos que no permiten el envío del formulario.',
                        icon: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                }
            });

        });


        $("#formulario_solicitud_aporte").submit(function(e) {
            e.preventDefault();

            Swal.fire({
                title: 'Cargando...',
                text: 'Se estan enviando los datos.',
                allowOutsideClick: false, // Evita que el usuario cierre la alerta haciendo clic fuera
                didOpen: () => {
                    Swal.showLoading(); // Mostrar un spinner de carga
                }
            });

            var formData = new FormData(document.getElementById("formulario_solicitud_aporte"));

            $.ajax({
                url: "{{ route('solicitud.store') }}",
                type: "post",
                dataType: "html",
                data: formData,
                cache: false,
                contentType: false,
                processData: false,
                destroy: true,
                success: function(data) {


                    Swal.fire({
                        title: '¡Enviado!',
                        text: 'Ya estás próximo a obtener tu bono. En el correo recibirás información para continuar el proceso.',
                        icon: 'success',
                        confirmButtonText: 'Aceptar'
                    });

                    $('#modal_bono_aporte').modal('hide');
                    $('#formulario_solicitud_aporte').trigger("reset");

                    // alert(
                    //     'Ya estas próximo a obtener tu bono. En el correo recibirás información para continuar el proceso.'
                    // );

                },
                error: function(data) {

                    Swal.fire({
                        title: 'Error',
                        text: 'Existen cacmpos vaíos que no permiten el envío del formulario.',
                        icon: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                    //alert('Existen campos vacios que no permite en envio del formulario');
                }
            });

        });


        $(document).ready(function() {
            $('body').on('click', '.bono', function() {
                var id = $(this).attr('id');

                $('#solicitante').val('');
                $('#enviar_info').hide();


                console.log(solicitante);
                $('#formulario_solicitud').trigger("reset");
                $('#persona_juridica').hide();
                $('#beneficiario').hide();
                $('#persona_natural').hide();
                $('#politicas').hide();
                $('#pago').hide();




                /* if (id == 'aporte') {

                    $('#modal_bono_aporte').modal('show'); */
                if (id == 'aporte') {

                    // Reset del formulario y selector
                    $('#formulario_solicitud_aporte').trigger("reset");
                    $('#solicitante_aporte').val('');
                    $('#solicitante_aporte').prop('selectedIndex', 0);

                    // Ocultar todo
                    $('#aporte_persona_natural').hide();
                    $('#aporte_persona_juridica').hide();
                    $('#aporte_facturar').hide();
                    $('#aporte_politicas').hide();
                    $('#saveBtnAporte').hide();

                    // Quitar required
                    $("#nombre_apellido_aporte").prop('required', false);
                    $("#identificacion_aporte").prop('required', false);
                    $("#direccion_pn_aporte").prop('required', false);
                    $("#telefono_pn_aporte").prop('required', false);
                    $("#correo_pn_aporte").prop('required', false);
                    $("#razon_social_aporte").prop('required', false);
                    $("#nit_aporte").prop('required', false);
                    $("#direccion_pj_aporte").prop('required', false);
                    $("#telefono_pj_aporte").prop('required', false);
                    $("#correo_pj_aporte").prop('required', false);
                    $("#fecha_expedicion_aporte").prop('required', false);
                    $("#cantidad_arboles_aporte").prop('required', false);
                    $("#fecha_expedicion_pj_aporte").prop('required', false);
                    $("#cantidad_arboles_pj_aporte").prop('required', false);

                    $('#modal_bono_aporte').modal('show');

                } else {

                    $(document).on('change', '#solicitante', function(event) {

                        var solicitante = $("#solicitante option:selected").val()


                        if (id == 'celebracion' && solicitante == 'pn') {

                            $("#motivo_pn").prop('required', true);
                            $("#motivo_pj").prop('required', false);

                        }

                        if (id == 'celebracion' && solicitante == 'pj') {

                            $("#motivo_pj").prop('required', true);
                            $("#motivo_pn").prop('required', false);
                        }


                        if (id == 'celebracion') {
                            $('.motivo').show();
                            $('.tipo_bono').val('celebracion');
                            $('.quien').hide();
                        }


                        if (id == 'condolencias') {

                            $('.tipo_bono').val('Condolencias');
                            $('.motivo').hide();
                            $('.quien').show();

                            $("#motivo_pj").prop('required', false);
                            $("#motivo_pn").prop('required', false);
                        }

                    });

                    $('#modal_bono').modal('show');

                }

            })
        })

        // Selector PN/PJ para Bono Aporte Ambiental
        $(document).on('change', '#solicitante_aporte', function(event) {

            if ($("#solicitante_aporte option:selected").val() == 'pn') {

                $('#aporte_persona_natural').show();
                $('#aporte_persona_juridica').hide();
                $('#aporte_facturar').show();
                $('#saveBtnAporte').show();
                $('#aporte_politicas').show();

                // Requeridos PN
                $("#nombre_apellido_aporte").prop('required', true);
                $("#identificacion_aporte").prop('required', true);
                $("#direccion_pn_aporte").prop('required', true);
                $("#telefono_pn_aporte").prop('required', true);
                $("#fecha_expedicion_aporte").prop('required', true);
                $("#cantidad_arboles_aporte").prop('required', true);



                // No requeridos PJ
                $("#razon_social_aporte").prop('required', false);
                $("#nit_aporte").prop('required', false);
                $("#direccion_pj_aporte").prop('required', false);
                $("#telefono_pj_aporte").prop('required', false);
                $("#correo_pj_aporte").prop('required', false);
                $("#fecha_expedicion_pj_aporte").prop('required', false);
                $("#cantidad_arboles_pj_aporte").prop('required', false);
            }

            if ($("#solicitante_aporte option:selected").val() == 'pj') {

                $('#aporte_persona_juridica').show();
                $('#aporte_persona_natural').hide();
                $('#aporte_facturar').show();
                $('#saveBtnAporte').show();
                $('#aporte_politicas').show();

                // No requeridos PN
                $("#nombre_apellido_aporte").prop('required', false);
                $("#identificacion_aporte").prop('required', false);
                $("#direccion_pn_aporte").prop('required', false);
                $("#telefono_pn_aporte").prop('required', false);
                $("#correo_pn_aporte").prop('required', false);
                $("#fecha_expedicion_aporte").prop('required', false);
                $("#cantidad_arboles_aporte").prop('required', false);

                // Requeridos PJ
                $("#razon_social_aporte").prop('required', true);
                $("#nit_aporte").prop('required', true);
                $("#direccion_pj_aporte").prop('required', true);
                $("#telefono_pj_aporte").prop('required', true);
                $("#correo_pj_aporte").prop('required', true);
                $("#fecha_expedicion_pj_aporte").prop('required', true);
                $("#cantidad_arboles_pj_aporte").prop('required', true);
            }

            if ($("#solicitante_aporte option:selected").val() == '') {

                $('#aporte_persona_juridica').hide();
                $('#aporte_persona_natural').hide();
                $('#aporte_facturar').hide();
                $('#saveBtnAporte').hide();
                $('#aporte_politicas').hide();
                $("#fecha_expedicion_aporte").prop('required', false);
                $("#cantidad_arboles_aporte").prop('required', false);
                $("#fecha_expedicion_pj_aporte").prop('required', false);
                $("#cantidad_arboles_pj_aporte").prop('required', false);
            }
        });



        var enlaces = document.querySelectorAll('.enlace');
        var mensajes = document.querySelectorAll('.mensaje');

        enlaces.forEach(function(enlace) {
            enlace.addEventListener('click', function() {
                // Cerrar cualquier otro mensaje abierto
                mensajes.forEach(function(mensaje) {
                    if (mensaje.id !== enlace.getAttribute('data-target')) {
                        mensaje.classList.remove('active');
                    }
                });

                // Mostrar/ocultar el mensaje relacionado con el enlace clickeado
                var target = document.getElementById(enlace.getAttribute('data-target'));
                if (target.classList.contains('active')) {
                    target.classList.remove('active');
                } else {
                    target.classList.add('active');
                }
            });
        });

        function initMap() {
            var location = {
                lat: 4.5445612,
                lng: -75.6826435
            };
            var map = new google.maps.Map(document.getElementById('map'), {
                zoom: 16,
                center: location
            });
            var marker = new google.maps.Marker({
                position: location,
                map: map
            });
        }
    </script>

    <script async
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCp7_BZ78H-HE82o0Clqq9AZSQBeP_bLWY&callback=initMap"></script>


</body>

</html>
