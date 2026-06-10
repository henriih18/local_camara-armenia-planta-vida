<!-- Certificado -->

<html>
<head>
    
<meta http-equiv=Content-Type content="text/html; charset=UTF-8">

<link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300&display=swap" rel="stylesheet">

<style type="text/css">



@page {
		margin-left: 0.4cm;
		margin-right: 0.4cm;
        margin-top:0.5cm;
        margin-bottom: 0.5cm;
	}

 
    span.cls_004{font-family: 'Ubuntu', sans-serif; color: black; font-size:14px ;font-weight:400;font-style:normal;text-decoration: none}
    div.cls_004{font-family: 'Ubuntu', sans-serif;   color: black; font-size:14px; font-weight:400;font-style:normal;text-decoration: none}

.contenedor{
    position: relative;
    display: inline-block;
    text-align: center;
    top:0.00in;
    left:0.00in;
    width: 23cm;
    height: 17cm;

}


b {
    color: #0c0202;
}


@font-face {
    font-family: 'Uni Neue Heavy'; /* Nombre personalizado para tu fuente */
    src: url('/fonts/UniNeueHeavy.otf') format('opentype'); /* Ruta a tu archivo de fuente */
}


@font-face {
    font-family: 'Uni Neue Regular'; /* Nombre personalizado para tu fuente */
    src: url('/fonts/UniNeueRegular.otf') format('opentype'); /* Ruta a tu archivo de fuente */
}

span.cls_001 {
    font-family: 'Uni Neue Heavy', sans-serif;
    color: #564e4a;
    font-size: 20pt;
    font-weight: 400;
    font-style: normal;
    text-decoration: none;
}

span.cls_002 {
    font-family: 'Uni Neue Regular', sans-serif;
    color: #564e4a;
    font-size: 12pt;
    font-weight: 400;
    font-style: normal;
    text-decoration: none;
    margin-top: 54px; /* Ajusta el valor para crear más o menos espacio */
    display: block; /* Asegura que se comporte como un bloque y respete el margen */
}

span.cls_003 {
    font-family: 'Uni Neue Heavy', sans-serif;
    color: #564e4a;
    font-size: 12pt;
    font-weight: 400;
    font-style: normal;
    text-decoration: none;
}

span.cls_004 {
    font-family: 'Uni Neue Regular', sans-serif;
    color: #564e4a;
    font-size: 12pt;
    font-weight: 400;
    font-style: normal;
    text-decoration: none;
}


#texto_1{
    position: absolute;
    left: 165px;
    top: 50%;
    width: 63%;
    text-align: center;
}



</style>
<script type="text/javascript" src="eef52cdc-254f-11ec-a980-0cc47a792c0a_id_eef52cdc-254f-11ec-a980-0cc47a792c0a_files/wz_jsgraphics.js"></script>
</head>
<body>




<div class="contenedor" >

 <img  src="{{ asset('/img/certificado.png')}}" width=790 height=1015 > 

<?php setlocale(LC_CTYPE, 'de_DE.UTF8'); ?>
<div  id="texto_1" class="cls_004">
 <br><br>

 <span class="cls_001">
 {{ $solicitud->nombre_apellido }}
 </span>



<span class="cls_002">
Realizó la siembra de {{$solicitud->cantidad_arboles}} árbol (es) nativo (s), contribuyendo con el Programa Planta Vida, 
el cual busca la restauración y/o rehabilitación de áreas asociadas a fuentes hídricas
abastecedoras de acueductos del Departamento del Quindío.<br>
La siembra fue realizada en el Parque de los Sueños, ubicado en inmediaciones de los Barrios Corbones y Libertadores 
de la ciudad de Armenia (Quindío). <br><br>
</span>

<?php 

$mi_fecha = $solicitud->fecha_expedicion; 
$mi_fecha = str_replace("/", "-", $mi_fecha); // Asegúrate de formatear correctamente la fecha
$mes = date("m", strtotime($mi_fecha)); // Obtén el número del mes
$Dia = date("d", strtotime($mi_fecha)); 
$Anio = date("Y", strtotime($mi_fecha)); 


$meses = [
    "01" => "enero",
    "02" => "febrero",
    "03" => "marzo",
    "04" => "abril",
    "05" => "mayo",
    "06" => "junio",
    "07" => "julio",
    "08" => "agosto",
    "09" => "septiembre",
    "10" => "octubre",
    "11" => "noviembre",
    "12" => "diciembre"
];

$Mes = $meses[$mes]; // Traduce el mes al español


?>



@if($solicitud->arbol != null)
<span class="cls_003">Árbol: </span> <span class="cls_004"> <b>{{$solicitud->arbol->titulo}}</b> <span><br>
@endif

<span class="cls_003">Código de identificación:</span> <span class="cls_004"> <b>{{$solicitud->id}}</b> <span><br><br>
 

<span class="cls_004">
Certificado expedido a los {{$Dia}} días del mes de {{$Mes}} del año {{$Anio}}
</span>
 
</div>


</div>

</body>
</html>
