<!-- resources/views/sobre.blade.php
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300&display=swap" rel="stylesheet">
    <style type="text/css">
        body {
            font-family: 'Ubuntu', sans-serif;
        }
        .contenedor {
            width: 100%;
            margin: 0 auto;
            text-align: left;
        }
        .titulo {
            text-align: center;
            margin-bottom: 20px;
        }
        .datos {
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <div class="contenedor">
        <h1 class="titulo">Datos del Beneficiario</h1>
        <div class="datos">
            <p><b>Nombre:</b> {{ $solicitud->nombre_beneficiario }}</p>
            <p><b>Dirección:</b> {{ $solicitud->direccion_beneficiario }}</p>
            <p><b>Municipio:</b> {{ $solicitud->municipio_beneficiario }}</p>
        </div>
    </div>
</body>
</html> -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <style>
    .margen {
        width: 27.5cm;
        height: 17.9cm;
    }

    @page {
        size: landscape;
    }

    div#bottom-right {
        position: absolute;
        border-left: 1px;
        border-top: 8.5px;
        width: 9cm;
        height: 4cm;
        margin-top: 12cm;
        margin-left: 7.5cm;
        font-family: 'Ubuntu', sans-serif;
        color: black;
        font-size: 14px;
        font-weight: 400;
        font-style: normal;
        text-decoration: none;
    }

    .datos p{
        margin-top: -8px;

    }
    </style>
</head>

<body>

    <div class="margen">


        <div id='bottom-right'>
            <div class="datos">
                <p>{{ $solicitud->dirigido }}</p>
                <p>{{ $solicitud->direccion_beneficiario }}</p>
                <p>{{ $solicitud->municipio_beneficiario }}</p>
            </div>
        </div>


    </div>




</body>

</html>