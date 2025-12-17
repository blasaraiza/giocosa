<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Expires" content="0">
 
    <meta http-equiv="Last-Modified" content="0">
     
    <meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
     
    <meta http-equiv="Pragma" content="no-cache">
    
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">

<script type="text/javascript" src="tabView.js"></script>
<script type="text/javascript">
function baja_temporal()
{
name="";
name=null;

document.cookie = "variable='+name+'; expires=Sat, 11 Dec 1999 12:00:00 UTC; path=/";

var name=prompt("Anote el número 5 por favor");
  if (name!=null && name!="")
  {
  iDiasCaducidad = parseInt(0);
  var fFecha = new Date();

            // El resultado de horas(24) por minutos(60) por segundos(60) por milisegundos(1000)
            fFecha.setTime(fFecha.getTime());


  document.cookie ='variable='+name+'; expires=fFecha.toGMTString(); path=/';
  document.write("<p>Motivo de la baja: " + name + ", espere un momento para registrar........" + fFecha  + " DC " + iDiasCaducidad + "</p>");
  }
  else
  {
   return 0;
  }
}
</script>

<script type="text/javascript">
function baja_definitiva()
{
name="";
name=null;

document.cookie = "variable='+name+'; expires=Sat, 11 Dec 1999 12:00:00 UTC; path=/";

var name=prompt("Anote el número 100 por favor");
  if (name!=null && name!="")
  {
  iDiasCaducidad = parseInt(0);
  var fFecha = new Date();

            // El resultado de horas(24) por minutos(60) por segundos(60) por milisegundos(1000)
            fFecha.setTime(fFecha.getTime());


  document.cookie ='variable='+name+'; expires=fFecha.toGMTString(); path=/';
  document.write("<p>Motivo de la baja: " + name + ", espere un momento para registrar........" + fFecha  + " DC " + iDiasCaducidad + "</p>");
  }
  else
  {
   return 0;
  }
}
</script>

<style type="text/css">
@import url("http://fonts.googleapis.com/css?family=Allan");
@import url("http://fonts.googleapis.com/css?family=Rum Raisin");
@import url("http://fonts.googleapis.com/css?family=Andika");
@import url("http://fonts.googleapis.com/css?family=Architects Daughter");
@import url("http://fonts.googleapis.com/css?family=Carrois Gothic SC");
@import url("http://fonts.googleapis.com/css?family=Mr Bedfort");
@import url("http://fonts.googleapis.com/css?family=Exo");
@import url("http://fonts.googleapis.com/css?family=Nova Round");
@import url("http://fonts.googleapis.com/css?family=Montserrat Alternates");
@import url("http://fonts.googleapis.com/css?family=Nova Square");
@import url("http://fonts.googleapis.com/css?family=Carrois Gothic SC");
</style>
<link rel="stylesheet" href="apoyo/style.css">

        <script src="js/jquery.js" type="text/javascript"></script>
        <script src="js/jquery.dataTables.js" type="text/javascript"></script>
        <script type="text/javascript" language="javascript" src="js/jquery.jeditable.js"></script>
        <style type="text/css">
            @import "css/demo_page.css";
            @import "css/demo_table.css";
        </style>

        <style>
            *{
                font-family: Nova Square; /*Architects Daughter*/
                font-size: 18px;
            }
            td{
                 /*font-family: Architects Daughter;*/
                font-family: Tahoma;
                font-size: 12px;
            }
            td.tdtitulo{
                font-family: Mr Bedfort;
            }
            td.tdtexto{
                font-family: Carrois Gothic SC;
            }
            td.tdtextoN{
                font-family: Carrois Gothic SC;
                font-size: 18px;
            }
            td.tdtextoMA{
                font-family: Montserrat Alternates;
                font-size: 20px;
            }
            a.atextoNS{
                font-family: Carrois Gothic SC;
                font-size: 20px;
            }
            a.atextoCG{
                font-family: Carrois Gothic SC;
                font-size: 18px;
            }
            dl{
                font-family: Tahoma;
            }
            dt{
                font-family: Verdana;
            }
            dd{
                font-family: Arial;
            }

        </style>

<script type="text/javascript" charset="utf-8">
$(document).ready(function(){
                $('#datatables').dataTable({
                    "sPaginationType":"full_numbers",
                    "aaSorting":[[1, "desc"]],
                    "bJQueryUI":true,
                    "bStateSave": true,
                    "aoColumnDefs": [
                        { "bVisible": false, "aTargets": [ 5 ] } ,
                    ]
                });
})
</script>

<script type="text/javascript">
function anota_cantidad()
{
name="";
name=null;

document.cookie = "variable='+name+'; expires=Sat, 11 Dec 1999 12:00:00 UTC; path=/";

var name=prompt("Anote el motivo de la cancelación");
  if (name!=null && name!="")
  {
  iDiasCaducidad = parseInt(0);
  var fFecha = new Date();
            
            // El resultado de horas(24) por minutos(60) por segundos(60) por milisegundos(1000)
            fFecha.setTime(fFecha.getTime());


  document.cookie ='variable='+name+'; expires=fFecha.toGMTString(); path=/';
  document.write("<p>Motivo de la cancelación: " + name + ", espere un momento para registrar........" + fFecha  + " DC " + iDiasCaducidad + "</p>");
  }
  else
  {
   return 0;
  }
}
</script>

</head>

<body id="dt_example" onload="mueveReloj()">
<form name="fvalida" method="get" action="7E_cobro_otras_cuotas_codigo.php">
<?php
  date_default_timezone_set('America/Mexico_City');
  include ('7conexion.php');
  error_reporting(E_ALL ^ E_NOTICE);
  ?>
  <div id="encabezado" style="position:absolute; top: 0px; z_index:1;">
  <?php
  include ('encabezado.php');
  ?>
  </div>
  <?php

$id_negocio=$_GET['id_negocio'];
echo " <input type=\"hidden\" name=\"id_negocio\" value=\"".$id_negocio."\">";
$redondeo=1;

$id_cap=$_GET['id_cap'];
$paso=$_GET['paso'];
$id_a=$_GET['id_a'];
$escolaridad=$_GET['escolaridad'];
$precio=$_GET['precio'];
$importe_pagado=$_GET['importe_pagado'];
$editar=$_GET['editar'];
$id_roc=$_GET['id_roc'];
$id_oc=$_GET['id_oc'];
$cuenta=$_GET['cuenta'];
$forma_p=$_GET['forma_p'];
$numero_d=$_GET['numero_d'];
$nota=$_GET['nota'];
$tipo_reg=$_GET['tipo_reg'];
$grado=$_GET['grado'];
$hijo=$_GET['hijo'];
$bloque=$_GET['bloque'];
$id_rd=$_GET['id_rd'];
$debe=$_GET['debe'];
$ciclo_escolarD=$_GET['ciclo_escolarD'];
$cuo_cua=$_GET['cuo_cua'];
$mes_hoyPCE=$_GET['mes_hoyPCE'];
$varCE=$_GET['varCE'];
$ciclo_escolarANA=$_GET['ciclo_escolarANA'];
$ciclo_escolarACT=$_GET['ciclo_escolarACT'];
$pagoANA=$_GET['pagoANA'];
$otros_c=$_GET['otros_c'];
$referencia=$_GET['referencia'];
$mes=$_GET['mes'];
$diaHOY=$_GET['diaHOY'];
$institu=$_GET['institu'];
$pago_en=$_GET['pago_en'];
$cuota=$_GET['cuota'];
$porciento=$_GET['porciento'];
$id_rp=$_GET['id_rp'];
$importeMA=$_GET['importeMA'];
$importe_para_informacion=$_GET['importe_para_informacion'];
$tipo_p=$_GET['tipo_p'];
$inscripcion=$_GET['inscripcion'];
$ako_semestre=$_GET['ako_semestre'];
$id_taller=$_GET['id_taller'];
$pago_de=$_GET['pago_de'];
$importe=$_GET['importe'];
$id_mes=$_GET['id_mes'];

$nombre_factura=$_GET['nombre_factura'];
$rfc=$_GET['rfc'];
$curp_alumno=$_GET['curp_alumno'];
$correo_electronico=$_GET['correo_electronico'];
$calle=$_GET['calle'];
$num_ext=$_GET['num_ext'];
$num_int=$_GET['num_int'];
$codigo=$_GET['codigo'];
$alta=$_GET['alta'];

$forma_pMA=$_GET['forma_pMA'];
$numero_dMA=$_GET['numero_dMA'];
$instituMA=$_GET['instituMA'];
$completo=$_GET['completo'];
$pago_complementario=$_GET['pago_complementario'];
$maximo_mes_pagoNC=$_GET['maximo_mes_pagoNC'];
$cuotaNC=$_GET['cuotaNC'];
$importe_totalSF=$_GET['importe_totalSF'];
$resto=$_GET['resto'];
$cuota_or=$_GET['cuota_or'];

$fecha_dia=$_GET['fecha_dia'];
$fecha_mes=$_GET['fecha_mes'];
$fecha_ako=$_GET['fecha_ako'];

$importe_comparar=$_GET['importe_comparar'];
$fecha_registro_pago=$_GET['fecha_registro_pago'];


//Registro de alumnos-----------------------------------------------------------
$nombre=$_GET['nombre'];
$apellido_pat=$_GET['apellido_pat'];
$apellido_mat=$_GET['apellido_mat'];
$referencia=$_GET['referencia'];
$escolaridad=$_GET['escolaridad'];
$grado=$_GET['grado'];
$grupo=$_GET['grupo'];
$escolari=$_GET['escolari'];
$accion=$_GET['accion'];
$beca=$_GET['beca'];
$otros_c=$_GET['otros_c'];
$grado1=$_GET['grado1'];
$fam=$_GET['fam'];
$cuota_esp1=$_GET['cuota_esp1'];
$cuota_esp2=$_GET['cuota_esp2'];
$sin_rec=$_GET['sin_rec'];
$becaf=$_GET['becaf'];
$familiarf=$_GET['familiarf'];
$otrosf=$_GET['otrosf'];
$cuota_ef=$_GET['cuota_ef'];
$escolarf=$_GET['escolarf'];
$apellidof=$_GET['apellidof'];
$escolaridad_al=$_GET['escolaridad_al'];
$nivel_a=$_GET['nivel_a'];
$curp=$_GET['curp'];
$altaN=$_GET['altaN'];

$mes_pt=$_GET['mes_pt'];

$nombre_factura=$_GET['nombre_factura'];
$rfc=$_GET['rfc'];
$curp_alumno=$_GET['curp_alumno'];
$calle=$_GET['calle'];
$num_ext=$_GET['num_ext'];
$num_int=$_GET['num_int'];
$codigo=$_GET['codigo'];
$correo_electronico=$_GET['correo_electronico'];
$alta=$_GET['alta'];
$todo_cp=$_GET['todo_cp'];
$ciclo_e=$_GET['ciclo_e'];
$id_taller=$_GET['id_taller'];
$cuenta_temp=$_GET['cuenta_temp'];

$doctos=$_GET['doctos'];
$contrato=$_GET['contrato'];
$reglamento=$_GET['reglamento'];

$id_ec=$_GET['id_ec'];
$importe_ec=$_GET['importe_ec'];
$abono_ec=$_GET['abono_ec'];
$registros=$_GET['registros'];
$cuenta1=$_GET['cuenta1'];

$pap_inicio=$_GET['pap_inicio'];
$pap_fin=$_GET['pap_fin'];
$ingreso=$_GET['ingreso'];
$monto=$_GET['monto'];
$ceant=$_GET['ceant'];
$fecha_trans=$_GET['fecha_trans'];

$aut_taller_sex=$_GET['aut_taller_sex'];
$aut_imagen_video=$_GET['aut_imagen_video'];
$aut_transporte_hospital=$_GET['aut_transporte_hospital'];
$aut_google=$_GET['aut_google'];

$nombre_padre=$_GET['nombre_padre'];
$nombre_madre=$_GET['nombre_madre'];
$correo_e_m=$_GET['correo_e_m'];
$correo_e_p=$_GET['correo_e_p'];


echo " <input type=\"hidden\" name=\"id_ec\" value=\"".$id_ec."\">";
echo " <input type=\"hidden\" name=\"importe_ec\" value=\"".$importe_ec."\">";
echo " <input type=\"hidden\" name=\"abono_ec\" value=\"".$abono_ec."\">";
echo " <input type=\"hidden\" name=\"registros\" value=\"".$registros."\">";
echo " <input type=\"hidden\" name=\"cuenta1\" value=\"".$cuenta1."\">";

//---------------------------------------------------------

echo " <input type=\"hidden\" name=\"fecha_dia\" value=\"".$fecha_dia."\">";
echo " <input type=\"hidden\" name=\"fecha_mes\" value=\"".$fecha_mes."\">";
echo " <input type=\"hidden\" name=\"fecha_ako\" value=\"".$fecha_ako."\">";
echo " <input type=\"hidden\" name=\"forma_pMA\" value=\"".$forma_pMA."\">";
echo " <input type=\"hidden\" name=\"numero_dMA\" value=\"".$numero_dMA."\">";
echo " <input type=\"hidden\" name=\"instituMA\" value=\"".$instituMA."\">";

echo " <input type=\"hidden\" name=\"id_cap\" value=\"".$id_cap."\">";
echo " <input type=\"hidden\" name=\"paso\" value=\"".$paso."\">";
echo " <input type=\"hidden\" name=\"id_a\" value=\"".$id_a."\">";
echo " <input type=\"hidden\" name=\"escolaridad\" value=\"".$escolaridad."\">";
echo " <input type=\"hidden\" name=\"precio\" value=\"".$precio."\">";
echo " <input type=\"hidden\" name=\"importe_pagado\" value=\"".$importe_pagado."\">";
echo " <input type=\"hidden\" name=\"editar\" value=\"".$editar."\">";
echo " <input type=\"hidden\" name=\"id_roc\" value=\"".$id_roc."\">";
echo " <input type=\"hidden\" name=\"id_oc\" value=\"".$id_oc."\">";
echo " <input type=\"hidden\" name=\"cuenta\" value=\"".$cuenta."\">";
echo " <input type=\"hidden\" name=\"forma_p\" value=\"".$forma_p."\">";
echo " <input type=\"hidden\" name=\"numero_d\" value=\"".$numero_d."\">";
echo " <input type=\"hidden\" name=\"nota\" value=\"".$nota."\">";
echo " <input type=\"hidden\" name=\"tipo_reg\" value=\"".$tipo_reg."\">";
echo " <input type=\"hidden\" name=\"grado\" value=\"".$grado."\">";
echo " <input type=\"hidden\" name=\"hijo\" value=\"".$hijo."\">";
echo " <input type=\"hidden\" name=\"bloque\" value=\"".$bloque."\">";
echo " <input type=\"hidden\" name=\"id_rd\" value=\"".$id_rd."\">";
echo " <input type=\"hidden\" name=\"debe\" value=\"".$debe."\">";
echo " <input type=\"hidden\" name=\"ciclo_escolarD\" value=\"".$ciclo_escolarD."\">";
echo " <input type=\"hidden\" name=\"cuo_cua\" value=\"".$cuo_cua."\">";
echo " <input type=\"hidden\" name=\"mes_hoyPCE\" value=\"".$mes_hoyPCE."\">";
echo " <input type=\"hidden\" name=\"varCE\" value=\"".$varCE."\">";
echo " <input type=\"hidden\" name=\"ciclo_escolarANA\" value=\"".$ciclo_escolarANA."\">";
echo " <input type=\"hidden\" name=\"ciclo_escolarACT\" value=\"".$ciclo_escolarACT."\">";
echo " <input type=\"hidden\" name=\"pagoANA\" value=\"".$pagoANA."\">";
echo " <input type=\"hidden\" name=\"otros_c\" value=\"".$otros_c."\">";
echo " <input type=\"hidden\" name=\"referencia\" value=\"".$referencia."\">";
echo " <input type=\"hidden\" name=\"mes\" value=\"".$mes."\">";
echo " <input type=\"hidden\" name=\"diaHOY\" value=\"".$diaHOY."\">";
echo " <input type=\"hidden\" name=\"institu\" value=\"".$institu."\">";
echo " <input type=\"hidden\" name=\"pago_en\" value=\"".$pago_en."\">";
echo " <input type=\"hidden\" name=\"cuota\" value=\"".$cuota."\">";
echo " <input type=\"hidden\" name=\"porciento\" value=\"".$porciento."\">";
echo " <input type=\"hidden\" name=\"id_rp\" value=\"".$id_rp."\">";
echo " <input type=\"hidden\" name=\"importeMA\" value=\"".$importeMA."\">";
echo " <input type=\"hidden\" name=\"importe_para_informacion\" value=\"".$importe_para_informacion."\">";
echo " <input type=\"hidden\" name=\"tipo_p\" value=\"".$tipo_p."\">";
echo " <input type=\"hidden\" name=\"inscripcion\" value=\"".$inscripcion."\">";
echo " <input type=\"hidden\" name=\"ako_semestre\" value=\"".$ako_semestre."\">";
echo " <input type=\"hidden\" name=\"id_taller\" value=\"".$id_taller."\">";
echo " <input type=\"hidden\" name=\"pago_de\" value=\"".$pago_de."\">";
echo " <input type=\"hidden\" name=\"importe\" value=\"".$importe."\">";
echo " <input type=\"hidden\" name=\"id_mes\" value=\"".$id_mes."\">";
echo " <input type=\"hidden\" name=\"mes_pt\" value=\"".$mes_pt."\">";

echo " <input type=\"hidden\" name=\"nombre_factura\" value=\"".$id_mesnombre_factura."\">";
echo " <input type=\"hidden\" name=\"rfc\" value=\"".$rfc."\">";
echo " <input type=\"hidden\" name=\"curp_alumno\" value=\"".$curp_alumno."\">";
echo " <input type=\"hidden\" name=\"correo_electronico\" value=\"".$correo_electronico."\">";
echo " <input type=\"hidden\" name=\"calle\" value=\"".$calle."\">";
echo " <input type=\"hidden\" name=\"num_ext\" value=\"".$num_ext."\">";
echo " <input type=\"hidden\" name=\"num_int\" value=\"".$num_int."\">";
echo " <input type=\"hidden\" name=\"codigo\" value=\"".$codigo."\">";
echo " <input type=\"hidden\" name=\"alta\" value=\"".$alta."\">";
echo " <input type=\"hidden\" name=\"pago_complementario\" value=\"".$pago_complementario."\">";
echo " <input type=\"hidden\" name=\"maximo_mes_pagoNC\" value=\"".$maximo_mes_pagoNC."\">";
echo " <input type=\"hidden\" name=\"cuotaNC\" value=\"".$cuotaNC."\">";
echo " <input type=\"hidden\" name=\"importe_total\" value=\"".$importe_total."\">";
echo " <input type=\"hidden\" name=\"resto\" value=\"".$resto."\">";
echo " <input type=\"hidden\" name=\"cuota_or\" value=\"".$cuota_or."\">";
echo " <input type=\"hidden\" name=\"importe_comparar\" value=\"".$importe_comparar."\">";
echo " <input type=\"hidden\" name=\"completo\" value=\"".$completo."\">";
echo " <input type=\"hidden\" name=\"id_taller\" value=\"".$id_taller."\">";

echo " <input type=\"hidden\" name=\"cuenta_temp\" value=\"".$cuenta_temp."\">";

echo " <input type=\"hidden\" name=\"doctos\" value=\"".$doctos."\">";
echo " <input type=\"hidden\" name=\"contrato\" value=\"".$contrato."\">";
echo " <input type=\"hidden\" name=\"reglamento\" value=\"".$reglamento."\">";
echo " <input type=\"hidden\" name=\"fecha_registro_pago\" value=\"".$fecha_registro_pago."\">";

echo " <input type=\"hidden\" name=\"pap_inicio\" value=\"".$pap_inicio."\">";
echo " <input type=\"hidden\" name=\"pap_fin\" value=\"".$pap_fin."\">";
echo " <input type=\"hidden\" name=\"ceant\" value=\"".$ceant."\">";
echo " <input type=\"hidden\" name=\"fecha_trans\" value=\"".$fecha_trans."\">";

echo " <input type=\"hidden\" name=\"aut_taller_sex\" value=\"".$aut_taller_sex."\">";
echo " <input type=\"hidden\" name=\"aut_imagen_video\" value=\"".$aut_imagen_video."\">";
echo " <input type=\"hidden\" name=\"aut_transporte_hospital\" value=\"".$aut_transporte_hospital."\">";
echo " <input type=\"hidden\" name=\"aut_google\" value=\"".$aut_google."\">";

$importeMA=$_GET['importeMA'];
$importe_para_informacion=$_GET['importe_para_informacion'];

  $tablenameA="alumnos";
  $tablenameOC="otras_cuotas";
  $tablenameE="escolaridad";
  $tablename1="cuentas";
  $tablename2="bancos";
  $tablename3="mesesc";
  $tablename3c="mesesc1";
  $tablenameTP="tipo_pago";
  $tablenameCA="cat_autores";
  $tablenameCED="cat_editoriales";
  $tablenameCL="cat_libros";
  $tablenamePOC="pagos_otras_cuotas";
  $tablenamePOCD="pagos_otras_cuotas_desglose";
  $tablenameRD="registro_diario";
  $tablenameROC="relacion_otras_cuotas";
  $tablenameCCAM="control_cambios";
  $tablenameFD="facturacion_datos";
  $tablenameG="grado";
  $tablenameAT="alumnos_talleres";
  $tablenameDO="documentos";
  $tablenameECC="estados_de_cuenta_c";
  $tablenamePAP="pap";

  //echo "cea $ciclo_escolarANA";
  if($ciclo_escolarANA=="")
  {
   $tablenameES="escuela";
   $sqlqueryES = "SELECT
   $tablenameES.ciclo_escolar,
   $tablenameES.anterior_ce,
   $tablenameES.proximo_ce,
   $tablenameES.nombre_escuela
   FROM $tablenameES
   ";
   $resES=mysqli_query($conexion, $sqlqueryES) or die('Error: '.mysqli_error($conexion)."<BR>QueryES: $sqlqueryES");

    while($rowES = mysqli_fetch_array($resES))
    {
    $ciclo_escolarANA = $rowES["ciclo_escolar"];
    $ciclo_escolarACTUAL = $rowES["ciclo_escolar"];
    $anterior_ce = $rowES["anterior_ce"];
    $proximo_ce = $rowES["proximo_ce"];
    $nombre_escuela = $rowES["nombre_escuela"];
    }
  }
  else
  {
    $ciclo_escolarANA=$ciclo_escolarANA;
  }

  if($ciclo_escolarANA=="2018-2019")
  {
    $ciclo_escolarC="2018_2019";
  }
  elseif($ciclo_escolarANA=="2019-2020")
  {
    $ciclo_escolarC="2019_2020";
  }
  elseif($ciclo_escolarANA=="2020-2021")
  {
    $ciclo_escolarC="2020_2021";
  }
  elseif($ciclo_escolarANA=="2021-2022")
  {
    $ciclo_escolarC="2021_2022";
  }
  elseif($ciclo_escolarANA=="2022-2023")
  {
    $ciclo_escolarC="2022_2023";
  }
  elseif($ciclo_escolarANA=="2023-2024")
  {
    $ciclo_escolarC="2023_2024";
  }
  elseif($ciclo_escolarANA=="2024-2025")
  {
    $ciclo_escolarC="2024_2025";
  }
  elseif($ciclo_escolarANA=="2025-2026")
  {
    $ciclo_escolarC="2025_2026";
  }
  elseif($ciclo_escolarANA=="2026-2027")
  {
    $ciclo_escolarC="2026_2027";
  }
  elseif($ciclo_escolarANA=="2027-2028")
  {
    $ciclo_escolarC="2027_2028";
  }
  elseif($ciclo_escolarANA=="2028-2029")
  {
    $ciclo_escolarC="2028_2029";
  }
  elseif($ciclo_escolarANA=="2029-2030")
  {
    $ciclo_escolarC="2029_2030";
  }

  //echo "$ciclo_escolarANA==$ciclo_escolarACTUAL ";
  

  if($ceant=="" or $ceant==0)
  {
  $tablenameA="alumnos";
  }  
  elseif($ceant==1)
  {
  $tablenameA="alumnos_" . $ciclo_escolarC;  
  }

  //echo "$tablenameA";

  $tablenameC="cuotas_$ciclo_escolarC";
  $tablenameRP="registro_pagos";
  $tablenamePM="pagos_men";
  $tablename6="inscripciones";
  $tablenameCE="cuentas_escolaridad";
  $tablenameAT="alumnos_talleres";
  $tablenameT="talleres";
  $tablenameRPT="registro_pagos_talleres";
  $tablenameM="meses_ako";
  $tablenameCP="cat_codigo_p";
  $tablenameDF="facturacion_datos";

  if($paso==1101)
  {
     if($pagoANA==4)   // cuotas_cuardernos 1=cuotas, 4 Cuota Familiar, 5 PAP
     {
       $paso=1;  //Cuota familiar
     }
     elseif($pagoANA==1)
     {
       $paso=4;   //Cuotas anuales y cuadernos
     }
     elseif($pagoANA==5)
     {
       $paso=8;    //PAP
     }
     elseif($pagoANA==1000)
     {
       $paso=6;   //Estados de cuenta
     }
     elseif($pagoANA==9)
     {
       $paso=9;   //Colegiaturas
     }
     elseif($pagoANA==10)
     {
       $paso=10;  //Insc. Total
       $tipo_insc=1;
     }
     elseif($pagoANA==11)
     {
       $paso=10;  //Insc. Parcial
       $tipo_insc=2;
     }
     elseif($pagoANA==12)
     {
       $paso=12; //talleres
     }
     elseif($pagoANA==14)
     {
       $paso=14; //Actualiza para cobro colegiaturas
     }
     elseif($pagoANA==15)
     {
       $paso=15; //Actualiza para facturación
     }
     elseif($pagoANA==16)
     {
       $paso=16; //Actualiza para no identificados
     }
     elseif($pagoANA==17)
     {
       $paso=17; //Registro y edición datos alumnos
     }
     elseif($pagoANA==18)
     {
       $paso=18; //Documentación
     }
     elseif($pagoANA==21)
     {
       $paso=21; //Registro PAP
     }
     //paso==1100
  }

  
     $fecha_cap=date("Y-m-d h:i:s");
     $fecha1=date("Y-m-d");
     $ako=date("Y");

  if($paso==20)
  {
   $sqlqueryA = "SELECT
               $tablenameA.escolaridad as area,
               $tablenameA.grado
               FROM $tablenameA
               where
               $tablenameA.id=".$id_a."
               ";
               $queryresultA=mysqli_query($conexion, $sqlqueryA) or die('Error: '.mysqli_error($conexion)."<BR>QueryA: $sqlqueryA");
               while($row = mysqli_fetch_array($queryresultA))
               {
               $area = $row["area"];
               }

               $id_c1=6;

               $num_area=strlen($area);
               if($num_area==1)
               {
               $area="0$area";
               }
               elseif($num_area==2)
               {
               $area="$area";
               }

               $num_num=strlen($id_a);
               if($num_num==1)
               {
                $id_alumno="000$id_a";
               }
               elseif($num_num==2)
               {
                $id_alumno="00$id_a";
               }
               elseif($num_num==3)
               {
                $id_alumno="0$id_a";
               }
               elseif($num_num==4)
               {
                $id_alumno="$id_a";
               }

               $codigo="107";
               $codigo.="$area";
               $codigo.="$id_alumno";

               if($numero_d=="")
               {
                $numero_d=0;
               }

                   if($nota=="")
                   {
                         $sqlqueryMn = "SELECT
                         max($tablenameRD.id) as id_nota
                         FROM $tablenameRD
                         where
                         $tablenameRD.nota>0
                         ";
                         $queryresultMn=mysqli_query($conexion, $sqlqueryMn) or die('Error: '.mysqli_error($conexion)."<BR>QueryMn: $sqlqueryMID");
                         while($row = mysqli_fetch_array($queryresultMn))
                         {
                         $id_nota = $row["id_nota"];
                         }

                         $sqlquerySn = "SELECT
                         $tablenameRD.nota
                         FROM $tablenameRD
                         where
                         $tablenameRD.id='$id_nota'
                         ";
                         $queryresultSn=mysqli_query($conexion, $sqlquerySn) or die('Error: '.mysqli_error($conexion)."<BR>QuerySn: $sqlquerySn");
                         while($row = mysqli_fetch_array($queryresultSn))
                         {
                         $nota = $row["nota"];
                         }

                         if($nota>0)
                         {
                         $nota=$nota + 1;
                         }
                         else
                         {
                           $nota=1;
                         }
                         echo " <input type=\"hidden\" name=\"nota\" value=\"".$nota."\">";
                    }

                    if($pagoANA==5)
                    {
                     $id_oc=1;
                    }

                     $saldoROC=$precio-$importe_pagado;

      $graba2="insert into $tablenameROC (id, id_alumno, ciclo_escolar, id_concepto, precio, importe_pagado, saldo, forzoso, cuotas_libros, codigo, nota)
                                  values (Null, $id_a, '$ciclo_escolarANA', $id_oc, '$precio', '$importe_pagado', $saldoROC, '0', 4, '$codigo', $nota)";

            if (!mysqli_query($conexion, $graba2)) {
            echo "Hay un error al grabar la información, el error ya fue reportado, favor de intentar mas tarde... <br>";
            $error= 'LónEA: ' . __LINE__ . ' <BR>ARCHIVO: ' . __FILE__ . " <BR> 'MySQL dice: " . mysqli_error($conexion);
            echo "$error<br>";
            exit;
            }
            else
            {
            $sqlqueryMID = "SELECT
                         max($tablenameRD.id) as id_cta
                         FROM $tablenameRD
                         where
                         $tablenameRD.cuenta='$cuenta'
                         ";
                         $queryresultMID=mysqli_query($conexion, $sqlqueryMID) or die('Error: '.mysqli_error($conexion)."<BR>QueryMID: $sqlqueryMID");
                         while($row = mysqli_fetch_array($queryresultMID))
                         {
                         $id_cta = $row["id_cta"];
                         }

                         $sqlquerySAL = "SELECT
                         $tablenameRD.saldo
                         FROM $tablenameRD
                         where
                         $tablenameRD.id='$id_cta'
                         ";
                         $queryresultSAL=mysqli_query($conexion, $sqlquerySAL) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL: $sqlquerySAL");
                         while($row = mysqli_fetch_array($queryresultSAL))
                         {
                         $saldo = $row["saldo"];
                         }

                         $saldo1=$saldo + $importe_pagado;

             $mes_pago=0;
             if($pagoANA==4)
             {
             $id_cc="770"; //Cuota familiar
             }
             elseif($pagoANA==5)
             {
             $id_cc="1030";  //PAP

            $sqlqueryMID1 = "SELECT
                         max($tablenameRD.mes_pago) as mes_maximo_pago
                         FROM $tablenameRD
                         where
                         $tablenameRD.cob_pag=$id_a and
                         $tablenameRD.colegiatura=1030
                         ";
                         $queryresultMID1=mysqli_query($conexion, $sqlqueryMID1) or die('Error: '.mysqli_error($conexion)."<BR>QueryMID1: $sqlqueryMID1");
                         while($row = mysqli_fetch_array($queryresultMID1))
                         {
                         $mes_maximo_pago = $row["mes_maximo_pago"];
                         }

                         if($mes_maximo_pago==0 or $mes_maximo_pago=="")
                         {
                            $mes_pago=1;
                         }
                         else
                         {
                            $mes_pago=$mes_maximo_pago + 1;
                         }
             }


             $observ="Id del catalogo de otras cuotas $id_oc";

            $consulta1="insert into $tablenameRD (id,                                debe,                 saldo,    tipo, colegiatura,      otro_concepto,    cuenta,     fecha,    cob_pag,   documento,     ako,   importe_total,  id_cap,   fecha_cap, concepto1, area, codigo, nota, ciclo_escolar, id_cc, observaciones, mes_pago)
                                                      values (NULL,       $importe_pagado, $saldo1,   $forma_p,              $id_cc,     '$concepto',  '$cuenta', '$fecha1',     $id_a, '$numero_d',  '$ako',  $importe_pagado, $id_cap, '$fecha_cap', $id_c1, $area, '$codigo', $nota, '$ciclo_escolarANA', $id_cc, '$observ', $mes_pago)";
                         if (!mysqli_query($conexion, $consulta1)) {
                           echo "Hay un error al grabar la información, el error ya fue reportado, favor de intentar mas tarde... <br>";
                           $error= 'LónEA: ' . __LINE__ . ' <BR>ARCHIVO: ' . __FILE__ . " <BR> 'MySQL dice: " . mysqli_error($conexion) . $consulta1;
                           echo "$error<br>";

                                   $para      = 'blas.araiza@hotmail.com';
                                   $asunto    = 'Error en Esculeas';
                                   $mensaje   = 'Error en el : '. "\r\n" .
                                   $mensaje   = $consulta1 . "\r\n" .
                                   $mensaje   = $error ;
                                   $cabeceras = 'From: Sistemas loencuentro.com.mx <sistemas@loencuentro.com.mx>' . "\r\n"
                                   ;
                                   mail($para, $asunto, $mensaje, $cabeceras);
                                   exit;
                           }
            }

   
            if($id_ec>0 and $registros>0)
            {
              echo "entro a eCC<br>";
                                      $sqlquerySAL1 = "SELECT
                                         max($tablenameRD.id) as id_mrd
                                         FROM $tablenameRD
                                         ";
                                         $queryresultSAL1=mysqli_query($conexion, $sqlquerySAL1) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL1: $sqlquerySAL1");
                                         while($row = mysqli_fetch_array($queryresultSAL1))
                                         {
                                         $id_mrd = $row["id_mrd"];
                                         }
                                  //actualiza y pone el número de id de el estado de cuenta para conciliar el registro en la tabla de registro diario        
                                  $consulta1="update $tablenameRD set id_conc=$id_ec where id=$id_mrd";
                                  if (!mysqli_query($conexion, $consulta1)) {
                                    echo "Error en la consulta1: $consulta1 <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 

                                  $sqlquerySAL1 = "SELECT
                                  $tablenameECC.id_rd
                                  FROM $tablenameECC
                                  where
                                  $tablenameECC.id=$id_ec
                                  ";
                                  $queryresultSAL1=mysqli_query($conexion, $sqlquerySAL1) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL1: $sqlquerySAL1");
                                  while($row = mysqli_fetch_array($queryresultSAL1))
                                  {
                                  $id_rd = $row["id_rd"];
                                  } 

                                if($id_rd=="" or $id_rd==0)  
                                {
                                  $consulta1A="update $tablenameECC set id_rd=$id_mrd where id=$id_ec";
                                  if (!mysqli_query($conexion, $consulta1A)) {
                                    echo "Error en la consulta1A: $consulta1A <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 
                                }      
                              
                              if($id_rd>0 and $registros==2)  {
                               $sqlquerySAL2 = "SELECT
                                $tablenameECC.id_rd1
                                FROM $tablenameECC
                                where
                                $tablenameECC.id=$id_ec
                                ";
                                $queryresultSAL2=mysqli_query($conexion, $sqlquerySAL2) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL2: $sqlquerySAL2");
                                while($row = mysqli_fetch_array($queryresultSAL2))
                                {
                                $id_rd1 = $row["id_rd1"];
                                } 

                              if($id_rd1=="" or $id_rd1==0)  
                              {
                                $consulta1A="update $tablenameECC set id_rd1=$id_mrd where id=$id_ec";
                                if (!mysqli_query($conexion, $consulta1A)) {
                                  echo "Error en la consulta1A: $consulta1A <br>";
                                  echo "MySQL dice: ".mysqli_error($conexion);
                                  exit;
                                } 
                              }    
                            }

                            if($id_rd1>0 and $registros==2)
                            {
                              $sqlquerySAL3 = "SELECT
                              $tablenameECC.id_rd2
                              FROM $tablenameECC
                              where
                              $tablenameECC.id=$id_ec
                              ";
                              $queryresultSAL3=mysqli_query($conexion, $sqlquerySAL3) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL3: $sqlquerySAL3");
                              while($row = mysqli_fetch_array($queryresultSAL3))
                              {
                              $id_rd2 = $row["id_rd2"];
                              } 

                            if($id_rd2=="" or $id_rd2==0)  
                            {
                              $consulta1A="update $tablenameECC set id_rd2=$id_mrd where id=$id_ec";
                              if (!mysqli_query($conexion, $consulta1A)) {
                                echo "Error en la consulta1A: $consulta1A <br>";
                                echo "MySQL dice: ".mysqli_error($conexion);
                                exit;
                              } 
                            }      
                            }

                            if($registros==2)
                            {
   
                              $abono_ec=$abono_ec-$importe_pagado;
                              echo " <input type=\"hidden\" name=\"abono_ec\" value=\"".$abono_ec."\">";
                            }
                            else{
                              $id_ec="";
                              $importe_ec="";
                              $abono_ec="";
                              $registros="";
                            }

                            if($abono_ec==0)
                            {
                              $id_ec="";
                              $importe_ec="";
                              $abono_ec="";
                              $registros="";
                            }
            }



       $paso=3;
  }

  if($paso==30)
  {
      $consulta10="delete from $tablenameROC where id=$id_roc";
                         if (!mysqli_query($conexion, $consulta10)) {
                           echo "Hay un error al grabar la información, el error ya fue reportado, favor de intentar mas tarde... <br>";
                           $error= 'LónEA: ' . __LINE__ . ' <BR>ARCHIVO: ' . __FILE__ . " <BR> 'MySQL dice: " . mysqli_error($conexion) . $consulta10;
                           echo "$error<br>";

                                   $para      = 'blas.araiza@giocosa.edu.mx';
                                   $asunto    = 'Error en Escuelas';
                                   $mensaje   = 'Error en el : '. "\r\n" .
                                   $mensaje   = $consulta1 . "\r\n" .
                                   $mensaje   = $error ;
                                   $cabeceras = 'From: Sistemas loencuentro.com.mx <sistemas@loencuentro.com.mx>' . "\r\n"
                                   ;
                                   mail($para, $asunto, $mensaje, $cabeceras);
                                   exit;
                           }
      $paso=3;
  }
  if($paso==31)
  {
     $graba2="delete from $tablenameROC where nota=$nota and id_alumno='$id_a'";

            if (!mysqli_query($conexion, $graba2)) {
            echo "Hay un error al grabar la información, el error ya fue reportado, favor de intentar mas tarde... <br>";
            $error= 'LónEA: ' . __LINE__ . ' <BR>ARCHIVO: ' . __FILE__ . " <BR> 'MySQL dice: " . mysqli_error($conexion);
            echo "$error<br>";
            exit;
            }
            else
            {
               echo "Los registros han sido borrados...<br>";
            }
            $paso=6;
  }

  if($paso==50)
  {
   $sqlqueryA = "SELECT
               $tablenameA.escolaridad as area,
               $tablenameA.grado
               FROM $tablenameA
               where
               $tablenameA.id=".$id_a."
               ";
               $queryresultA=mysqli_query($conexion, $sqlqueryA) or die('Error: '.mysqli_error($conexion)."<BR>QueryA: $sqlqueryA");
                         while($row = mysqli_fetch_array($queryresultA))
                         {
                         $saldo = $row["area"];
                         }

               $id_c1=2;

               $mes_hoy=date("m");

               if($numero_d=="")
               {
                $numero_d=0;
               }

                   if($nota=="")
                   {
                         $sqlqueryMn = "SELECT
                         max($tablenameRD.id) as id_nota
                         FROM $tablenameRD
                         where
                         $tablenameRD.nota>0
                         ";
                         $queryresultMn=mysqli_query($conexion, $sqlqueryMn) or die('Error: '.mysqli_error($conexion)."<BR>QueryMn: $sqlqueryMID");
                         while($row = mysqli_fetch_array($queryresultMn))
                         {
                         $id_nota = $row["id_nota"];
                         }

                         $sqlquerySn = "SELECT
                         $tablenameRD.nota
                         FROM $tablenameRD
                         where
                         $tablenameRD.id='$id_nota'
                         ";
                         $queryresultSn=mysqli_query($conexion, $sqlquerySn) or die('Error: '.mysqli_error($conexion)."<BR>QuerySn: $sqlquerySn");
                         while($row = mysqli_fetch_array($queryresultSn))
                         {
                         $nota = $row["nota"];
                         }

                         if($nota>0)
                         {
                         $nota=$nota + 1;
                         }
                         else
                         {
                           $nota=1;
                         }
                         echo " <input type=\"hidden\" name=\"nota\" value=\"".$nota."\">";
                    }

                    $cuenta_pro=strlen($id_oc);
                    if($cuenta_pro==1)
                    {
                      $id_concepto="00$id_oc";
                    }
                    elseif($cuenta_pro==2)
                    {
                      $id_concepto="0$id_oc";
                    }
                    elseif($cuenta_pro==3)
                    {
                      $id_concepto="$id_oc";
                    }

                    if($escolaridad==1)
                    {
                     $escolaridad=1;
                    }
                    elseif($escolaridad==2)
                    {
                      $escolaridad=2;
                    }
                    elseif($escolaridad==3)
                    {
                     $escolaridad=3;
                    }
                    elseif($escolaridad==4)
                    {
                     $escolaridad=4;
                    }
                    elseif($escolaridad==7)
                    {
                     $escolaridad=5;
                    }

                    $escolaridad_cod="0";
                    $escolaridad_cod.="$escolaridad";

                    $codigo="107";
                    $codigo.="$escolaridad_cod";
                    $codigo.="$id_concepto";


                     $saldoROC=$precio-$importe_pagado;

      $graba2="insert into $tablenameROC (id, id_alumno, ciclo_escolar, id_concepto, precio, importe_pagado, saldo, forzoso, cuotas_libros, codigo, nota)
                                  values (Null, $id_a, '$ciclo_escolarANA', $id_oc, '$precio', '$importe_pagado', $saldoROC, '0', 1, '$codigo', $nota)";

            if (!mysqli_query($conexion, $graba2)) {
            echo "Hay un error al grabar la información, el error ya fue reportado, favor de intentar mas tarde... <br>";
            $error= 'LónEA: ' . __LINE__ . ' <BR>ARCHIVO: ' . __FILE__ . " <BR> 'MySQL dice: " . mysqli_error($conexion);
            echo "$error<br>";
            exit;
            }



       $paso=3;
  }

  if($paso==60)
  {
               $id_c1=7;
               $mes_hoy=date("m");

         if($mes_hoy>=3 and $mes_hoy<=7)

                    $cuenta_pro=strlen($id_a);
                    if($cuenta_pro==1)
                    {
                      $id_concepto="000";
                      $id_concepto.="$id_a";
                    }
                    elseif($cuenta_pro==2)
                    {
                      $id_concepto="00";
                      $id_concepto="$id_a";
                    }
                    elseif($cuenta_pro==3)
                    {
                      $id_concepto="0";
                      $id_concepto="$id_a";
                    }
                    elseif($cuenta_pro==4)
                    {
                      $id_concepto="$id_a";
                    }

                    if($escolaridad==1)
                    {
                     $escolaridad=1;
                    }
                    elseif($escolaridad==2)
                    {
                     $escolaridad=2;
                    }
                    elseif($escolaridad==3)
                    {
                     $escolaridad=3;
                    }
                    elseif($escolaridad==4)
                    {
                     $escolaridad=4;
                    }
                    elseif($escolaridad==7)
                    {
                     $escolaridad=5;
                    }
                    $area=$escolaridad;
                    $escolaridad_cod="0";
                    $escolaridad_cod.="$escolaridad";

                    $codigo="107";
                    $codigo.="$escolaridad_cod";
                    $codigo.="$id_concepto";


               if($numero_d=="")
               {
                $numero_d=0;
               }

               $sqlquery6h1 = "SELECT
                   sum($tablenameROC.importe_pagado) as importe_pagadot
                   FROM $tablenameROC
                   left join $tablenameOC on $tablenameROC.id_concepto=$tablenameOC.id
                   where
                   $tablenameROC.nota=$nota
                   ";
                   $queryresult6h1=mysqli_query($conexion, $sqlquery6h1) or die('Error: '.mysqli_error($conexion)."<BR>Query6h1: $sqlquery6h1");
                         while($row = mysqli_fetch_array($queryresult6h1))
                         {
                         $importe_pagadot = $row["importe_pagadot"];
                         }


            $sqlqueryMID = "SELECT
                         max($tablenameRD.id) as id_cta
                         FROM $tablenameRD
                         where
                         $tablenameRD.cuenta='$cuenta'
                         ";
                         $queryresultMID=mysqli_query($conexion, $sqlqueryMID) or die('Error: '.mysqli_error($conexion)."<BR>QueryMID: $sqlqueryMID");
                         while($row = mysqli_fetch_array($queryresultMID))
                         {
                         $id_cta = $row["id_cta"];
                         }

                         $sqlquerySAL = "SELECT
                         $tablenameRD.saldo
                         FROM $tablenameRD
                         where
                         $tablenameRD.id='$id_cta'
                         ";
                         $queryresultSAL=mysqli_query($conexion, $sqlquerySAL) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL: $sqlquerySAL");
                         while($row = mysqli_fetch_array($queryresultSAL))
                         {
                         $saldo = $row["saldo"];
                         }

                         $saldo1=$saldo + $importe_pagadot;


            $consulta1="insert into $tablenameRD (id,            debe,   saldo,     tipo, colegiatura,      otro_concepto,    cuenta,     fecha,    cob_pag,   documento,     ako,   importe_total,  id_cap,   fecha_cap, concepto1, area, codigo, nota, ciclo_escolar)
                                                      values (NULL,       $importe_pagadot, $saldo1, $forma_p,   $id_c1,     '$id_c1',  '$cuenta', '$fecha1',     $id_a, '$numero_d',  '$ako',  $importe_pagadot, $id_cap, '$fecha_cap', $id_c1, $area, '$codigo', $nota, '$ciclo_escolarANA')";
                         if (!mysqli_query($conexion, $consulta1)) {
                           echo "Hay un error al grabar la información, el error ya fue reportado, favor de intentar mas tarde... <br>";
                           $error= 'LónEA: ' . __LINE__ . ' <BR>ARCHIVO: ' . __FILE__ . " <BR> 'MySQL dice: " . mysqli_error($conexion) . $consulta1;
                           echo "$error<br>";

                                   $para      = 'bdaraiza99@hotmail.com';
                                   $asunto    = 'Error en ESculeas';
                                   $mensaje   = 'Error en el : '. "\r\n" .
                                   $mensaje   = $consulta1 . "\r\n" .
                                   $mensaje   = $error ;
                                   $cabeceras = 'From: Sistemas loencuentro.com.mx <sistemas@loencuentro.com.mx>' . "\r\n"
                                   ;
                                   mail($para, $asunto, $mensaje, $cabeceras);
                                   exit;
                           }

                           $paso=6;
                           $ce=1;

  }

  if($paso==61)
  {
                $motivo =  $_COOKIE["variable"];
                $_COOKIE["variable"]="";

                if($motivo!="")
                {
                     if($mes==1)
                     {
                     $mes_g="agosto";
                     }
                     elseif($mes==2)
                     {
                     $mes_g="sept";
                     }
                     elseif($mes==3)
                     {
                     $mes_g="oct";
                     }
                     elseif($mes==4)
                     {
                     $mes_g="nov";
                     }
                     elseif($mes==5)
                     {
                     $mes_g="dic";
                     }
                     elseif($mes==6)
                     {
                     $mes_g="ene";
                     }
                     elseif($mes==7)
                     {
                     $mes_g="feb";
                     }
                     elseif($mes==8)
                     {
                     $mes_g="mar";
                     }
                     elseif($mes==9)
                     {
                     $mes_g="abril";
                     }
                     elseif($mes==10)
                     {
                     $mes_g="mayo";
                     }
                     elseif($mes==11)
                     {
                     $mes_g="junio";
                     }
                     elseif($mes==12)
                     {
                     $mes_g="insc";
                     }
                     elseif($mes==13)
                     {
                     $mes_g="insc1";
                     }
                     elseif($mes==14)
                     {
                     $mes_g="insc2";
                     }
                     elseif($mes==15)
                     {
                     $mes_g="insc3";
                     }
                     elseif($mes==16)
                     {
                     $mes_g="anual";
                     }

                   if($mes<=11 or $mes==16)
                   {

                     $sqlquery210a = "SELECT
                                      $tablenamePM.anual, $tablenamePM.agosto, $tablenamePM.sept, $tablenamePM.oct, $tablenamePM.nov, $tablenamePM.dic, $tablenamePM.ene,
                                      $tablenamePM.feb, $tablenamePM.mar, $tablenamePM.abril, $tablenamePM.mayo, $tablenamePM.junio
                                      FROM $tablenamePM
                                      where
                                      $tablenamePM.id_alum=".$id_a." and $tablenamePM.ciclo_escolar='".$ciclo_escolarANA."'
                                      ";
                                      $res210a=mysqli_query($conexion, $sqlquery210a) or die('Error: '.mysqli_error($conexion)."<BR>Query210a: $sqlquery210a");
                                      while($row1 = mysqli_fetch_array($res210a))
                                      {
                                      $anual = $row1["anual"];
                                      $agosto = $row1["agosto"];
                                      $sept = $row1["sept"];
                                      $oct = $row1["oct"];
                                      $nov = $row1["nov"];
                                      $dic = $row1["dic"];
                                      $ene = $row1["ene"];
                                      $feb = $row1["feb"];
                                      $mar = $row1["mar"];
                                      $abril = $row1["abril"];
                                      $mayo = $row1["mayo"];
                                      $junio = $row1["junio"];
                                      }

                                      if($mes_g=="anual"){ $quitar=$anual - $debe; }
                                      if($mes_g=="agosto"){ $quitar=$agosto - $debe; }
                                      if($mes_g=="sept"){ $quitar=$sept - $debe; }
                                      if($mes_g=="sept"){ $quitar=$sept - $debe; }
                                      if($mes_g=="oct"){ $quitar=$oct - $debe; }
                                      if($mes_g=="nov"){ $quitar=$nov - $debe; }
                                      if($mes_g=="dic"){ $quitar=$dic - $debe; }
                                      if($mes_g=="ene"){ $quitar=$ene - $debe; }
                                      if($mes_g=="feb"){ $quitar=$feb - $debe; }
                                      if($mes_g=="mar"){ $quitar=$mar - $debe; }
                                      if($mes_g=="abril"){ $quitar=$abril - $debe; }
                                      if($mes_g=="mayo"){ $quitar=$mayo - $debe; }
                                      if($mes_g=="junio"){ $quitar=$junio - $debe; }

                                      $mes_rg="r_$mes_g";

                                      if($quitar=="") {
                                      $quitar=0;  }

                     $consulta="update $tablenamePM set $mes_g=$quitar, $mes_rg=0 where referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA' ";
                     if (!mysqli_query($conexion, $consulta)) {
                       echo "Error en la consulta: $consulta <br>";
                       echo "MySQL dice: ".mysqli_error($conexion);
                       exit;
                     }
                     else
                     {
                                                  $sqlquerySAL1 = "SELECT
                                                  $tablenamePM.id as id_pm
                                                  FROM $tablenamePM
                                                  where
                                                  $tablenamePM.referencia='$referencia' and
                                                  $tablenamePM.ciclo_escolar='$ciclo_escolarANA'
                                                  ";
                                                  $queryresultSAL1=mysqli_query($conexion, $sqlquerySAL1) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL1: $sqlquerySAL1");
                                                  while($row = mysqli_fetch_array($queryresultSAL1))
                                                  {
                                                  $id_pm = $row["id_pm"];
                                                  }

                     }
                   }
                   else
                   {
                     $consulta="update $tablename6 set $mes_g=0 where referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA' ";
                     if (!mysqli_query($conexion, $consulta)) {
                       echo "Error en la consulta: $consulta <br>";
                       echo "MySQL dice: ".mysqli_error($conexion);
                       exit;
                     }
                     else
                     {
                                             $sqlquerySAL1 = "SELECT
                                                  $tablename6.id as id_in
                                                  FROM $tablename6
                                                  where
                                                  $tablename6.referencia='$referencia' and
                                                  $tablename6.ciclo_escolar='$ciclo_escolarANA'
                                                  ";
                                                  $queryresultSAL1=mysqli_query($conexion, $sqlquerySAL1) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL1: $sqlquerySAL1");
                                                  while($row = mysqli_fetch_array($queryresultSAL1))
                                                  {
                                                  $id_in = $row["id_in"];
                                                  }

                     }
                   }


                                         $sqlqueryDP = "SELECT
                                         $tablenameRD.debe,
                                         $tablenameRD.cuenta as cuenta_b,
                                         $tablenameRD.cob_pag,
                                         $tablenameRD.id as id_rd
                                         FROM $tablenameRD
                                         where
                                         $tablenameRD.id_reg_pagos=$id_rp
                                         ";
                                         $queryresultDP=mysqli_query($conexion, $sqlqueryDP) or die('Error: '.mysqli_error($conexion)."<BR>QueryDP-B: $sqlqueryDP");
                                         while($row = mysqli_fetch_array($queryresultDP))
                                         {
                                         $debe = $row["debe"];
                                         $cuenta_b = $row["cuenta_b"];
                                         $cob_pag = $row["cob_pag"];
                                         $id_rd = $row["id_rd"];
                                         }


                                         $sqlqueryMID = "SELECT
                                         max($tablenameRD.id) as id_cta
                                         FROM $tablenameRD
                                         where
                                         $tablenameRD.cuenta='$cuenta_b'
                                         ";
                                         $queryresultMID=mysqli_query($conexion, $sqlqueryMID) or die('Error: '.mysqli_error($conexion)."<BR>QueryMID: $sqlqueryMID");
                                         while($row = mysqli_fetch_array($queryresultMID))
                                         {
                                         $id_cta = $row["id_cta"];
                                         }

                                         $sqlquerySAL = "SELECT
                                         $tablenameRD.saldo
                                         FROM $tablenameRD
                                         where
                                         $tablenameRD.id='$id_cta'
                                         ";
                                         $queryresultSAL=mysqli_query($conexion, $sqlquerySAL) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL: $sqlquerySAL");
                                         while($row = mysqli_fetch_array($queryresultSAL))
                                         {
                                         $saldo = $row["saldo"];
                                         }

                                         $saldo1=$saldo - $debe;
                                         $obs="$motivo. Registro: $id_rd";
                                         //grabo en registro_diario
                                         $fecha_cap1=date('Y-m-d h:i:s');
                                         $fecha1=date('Y-m-d');
                                         $consulta1="insert into $tablenameRD (id, haber, saldo, tipo, colegiatura, mes_pago, ciclo_escolar, cuenta, fecha, cob_pag, documento, observaciones, id_reg_pagos, id_cap, fecha_cap, solicita_factura)
                                                                      values (NULL, $debe, $saldo1, 100, 3, $mes, '$ciclo_escolar', '$cuenta_b', '$fecha1', $cob_pag, '0', '$obs', $id_rp, $id_cap, '$fecha_cap1', 0)";
                                         if (!mysqli_query($conexion, $consulta1)) {
                                           echo "Error en la consulta1: $consulta1 <br>";
                                           echo "MySQL dice: ".mysqli_error($conexion);
                                           exit;
                                         } 
                                         else
                                         {
                                          $motivo="";
                                          $obs="";

                                          $consulta1a="update $tablenameRD set tipo=100 where id=$id_rd";
                                                             if (!mysqli_query($conexion, $consulta1a)) {
                                                               echo "Error en la consulta1a: $consulta1a <br>";
                                                               echo "MySQL dice: ".mysqli_error($conexion);
                                                               exit;
                                                             }
                                                             else
                                                             {
                                                               $consultaCCAM="insert $tablenameCCAM (id, id_registro, modulo, cambio, id_cap)
                                                                                            values (Null, $id_rd, 'registro_diario paso30', 'Ingressa el registro para restar el importe cancelado y cambia el Status a 100 por cancelación del registro', $id_cap)";
                                                                if (!mysqli_query($conexion, $consultaCCAM)) {
                                                                  echo "Error en la consultaCCAM: $consultaCCAM <br>";
                                                                  echo "MySQL dice: ".mysqli_error($conexion);
                                                                  exit;
                                                                }
                                                             }
                                         }

                     $consulta1="update $tablenameRP set id_alumno=0, referencia='', forma_p=0, institucion=0, pago_en=0, mes=0, cuota=0 where id=$id_rp";      //referencia='$referencia' and ciclo_escolar='$ciclo_e' and mes=$mes
                     if (!mysqli_query($conexion, $consulta1)) {
                       echo "Error en la consulta1: $consulta1 <br>";
                       echo "MySQL dice: ".mysqli_error($conexion);
                       exit;
                     }
                     else
                     {

                     }
                     $paso=6;
                  }
                  else
                  {
                    $paso=6;
                  }
  }

  if($paso==62)
  {
         $consulta1="update $tablenameRP set completo=1 where id=$id_rp";      //referencia='$referencia' and ciclo_escolar='$ciclo_e' and mes=$mes
                     if (!mysqli_query($conexion, $consulta1)) {
                       echo "Error en la consulta1: $consulta1 <br>";
                       echo "MySQL dice: ".mysqli_error($conexion);
                       exit;
                     }
                     $paso=6;
  }

  if($paso==70)
  {
   $sqlqueryA = "SELECT
               $tablenameA.escolaridad,
               $tablenameA.grado
               FROM $tablenameA
               where
               $tablenameA.id=".$id_a."
               ";
               $queryresultA=mysqli_query($conexion, $sqlqueryA) or die('Error: '.mysqli_error($conexion)."<BR>QueryA: $sqlqueryA");
                         while($row = mysqli_fetch_array($queryresultA))
                         {
                         $escolaridad = $row["escolaridad"];
                         $grado = $row["grado"];
                         }

               $id_c1=2;

               $mes_hoy=date("m");

               if($numero_d=="")
               {
                $numero_d=0;
               }

                   if($nota=="")
                   {
                         $sqlqueryMn = "SELECT
                         max($tablenameRD.id) as id_nota
                         FROM $tablenameRD
                         where
                         $tablenameRD.nota>0
                         ";
                         $queryresultMn=mysqli_query($conexion, $sqlqueryMn) or die('Error: '.mysqli_error($conexion)."<BR>QueryMn: $sqlqueryMID");
                         while($row = mysqli_fetch_array($queryresultMn))
                         {
                         $id_nota = $row["id_nota"];
                         }

                         $sqlquerySn = "SELECT
                         $tablenameRD.nota
                         FROM $tablenameRD
                         where
                         $tablenameRD.id='$id_nota'
                         ";
                         $queryresultSn=mysqli_query($conexion, $sqlquerySn) or die('Error: '.mysqli_error($conexion)."<BR>QuerySn: $sqlquerySn");
                         while($row = mysqli_fetch_array($queryresultSn))
                         {
                         $nota = $row["nota"];
                         }

                         if($nota>0)
                         {
                         $nota=$nota + 1;
                         }
                         else
                         {
                           $nota=1;
                         }
                         echo " <input type=\"hidden\" name=\"nota\" value=\"".$nota."\">";
                    }

                    $cuenta_pro=strlen($id_oc);
                    if($cuenta_pro==1)
                    {
                      $id_concepto="00$id_oc";
                    }
                    elseif($cuenta_pro==2)
                    {
                      $id_concepto="0$id_oc";
                    }
                    elseif($cuenta_pro==3)
                    {
                      $id_concepto="$id_oc";
                    }



         if($varCE==2)
         {
               if($escolaridad==3)
               {
                  if($grado==6)
                  {
                   $escolaridad=4;
                   $grado=1;
                  }
                  elseif($grado>=1 and $grado<=5)
                  {
                   $escolaridadl="Primaria";
                   $grado=$grado + 1;
                  }
               }
               elseif($escolaridad==4)
               {
                  if($grado==3)
                  {
                   $escolaridad=7;
                   $grado=1;
                  }
                  elseif($grado>=1 and $grado<=2)
                  {
                   $escolaridadl="Secundaria";
                   $grado=$grado + 1;
                  }
               }
               elseif($escolaridad==2)
               {
                   $escolaridad=3;
                   $grado=1;
               }
               elseif($escolaridad==1)
               {
                   if($grado<=2)
                   {
                   $grado=$grado + 1;
                   }
                   elseif($grado==3)
                   {
                   $escolaridad=2;
                   $grado=1;
                   }
               }
               elseif($escolaridad==0)
               {
                   $escolaridad=1;
                   $grado=1;
               }
               elseif($escolaridad==7)
               {
                  $escolaridad=7;
                  $grado=$grado + 1;
               }

          }

      $sqlquery6xx = "SELECT
                   $tablenameOC.id as id_concepto,
                   $tablenameOC.concepto as titulo,
                   $tablenameOC.importe,
                   $tablenameOC.grado,
                   $tablenameOC.ciclo_escolar,
                   $tablenameOC.cuotas_cuadernos as cuotas_cuadernosOC,
                   if($tablenameOC.escolaridad=1, ' Preescolar' , if($tablenameOC.escolaridad=2, ' Preescolar' , if($tablenameOC.escolaridad=6, ' Preescolar' , if($tablenameOC.escolaridad=3, ' Primaria' , if($tablenameOC.escolaridad=4, ' Secuandaria' , if($tablenameOC.escolaridad=7, ' Preparatoria' , if($tablenameOC.escolaridad=0, ' Toda Escuela' , ' '))))))) as escolaridad,
                   if($tablenameOC.grupo=0, ' Ambos', if($tablenameOC.grupo=1, ' A', if($tablenameOC.grupo=2, ' B', if($tablenameOC.grupo=3, ' C', '')))) as grupo
                   FROM $tablenameOC
                   where
                   $tablenameOC.ciclo_escolar='$ciclo_escolarANA' and
                   $tablenameOC.tipo_pago!=8 and
                   ($tablenameOC.escolaridad=$escolaridad or $tablenameOC.escolaridad=0) and
                   ($tablenameOC.grado=$grado or $tablenameOC.grado=0) and
                   $tablenameOC.tipo_pago!=8 and
                   ($tablenameOC.cuotas_cuadernos=1 or $tablenameOC.cuotas_cuadernos=2) and
                   ($tablenameOC.id!=431 and $tablenameOC.id!=432 and $tablenameOC.id!=433 and $tablenameOC.id!=434 and $tablenameOC.id!=443)
                   order by $tablenameOC.escolaridad, $tablenameOC.concepto, $tablenameOC.grado
                   ";
                   $queryresult6xx=mysqli_query($conexion, $sqlquery6xx) or die('Error: '.mysqli_error($conexion)."<BR>Query6xx: $sqlquery6xx");
                   $filas=mysqli_num_rows($queryresult6xx);

            while ($filas>0)
            {

            while ($row=mysqli_fetch_array($queryresult6xx))
            {
                    $escolaridad_cod="0";
                    $escolaridad_cod.="$escolaridad";

                    $codigo="107";
                    $codigo.="$escolaridad_cod";
                    $codigo.=$row["id_concepto"];



                     $graba2="insert into $tablenameROC (id, id_alumno, ciclo_escolar, id_concepto, precio, importe_pagado, saldo, forzoso, cuotas_libros, codigo, nota)
                                           values (Null, $id_a, '$ciclo_escolarANA', ".$row["id_concepto"].", '".$row["importe"]."', '".$row["importe"]."', '0', '0', 4, '$codigo', $nota)";

                     if (!mysqli_query($conexion, $graba2)) {
                     echo "Hay un error al grabar la información, el error ya fue reportado, favor de intentar mas tarde... <br>";
                     $error= 'LónEA: ' . __LINE__ . ' <BR>ARCHIVO: ' . __FILE__ . " <BR> 'MySQL dice: " . mysqli_error($conexion);
                     echo "$error<br>";
                     exit;
                     }
                     else
                     {
                      $row["importe"]=0;
                     }

            }
            $filas=$filas - 1;
            }

       $paso=3;
  }


if($paso==80)
{
                         $sqlqueryMID = "SELECT
                         max($tablenameRD.id) as id_cta
                         FROM $tablenameRD
                         where
                         $tablenameRD.cuenta='$cuenta'
                         ";
                         $queryresultMID=mysqli_query($conexion, $sqlqueryMID) or die('Error: '.mysqli_error($conexion)."<BR>QueryMID: $sqlqueryMID");
                         while($row = mysqli_fetch_array($queryresultMID))
                         {
                         $id_cta = $row["id_cta"];
                         }

                         $sqlquerySAL = "SELECT
                         $tablenameRD.saldo
                         FROM $tablenameRD
                         where
                         $tablenameRD.id='$id_cta'
                         ";
                         $queryresultSAL=mysqli_query($conexion, $sqlquerySAL) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL: $sqlquerySAL");
                         while($row = mysqli_fetch_array($queryresultSAL))
                         {
                         $saldo = $row["saldo"];
                         }

                         $saldo1=$saldo - $debe;

                         $fecha1=date("Y-m-d");

                         $consulta1="insert into $tablenameRD (id,            haber,   saldo,     tipo, colegiatura,      otro_concepto,    cuenta,     fecha,    cob_pag,   documento,     ako, ciclo_escolar, mes_pago)
                                                      values (NULL,       $debe, $saldo1, 100,   0,     '0',  '$cuenta', '$fecha1',     $id_a, '0',  '0', '$ciclo_escolarANA', $mes_pago)";
                         if (!mysqli_query($conexion, $consulta1)) {
                           echo "Hay un error al grabar la información, el error ya fue reportado, favor de intentar mas tarde... <br>";
                           $error= 'LónEA: ' . __LINE__ . ' <BR>ARCHIVO: ' . __FILE__ . " <BR> 'MySQL dice: " . mysqli_error($conexion) . $consulta1;
                           echo "$error<br>";

                                   $para      = 'bdaraiza99@hotmail.com';
                                   $asunto    = 'Error en Escuelas';
                                   $mensaje   = 'Error en el : '. "\r\n" .
                                   $mensaje   = $consulta1 . "\r\n" .
                                   $mensaje   = $error ;
                                   $cabeceras = 'From: Sistemas loencuentro.com.mx <sistemas@loencuentro.com.mx>' . "\r\n"
                                   ;
                                   mail($para, $asunto, $mensaje, $cabeceras);
                                   exit;
                           }

                           $consulta1a="update $tablenameRD set tipo=100 where id=$id_rd";
                                             if (!mysqli_query($conexion, $consulta1a)) {
                                               echo "Error en la consulta1a: $consulta1a <br>";
                                               echo "MySQL dice: ".mysqli_error($conexion);
                                               exit;
                                             }
                                             else
                                             {

                                                $consultaCCAM="insert $tablenameCCAM (id, id_registro, modulo, cambio, id_cap)
                                                                            values (Null, $id_rd, 'E_cobro_otras_cuotas_codigo paso80', 'Se cambia tipo a 100 por cancelación en Registro Diario', $id_cap)";
                                                if (!mysqli_query($conexion, $consultaCCAM)) {
                                                  echo "Error en la consultaCCAM: $consultaCCAM <br>";
                                                  echo "MySQL dice: ".mysqli_error($conexion);
                                                  exit;
                                                }

                                             }


            $graba2="delete from $tablenameROC where nota=$nota and ciclo_escolar='$ciclo_escolarANA'";

            if (!mysqli_query($conexion, $graba2)) {
            echo "Hay un error al grabar la información, el error ya fue reportado, favor de intentar mas tarde... <br>";
            $error= 'LónEA: ' . __LINE__ . ' <BR>ARCHIVO: ' . __FILE__ . " <BR> 'MySQL dice: " . mysqli_error($conexion);
            echo "$error<br>";
            exit;
            }
            else
            {
              $consultaCCAM="insert $tablenameCCAM (id, id_registro, modulo, cambio, id_cap)
                                                                            values (Null, $id_rd, 'E_cobro_otras_cuotas_codigo paso80', 'Se borran los registros de la tabla relacion_otras_cuotas de la nota $nota', $id_cap)";
                                                if (!mysqli_query($conexion, $consultaCCAM)) {
                                                  echo "Error en la consultaCCAM: $consultaCCAM <br>";
                                                  echo "MySQL dice: ".mysqli_error($conexion);
                                                  exit;
                                                }

            }

            $paso=6;
}

if($paso==90)
{


   $fecha_dia=$_GET['fecha_dia'];
   $fecha_mes=$_GET['fecha_mes'];
   $fecha_ako=$_GET['fecha_ako'];
   
   $fecha_pago=$fecha_registro_pago;
       if($numero_d=="")
       {
        $numero_d="NULL";
       }

       if($institu=="")
       {
        $institucion=0;
       }
       elseif($institu!="")
       {
        $institucion=$institu;
       }

       if($solicita_factura=="")
       {
          $solicita_factura=0;
       }

            $completo1=$completo;

            $sqlquery5c = "SELECT
            $tablenameRP.id as id_reg,
            $tablenameRP.completo
            FROM $tablenameRP
            where
            $tablenameRP.id_alumno=".$id_a." and
            $tablenameRP.mes=$mes and
            $tablenameRP.pago_coleg=1 and
            $tablenameRP.ciclo_escolar='$ciclo_escolarANA'
            ";
            $queryresult5c=mysqli_query($conexion, $sqlquery5c) or die('Error: '.mysqli_error($conexion)."<BR>Query5c: $sqlquery5c");
            while($row = mysqli_fetch_array($queryresult5c))
            {
            $id_reg = $row["id_reg"];
            $completo = $row["completo"];
            }


            if($id_reg=="" or $completo==1)
            {

            if($completo1==0)
            {
             $completo=0;
            }

            $sqlquery2 = "SELECT
            $tablenamePM.id,
            $tablenamePM.id_alum,
            $tablenamePM.referencia
            FROM $tablenamePM
            where
            $tablenamePM.id_alum=".$id_a." and
            $tablenamePM.ciclo_escolar='".$ciclo_escolarANA."'
            ";
            $queryresult2=mysqli_query($conexion, $sqlquery2) or die('Error: '.mysqli_error($conexion)."<BR>Query2: $sqlquery2");
            $filas2=mysqli_num_rows($queryresult2);


            if($filas2==0)//si no esta registrado el alumno en pagos_men se da de alta el id del alumno y la referencia
            {
               $consulta="insert into $tablenamePM (id, id_alum, referencia, ciclo_escolar, id_cap)
                                       values (NULL, $id_al, '$referencia', '$ciclo_escolarANA', $id_cap)";
               if (!mysqli_query($conexion, $consulta)) {
                 echo "Error en la consulta: $consulta <br>";
                 echo "MySQL dice: ".mysqli_error($conexion);
                 exit;
               } 
            }

            $sqlquery2a = "SELECT
            $tablenamePM.id,
            $tablenamePM.id_alum,
            $tablenamePM.referencia,
            $tablenamePM.agosto,
            $tablenamePM.sept,
            $tablenamePM.oct,
            $tablenamePM.nov,
            $tablenamePM.dic,
            $tablenamePM.ene,
            $tablenamePM.feb,
            $tablenamePM.mar,
            $tablenamePM.abril,
            $tablenamePM.mayo,
            $tablenamePM.junio
            FROM $tablenamePM
            where
            $tablenamePM.id_alum=".$id_a." and
            $tablenamePM.ciclo_escolar='".$ciclo_escolarANA."'
            ";
            $queryresult2a=mysqli_query($conexion, $sqlquery2a) or die('Error: '.mysqli_error($conexion)."<BR>Query2a: $sqlquery2a");
            while($row = mysqli_fetch_array($queryresult2a))
            {
            $id = $row["id"];
            $id_alum = $row["id_alum"];
            $referencia = $row["referencia"];
            $agosto = $row["agosto"];
            $sept = $row["sept"];
            $oct = $row["oct"];
            $nov = $row["nov"];
            $dic = $row["dic"];
            $ene = $row["ene"];
            $feb = $row["feb"];
            $mar = $row["mar"];
            $abril = $row["abril"];
            $mayo = $row["mayo"];
            $junio = $row["junio"];
            }

                    if($mes_pt==2) //si se marca que el pago es anual
                    {
                     $mes=16;
                    }

                    if($mes<16)
                    {
                         if($mes==1){ $mes_nombre="agosto"; $mes_nombre_r="r_agosto"; }  elseif($mes==2){ $mes_nombre="sept"; $mes_nombre_r="r_sept"; } elseif($mes==3){ $mes_nombre="oct"; $mes_nombre_r="r_oct"; }  elseif($mes==4){ $mes_nombre="nov"; $mes_nombre_r="r_nov"; } elseif($mes==5){ $mes_nombre="dic"; $mes_nombre_r="r_dic"; }  elseif($mes==6){ $mes_nombre="ene"; $mes_nombre_r="r_ene"; }
                         elseif($mes==7){ $mes_nombre="feb"; $mes_nombre_r="r_feb"; } elseif($mes==8){ $mes_nombre="mar"; $mes_nombre_r="r_mar"; } elseif($mes==9){ $mes_nombre="abril"; $mes_nombre_r="r_abril"; } elseif($mes==10){ $mes_nombre="mayo"; $mes_nombre_r="r_mayo"; } elseif($mes==11){ $mes_nombre="junio"; $mes_nombre_r="r_junio"; }

                         $sqlqueryC = "SELECT
                         $tablenameC.id,
                         $tablenameC.escolaridad,
                         $tablenameC.primera_q,
                         $tablenameC.segunda_q,
                         $tablenameC.agosto_cuota,
                         $tablenameC.otros
                         FROM $tablenameC
                         where
                         $tablenameC.escolaridad=".$escolaridad."
                         ";
                         $resC=mysqli_query($conexion, $sqlqueryC) or die('Error: '.mysqli_error($conexion)."<BR>QueryC981: $sqlqueryC");
                         while($row = mysqli_fetch_array($resC))
                         {
                         $primera_q = $row["primera_q"];
                         $segunda_q = $row["segunda_q"];
                         $agosto_cuota = $row["agosto_cuota"];
                         $otros = $row["otros"];   //Total anual
                         }

                         if($mes==1)
                         {
                            $importe_a_registrar=$agosto_cuota;
                         }
                         elseif($mes>1 and $mes<=11)
                         {
                            if($diaHOY<11)
                            {
                            $importe_a_registrar=$primera_q;
                            }
                            elseif($diaHOY>=11)
                            {
                            $importe_a_registrar=$segunda_q;
                            }
                         }
                        
                         if($importeMA=="")
                         {
                            $importeMA=0;
                         }

                          if($pago_complementario==1)
                          {
                        
                              $cuotaCO=$cuota;
                              $cuota=$cuotaNC + $cuota;
                        
                          }

                         if($pago_complementario==1)
                         {
                         $consulta="update $tablenamePM set $mes_nombre=$cuota, id_cap=$id_cap where id_alum=".$id_a." and ciclo_escolar='".$ciclo_escolarANA."'";
                         }
                         else
                         {
                         $consulta="update $tablenamePM set $mes_nombre=$cuota, $mes_nombre_r=$importeMA, id_cap=$id_cap where id_alum=".$id_a." and ciclo_escolar='".$ciclo_escolarANA."'";
                         }
                                       if (!mysqli_query($conexion, $consulta)) {
                                         echo "Error en la consulta: $consulta <br>";
                                         echo "MySQL dice: ".mysqli_error($conexion);
                                         exit;
                                       } 
                                       else{
                                         if($pago_complementario==1)
                                         {
                                          //echo "cuota $cuotaCO<br>";
                                          $cuota=$cuotaCO;
                                         }
                                       }
                    }
                    elseif($mes==16)
                    {
                        $sqlquery210 = "SELECT
                        $tablenamePM.anual
                        FROM $tablenamePM
                        where
                        $tablenamePM.id_alum=".$id_a." and $tablenamePM.ciclo_escolar='".$ciclo_escolarANA."'
                        ";
                        $res210=mysqli_query($conexion, $sqlquery210) or die('Error: '.mysqli_error($conexion)."<BR>Query210: $sqlquery210");
                         while($row = mysqli_fetch_array($res210))
                         {
                         $anual = $row["anual"];
                         }

                        if($anual>0) //en el caso de que haya mas de un pago anual por ejemplo primero un pago por colegiaturas y posteriormente otro por cuota de terapia, por ejemplo.
                        {
                         $cuota2= $anual + $cuota;
                        }
                        elseif($anual==0)
                        {
                         $cuota2= $cuota;
                        }

                        
                        $consulta="update $tablenamePM set anual=$cuota2, id_cap=$id_cap where id_alum=".$id_a." and ciclo_escolar='".$ciclo_escolarANA."'";
                                  if (!mysqli_query($conexion, $consulta)) {
                                    echo "Error en la consulta: $consulta <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 

                    }

                    $sqlquery210 = "SELECT
                      $tablenamePM.id as id_pm
                      FROM $tablenamePM
                      where
                      $tablenamePM.id_alum=".$id_a." and $tablenamePM.ciclo_escolar='".$ciclo_escolarANA."'
                      ";
                      $res210=mysqli_query($conexion, $sqlquery210) or die('Error: '.mysqli_error($conexion)."<BR>Query210: $sqlquery210");
                      while($row = mysqli_fetch_array($res210))
                      {
                      $id_pm = $row["id_pm"];
                      }

                    $consultaCCAM="insert $tablenameCCAM (id, id_registro, modulo, cambio, id_cap)
                                                                            values (Null, $id_pm, 'pagos_men paso20', 'Actualiza la información del importe pagado ($cuota) para el mes $mes en la tabla pagos_men del alumno $id_alumno', $id_cap)";
                                                if (!mysqli_query($conexion, $consultaCCAM)) {
                                                  echo "Error en la consultaCCAM: $consultaCCAM <br>";
                                                  echo "MySQL dice: ".mysqli_error($conexion);
                                                  exit;
                                                }

                     //comprueba que no haya registro para que no se repita
                     $sqlqueryComp = "SELECT
                     $tablenameRP.id
                     FROM $tablenameRP
                     WHERE
                     $tablenameRP.id_alumno=$id_a and
                     $tablenameRP.referencia='$referencia' and
                     $tablenameRP.mes=$mes and
                     $tablenameRP.cuota=$cuota and
                     $tablenameRP.ciclo_escolar='$ciclo_escolarANA' and
                     $tablenameRP.completo=0
                     ";

                     $queryresultComp=mysqli_query($conexion, $sqlqueryComp) or die('Error: '.mysqli_error($conexion)."<BR>QueryComp: $sqlqueryComp");
                     $filas3=mysqli_num_rows($queryresultComp);

                     if($filas3>0 and $mes==16) //para el caso de pago anual divido o que se pague en tiempos diferentes las colegiaturas y las cuotas
                     {
                      $filas3=0;
                     }
                     $fechayhora=date("Ymdhis");
                     $firma_digital="$id_alumno#$referencia&$mes/$cuota($forma_p)$numero_d##$institucion&&$pago_en//$fecha_pago!$ciclo_escolarANA&$completo%%$fechayhora";
                     if($filas3==0)
                     {
                           if($id_rp50=="" or $id_rp50==0)
                           {
                                  $consulta="insert into $tablenameRP (id, id_alumno, referencia, mes, cuota, forma_p, numero_d, institucion, pago_en, fecha_pago, ciclo_escolar, completo, firma_digital, id_cap, solicita_factura, pago_coleg)
                                       values (NULL, $id_a, '$referencia', $mes, $cuota, $forma_p, '$numero_d', $institucion, $pago_en, '$fecha_pago', '$ciclo_escolarANA', '$completo', '$firma_digital', $id_cap, $solicita_factura, 1)";
                                  if (!mysqli_query($conexion, $consulta)) {
                                    echo "Error en la consulta: $consulta <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 
                                  else
                                  {
                                     if($importeMA>0) //meses atraso importe
                                     {
                                        if($numero_dMA==""){$numero_dMA=0;}
                                        if($instituMA==""){$instituMA=0;}
                                        $consulta="insert into $tablenameRP (id, id_alumno, referencia, mes, cuota, forma_p, numero_d, institucion, pago_en, fecha_pago, ciclo_escolar, completo, firma_digital, id_cap)
                                        values (NULL, $id_a, '$referencia', $mes, $importeMA, $forma_pMA, '$numero_dMA', $instituMA, $pago_en, '$fecha_pago', '$ciclo_escolarANA', 0, '$firma_digital', $id_cap)";
                                        if (!mysqli_query($conexion, $consulta)) {
                                          echo "Error en la consulta: $consulta <br>";
                                          echo "MySQL dice: ".mysqli_error($conexion);
                                          exit;
                                        } 
                                     }
                                  }
                            }
                            elseif($id_rp50>0)
                            {
                                  $consulta="update $tablenameRP set id_alumno=$id_a, referencia='$referencia', mes=$mes, completo=$completo where id=$id_rp50";
                                  if (!mysqli_query($conexion, $consulta)) {
                                    echo "Error en la consulta: $consulta <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 
                                  else
                                  {
                                    echo "Consulta: $consulta <br>";
                                  }
                            }


                                            if($forma_p==2 and ($escolaridad==1 or $escolaridad==2 or $escolaridad==3 or $escolaridad==4 or $escolaridad==6))
                                            {
                                              $cuenta_b=1;
                                            }
                                            elseif($forma_p==2 and $escolaridad==7)
                                            {
                                              $cuenta_b=17;
                                            }
                                            elseif($forma_p!=2 and ($escolaridad==1 or $escolaridad==2 or $escolaridad==3 or $escolaridad==4 or $escolaridad==6))
                                            {
                                              $cuenta_b=18;
                                            }
                                            elseif($forma_p!=2 and $escolaridad==7)
                                            {
                                              $cuenta_b=19;
                                            }


                                            $sqlqueryMID = "SELECT
                                            max($tablenameRD.id) as id_cta
                                            FROM $tablenameRD
                                            where
                                            $tablenameRD.cuenta='$cuenta_b'
                                            ";
                                            $queryresultMID=mysqli_query($conexion, $sqlqueryMID) or die('Error: '.mysqli_error($conexion)."<BR>QueryMID: $sqlqueryMID");
                                            while($row = mysqli_fetch_array($queryresultMID))
                                            {
                                            $id_cta = $row["id_cta"];
                                            }

                                            $sqlquerySAL = "SELECT
                                            $tablenameRD.saldo
                                            FROM $tablenameRD
                                            where
                                            $tablenameRD.id='$id_cta'
                                            ";
                                            $queryresultSAL=mysqli_query($conexion, $sqlquerySAL) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL: $sqlquerySAL");
                                            while($row = mysqli_fetch_array($queryresultSAL))
                                            {
                                            $saldo = $row["saldo"];
                                            }

                                            $saldo1=$saldo + $cuota;

                                       //Recargos-------------------------------------------------------------
                                       if($importeMA>0) //meses atraso
                                       {
                                           if($forma_pMA==2 and ($escolaridad==1 or $escolaridad==2 or $escolaridad==3 or $escolaridad==4 or $escolaridad==6))
                                            {
                                              $cuenta_bMA=1;
                                            }
                                            elseif($forma_pMA==2 and $escolaridad==7)
                                            {
                                              $cuenta_bMA=17;
                                            }
                                            elseif($forma_pMA!=2 and ($escolaridad==1 or $escolaridad==2 or $escolaridad==3 or $escolaridad==4 or $escolaridad==6))
                                            {
                                              $cuenta_bMA=4;
                                            }
                                            elseif($forma_pMA!=2 and $escolaridad==7)
                                            {
                                              $cuenta_bMA=5;
                                            }

                                            $sqlqueryMID = "SELECT
                                            max($tablenameRD.id) as id_ctaMA
                                            FROM $tablenameRD
                                            where
                                            $tablenameRD.cuenta='$cuenta_bMA'
                                            ";
                                            $queryresultMID=mysqli_query($conexion, $sqlqueryMID) or die('Error: '.mysqli_error($conexion)."<BR>QueryMID: $sqlqueryMID");

                                            while($row = mysqli_fetch_array($queryresultMID))
                                            {
                                            $id_ctaMA = $row["id_ctaMA"];
                                            }

                                            $sqlquerySAL = "SELECT
                                            $tablenameRD.saldo as saldoMA
                                            FROM $tablenameRD
                                            where
                                            $tablenameRD.id='$id_ctaMA'
                                            ";
                                            $queryresultSAL=mysqli_query($conexion, $sqlquerySAL) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL: $sqlquerySAL");
                                            while($row = mysqli_fetch_array($queryresultSAL))
                                            {
                                            $saldoMA = $row["saldoMA"];
                                            }
                                            if($importeMA=="")
                                            {
                                              $importeMA=0;
                                            }
                                            $saldo1=$saldo + $importeMA;
                                      }      
                                       //-----------------------------------------------------------------------------------------



                                  $fecha_cap1=date('Y-m-d h:i:s');
                                  
                                  $fecha1=$fecha_pago;

                                  if($cuenta_temp>0)
                                  {
                                    $cuenta_b=$cuenta_temp;
                                  }

                           if($id_rp50=="" or $id_rp50==0)
                           {
                                  $sqlqueryRP1 = "SELECT
                                            LAST_INSERT_ID() as ultimo_rp
                                            FROM $tablenameRP
                                            ";
                                            $queryresultRP1=mysqli_query($conexion, $sqlqueryRP1) or die('Error: '.mysqli_error($conexion)."<BR>QueryRP1: $sqlqueryRP1");

                                            while($row = mysqli_fetch_array($queryresultRP1))
                                            {
                                            $ultimo_rp = $row["ultimo_rp"];
                                            }
                                            //echo "Ultimo rp $ultimo_rp<br>";


                                  if($importeMA>0) //meses atraso
                                  {
                                  $consulta1="insert into $tablenameRD (id, debe, saldo, tipo, colegiatura,  mes_pago, cuenta, fecha, cob_pag, pago_en, documento, ciclo_escolar, id_reg_pagos, id_cap, fecha_cap, solicita_factura)
                                                               values (NULL, $cuota, $saldo1, $forma_p, 2, $mes, '$cuenta_b', '$fecha1', $id_a,  $pago_en, '$numero_d', '$ciclo_escolarANA', LAST_INSERT_ID() - 1, $id_cap, '$fecha_cap1', $solicita_factura)";
                                  }
                                  else
                                  {
                                  $consulta1="insert into $tablenameRD (id, debe, saldo, tipo, colegiatura,  mes_pago, cuenta, fecha, cob_pag, pago_en, documento, ciclo_escolar, id_reg_pagos, id_cap, fecha_cap, solicita_factura)
                                                               values (NULL, $cuota, $saldo1, $forma_p, 2, $mes, '$cuenta_b', '$fecha1', $id_a,  $pago_en, '$numero_d', '$ciclo_escolarANA', $ultimo_rp, $id_cap, '$fecha_cap1', $solicita_factura)";
                                  }
                                  if (!mysqli_query($conexion, $consulta1)) {
                                    echo "Error en la consulta1: $consulta1 <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 
                                  else
                                  {
                                      if($importeMA>0)
                                      {
                                         $sqlquerySAL = "SELECT
                                         $tablenameRD.id_reg_pagos
                                         FROM $tablenameRD
                                         where
                                         $tablenameRD.id=LAST_INSERT_ID()
                                         ";
                                         $queryresultSAL=mysqli_query($conexion, $sqlquerySAL) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL: $sqlquerySAL");
                                         while($row = mysqli_fetch_array($queryresultSAL))
                                         {
                                         $id_reg_pagos = $row["id_reg_pagos"];
                                         }
                                         $id_reg_pagos = $id_reg_pagos + 1;
                                         $consulta1="insert into $tablenameRD (id, debe, saldo, tipo, colegiatura,  mes_pago, cuenta, fecha, cob_pag, pago_en, documento, ciclo_escolar, id_reg_pagos, id_cap, fecha_cap)
                                                               values (NULL, $importeMA, $saldo1, $forma_pMA, 30, $mes, '$cuenta_bMA', '$fecha1', $id_a,  $pago_en, '$numero_dMA', '$ciclo_escolarANA', $id_reg_pagos, $id_cap, '$fecha_cap1')";
                                                               if (!mysqli_query($conexion, $consulta1)) {
                                                                 echo "Error en la consulta1: $consulta1 <br>";
                                                                 echo "MySQL dice: ".mysqli_error($conexion);
                                                                 exit;
                                                               } 
                                      }
                                  }
                           }
                           elseif($id_rp50>0)
                           {
                                  $consulta1="update $tablenameRD set mes_pago=$mes, cob_pag=$id_alumno where id_reg_pagos=$id_rp50";
                                  if (!mysqli_query($consulta1)) {
                                    echo "Error en la consulta1: $consulta1 <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 
                                  else
                                  {

                                  }
                           }

                     }
                     else
                     {
                      echo "<font color=red size=4>Esta Colegiatura ya ha sido registrada, favor de revisar.</font><br>";
                     }

            }
            else
            {
             echo "<font size=4 color=crimson>";
             echo "ESTE PAGO YA FUE REGISTRADO FAVOR DE REVISAR.......$id_alumno, $mes, $ciclo_escolarANA<br>";
             echo "<font>";
            }

            

            if($id_ec>0 and $registros>0)
            {
                                      $sqlquerySAL1 = "SELECT
                                         max($tablenameRD.id) as id_mrd
                                         FROM $tablenameRD
                                         ";
                                         $queryresultSAL1=mysqli_query($conexion, $sqlquerySAL1) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL1: $sqlquerySAL1");
                                         while($row = mysqli_fetch_array($queryresultSAL1))
                                         {
                                         $id_mrd = $row["id_mrd"];
                                         }
                                  //actualiza y pone el número de id de el estado de cuenta para conciliar el registro en la tabla de registro diario        
                                  $consulta1="update $tablenameRD set id_conc=$id_ec where id=$id_mrd";
                                  if (!mysqli_query($conexion, $consulta1)) {
                                    echo "Error en la consulta1: $consulta1 <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 

                                  $sqlquerySAL1 = "SELECT
                                  $tablenameECC.id_rd
                                  FROM $tablenameECC
                                  where
                                  $tablenameECC.id=$id_ec
                                  ";
                                  $queryresultSAL1=mysqli_query($conexion, $sqlquerySAL1) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL1: $sqlquerySAL1");
                                  while($row = mysqli_fetch_array($queryresultSAL1))
                                  {
                                  $id_rd = $row["id_rd"];
                                  } 

                                if($id_rd=="" or $id_rd==0)  
                                {
                                  $consulta1A="update $tablenameECC set id_rd=$id_mrd where id=$id_ec";
                                  if (!mysqli_query($conexion, $consulta1A)) {
                                    echo "Error en la consulta1A: $consulta1A <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 
                                }      
                              
                              if($id_rd>0 and $registros==2)  {
                               $sqlquerySAL2 = "SELECT
                                $tablenameECC.id_rd1
                                FROM $tablenameECC
                                where
                                $tablenameECC.id=$id_ec
                                ";
                                $queryresultSAL2=mysqli_query($conexion, $sqlquerySAL2) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL2: $sqlquerySAL2");
                                while($row = mysqli_fetch_array($queryresultSAL2))
                                {
                                $id_rd1 = $row["id_rd1"];
                                } 

                              if($id_rd1=="" or $id_rd1==0)  
                              {
                                $consulta1A="update $tablenameECC set id_rd1=$id_mrd where id=$id_ec";
                                if (!mysqli_query($conexion, $consulta1A)) {
                                  echo "Error en la consulta1A: $consulta1A <br>";
                                  echo "MySQL dice: ".mysqli_error($conexion);
                                  exit;
                                } 
                              }    
                            }

                            if($id_rd1>0 and $registros==2)
                            {
                              $sqlquerySAL3 = "SELECT
                              $tablenameECC.id_rd2
                              FROM $tablenameECC
                              where
                              $tablenameECC.id=$id_ec
                              ";
                              $queryresultSAL3=mysqli_query($conexion, $sqlquerySAL3) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL3: $sqlquerySAL3");
                              while($row = mysqli_fetch_array($queryresultSAL3))
                              {
                              $id_rd2 = $row["id_rd2"];
                              } 

                            if($id_rd2=="" or $id_rd2==0)  
                            {
                              $consulta1A="update $tablenameECC set id_rd2=$id_mrd where id=$id_ec";
                              if (!mysqli_query($conexion, $consulta1A)) {
                                echo "Error en la consulta1A: $consulta1A <br>";
                                echo "MySQL dice: ".mysqli_error($conexion);
                                exit;
                              } 
                            }      
                            }

                            if($registros==2)
                            {

                              $abono_ec=$abono_ec-$cuota;
                              echo " <input type=\"hidden\" name=\"abono_ec\" value=\"".$abono_ec."\">";
                            }
                            else{
                              $id_ec="";
                              $importe_ec="";
                              $abono_ec="";
                              $registros="";
                            }

                            if($abono_ec==0)
                            {
                              $id_ec="";
                              $importe_ec="";
                              $abono_ec="";
                              $registros="";
                            }
            }

            $mes="";
            $cuota="";
            $forma_p="";
            $numero_d="";
            $institucion="";
            $pago_en="";
            $fecha_pago="";
            $completo="";
            $firma_digital="";

            $paso=6;
}

if($paso==91)
{

        $numero_d="NULL";
        $institucion=0;

        $mes=100;
        $id_alumno=10000;
        $referencia="AAAAAA000";
        $fecha_pago="$fecha_ako-$fecha_mes-$fecha_dia";

                     $fechayhora=date("Ymdhis");
                     $firma_digital="$id_alumno#$referencia&$mes/$cuota($forma_p)$numero_d##$institucion&&$pago_en//$fecha1!$ciclo_escolar&$completo%%$fechayhora";

                                  $consulta="insert into $tablenameRP (id, id_alumno, referencia, mes, cuota, forma_p, numero_d, institucion, pago_en, fecha_pago, ciclo_escolar, completo, firma_digital, id_cap)
                                                              values (NULL, $id_alumno, '$referencia', $mes, $cuota, $forma_p, '$numero_d', $institucion, $pago_en, '$fecha_pago', '$ciclo_escolarANA', 0, '$firma_digital', $id_cap)";
                                  if (!mysqli_query($conexion, $consulta)) {
                                    echo "Error en la consulta: $consulta <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 
                                  else
                                  {
                                    //echo "Consulta: $consulta <br>";
                                    //echo "pago en1 $pago_en<br>";
                                  }


                                  $sqlqueryMID = "SELECT
                                  max($tablenameRD.id) as id_cta
                                  FROM $tablenameRD
                                  where
                                  $tablenameRD.cuenta='$cuenta_b'
                                  ";
                                  $queryresultMID=mysqli_query($conexion, $sqlqueryMID) or die('Error: '.mysqli_error($conexion)."<BR>QueryMID: $sqlqueryMID");
                                  while($row = mysqli_fetch_array($queryresultMID))
                                            {
                                            $id_cta = $row["id_cta"];
                                            }

                                  $sqlquerySAL = "SELECT
                                  $tablenameRD.saldo
                                  FROM $tablenameRD
                                  where
                                  $tablenameRD.id='$id_cta'
                                  ";
                                  $queryresultSAL=mysqli_query($conexion, $sqlquerySAL) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL: $sqlquerySAL");
                                  while($row = mysqli_fetch_array($queryresultSAL))
                                            {
                                            $saldo = $row["saldo"];
                                            }

                                  $saldo1=$saldo + $cuota;

                                  //grabo en registro_diario
                                  $fecha_cap1=date('Y-m-d h:i:s');

                                  $consulta1="insert into $tablenameRD (id, debe, saldo, tipo, colegiatura,  mes_pago, cuenta, fecha, cob_pag, pago_en, documento, ciclo_escolar, id_reg_pagos, id_cap, fecha_cap)
                                                               values (NULL, $cuota, $saldo1, $forma_p, 2, $mes, '$cuenta', '$fecha_pago', $id_alumno,  $pago_en, '$numero_d', '$ciclo_escolarANA', LAST_INSERT_ID(), $id_cap, '$fecha_cap1')";
                                  if (!mysqli_query($conexion, $consulta1)) {
                                    echo "Error en la consulta1: $consulta1 <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 
                                  else
                                  {
                                   //echo "Consulta1: $consulta1 <br>";
                                  }

            if($id_ec>0)
            {
                                      $sqlquerySAL1 = "SELECT
                                         max($tablenameRD.id) as id_mrd
                                         FROM $tablenameRD
                                         ";
                                         $queryresultSAL1=mysqli_query($conexion, $sqlquerySAL1) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL1: $sqlquerySAL1");
                                         while($row = mysqli_fetch_array($queryresultSAL1))
                                         {
                                         $id_mrd = $row["id_mrd"];
                                         }
                                  //actualiza y pone el número de id de el estado de cuenta para conciliar el registro en la tabla de registro diario        
                                  $consulta1="update $tablenameRD set id_conc=$id_ec where id=$id_mrd";
                                  if (!mysqli_query($conexion, $consulta1)) {
                                    echo "Error en la consulta1: $consulta1 <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 

                                  $sqlquerySAL1 = "SELECT
                                  $tablenameECC.id_rd
                                  FROM $tablenameECC
                                  where
                                  $tablenameECC.id=$id_ec
                                  ";
                                  $queryresultSAL1=mysqli_query($conexion, $sqlquerySAL1) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL1: $sqlquerySAL1");
                                  while($row = mysqli_fetch_array($queryresultSAL1))
                                  {
                                  $id_rd = $row["id_rd"];
                                  } 

                                if($id_rd=="" or $id_rd==0)  
                                {
                                  $consulta1A="update $tablenameECC set id_rd=$id_mrd where id=$id_ec";
                                  if (!mysqli_query($conexion, $consulta1A)) {
                                    echo "Error en la consulta1A: $consulta1A <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 
                                }      
                              
                              if($id_rd>0 and $registros==2)  {
                               $sqlquerySAL2 = "SELECT
                                $tablenameECC.id_rd1
                                FROM $tablenameECC
                                where
                                $tablenameECC.id=$id_ec
                                ";
                                $queryresultSAL2=mysqli_query($conexion, $sqlquerySAL2) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL2: $sqlquerySAL2");
                                while($row = mysqli_fetch_array($queryresultSAL2))
                                {
                                $id_rd1 = $row["id_rd1"];
                                } 

                              if($id_rd1=="" or $id_rd1==0)  
                              {
                                $consulta1A="update $tablenameECC set id_rd1=$id_mrd where id=$id_ec";
                                if (!mysqli_query($conexion, $consulta1A)) {
                                  echo "Error en la consulta1A: $consulta1A <br>";
                                  echo "MySQL dice: ".mysqli_error($conexion);
                                  exit;
                                } 
                              }    
                            }

                            if($id_rd1>0 and $registros==2)
                            {
                              $sqlquerySAL3 = "SELECT
                              $tablenameECC.id_rd2
                              FROM $tablenameECC
                              where
                              $tablenameECC.id=$id_ec
                              ";
                              $queryresultSAL3=mysqli_query($conexion, $sqlquerySAL3) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL3: $sqlquerySAL3");
                              while($row = mysqli_fetch_array($queryresultSAL3))
                              {
                              $id_rd2 = $row["id_rd2"];
                              } 

                            if($id_rd2=="" or $id_rd2==0)  
                            {
                              $consulta1A="update $tablenameECC set id_rd2=$id_mrd where id=$id_ec";
                              if (!mysqli_query($conexion, $consulta1A)) {
                                echo "Error en la consulta1A: $consulta1A <br>";
                                echo "MySQL dice: ".mysqli_error($conexion);
                                exit;
                              } 
                            }      
                            }

                            if($registros==2)
                            {

                              $abono_ec=$abono_ec-$cuota;
                              echo " <input type=\"hidden\" name=\"abono_ec\" value=\"".$abono_ec."\">";
                            }
                            else{
                              $id_ec="";
                              $importe_ec="";
                              $abono_ec="";
                              $registros="";
                            }

                            if($abono_ec==0)
                            {
                              $id_ec="";
                              $importe_ec="";
                              $abono_ec="";
                              $registros="";
                            }
            }                      


            $mes="";
            $cuota="";
            $forma_p="";
            $numero_d="";
            $institucion="";
            $pago_en="";
            $fecha_pago="";
            //$ciclo_escolar="";
            $completo="";
            $firma_digital="";

 $paso=6;
}

if($paso==100)
{
   $fecha_dia=$_GET['fecha_dia'];
   $fecha_mes=$_GET['fecha_mes'];
   $fecha_ako=$_GET['fecha_ako'];
   $fecha_pago="$fecha_ako-$fecha_mes-$fecha_dia";

           if($tipo_p==12)
           {
            $mes=12;
            $mes_nombre="insc";
           }
           elseif($tipo_p==13)
           {
            $mes=13;
            $mes_nombre="insc1";
            $r_mes_nombre="r_insc1";
           }
           elseif($tipo_p==14)
           {
             $mes=14;
             $mes_nombre="insc2";
             $r_mes_nombre="r_insc2";
           }
           elseif($tipo_p==15)
           {
             $mes=15;
             $mes_nombre="insc3";
             $r_mes_nombre="r_insc3";
           }


   $sqlquery5c = "SELECT
   $tablenameRP.id as id_reg
   FROM $tablenameRP
   where
   $tablenameRP.id_alumno=".$id_a." and
   $tablenameRP.mes=$mes and
   $tablenameRP.ciclo_escolar='$ciclo_escolarANA'
   ";
   $queryresult5c=mysqli_query($conexion, $sqlquery5c) or die('Error: '.mysqli_error($conexion)."<BR>Query5c: $sqlquery5c");
   while($row = mysqli_fetch_array($queryresult5c))
   {
   $id_reg = $row["id_reg"];
   }


   if($id_reg=="")
   {
   $sqlquery2 = "SELECT
   $tablename6.id,
   $tablename6.id_alum,
   $tablename6.referencia
   FROM $tablename6
   where
   $tablename6.id_alum=".$id_a." and
   $tablename6.ciclo_escolar='$ciclo_escolarANA'
   ";
   $queryresult2=mysqli_query($conexion, $sqlquery2) or die('Error: '.mysqli_error($conexion)."<BR>Query2: $sqlquery2");
   $filas2=mysqli_num_rows($queryresult2);


   if($filas2==0)//si no esta registrado el alumno en pagos_men se da de alta el id del alumno y la referencia
   {

      $consulta="insert into $tablename6 (id, id_alum, referencia, ciclo_escolar, id_cap)
                              values (NULL, $id_a, '$referencia', '$ciclo_escolarANA', $id_cap)";
                                     if (!mysqli_query($conexion, $consulta)) {
                                         echo "Error en la consulta: $consulta <br>";
                                         echo "MySQL dice: ".mysqli_error($conexion);
                                         exit;
                                        }
   }

          if($institu=="")
          {
             $institu=0;
          }
          if($numero_d=="")
          {
             $numero_d=0;
          }

          if($instituMA=="")
          {
             $instituMA=0;
          }
          if($numero_dMA=="")
          {
             $numero_dMA=0;
          }


         if($porciento>0)
         {
           $consulta="update $tablename6 set $mes_nombre=$cuota, $r_mes_nombre=$porciento, id_cap=$id_cap where id_alum=".$id_a." and ciclo_escolar='".$ciclo_escolarANA."'";
         }
         else
         {
           $consulta="update $tablename6 set $mes_nombre=$cuota, id_cap=$id_cap where id_alum=".$id_a." and ciclo_escolar='".$ciclo_escolarANA."'";
         }
                                       if (!mysqli_query($conexion, $consulta)) {
                                         echo "Error en la consulta: $consulta <br>";
                                         echo "MySQL dice: ".mysqli_error($conexion);
                                         exit;
                                       } 


           if($fecha_pago=="")
           {
           $fecha_pago=date("Y-m-d");
           }

           if($pago_en=="" or $pago_en==0)
           {
             $pago_en=2;
           }

            $consulta1="insert into $tablenameRP (id, id_alumno, referencia, mes, cuota, forma_p, numero_d, institucion, pago_en, fecha_pago, ciclo_escolar, id_cap)
                              values (NULL, $id_a, '$referencia', $mes, $cuota, $forma_p, '$numero_d', $institu, $pago_en, '$fecha_pago', '$ciclo_escolarANA', $id_cap)";

                         if (!mysqli_query($conexion, $consulta1)) {
                           echo "Error en la consulta1: $consulta1 <br>";
                           echo "MySQL dice: ".mysqli_error($conexion);
                           exit;
                         } 



            //grabo en registro diario
                         if($cuenta_b=="" or $cuenta_b==0)
                         {
                                            if($forma_p==2 and ($escolaridad==1 or $escolaridad==2 or $escolaridad==3 or $escolaridad==4 or $escolaridad==6))
                                            {
                                              $cuenta_b=1;
                                            }
                                            elseif($forma_p==2 and $escolaridad==7)
                                            {
                                              $cuenta_b=17;
                                            }
                                            elseif($forma_p!=2 and ($escolaridad==1 or $escolaridad==2 or $escolaridad==3 or $escolaridad==4 or $escolaridad==6))
                                            {
                                              $cuenta_b=18;
                                            }
                                            elseif($forma_p!=2 and $escolaridad==7)
                                            {
                                              $cuenta_b=19;
                                            }
                         }

                         $sqlqueryMID = "SELECT
                         max($tablenameRD.id) as id_cta
                         FROM $tablenameRD
                         where
                         $tablenameRD.cuenta='$cuenta_b'
                         ";
                         $queryresultMID=mysqli_query($conexion, $sqlqueryMID) or die('Error: '.mysqli_error($conexion)."<BR>QueryMID: $sqlqueryMID");
                         while($row = mysqli_fetch_array($queryresultMID))
                         {
                         $id_cta = $row["id_cta"];
                         }

                         $sqlquerySAL = "SELECT
                         $tablenameRD.saldo
                         FROM $tablenameRD
                         where
                         $tablenameRD.id='$id_cta'
                         ";
                         $queryresultSAL=mysqli_query($conexion, $sqlquerySAL) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL: $sqlquerySAL");
                         while($row = mysqli_fetch_array($queryresultSAL))
                         {
                         $saldo = $row["saldo"];
                         }

                         $saldo1=$saldo + $cuota;

                         if($inscripcion==" ")
                         {
                            $inscripcion=1;
                         }

                         $fecha1=$fecha_pago;
                         $fecha_cap1=date("Y-d-m");

                         $consulta1="insert into $tablenameRD (id, debe, saldo, tipo, colegiatura,  mes_pago, cuenta, fecha, cob_pag, documento, ciclo_escolar, id_reg_pagos, id_cap, fecha_cap, inscripcion)
                                                      values (NULL, $cuota, $saldo1, $forma_p, 2, $mes, '$cuenta_b', '$fecha1', $id_a, '$numero_d', '$ciclo_escolarANA', LAST_INSERT_ID(), $id_cap, '$fecha_cap1', '$inscripcion')";
                         if (!mysqli_query($conexion, $consulta1)) {
                           echo "Error en la consulta1: $consulta1 <br>";
                           echo "MySQL dice: ".mysqli_error($conexion);
                           exit;
                         } 
                         else
                         {
                          //echo "Consulta1: $consulta1 <br>";
                         }


                         //recargos----------------
                         if($porciento>0)
                         {

                                                      if($forma_pMA==2 and ($escolaridad==1 or $escolaridad==2 or $escolaridad==3 or $escolaridad==4 or $escolaridad==6))
                                                      {
                                                        $cuenta_bMA=1;
                                                      }
                                                      elseif($forma_pMA==2 and $escolaridad==7)
                                                      {
                                                        $cuenta_bMA=17;
                                                      }
                                                      elseif($forma_pMA!=2 and ($escolaridad==1 or $escolaridad==2 or $escolaridad==3 or $escolaridad==4 or $escolaridad==6))
                                                      {
                                                        $cuenta_bMA=4;
                                                      }
                                                      elseif($forma_pMA!=2 and $escolaridad==7)
                                                      {
                                                        $cuenta_bMA=5;
                                                      }


                                   $sqlqueryMID = "SELECT
                                   max($tablenameRD.id) as id_ctaMA
                                   FROM $tablenameRD
                                   where
                                   $tablenameRD.cuenta='$cuenta_bMA'
                                   ";
                                   $queryresultMID=mysqli_query($conexion, $sqlqueryMID) or die('Error: '.mysqli_error($conexion)."<BR>QueryMID: $sqlqueryMID");
                                   while($row = mysqli_fetch_array($queryresultMID))
                                   {
                                   $id_cta = $row["id_cta"];
                                   }

                                   $sqlquerySAL = "SELECT
                                   $tablenameRD.saldo as saldoMA
                                   FROM $tablenameRD
                                   where
                                   $tablenameRD.id='$id_ctaMA'
                                   ";
                                   $queryresultSAL=mysqli_query($conexion, $sqlquerySAL) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL: $sqlquerySAL");
                                   while($row = mysqli_fetch_array($queryresultSAL))
                                   {
                                   $saldo = $row["saldo"];
                                   }

                                   $saldo1MA=$saldo + $porciento;

                                   if($inscripcion==" ")
                                   {
                                      $inscripcionMA=1;
                                   }

                               $consulta1="insert into $tablenameRP (id, id_alumno, referencia, mes, cuota, forma_p, numero_d, institucion, pago_en, fecha_pago, ciclo_escolar, id_cap)
                                values (NULL, $id_a, '$referencia', $mes, $porciento, $forma_pMA, '$numero_dMA', $instituMA, $pago_en, '$fecha_pago', '$ciclo_escolarANA', $id_cap)";

                                if (!mysqli_query($conexion, $consulta1)) {
                                  echo "Error en la consulta1: $consulta1 <br>";
                                  echo "MySQL dice: ".mysqli_error($conexion);
                                  exit;
                                } 
                                else
                                {
                                    $consulta1="insert into $tablenameRD (id, debe, saldo, tipo, colegiatura,  mes_pago, cuenta, fecha, cob_pag, documento, ciclo_escolar, id_reg_pagos, id_cap, fecha_cap, inscripcion)
                                                      values (NULL, $porciento, $saldo1MA, $forma_pMA, 30, $mes, '$cuenta_bMA', '$fecha1', $id_a, '$numero_dMA', '$ciclo_escolarANA', LAST_INSERT_ID(), $id_cap, '$fecha_cap1', '$inscripcionMA')";
                                                      if (!mysqli_query($conexion, $consulta1)) {
                                                        echo "Error en la consulta1: $consulta1 <br>";
                                                        echo "MySQL dice: ".mysqli_error($conexion);
                                                        exit;
                                                      } 
                                }
                            }
                    //termina grabo en registro diario

            if($id_ec>0 and $registros>0)
            {
                                      $sqlquerySAL1 = "SELECT
                                         max($tablenameRD.id) as id_mrd
                                         FROM $tablenameRD
                                         ";
                                         $queryresultSAL1=mysqli_query($conexion, $sqlquerySAL1) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL1: $sqlquerySAL1");
                                         while($row = mysqli_fetch_array($queryresultSAL1))
                                         {
                                         $id_mrd = $row["id_mrd"];
                                         }
                                  //actualiza y pone el número de id de el estado de cuenta para conciliar el registro en la tabla de registro diario        
                                  $consulta1="update $tablenameRD set id_conc=$id_ec where id=$id_mrd";
                                  if (!mysqli_query($conexion, $consulta1)) {
                                    echo "Error en la consulta1: $consulta1 <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 

                                  $sqlquerySAL1 = "SELECT
                                  $tablenameECC.id_rd
                                  FROM $tablenameECC
                                  where
                                  $tablenameECC.id=$id_ec
                                  ";
                                  $queryresultSAL1=mysqli_query($conexion, $sqlquerySAL1) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL1: $sqlquerySAL1");
                                  while($row = mysqli_fetch_array($queryresultSAL1))
                                  {
                                  $id_rd = $row["id_rd"];
                                  } 

                                if($id_rd=="" or $id_rd==0)  
                                {
                                  $consulta1A="update $tablenameECC set id_rd=$id_mrd where id=$id_ec";
                                  if (!mysqli_query($conexion, $consulta1A)) {
                                    echo "Error en la consulta1A: $consulta1A <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 
                                }      
                              
                              if($id_rd>0 and $registros==2)  {
                               $sqlquerySAL2 = "SELECT
                                $tablenameECC.id_rd1
                                FROM $tablenameECC
                                where
                                $tablenameECC.id=$id_ec
                                ";
                                $queryresultSAL2=mysqli_query($conexion, $sqlquerySAL2) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL2: $sqlquerySAL2");
                                while($row = mysqli_fetch_array($queryresultSAL2))
                                {
                                $id_rd1 = $row["id_rd1"];
                                } 

                              if($id_rd1=="" or $id_rd1==0)  
                              {
                                $consulta1A="update $tablenameECC set id_rd1=$id_mrd where id=$id_ec";
                                if (!mysqli_query($conexion, $consulta1A)) {
                                  echo "Error en la consulta1A: $consulta1A <br>";
                                  echo "MySQL dice: ".mysqli_error($conexion);
                                  exit;
                                } 
                              }    
                            }

                            if($id_rd1>0 and $registros==2)
                            {
                              $sqlquerySAL3 = "SELECT
                              $tablenameECC.id_rd2
                              FROM $tablenameECC
                              where
                              $tablenameECC.id=$id_ec
                              ";
                              $queryresultSAL3=mysqli_query($conexion, $sqlquerySAL3) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL3: $sqlquerySAL3");
                              while($row = mysqli_fetch_array($queryresultSAL3))
                              {
                              $id_rd2 = $row["id_rd2"];
                              } 

                            if($id_rd2=="" or $id_rd2==0)  
                            {
                              $consulta1A="update $tablenameECC set id_rd2=$id_mrd where id=$id_ec";
                              if (!mysqli_query($conexion, $consulta1A)) {
                                echo "Error en la consulta1A: $consulta1A <br>";
                                echo "MySQL dice: ".mysqli_error($conexion);
                                exit;
                              } 
                            }      
                            }

                            if($porciento>0)
                            {
                              $cuota=$porciento;
                            }

                            if($registros==2)
                            {
                              //echo "abono $abono_ec- cuota $cuota   ";
                              $abono_ec=$abono_ec-$cuota;
                              echo " <input type=\"hidden\" name=\"abono_ec\" value=\"".$abono_ec."\">";
                            }
                            else{
                              $id_ec="";
                              $importe_ec="";
                              $abono_ec="";
                              $registros="";
                            }

                            if($abono_ec==0)
                            {
                              $id_ec="";
                              $importe_ec="";
                              $abono_ec="";
                              $registros="";
                            }
            }

            $consulta="update $tablenameA set alta=0 where id=".$id_a." ";
         
                                       if (!mysqli_query($conexion, $consulta)) {
                                         echo "Error en la consulta: $consulta <br>";
                                         echo "MySQL dice: ".mysqli_error($conexion);
                                         exit;
                                       } 
   }
   else
   {
    echo "<font size=4 color=crimson>";
    echo "ESTE PAGO YA FUE REGISTRADO FAVOR DE REVISAR.......$id_alumno, $mes, $ciclo_escolar3";
    echo "<font>";
   }
   $paso=6;
}

if($paso==120)
{
    if($cuenta_b=="")
    {
    $cuenta_b=1;
    }

    $fecha_cap=date("Y-m-d h:i:s");

    if($pago_de==2)
    {
      $id_mes=14;
    }
    elseif($pago_de==3)
    {
      $id_mes=15;
    }

      $consulta="insert into $tablenameRPT (id, id_alumno, id_taller, importe, id_mes, ciclo_escolar, tipo, documento, cuenta, id_cap, fecha_cap, ako_semestre, observaciones)
                                    values (Null, $id_a, $id_taller, $importe, $id_mes, '$ciclo_escolarANA', 2, '0', 16, $id_cap, '$fecha_cap', '$ako_semestre', '$observaciones')";
      if (!mysqli_query($conexion, $consulta)) {
        echo "Error en la consulta: $consulta <br>";
        echo "MySQL dice: ".mysqli_error($conexion);
        exit;


        //$paso=1;
        $actualizado=2;
      } 
      else
      {
                         if($cuenta_b=="")
                         {
                          $cuenta_b=1;
                         }

                         $sqlqueryMID = "SELECT
                         max($tablenameRD.id) as id_cta
                         FROM $tablenameRD
                         where
                         $tablenameRD.cuenta=16
                         ";
                         $queryresultMID=mysqli_query($conexion, $sqlqueryMID) or die('Error: '.mysqli_error($conexion)."<BR>QueryMID: $sqlqueryMID");
                         while($row = mysqli_fetch_array($queryresultMID))
                         {
                         $id_cta = $row["id_cta"];
                         }

                    $sqlquerySAL = "SELECT
                         $tablenameRD.saldo
                         FROM $tablenameRD
                         where
                         $tablenameRD.id='$id_cta'
                         ";
                         $queryresultSAL=mysqli_query($conexion, $sqlquerySAL) or die('Error: '.mysqli_error($conexion)."<BR>QuerySAL: $sqlquerySAL");
                         while($row = mysqli_fetch_array($queryresultSAL))
                         {
                         $saldo = $row["saldo"];
                         }

                         $saldo1=$saldo + $importe;


                         //grabo en registro_diario
                         $fecha_cap1=date('Y-m-d h:i:s');
                         $fecha1=date('Y-m-d');
                         $consulta1="insert into $tablenameRD (id, debe, saldo, tipo, colegiatura,  mes_pago, cuenta, fecha, cob_pag, documento, ciclo_escolar, id_cap, fecha_cap, ako_semestre)
                                                      values (NULL, $importe, $saldo1, 2, 10, $id_mes, 16, '$fecha1', $id_a, '0', '$ciclo_escolarANA',$id_cap, '$fecha_cap1', '$ako_semestre')";
                         if (!mysqli_query($conexion, $consulta1)) {
                           echo "Error en la consulta1: $consulta1 <br>";
                           echo "MySQL dice: ".mysqli_error($conexion);
                           exit;
                         } 
                         else
                         {
                          //echo "Consulta1: $consulta1 <br>";
                         }
      }
      $paso=6;
}
if($paso==122)
{
              $ako_actual=date("Y");
              $mes_actual=date("m");
              if($mes_actual>=7 and $mes_actual<=12)
              {
                  $ako_semestre="$ako_actual-2" ;
 
              }
              elseif($mes_actual==1)
              {
                  $ako_actual=$ako_actual-1;
                  $ako_semestre="$ako_actual-2";
 
              }
              elseif($mes_actual>=2 and $mes_actual<=6)
              {
                  $ako_semestre="$ako_actual-1" ;
 
              }
              echo " <input type=\"hidden\" name=\"ako_semestre\" value=\"".$ako_semestre."\">";

      $sqlqueryT1 = "SELECT
          $tablenameAT.id as id_t,
          $tablenameAT.id_taller,
          $tablenameAT.costo,
          $tablenameT.taller
          FROM $tablenameAT
          left join $tablenameT on $tablenameAT.id_taller=$tablenameT.id
          where
          $tablenameAT.id_alumno=$id_a
          and $tablenameAT.id_taller=$id_taller  and
          $tablenameAT.ako_semestre='$ako_semestre'
          ";
          $queryresultT1=mysqli_query($conexion, $sqlqueryT1) or die('Error: '.mysqli_error($conexion)."<BR>QueryT1: $sqlqueryT1");
          while($row13 = mysqli_fetch_array($queryresultT1))
          {
           $id_t = $row13["id_t"];
           $id_taller = $row13["id_taller"];
           $taller = $row13["taller"];
           $costo = $row13["costo"];
          }
                  echo "id_t $id_t<br>";
                  if($id_t==0 or $id_t=="")
                  {
                    $fecha_cap=date("Y-m-d h:i:s");

                                 $consulta="insert into $tablenameAT (id, id_alumno, id_taller, costo, ciclo_escolar, id_cap, fecha_cap, ako_semestre) values (Null, $id_a, '$id_taller', $importe, '$ciclo_escolarANA', $id_cap, '$fecha_cap', '$ako_semestre')";
                                 if (!mysqli_query($conexion, $consulta)) {
                                   echo "Error en la consulta: $consulta <br>";
                                   echo "MySQL dice: ".mysqli_error($conexion);
                                   exit;
                                 }
                                 else
                                 {
                                 echo "Consulta: $consulta <br>";
                                 $actualizado=1;
                                 }
                  }
                  else
                  {
                   $actualizado=3;
                  }
    $paso=12;
}
if($paso==140)
{
     $mes_actual=date("m");

      $sqlquery1 = "SELECT
      $tablenameA.referencia
      FROM $tablenameA
      WHERE
      $tablenameA.id=$id_a
      ";
      $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1: $sqlquery1");
      while($row = mysqli_fetch_array($queryresult1))
      {
      $referencia = $row["referencia"];
      }

      $sqlquery2 = "SELECT
      $tablenamePM.id as id_yaregistrado,
      $tablenamePM.agosto,
      $tablenamePM.anual
      FROM $tablenamePM
      WHERE
      $tablenamePM.id_alum=$id_a and
      $tablenamePM.ciclo_escolar='$ciclo_escolarANA'
      ";
      $queryresult2=mysqli_query($conexion, $sqlquery2) or die('Error: '.mysqli_error($conexion)."<BR>Query2 $sqlquery2");
      while($row = mysqli_fetch_array($queryresult2))
      {
      $id_yaregistrado = $row["id_yaregistrado"];
      $agosto = $row["agosto"];
      $anual = $row["anual"];
      }

      
      echo "id alumno $id_a -- $ciclo_escolarANA --- id_yaregistrado $id_yaregistrado anual $anual agosto $agosto<br>";
      if($id_yaregistrado>0 and ($anual>0 or $agosto>0))
      {
        $alerta1="<b>Este alumno ya tiene registro de pago, favor de verificar</b>";
        $alumno="";
        $paso=0;
        echo "$alerta1";
      }
      elseif($id_yaregistrado==0 or $id_yaregistrado=="")
      {

          $consulta="insert into $tablenamePM (id, id_alum, referencia, ciclo_escolar)
                                     values (Null, $id_a, '$referencia', '$ciclo_escolarANA')";
          if (!mysqli_query($conexion, $consulta)) {
            echo "Error en la consulta: $consulta <br>";
            echo "MySQL dice: ".mysqli_error($conexion);
            exit;
          }
          else
          {
               $sqlquery1 = "SELECT
               $tablename3.mes_escolar
               FROM $tablename3
               WHERE
               $tablename3.id=$mes
               ";
               $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1 $sqlquery1");
               while($row = mysqli_fetch_array($queryresult1))
               {
               $mes_escolar = $row["mes_escolar"];
               }

               if($mes_escolar>1)
               {
                  $consulta1="update $tablenamePM set agosto='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta1)) {
                  echo "Error en la consulta1: $consulta1 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
                else
                {
                 //echo "Consulta1: $consulta1 <br>";
                }
               }

               if($mes_escolar>2)
               {
                  $consulta2="update $tablenamePM set sept='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>3)
               {
                  $consulta2="update $tablenamePM set oct='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>4)
               {
                  $consulta2="update $tablenamePM set nov='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>5)
               {
                  $consulta2="update $tablenamePM set dic='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>6)
               {
                  $consulta2="update $tablenamePM set ene='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>7)
               {
                  $consulta2="update $tablenamePM set feb='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>8)
               {
                  $consulta2="update $tablenamePM set mar='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>9)
               {
                  $consulta2="update $tablenamePM set abril='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>10)
               {
                  $consulta2="update $tablenamePM set mayo='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>11)
               {
                  $consulta2="update $tablenamePM set junio='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               $alerta1="Ya se hizo el registro correpondiente, favor de verificarlo en el módulo de registro de pagos.";
               //$alumno="";
               $paso=1;
          }

      }
      elseif($agosto==0 and $anual==0)
      {
          echo "llego-----------------<br>";
               $sqlquery1 = "SELECT
               $tablename3.mes_escolar
               FROM $tablename3
               WHERE
               $tablename3.id=$mes
               ";
               $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1 $sqlquery1");
               while($row = mysqli_fetch_array($queryresult1))
               {
               $mes_escolar = $row["mes_escolar"];
               }

               if($mes_escolar>1)
               {
                  $consulta1="update $tablenamePM set agosto='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta1)) {
                  echo "Error en la consulta1: $consulta1 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
                else
                {
                 //echo "Consulta1: $consulta1 <br>";
                }
               }

               if($mes_escolar>2)
               {
                  $consulta2="update $tablenamePM set sept='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>3)
               {
                  $consulta2="update $tablenamePM set oct='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>4)
               {
                  $consulta2="update $tablenamePM set nov='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>5)
               {
                  $consulta2="update $tablenamePM set dic='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>6)
               {
                  $consulta2="update $tablenamePM set ene='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>7)
               {
                  $consulta2="update $tablenamePM set feb='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>8)
               {
                  $consulta2="update $tablenamePM set mar='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>9)
               {
                  $consulta2="update $tablenamePM set abril='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>10)
               {
                  $consulta2="update $tablenamePM set mayo='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               if($mes_escolar>11)
               {
                  $consulta2="update $tablenamePM set junio='0.01' where id_alum=$id_a and referencia='$referencia' and ciclo_escolar='$ciclo_escolarANA'";
                  if (!mysqli_query($conexion, $consulta2)) {
                  echo "Error en la consulta2: $consulta2 <br>";
                  echo "MySQL dice: ".mysqli_error($conexion);
                  exit;
                }
               }

               $alerta1="Ya se hizo el registro correpondiente, favor de verificarlo en el módulo de registro de pagos.";
               //$alumno="";
               $paso=1;
          
        }    
}
if($paso==150)
{
  $fecha_cap=date("Y-m-d");
if($n_int=="")
{
  $n_int=0;
}

  if($editar==1)
  {

     $consulta="insert into $tablenameDF (id, id_alumno, nombre_factura, rfc, curp_alumno, calle, num_ext, num_int, id_cp, correo_electronico, alta, id_cap, fecha_cap)
                                    values (NULL, '$id_a', '$nombre_factura', '$rfc', '$curp_alumno', '$calle', '$num_ext', '$num_int', '$codigo', '$correo_electronico', $alta, $id_cap, '$fecha_cap')";
     if (!mysqli_query($conexion, $consulta)) {
       echo "Error en la consulta: $consulta <br>";
       echo "MySQL dice: ".mysqli_error($conexion);
       exit;
     }
     else
     {
       //echo "Consulta: $consulta <br>";
       $paso=0;
     }
  }
  elseif($editar==2)
  {
     $consulta="update $tablenameDF set nombre_factura='$nombre_factura', rfc='$rfc', curp_alumno='$curp_alumno', calle='$calle', num_ext='$num_ext', num_int='$num_int', id_cp=$codigo, correo_electronico='$correo_electronico', alta=$alta, id_cap=$id_cap, fecha_cap='$fecha_cap' where id_alumno= ".$id_a."";
     if (!mysqli_query($conexion, $consulta)) {
       echo "Error en la consulta: $consulta <br>";
       echo "MySQL dice: ".mysqli_error($conexion);
       exit;
     }
     else
     {
      //echo "Consulta: $consulta <br>";
      $paso=0;
     }
  }

}

if($paso==161)
{
 
 $diferencia=$importe_totalSF - ($cuota + $importeMA);
 
 if($diferencia<-1)
 {
  $diferencia1=Abs($diferencia);
 }

 $sqlqueryA = "SELECT
               $tablenameA.referencia
               FROM $tablenameA
               where
               $tablenameA.id=".$id_a."
               ";
               $queryresultA=mysqli_query($conexion, $sqlqueryA) or die('Error: '.mysqli_error($conexion)."<BR>QueryA: $sqlqueryA");
                         while($row = mysqli_fetch_array($queryresultA))
                         {
                         $referencia = $row["referencia"];
                         }

 
 $sqlquery5 = "SELECT
   $tablenameRP.id,
   $tablenameRP.forma_p,
   $tablenameRP.numero_d,
   $tablenameRP.institucion,
   $tablenameRP.pago_en,
   $tablenameRP.fecha_pago,
   $tablenameRP.fecha_cap
   FROM $tablenameRP
   where
   $tablenameRP.id=$id_rp
   ";
   $queryresult5=mysqli_query($conexion, $sqlquery5) or die('Error: '.mysqli_error($conexion)."<BR>Query5: $sqlquery5");
   while($row = mysqli_fetch_array($queryresult5))
   {
   $forma_pNR = $row["forma_p"];
   $numero_dNR = $row["numero_d"];
   $institucionNR = $row["institucion"];
   $pago_enNR = $row["pago_en"];
   $fecha_pagoNR = $row["fecha_pago"];
   $fecha_capNR = $row["fecha_cap"];
   }

 $sqlqueryDP = "SELECT
 $tablenameRD.cuenta as cuenta_b
 FROM $tablenameRD
 where
 $tablenameRD.id_reg_pagos=$id_rp
 ";
 $queryresultDP=mysqli_query($conexion, $sqlqueryDP) or die('Error: '.mysqli_error($conexion)."<BR>QueryDP-B: $sqlqueryDP");
 while($row = mysqli_fetch_array($queryresultDP))
 {
 $cuenta_bNR = $row["cuenta_b"];
 }
 
                    
              //actualizo la información en un registro no identificado en registro_pagos
                  $consulta="update $tablenameRP set id_alumno=$id_a, referencia='$referencia', mes=$mes, cuota=$cuota, completo=$completo, pago_coleg=1 where id=$id_rp";
                                  if (!mysqli_query($conexion, $consulta)) {
                                    echo "Error en la consulta: $consulta <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 
              //actualizo la información en un registro no identificado en registro_diario
                 $consulta1="update $tablenameRD set mes_pago=$mes, debe=$cuota, cob_pag=$id_a where id_reg_pagos=$id_rp";
                                  if (!mysqli_query($conexion, $consulta1)) {
                                    echo "Error en la consulta1: $consulta1 <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 

               //agrego la información en registro_pagos

               $sqlquery2a = "SELECT
               $tablenamePM.id,
               $tablenamePM.id_alum,
               $tablenamePM.referencia,
               $tablenamePM.agosto,
               $tablenamePM.sept,
               $tablenamePM.oct,
               $tablenamePM.nov,
               $tablenamePM.dic,
               $tablenamePM.ene,
               $tablenamePM.feb,
               $tablenamePM.mar,
               $tablenamePM.abril,
               $tablenamePM.mayo,
               $tablenamePM.junio
               FROM $tablenamePM
               where
               $tablenamePM.id_alum=".$id_a." and
               $tablenamePM.ciclo_escolar='".$ciclo_escolarANA."'
               ";
               $queryresult2a=mysqli_query($conexion, $sqlquery2a) or die('Error: '.mysqli_error($conexion)."<BR>Query2a: $sqlquery2a");
               while($row = mysqli_fetch_array($queryresult2a))
               {
               $id = $row["id"];
               $id_alum = $row["id_alum"];
               $referencia = $row["referencia"];
               $agosto = $row["agosto"];
               $sept = $row["sept"];
               $oct = $row["oct"];
               $nov = $row["nov"];
               $dic = $row["dic"];
               $ene = $row["ene"];
               $feb = $row["feb"];
               $mar = $row["mar"];
               $abril = $row["abril"];
               $mayo = $row["mayo"];
               $junio = $row["junio"];
               }

                    if($mes<16)
                    {
                         if($mes==1){ $mes_nombre="agosto"; $mes_nombre_r="r_agosto"; }  elseif($mes==2){ $mes_nombre="sept"; $mes_nombre_r="r_sept"; } elseif($mes==3){ $mes_nombre="oct"; $mes_nombre_r="r_oct"; }  elseif($mes==4){ $mes_nombre="nov"; $mes_nombre_r="r_nov"; } elseif($mes==5){ $mes_nombre="dic"; $mes_nombre_r="r_dic"; }  elseif($mes==6){ $mes_nombre="ene"; $mes_nombre_r="r_ene"; }
                         elseif($mes==7){ $mes_nombre="feb"; $mes_nombre_r="r_feb"; } elseif($mes==8){ $mes_nombre="mar"; $mes_nombre_r="r_mar"; } elseif($mes==9){ $mes_nombre="abril"; $mes_nombre_r="r_abril"; } elseif($mes==10){ $mes_nombre="mayo"; $mes_nombre_r="r_mayo"; } elseif($mes==11){ $mes_nombre="junio"; $mes_nombre_r="r_junio"; }

                         $sqlqueryC = "SELECT
                         $tablenameC.id,
                         $tablenameC.escolaridad,
                         $tablenameC.primera_q,
                         $tablenameC.segunda_q,
                         $tablenameC.agosto_cuota,
                         $tablenameC.otros
                         FROM $tablenameC
                         where
                         $tablenameC.escolaridad=".$escolaridad."
                         ";
                         $resC=mysqli_query($conexion, $sqlqueryC) or die('Error: '.mysqli_error($conexion)."<BR>QueryC981: $sqlqueryC");
                         while($row = mysqli_fetch_array($resC))
                         {
                         $primera_q = $row["primera_q"];
                         $segunda_q = $row["segunda_q"];
                         $agosto_cuota = $row["agosto_cuota"];
                         $otros = $row["otros"];   //Total anual
                         }

                         if($mes==1)
                         {
                            $importe_a_registrar=$agosto_cuota;
                         }
                         elseif($mes>1 and $mes<=11)
                         {
                            if($diaHOY<11)
                            {
                            $importe_a_registrar=$primera_q;
                            }
                            elseif($diaHOY>=11)
                            {
                            $importe_a_registrar=$segunda_q;
                            }
                         }
                         //echo "im $importeMA";
                         if($importeMA=="")
                         {
                            $importeMA=0;
                         }

                          if($pago_complementario==1)
                          {
                              //echo "cuotaNC $cuotaNC + $cuota<br>";
                              $cuotaCO=$cuota;
                              $cuota=$cuotaNC + $cuota;
                              //echo "cuota $cuota $cuotaCO<br>";
                          }

                         if($pago_complementario==1)
                         {
                         $consulta="update $tablenamePM set $mes_nombre=$cuota, id_cap=$id_cap where id_alum=".$id_a." and ciclo_escolar='".$ciclo_escolarANA."'";
                         }
                         else
                         {
                         $consulta="update $tablenamePM set $mes_nombre=$cuota, $mes_nombre_r=$importeMA, id_cap=$id_cap where id_alum=".$id_a." and ciclo_escolar='".$ciclo_escolarANA."'";
                         }
                                       if (!mysqli_query($conexion, $consulta)) {
                                         echo "Error en la consulta: $consulta <br>";
                                         echo "MySQL dice: ".mysqli_error($conexion);
                                         exit;
                                       } 
                                       else{
                                         if($pago_complementario==1)
                                         {
                                          //echo "cuota $cuotaCO<br>";
                                          $cuota=$cuotaCO;
                                         }
                                       }
                    }

    if($importeMA>0)
    {
                                  $consulta="insert into $tablenameRP (id, id_alumno, referencia, mes, cuota, forma_p, numero_d, institucion, pago_en, fecha_pago, ciclo_escolar, completo, firma_digital, id_cap, pago_coleg)
                                       values (NULL, $id_a, '$referencia', $mes, $importeMA, $forma_pNR, '$numero_dNR', $institucionNR, $pago_enNR, '$fecha_pagoNR', '$ciclo_escolarANA', 0, '$firma_digital', $id_cap, 0)";
                                  if (!mysqli_query($conexion, $consulta)) {
                                    echo "Error en la consultaA: $consulta <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 

                                  $consulta1="insert into $tablenameRD (id, debe, tipo, colegiatura,  mes_pago, cuenta, fecha, cob_pag, pago_en, documento, ciclo_escolar, id_reg_pagos, id_cap, fecha_cap)
                                                               values (NULL, $importeMA,  $forma_pNR, 30, $mes, '$cuenta_bNR', '$fecha_pagoNR', $id_a,  $pago_enNR, '$numero_dNR', '$ciclo_escolarANA', LAST_INSERT_ID(), $id_cap, '$fecha_capNR')";

                                  if (!mysqli_query($conexion, $consulta1)) {
                                    echo "Error en la consulta1A: $consulta1 <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 
    }

    if($resto>0)
    {

       $firma_digital="$id_a#$referencia&$mes/$resto($forma_pNR)$numero_dNR##$institucionNR&&$pago_enNR//$fecha_pagoNR!$ciclo_escolarANA&$completo%%$fechayhora";
                                  $consulta="insert into $tablenameRP (id, id_alumno, referencia, mes, cuota, forma_p, numero_d, institucion, pago_en, fecha_pago, ciclo_escolar, completo, firma_digital, id_cap, pago_coleg)
                                       values (NULL, 10000, 'AAAAAA000', 0, $resto, $forma_pNR, '$numero_dNR', $institucionNR, $pago_enNR, '$fecha_pagoNR', '$ciclo_escolarANA', 0, '$firma_digital', $id_cap, 1)";
                                  if (!mysqli_query($conexion, $consulta)) {
                                    echo "Error en la consulta: $consulta <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 

                                  $consulta1="insert into $tablenameRD (id, debe, tipo, colegiatura,  mes_pago, cuenta, fecha, cob_pag, pago_en, documento, ciclo_escolar, id_reg_pagos, id_cap, fecha_cap)
                                                               values (NULL, $resto,  $forma_pNR, 2, 0, '$cuenta_bNR', '$fecha_pagoNR', 10000,  $pago_enNR, '$numero_d', '$ciclo_escolarANA', LAST_INSERT_ID(), $id_cap, '$fecha_capNR')";

                                  if (!mysqli_query($conexion, $consulta1)) {
                                    echo "Error en la consulta1: $consulta1 <br>";
                                    echo "MySQL dice: ".mysqli_error($conexion);
                                    exit;
                                  } 

    }//Fin resto
    $pagoANA=10;
    $paso=6;
}

if($paso==170)
{

$ako_fn=substr($curp,4,2) ;
$mes_fn=substr($curp,6,2) ;
$dia_fn=substr($curp,8,2) ;

if($ako_fn>=90 and $ako_fn<=99)
{
  $ako_1="19";
  $ako_2=$ako_fn;
  $ako_fn=($ako1 . $ako_2);
}
else
{
  $ako_1="20";
  $ako_2=$ako_fn;
  $ako_fn=($ako1 . $ako_2);
}

if($mes_fn<=9)
{
  $mes_1="0";
  $mes_2=$mes_fn;
  $mes_fn=($mes1 . $mes_2);
}

if($dia_fn<=9)
{
  $dia_1="0";
  $dia_2=$mes_fn;
  $dia_fn=($mes1 . $mes_2);
}

$fecha_nac=$ako_fn."-".$mes_fn."-".$dia_fn;


  if($editar==1)
  {
   $sqlquery1 = "SELECT
   $tablename.id,
   $tablename.nombre as nombres,
   $tablename.apellido_pat as apellido1,
   $tablename.apellido_mat as apellido2
   FROM $tablename
   WHERE
   $tablename.nombre='".$nombre."' and
   $tablename.apellido_pat='".$apellido_pat."' and
   $tablename.apellido_mat='".$apellido_mat."'
   ";
   $queryresult1 = mysqli_query($conexion, $sqlquery1);
   $filas2=mysqli_num_rows($queryresult1);
   
   if($filas2==0 or $filas2=="")
   {
     if($fam>0)
     {
       $sin_rec=1;
     }

     if($escolaridad==6)
     {
      $grado=1;
     }

     if($escolaridad==2)
     {
      $grado=1;
     }

     if($beca=="")
     {
      $beca=0;
     }

     if($otros_c=="")
     {
      $otros_c=0;
     }

     $fecha_alta=date("Y-m-d");



     $consulta="insert into $tablenameA (id, nombre, apellido_pat, apellido_mat, referencia, curp, escolaridad, grado, grupo, beca, otros_c, fam,  sin_rec, id_cap, fecha_alta, ciclo_e, nombre_madre, nombre_padre, correo_e_m, correo_e_p, fecha_nac)
                                    values (NULL, '$nombre', '$apellido_pat', '$apellido_mat', '$referencia', '$curp', $escolaridad, $grado, $grupo, $beca, $otros_c, $fam, $sin_rec, $id_cap, '$fecha_alta', '$ciclo_e', '$nombre_madre', '$nombre_padre', '$correo_e_m', '$correo_e_p', '$fecha_nac')";
     if (!mysqli_query($conexion, $consulta)) {
       echo "Error en la consulta: $consulta <br>";
       echo "MySQL dice: ".mysqli_error($conexion);
       exit;
     }
     else
     {
      if($escolaridad==1)
      {
       $esco_mat="Preescolar";
      }
      elseif($escolaridad==2)
      {
       $esco_mat="Preprimaria";
      }
      elseif($escolaridad==3)
      {
       $esco_mat="Primaria";
       $mensaje="Alta del alumno $nombre, $esco_mat $grado $ciclo_e ";
       $cabeceras="From: estela.vargas@giocosa.edu.mx";
       mail('yamile.bobadilla@giocosa.edu.mx', 'Alta de Alumno', $mensaje, $cabeceras);
       mail('isabel.carranza@giocosa.edu.mx', 'Alta de Alumno', $mensaje, $cabeceras);
      }
      elseif($escolaridad==4)
      {
       $esco_mat="Secundaria";
       $mensaje="Alta del alumno $nombre, $esco_mat $grado $ciclo_e ";
       $cabeceras="From: estela.vargas@giocosa.edu.mx";
       mail('elda.ramos@giocosa.edu.mx', 'Alta de Alumno', $mensaje, $cabeceras);
      }
      elseif($escolaridad==7)
      {
       $esco_mat="Preparatoria";
       $mensaje="Alta del alumno $nombre, $esco_mat $grado $ciclo_e ";
       $cabeceras="From: estela.vargas@giocosa.edu.mx";
       mail('elda.ramos@giocosa.edu.mx', 'Alta de Alumno', $mensaje, $cabeceras);
      }


      $mensaje="Alta del alumno $nombre, $esco_mat $grado, $nombre_madre $correo_e_m, $nombre_padre $correo_e_p $ciclo_e";
      //$cabeceras="From: blas.araiza@giocosa.edu.mx";
      $cabeceras="From: estela.vargas@giocosa.edu.mx";
      mail('malu.mijares@giocosa.edu.mx', 'Alta de alumno', $mensaje, $cabeceras);
      mail('raquel.rodriguez@giocosa.edu.mx', 'Alta de alumno', $mensaje, $cabeceras);

      $mensaje="Alta del alumno $nombre, $esco_mat $grado, $nombre_madre $correo_e_m, $nombre_padre $correo_e_p $ciclo_e";
      //$cabeceras="From: blas.araiza@giocosa.edu.mx";
      $cabeceras="From: estela.vargas@giocosa.edu.mx";
      //mail('adriana.trejo@giocosa.edu.mx', 'Alta de alumno', $mensaje, $cabeceras);
      mail('justy.anton@giocosa.edu.mx', 'Alta de alumno', $mensaje, $cabeceras);
      mail("blas.araiza@hotmail.com", "Alta de alumno", $mensaje, $cabeceras);
      mail("elisa.orozco@giocosa.edu.mx", "Alta de alumno", $mensaje, $cabeceras);

      //echo "llego a mail $mensaje";
     }
   }
   else
   {
    echo "El alumno al que está tratando dar de alta como nuevo ya existe, revise en la lista por favor. ";
   }
  }
  elseif($editar==2)
  {
     if($fam>0)
     {
       $sin_rec=1;
     }
     if($beca=="")
     {
      $beca=0;
     }
     if($curp=="")
     {
      $curp=0;
     }


   if($id_cap==1)
   {
     $consultaA="update $tablenameA set nombre='$nombre', apellido_pat='$apellido_pat', apellido_mat='$apellido_mat', referencia='$referencia', curp='$curp', escolaridad=$escolaridad, grado=$grado, grupo=$grupo, beca=$beca, otros_c=$otros_c, fam=$fam, sin_rec=$sin_rec, id_cap=$id_cap, nombre_madre='$nombre_madre', correo_e_m='$correo_e_m', nombre_padre='$nombre_padre', correo_e_p='$correo_e_p', fecha_nac='$fecha_nac' where id= ".$id_a."";
     if (!mysqli_query($conexion, $consultaA)) {
       echo "Error en la consultaA: $consultaA <br>";
       echo "MySQL dice: ".mysqli_error($conexion);
       exit;
     }
     else
     {
       //echo "ConsultaA: $consultaA <br>";
     }
  }
  else
  {
     $consultaB="update $tablenameA set nombre='$nombre', apellido_pat='$apellido_pat', apellido_mat='$apellido_mat', referencia='$referencia', curp='$curp', escolaridad=$escolaridad, grado=$grado, grupo=$grupo, otros_c=$otros_c, fam=$fam, sin_rec=$sin_rec, id_cap=$id_cap, nombre_madre='$nombre_madre', correo_e_m='$correo_e_m', nombre_padre='$nombre_padre', correo_e_p='$correo_e_p', fecha_nac='$fecha_nac' where id= $id_a";
     if (!mysqli_query($conexion, $consultaB)) {
       echo "Error en la consultaB: $consultaB <br>";
       echo "MySQL dice: ".mysqli_error($conexion);
       exit;
     }
     else
     {
      //echo "ConsultaB: $consultaB <br>";
     }
  }
  }

  $paso=0;
}
if($paso==171)
{
        $bajatemporal =  $_COOKIE["variable"];
                $_COOKIE["variable"]="";

if($bajatemporal==5)
{
   $consulta="update $tablenameA set  alta=2, fecha_baja='0000-00-00', id_cap=$id_cap where id= ".$id_a."";
   if (!mysqli_query($conexion, $consulta)) {
     echo "Error en la consulta: $consulta <br>";
     echo "MySQL dice: ".mysqli_error($conexion);
     exit;
   }
   else
   {
      $sqlquery = "SELECT
            $tablenameA.id as id_a,
            upper(concat($tablenameA.apellido_pat, ' ', $tablenameA.apellido_mat, ' ' , $tablenameA.nombre)) as nombre,
            $tablenameA.escolaridad,
            $tablenameA.grado
            FROM $tablenameA
            where
            $tablenameA.id=$id_a
            ";
            $result=mysqli_query($conexion, $sqlquery) or die('Error: '.mysqli_error($conexion)."<BR>Query: $sqlquery");
            while($row = mysqli_fetch_array($result))
                         {
                         $nombre = $row["nombre"];
                         $escolaridad = $row["escolaridad"];
                         $grado = $row["grado"];
                         }

      if($scolaridad==1)
      {
       $esco_mat="Preescolar";
      }
      elseif($scolaridad==2)
      {
       $esco_mat="Preprimaria";
      }
      elseif($scolaridad==3)
      {
       $esco_mat="Primaria";
       $mensaje="Baja temporal del alumno $nombre, $esco_mat $grado ";
       $cabeceras="From: estela.vargas@giocosa.edu.mx";
       //mail('martha.jau@giocosa.edu.mx', 'Baja definitiva de Alumno', $mensaje, $cabeceras);
      }
      elseif($scolaridad==4)
      {
       $esco_mat="Secundaria";
       $mensaje="Baja temporal del alumno $nombre, $esco_mat $grado ";
       $cabeceras="From: estela.vargas@giocosa.edu.mx";
       mail('elda.ramos@giocosa.edu.mx', 'Baja temporal de Alumno', $mensaje, $cabeceras);
      }
      elseif($scolaridad==7)
      {
       $esco_mat="Preparatoria";
       $mensaje="Baja temporal del alumno $nombre, $esco_mat $grado ";
       $cabeceras="From: estela.vargas@giocosa.edu.mx";
       mail('eduardo.ortiztirado@giocosa.edu.mx', 'Baja temporal de Alumno', $mensaje, $cabeceras);
      }


      $mensaje="Baja temporal del alumno $nombre, $esco_mat $grado ";
      $cabeceras="From: blas.araiza@giocosa.edu.mx";
      //mail('malu.mijares@giocosa.edu.mx', 'Baja temporal de Alumno', $mensaje, $cabeceras);
      //mail('ramon.diaznava@giocosa.edu.mx', 'Baja temporal de Alumno', $mensaje, $cabeceras);
      //mail('alicia.cordero@giocosa.edu.mx', 'Baja temporal de Alumno', $mensaje, $cabeceras);
      //mail('blas.araiza@giocosa.edu.mx', 'Baja temporal de Alumno', $mensaje, $cabeceras);
    $paso=0;
   }
}
}
if($paso==172)
{
   $bajadefinitiva =  $_COOKIE["variable"];
                $_COOKIE["variable"]="";

if($bajadefinitiva==100)
{
   $fecha_baja=date("Y-m-d");
   $consulta="update $tablenameA set  alta=1, fecha_baja='$fecha_baja', id_cap=$id_cap where id= ".$id_a."";
   if (!mysqli_query($conexion, $consulta)) {
     echo "Error en la consulta: $consulta <br>";
     echo "MySQL dice: ".mysqli_error($conexion);
     exit;
   }
   else
   {
    $sqlquery = "SELECT
            $tablenameA.id as id_a,
            upper(concat($tablenameA.apellido_pat, ' ', $tablenameA.apellido_mat, ' ' , $tablenameA.nombre)) as nombre,
            $tablenameA.escolaridad,
            $tablenameA.grado
            FROM $tablenameA
            where
            $tablenameA.id=$id_a
            ";
            $result=mysqli_query($conexion, $sqlquery) or die('Error: '.mysqli_error($conexion)."<BR>Query: $sqlquery");
            while($row = mysqli_fetch_array($result))
                         {
                         $nombre = $row["nombre"];
                         $escolaridad = $row["escolaridad"];
                         $grado = $row["grado"];
                         }

      if($scolaridad==1)
      {
       $esco_mat="Preescolar";
      }
      elseif($scolaridad==2)
      {
       $esco_mat="Preprimaria";
      }
      elseif($scolaridad==3)
      {
       $esco_mat="Primaria";
       $mensaje="Baja definitiva del alumno $nombre, $esco_mat $grado ";
       $cabeceras="From: blas.araiza@giocosa.edu.mx";
       //mail('martha.jau@giocosa.edu.mx', 'Baja definitiva de Alumno', $mensaje, $cabeceras);
      }
      elseif($scolaridad==4)
      {
       $esco_mat="Secundaria";
       $mensaje="Baja definitiva del alumno $nombre, $esco_mat $grado ";
       $cabeceras="From: blas.araiza@giocosa.edu.mx";
       mail('elda.ramos@giocosa.edu.mx', 'Baja definitiva de Alumno', $mensaje, $cabeceras);
      }
      elseif($scolaridad==7)
      {
       $esco_mat="Preparatoria";
       $mensaje="Baja definitiva del alumno $nombre, $esco_mat $grado ";
       $cabeceras="From: blas.araiza@giocosa.edu.mx";
       mail('eduardo.ortiztirado.ramos@giocosa.edu.mx', 'Baja definitiva de Alumno', $mensaje, $cabeceras);
      }


      $mensaje="Baja definitiva del alumno $nombre, $esco_mat $grado ";
      $cabeceras="From: blas.araiza@giocosa.edu.mx";
      //mail('malu.mijares@giocosa.edu.mx', 'Baja definitiva de Alumno', $mensaje, $cabeceras);
      //mail('ramon.diaznava@giocosa.edu.mx', 'Baja definitiva de Alumno', $mensaje, $cabeceras);
      //mail('alicia.cordero@giocosa.edu.mx', 'Baja definitiva de Alumno', $mensaje, $cabeceras);
      //mail('blas.araiza@giocosa.edu.mx', 'Baja definitiva de Alumno', $mensaje, $cabeceras);
      //mail('justy.anton@giocosa.edu.mx', 'Alta de alumno', $mensaje, $cabeceras);
    $paso=0;
   }
 }
}
if($paso==173)
{
   $consulta="update $tablenameA set  alta=0, fecha_baja='0000-00-00', id_cap=$id_cap where id= ".$id_a."";
   if (!mysqli_query($conexion, $consulta)) {
     echo "Error en la consulta: $consulta <br>";
     echo "MySQL dice: ".mysqli_error($conexion);
     exit;
   }
   else
   {
    //echo "Consulta: $consulta <br>";
    $altaN=0;
    $paso=0;
   }
}

if($paso==180){

   $fecha_cap=date("Y-m-d");

   $sqlqueryDO = "SELECT
   $tablenameDO.id
   FROM $tablenameDO
   where 
   $tablenameDO.id_alumno=$id_a and
   $tablenameDO.ciclo_escolar='$ciclo_escolarANA'
   ";
   $resDO=mysqli_query($conexion, $sqlqueryDO) or die('Error: '.mysqli_error($conexion)."<BR>QueryDO: $sqlqueryDO");
   $filas4=mysqli_num_rows($resDO);


    IF($filas4==0 or $filas4==""){
      $consulta="insert into $tablenameDO (id, id_alumno, contrato, reglamento, documentacion, aut_taller_sex, aut_imagen_video, aut_transporte_hospital, aut_google, ciclo_escolar, fecha_cap, id_cap)
      values (NULL, $id_a,  '$contrato', '$reglamento',  '$doctos', '$aut_taller_sex', '$aut_imagen_video', '$aut_transporte_hospital', '$aut_google', '$ciclo_escolarANA', '$fecha_cap', id_cap)";
      if (!mysqli_query($conexion, $consulta)) {
      echo "Error en la consultaA: $consulta <br>";
      echo "MySQL dice: ".mysqli_error($conexion);
      exit;
      } 
      else{
        //echo "Consulta Insert: $consulta <br>";
      }
    }
    else{
      $consulta="update $tablenameDO set contrato='$contrato', reglamento='$reglamento', documentacion='$doctos', aut_taller_sex='$aut_taller_sex', aut_imagen_video='$aut_imagen_video', aut_transporte_hospital='$aut_transporte_hospital', aut_google='$aut_google', fecha_cap='$fecha_cap', id_cap=$id_cap where id_alumno=$id_a and ciclo_escolar='$ciclo_escolarANA'";
      if (!mysqli_query($conexion, $consulta)) {
      echo "Error en la consultaA: $consulta <br>";
      echo "MySQL dice: ".mysqli_error($conexion);
      exit;
      } 
      else{
        //echo "Consulta Update: $consulta <br>";
      }
    }

    $altaN=0;
    $paso=0;
}

if($paso==210)
{

    if($ingreso=="")
    {
    $consulta="insert into $tablenamePAP (id, id_alumno, inicio,ciclo_escolar, monto)
      values (NULL, $id_a,  $pap_inicio, '$ciclo_escolarANA', $monto)";
      if (!mysqli_query($conexion, $consulta)) {
      echo "Error en la consultaA: $consulta <br>";
      echo "MySQL dice: ".mysqli_error($conexion);
      exit;
      }
      else
      {
          $consulta="update $tablenameA set otros_c=$monto, pap_a_partir=$pap_inicio where id= $id_a";
                            if (!mysqli_query($conexion, $consulta)) {
                            echo "Error en la consulta: $consulta <br>";
                            echo "MySQL dice: ".mysqli_error($conexion);
                            exit;
                            }
      }
    }
    elseif($ingreso==2)
    {
        if($pap_fin>0)
        {
            $consulta="update $tablenamePAP set fin=$pap_fin where id_alumno=$id_a and ciclo_escolar='$ciclo_escolarANA'";
                            if (!mysqli_query($conexion, $consulta)) {
                            echo "Error en la consulta: $consulta <br>";
                            echo "MySQL dice: ".mysqli_error($conexion);
                            exit;
                            }
                            else
                            {
                            //echo "Error en la consulta: $consulta <br>";
                            $consulta1="update $tablenameA set otros_c=0, pap_fin=$pap_fin where id=$id_a";
                                              if (!mysqli_query($conexion, $consulta1)) {
                                              echo "Error en la consulta1: $consulta1 <br>";
                                              echo "MySQL dice: ".mysqli_error($conexion);
                                              exit;
                                              }
                            }
         }
         else
         {
             $consulta="update $tablenamePAP set inicio=$pap_inicio, monto=$monto where id_alumno=$id_a and ciclo_escolar='$ciclo_escolarANA'";
                            if (!mysqli_query($conexion, $consulta)) {
                            echo "Error en la consulta update PAP: $consulta <br>";
                            echo "MySQL dice: ".mysqli_error($conexion);
                            exit;
                            }
                            else
                            {
                            //echo "Error en la consulta: $consulta <br>";
                            $consulta1="update $tablenameA set otros_c=$monto, pap_a_partir=$pap_inicio where id=$id_a";
                                              if (!mysqli_query($conexion, $consulta1)) {
                                              echo "Error en la consulta1 update ALUMNOS: $consulta1 <br>";
                                              echo "MySQL dice: ".mysqli_error($conexion);
                                              exit;
                                              }
                            }
         }
    }
    $paso=0;
}

if($paso==0 or $paso=="")
{

$tablenameES="escuela";
   $sqlqueryES = "SELECT
   $tablenameES.ciclo_escolar,
   $tablenameES.anterior_ce 
   FROM $tablenameES
   ";
   $resES=mysqli_query($conexion, $sqlqueryES) or die('Error: '.mysqli_error($conexion)."<BR>QueryES: $sqlqueryES");

    while($rowES = mysqli_fetch_array($resES))
    {
    $ciclo_escolarACTUAL = $rowES["ciclo_escolar"];
    $ciclo_escolarANT = $rowES["anterior_ce"];
    }

$mes_hoy=date("m");

         $ako=date("Y");
//$ako="2020";
         $akomas=$ako + 1;
         $akomenos=$ako - 1;

         $ciclo_escolarANA="$akomenos-$ako";
         $ciclo_escolarN="$ako-$akomas";
         
         if($ciclo_escolarACTUAL==$ciclo_escolarN) //ciclo_escolar actual
         {
          $varCE=1;
         }
         else
         {
          $varCE=2;
         }

$sqlquery = "SELECT
            $tablenameA.id as id_a,
            upper(concat($tablenameA.apellido_pat, ' ', $tablenameA.apellido_mat, ' ' , $tablenameA.nombre)) as nombre,
            $tablenameE.escolaridad,
            $tablenameA.otros_c,
            $tablenameA.grado as gradoN,
            $tablenameA.referencia,
            $tablenameA.escolaridad as escolaridadN,
            concat($tablenameA.grado, 'o.') as grado,
            if($tablenameA.grupo=1, 'A', if($tablenameA.grupo=2, 'B', if($tablenameA.grupo=3, 'C', ' '))) as grupo,
            concat($tablenameA.apellido_pat, ' ', $tablenameA.apellido_mat, ' ' , $tablenameA.nombre) as palabras_clave
            FROM $tablenameA
            left join $tablenameE on $tablenameA.escolaridad=$tablenameE.id
            left join $tablenameDO on $tablenameA.id=$tablenameDO.id
            where
            $tablenameA.alta=0 or $tablenameA.alta=2
            order by $tablenameA.apellido_pat, apellido_mat, nombre
            ";
            $result=mysqli_query($conexion, $sqlquery) or die('Error: '.mysqli_error($conexion)."<BR>Query: $sqlquery");

?>
<div id="lista" style="position:absolute; top: 100px; z_index:-1;">
<?php
            echo "<div id=\"demo\"> ";
                            echo "<table class=\"display\" id=\"datatables\"> ";
                                echo "<thead> ";
                                echo "<tr>  ";
                                echo "<th> ";
                                echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=$id_cap&&paso=19 \" target=\"_self\"  title=\"Para ver Estado de Cuenta presione aqui\">Estado de Cuenta</a>  ";
                                echo "</th> "; 
                                echo "<th> ";
                                echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=$id_cap&&paso=0&&ciclo_escolarANA=$ciclo_escolarANT&&ceant=1 \" target=\"_self\"  title=\"Para ver Estado de Ciclo Escolar Anterior presione aqui\">$ciclo_escolarANT</a>  ";
                                echo "</th> ";
                                echo "<th> ";
                                echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=$id_cap&&paso=0&&ciclo_escolarANA=$ciclo_escolarACTUAL&&ceant=0 \" target=\"_self\"  title=\"Para ver Estado de Ciclo Escolar Actual presione aqui\">$ciclo_escolarACTUAL</a>  ";
                                echo "</th> ";
                                echo "</tr>  ";
                                echo "<tr>  ";
                                echo "<th>Ver</th>  ";
                                echo "<th>Nombre del Alumno</th>  ";
$ramonj=utf8_decode("Ramón Díaz Nava Juventud");
$ramons=utf8_decode("Ramón Díaz Nava Sociedad");
                        echo "<th> ";
                        echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=$id_cap&&id_a=10000&&paso=9.1&&tipo_reg=2&&cuenta=18&&forma_p=4&&pago_en=2&&referecncia='AAAAAA000'&&id_ec=$id_ec \" target=\"_self\"  title=\"Para registrar pagos NO identificados presione aqui\">No Identifcados Juventud</a>  ";
                        echo "</th> ";
                        echo "<th> ";
                        echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=$id_cap&&id_a=10000&&paso=9.1&&tipo_reg=2&&cuenta=19&&forma_p=4&&pago_en=2&&referecncia='AAAAAA000'&&id_ec=$id_ec \" target=\"_self\"  title=\"Para registrar pagos NO identificados presione aqui\">No Identifcados Sociedad</a>  ";
                        echo "</th> ";
                        echo "<th> ";
                        echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=$id_cap&&paso=17&&editar=1 \" target=\"_self\"  title=\"Alta de alumnos presione aqui\"> Alta</a>  ";
                        echo "</th> ";

                                    echo "</tr>  ";
                                echo "</thead>  ";

                                echo "<tbody>  ";
                                while ($row = mysqli_fetch_array($result)) {
                                   echo "<tr id=".$row['id_alumno']." bgcolor=$color onMouseOver=\"this.style.backgroundColor='#C0C0C0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
                                       echo "<td align=center><a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=$id_cap&&id_negocio=$id_negocio&&paso=1&&id_a=".$row['id_a']."&&paso=1&&escolaridad=$escolaridad&&tipo_reg=2\" target=\"_self\" class=\"menulinks\" title=\"Para ver más información presione aqui\"><img alt=\"\" src=\"images/details_open.png\" /></a>  </td>";
                                       echo "<td align=left class=tdtexto> ".$row['nombre']."  ".$row['referencia']." ".$row['id_a']."</td> ";
                                       echo "<td valign=middle class=tdtexto>".$row['escolaridad']." ".$row['grado']."  ".$row['grupo']."  ".$row['otros_c']." ";
                                       echo "<td align=center> <a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=$id_cap&&id_negocio$id_negocio&&paso=1100&&id_a=".$row['id_a']."&&escolaridad=".$row['escolaridadN']."&&referencia=".$row['referencia']."&&tipo_reg=1&&varCE=1&&ciclo_escolarANA=$ciclo_escolarANA&&otros_c=".$row['otros_c']."&&editar=2&&id_ec=$id_ec&&importe_ec=$importe_ec&&abono_ec=$abono_ec&&registros=$registros&&cuenta1=$cuenta1&&ceant=$ceant&&fecha_trans=$fecha_trans\" target=\"_self\" class=\"menulinks\" title=\"Para Continuar presione aqui\">$ciclo_escolarANA </a></td> ";
                                       
                                       echo "<td align=center> <a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=$id_cap&&id_negocio=$id_negocio&&paso=1100&&id_a=".$row['id_a']."&&escolaridad=".$row['escolaridadN']."&&referencia=".$row['referencia']."&&tipo_reg=1&&mes_hoyPCE=$mes_hoy&&varCE=$varCE&&ciclo_escolarANA=$ciclo_escolarN&&otros_c=".$row['otros_c']."&&editar=2&&id_ec=$id_ec&&importe_ec=$importe_ec&&abono_ec=$abono_ec&&registros=$registros&&cuenta1=$cuenta1&&ceant=0&&fecha_trans=$fecha_trans\" target=\"_self\" class=\"menulinks\" title=\"Para Continuar presione aqui\">$ciclo_escolarN </a></td> ";
                                        
                                       echo "</td>";
                                       echo "<td>".$row['palabrasclave']."</td>";
                                   echo "</tr>";

                                }
                                echo "</tbody> ";
                            echo "</table>";
                   echo"</div>";
                   echo " <input type=\"hidden\" name=\"ciclo_escolarANA\" value=\"".$ciclo_escolarANA."\">";
                   echo " <input type=\"hidden\" name=\"ciclo_escolarN\" value=\"".$ciclo_escolarN."\">";
                   
echo "<br><br>";
?>
<p><a href="http://www.arcoramexico.net/giocosa/pagina11.php?id_cap=<?echo $id_cap?>&&accion=1&&id_negocio=<?echo "$id_negocio";?>" target="_blank"><h7>Ver no identificados</h7></a></p>
<?php
echo "<br>";
}
elseif($paso==1100)
{

  $sqlquery = "SELECT
  if($tablenameA.pap_a_partir=0,'Septiembre', if($tablenameA.pap_a_partir=1,'Septiembre', if($tablenameA.pap_a_partir=2,'Octubre', if($tablenameA.pap_a_partir=3,'Noviembre', if($tablenameA.pap_a_partir=4,'Diciembre', if($tablenameA.pap_a_partir=5,'Enero', if($tablenameA.pap_a_partir=6,'Febrero', if($tablenameA.pap_a_partir=7,'Marzo', if($tablenameA.pap_a_partir=8,'Abril', if($tablenameA.pap_a_partir=9,'Mayo', if($tablenameA.pap_a_partir=10,'Junio', 'SIN DATO'))))))))))) as pap_a_partir_de
  FROM $tablenameA
  where
  $tablenameA.id=$id_a
  order by $tablenameA.apellido_pat, apellido_mat, nombre
  ";
  $result=mysqli_query($conexion, $sqlquery) or die('Error: '.mysqli_error($conexion)."<BR>Query: $sqlquery");
    while($rowPAP = mysqli_fetch_array($result))
    {
    $pap_a_partir_de = $rowPAP["pap_a_partir_de"];
    }
    
    echo "<div id=\"lista\" style=\"position:absolute; top: 140px; z_index:-1;\">";

     echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";
     echo "<table data-role=\"table\" id=\"table-custom-2\" data-mode=\"reflow\" class=\"ui-body-d ui-shadow table-stripe ui-responsive\" data-column-btn-theme=\"b\" data-column-btn-text=\"Ver Columnas...\" data-column-popup-theme=\"a\">";  //

     echo "<tr> ";
          echo "<th colspan=2> ";
          echo "<div align=\"justify\">INSTRUCCIONES: Seleccione el cobro que va a registrar, al terminar presione el botón <b>\"PRESIONE PARA CONTINUAR\". </b>";
          echo "</th> ";
     echo "</tr> ";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "   <td width=50% align=right class=tdtextoN>";
     echo "";
     echo "<input type=\"radio\" name=\"pagoANA\" value=\"9\" checked><a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=1101&&id_a=$id_a&&pagoANA=9&&ciclo_escolarANA=$ciclo_escolarANA&&escolaridad=$escolaridad&&id_ec=$id_ec&&importe_ec=$importe_ec&&abono_ec=$abono_ec&&registros=$registros&&cuenta1=$cuenta1&&ceant=$ceant&&fecha_trans=$fecha_trans\" target=\"_self\" class=\"atextoNS\" title=\"Para regresar a la lista presione aqui\">Colegiaturas</a>";
     echo "<br>";
     if($id_cap==1) {
     echo "<input type=\"radio\" name=\"pagoANA\" value=\"16\"><a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=1101&&id_a=$id_a&&pagoANA=16&&ciclo_escolarANA=$ciclo_escolarANA&&varCE=$varCE&&ceant=$ceant\" target=\"_self\" class=\"atextoNS\" title=\"Para regresar a la lista presione aqui\">Actualiza NO identificados</a>";
     echo "<br>";}
     echo "<input type=\"radio\" name=\"pagoANA\" value=\"10\"><a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=1101&&id_a=$id_a&&pagoANA=10&&ciclo_escolarANA=$ciclo_escolarANA&&varCE=$varCE&&id_ec=$id_ec&&importe_ec=$importe_ec&&abono_ec=$abono_ec&&registros=$registros&&cuenta1=$cuenta1&&ceant=$ceant\" target=\"_self\" class=\"atextoNS\" title=\"Para regresar a la lista presione aqui\">Inscripción Total</a>";
     echo "<br>";
     echo "<input type=\"radio\" name=\"pagoANA\" value=\"11\"><a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=1101&&id_a=$id_a&&pagoANA=11&&ciclo_escolarANA=$ciclo_escolarANA&&varCE=$varCE&&id_ec=$id_ec&&importe_ec=$importe_ec&&abono_ec=$abono_ec&&registros=$registros&&cuenta1=$cuenta1&&ceant=$ceant\" target=\"_self\" class=\"atextoNS\" title=\"Para regresar a la lista presione aqui\">Inscripción Parcial</a>";
     echo "<br>";
     echo "<input type=\"radio\" name=\"pagoANA\" value=\"4\"><a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=1101&&id_a=$id_a&&pagoANA=4&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" class=\"atextoNS\" title=\"Para regresar a la lista presione aqui\">Cuota Familiar</a>";
     echo "<br>";
     $sqlquery6j = "SELECT
                   max($tablenameROC.nota) as num_nota
                   FROM $tablenameROC
                   ";

                   $queryresult6j=mysqli_query($conexion, $sqlquery6j) or die('Error: '.mysqli_error($conexion)."<BR>Query6j: $sqlquery6j");
                         while($row = mysqli_fetch_array($queryresult6j))
                         {
                         $num_nota = $row["num_nota"];
                         }


     $sqlquery6k = "SELECT
                   $tablenameRD.id as id_nota
                   FROM $tablenameRD
                   where
                   $tablenameRD.nota=$num_nota
                   ";

                   $queryresult6k=mysqli_query($conexion, $sqlquery6k) or die('Error: '.mysqli_error($conexion)."<BR>Query6j: $sqlquery6k");
                         while($rowk = mysqli_fetch_array($queryresult6k))
                         {
                         $id_nota = $rowk["id_nota"];
                         }
                         //echo "id_nota -- $id_nota<br>";
     if($id_nota>0)
     {
      echo "<input type=\"radio\" name=\"pagoANA\" value=\"1\"><a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=1101&&id_a=$id_a&&pagoANA=1&&ciclo_escolarANA=$ciclo_escolarANA&&varCE=$varCE&&ceant=$ceant\" target=\"_self\" class=\"atextoNS\" title=\"Para regresar a la lista presione aqui\">Cuotas Anuales y Cuadernos</a>";
     }
     else
     {
      echo "<font color=crimson>";
      echo "Cuotas Anuales y Cuadernos. HAY UN ERROR CON LAS NOTAS, HAY QUE CORREGIR ANTES DE DAR DE ALTA OTRO REGISTRO";
      echo "</font>";
     }
     echo "</td>";
     echo "   <td width=50% align=left class=tdtextoN>";
     echo "<br>";
     $sqlquery6l = "SELECT
                   $tablenameA.otros_c
                   FROM $tablenameA
                   where
                   $tablenameA.id=$id_a
                   ";

                   $queryresult6l=mysqli_query($conexion, $sqlquery6l) or die('Error: '.mysqli_error($conexion)."<BR>Query6j: $sqlquery6l");
                         while($rowk = mysqli_fetch_array($queryresult6l))
                         {
                         $otros_c = $rowk["otros_c"];
                         }

     if($otros_c>0)
     {
     echo "<input type=\"radio\" name=\"pagoANA\" value=\"5\"><a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=1101&&id_a=$id_a&&pagoANA=5&&ciclo_escolarANA=$ciclo_escolarANA&&otros_c=$otros_c&&id_ec=$id_ec&&importe_ec=$importe_ec&&abono_ec=$abono_ec&&registros=$registros&&cuenta1=$cuenta1&&ceant=$ceant\" target=\"_self\" class=\"atextoNS\" title=\"Para regresar a la lista presione aqui\">PAP a partir de $pap_a_partir_de</a>";
     echo "<br>";
     }
     echo "<input type=\"radio\" name=\"pagoANA\" value=\"14\"><a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=1101&&id_a=$id_a&&pagoANA=14&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" class=\"atextoNS\" title=\"Para regresar a la lista presione aqui\">Actualiza para Cobro Colegiaturas</a>";
     echo "<br>";
     echo "<input type=\"radio\" name=\"pagoANA\" value=\"12\"><a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=1101&&id_a=$id_a&&pagoANA=12&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" class=\"atextoNS\" title=\"Para regresar a la lista presione aqui\">Talleres</a>";
     echo "<br>";
     echo "<input type=\"radio\" name=\"pagoANA\" value=\"15\"><a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=1101&&id_a=$id_a&&pagoANA=15&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" class=\"atextoNS\" title=\"Para regresar a la lista presione aqui\">Alta de Facturas</a>";
     echo "<br>";
     echo "<input type=\"radio\" name=\"pagoANA\" value=\"17\"><a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=1101&&id_a=$id_a&&pagoANA=17&&ciclo_escolarANA=$ciclo_escolarANA&&editar=2&&ceant=$ceant\" target=\"_self\" class=\"atextoNS\" title=\"Para regresar a la lista presione aqui\">Editar registro de alumnos</a>";
     echo "<br>";
     echo "<input type=\"radio\" name=\"pagoANA\" value=\"1000\"><a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=1101&&id_a=$id_a&&pagoANA=1000&&ciclo_escolarANA=$ciclo_escolarANA&&varCE=$varCE&&ceant=$ceant\" target=\"_self\" class=\"atextoNS\" title=\"Para regresar a la lista presione aqui\">Estado de Cuenta</a>";
     echo "<br>";
     echo "<input type=\"radio\" name=\"pagoANA\" value=\"18\"><a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=1101&&id_a=$id_a&&pagoANA=18&&ciclo_escolarANA=$ciclo_escolarANA&&varCE=$varCE&&ceant=$ceant\" target=\"_self\" class=\"atextoNS\" title=\"Para regresar a la lista presione aqui\">Documentos</a>";
     echo "<br>";
     echo "<input type=\"radio\" name=\"pagoANA\" value=\"18\"><a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=1101&&id_a=$id_a&&pagoANA=21&&ciclo_escolarANA=$ciclo_escolarANA&&varCE=$varCE&&ceant=$ceant\" target=\"_self\" class=\"atextoNS\" title=\"Para regresar a la lista presione aqui\">Alta y Baja PAP</a>";
     echo "   </td>";
     echo "   </tr>" ;


     echo " <input type=\"hidden\" name=\"paso\" value=\"1101\">";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td colspan=2 align=center> ";
     echo " <input type=\"Submit\" name=\"Siguiente\" value=\"Presione para Continuar\" title=\"Presione para Actualizar la información \">";
     echo "</td> ";
     echo "</tr>\n";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td colspan=2 align=left> ";
     echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=$id_cap&&id_a=$id_a&&paso=171 \" target=\"_self\" class=\"menulinks\" title=\"Para dar de baja temporal presione aqui\" onclick=\"baja_temporal()\">Baja temporal</a>";
     echo "</td> ";
     echo "</tr>\n";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td colspan=2 align=left> ";
     echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=$id_cap&&id_a=$id_a&&paso=173 \" target=\"_self\" class=\"menulinks\" title=\"Para dar de Alta presione aqui\">Alta</a>";
     echo "</td> ";
     echo "</tr>\n";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td colspan=2 align=left> ";
     echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=$id_cap&&id_a=$id_a&&paso=172 \" target=\"_self\" class=\"menulinks\" title=\"Para dar de baja definitiva presione aqui\" onclick=\"baja_definitiva()\">Baja definitiva</a>";
     echo "</td> ";
     echo "</tr>\n";


     echo "</table>";
echo "</div>";     
}
elseif($paso==1)//CUOTA FAMILIAR
{
echo "<div id=\"lista\" style=\"position:absolute; top: 140px; z_index:-1;\">";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";

              $sqlqueryA = "SELECT
               $tablenameA.escolaridad,
               $tablenameA.grado
               FROM $tablenameA
               where
               $tablenameA.id=".$id_a."
               ";
               $queryresultA=mysqli_query($conexion, $sqlqueryA) or die('Error: '.mysqli_error($conexion)."<BR>QueryA: $sqlqueryA");
                         while($row = mysqli_fetch_array($queryresultA))
                         {
                         $escolaridad = $row["escolaridad"];
                         $grado = $row["grado"];
                         }

         $mes_hoy=date("m");

         if($mes_hoy>=3 and $mes_hoy<=7)
         {
               if($escolaridad==3)
               {
                  if($grado==6)
                  {
                   $escolaridad=4;
                   $grado=1;
                  }
                  elseif($grado>=1 and $grado<=5)
                  {
                   $escolaridadl="Primaria";
                  }
               }
               elseif($escolaridad==4)
               {
                  if($grado==3)
                  {
                   $escolaridad=7;
                   $grado=1;
                  }
                  elseif($grado==2)
                  {
                   $grado=3;
                   $escolaridadl="Secundaria";
                  }
                  elseif($grado==1)
                  {
                   $grado=2;
                   $escolaridadl="Secundaria";
                  }
               }
               elseif($escolaridad==2)
               {
                   $escolaridad=3;
                   $grado=1;
               }
               elseif($escolaridad==1)
               {
                   if($grado<=2)
                   {
                   $escolaridad=1;
                   }
                   elseif($grado==3)
                   {
                   $escolaridad=2;
                   $grado=1;
                   }
               }
               elseif($escolaridad==0)
               {
                   $escolaridad=1;
                   $grado=1;
               }
               elseif($escolaridad==7)
               {
                  $escolaridad=7;
                  if($grado==1)
                  {
                    $grado=2;
                  }
                  elseif($grado==2)
                  {
                    $grado=3;
                  }
                  elseif($grado==3)
                  {
                    $grado=4;
                  }
                  elseif($grado==4)
                  {
                    $grado=5;
                  }
                  elseif($grado==5)
                  {
                    $grado=6;
                  }
               }
          }

          $mes_hoy=date("m");

                   $sqlquery6j = "SELECT
                   $tablenameROC.id as id_roc,
                   ($tablenameROC.precio-sum($tablenameROC.importe_pagado)) as saldo_t
                   FROM $tablenameROC
                   where
                   $tablenameROC.id_alumno=$id_a and
                   $tablenameROC.cuotas_libros=4 and
                   $tablenameROC.ciclo_escolar='$ciclo_escolarANA'
                   group by $tablenameROC.id_alumno, $tablenameROC.ciclo_escolar
                   ";
                   $queryresult6j=mysqli_query($conexion, $sqlquery6j) or die('Error: '.mysqli_error($conexion)."<BR>Query6j: $sqlquery6j");
                         while($row = mysqli_fetch_array($queryresult6j))
                         {
                         $id_roc = $row["id_roc"];
                         $saldo_t = $row["saldo_t"];
                         }

                   $sqlquery6b = "SELECT
                   $tablenameOC.id as id_oc,
                   $tablenameOC.concepto as titulo,
                   format($tablenameOC.importe,2) as importe,
                   $tablenameOC.grado,
                   $tablenameOC.ciclo_escolar,
                   $tablenameOC.cuotas_cuadernos as cuotas_cuadernosOC,
                   if($tablenameOC.escolaridad=1, ' Preescolar' , if($tablenameOC.escolaridad=2, ' Preescolar' , if($tablenameOC.escolaridad=6, ' Preescolar' , if($tablenameOC.escolaridad=3, ' Primaria' , if($tablenameOC.escolaridad=4, ' Secuandaria' , if($tablenameOC.escolaridad=7, ' Preparatoria' , if($tablenameOC.escolaridad=0, ' Toda Escuela' , ' '))))))) as escolaridad,
                   if($tablenameOC.grupo=0, ' Ambos', if($tablenameOC.grupo=1, ' A', if($tablenameOC.grupo=2, ' B', if($tablenameOC.grupo=3, ' C', '')))) as grupo
                   FROM $tablenameOC
                   where
                   $tablenameOC.ciclo_escolar='$ciclo_escolarANA' and
                   ($tablenameOC.escolaridad=$escolaridad or $tablenameOC.escolaridad=0) and
                   $tablenameOC.cuotas_cuadernos=4 and
                   $tablenameOC.concepto like '%familiar%'
                   order by $tablenameOC.escolaridad, $tablenameOC.concepto, $tablenameOC.grado
                   ";
                   $queryresult6b=mysqli_query($conexion, $sqlquery6b) or die('Error: '.mysqli_error($conexion)."<BR>Query6b: $sqlquery6b");
                   $filas4=mysqli_num_rows($queryresult6b);


              echo "<font face=tahoma color=#959595>";
              echo "Seleccione la cuota presionando <b>ACEPTAR</b> sobre la lónea correspondiente.  ";
              echo "</font>";
              echo "<br>";
              echo "</font>";
              echo "<font face=tahoma>";
              echo "<table data-role=\"table\" id=\"table-custom-3\" data-mode=\"columntoggle\" class=\"ui-body-d ui-shadow table-stripe ui-responsive\" data-column-btn-theme=\"b\" data-column-btn-text=\"Ver Columnas...\" data-column-popup-theme=\"a\">";
              {
              echo"<thead>";
              echo"<tr class=\"ui-bar-d\">";
              echo "<th data-priority=\"2\">";
              echo " Titulo:";
              echo "</th> ";
              echo "<th>";
              echo " Importe:";
              echo "</th> ";
              echo "<th>";
              echo " Grado y Grupo:";
              echo "</th> ";
              echo "<th data-priority=\"1\">";
              echo "<br>";
              echo "</th> ";
              echo "</tr> ";
              echo"</thead>";
              }
              $lista_colores=array('#EBEBEB','#fffffd');
              $num_colores=2;
              $indice=0;
            while (@$row2=mysqli_fetch_array($queryresult6b))
              {
              $color=$lista_colores[$indice % $num_colores]; 
              $indice++;
              echo "<tbody>";
              echo "<tr bgcolor=$color onMouseOver=\"this.style.backgroundColor='#A4A4A4'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
              echo "<th align=left> ";
              echo $row2["titulo"];
              echo "</th\n> ";
              echo "<td align=right> ";
              echo $row2["importe"];
              echo "</td> ";
              echo "<td align=right> ";
              echo $row2["escolaridad"];
              echo " ";
              echo $row2["grado"];
              echo " ";
              echo $row2["grupo"];
              echo " ";
              echo $row2["ciclo_escolar"];
              echo "</td> ";
              echo "<td> ";
              echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&id_oc=".$row2["id_oc"]."&&paso=2&&id_a=$id_a&&cambiar=1&&id_negocio=$id_negocio&&bloque=$bloque&&ciclo_escolarANA=$ciclo_escolarANA&&pagoANA=$pagoANA&&ceant=$ceant\" target=\"_self\" class=\"menulinks\" title=\"Para Agregar este concepto presione aqui\">Aceptar</a><br> ";
              echo "</td>";
              echo "</tr\n>";
              echo"</tbody>";
              }
              echo "   </table>";
              echo "</font>";
echo "</div>";              
}
elseif($paso==2)//
{

     $sqlquery6x = "SELECT
                   $tablenameOC.id as id_oc,
                   $tablenameOC.concepto as titulo,
                   $tablenameOC.importe as precio
                   FROM $tablenameOC
                   where
                   $tablenameOC.id=$id_oc
                   ";
                   $queryresult6x=mysqli_query($conexion, $sqlquery6x) or die('Error: '.mysqli_error($conexion)."<BR>Query6x: $sqlquery6x");
                         while($row = mysqli_fetch_array($queryresult6x))
                         {
                         $titulo = $row["titulo"];
                         $precio = $row["precio"];
                         }


     echo "<table data-role=\"table\" id=\"table-custom-2\" data-mode=\"reflow\" class=\"ui-body-d ui-shadow table-stripe ui-responsive\" data-column-btn-theme=\"b\" data-column-btn-text=\"Ver Columnas...\" data-column-popup-theme=\"a\">";  //

     echo "<tr> ";
          echo "<th colspan=2> ";
          echo "<div align=\"justify\">INSTRUCCIONES: Si el costo de la Cuota Familiar es diferente al que aparece, anote el correcto, y anote la cantidad pagada, al terminar presione el botón <b>\"PRESIONE PARA CONTINUAR\". </b>";
          echo "</th> ";
     echo "</tr> ";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Anote el Precio (*):</div>";
     echo "</td> ";
     echo "<td width=60%> ";
     echo " <input type=\"text\" name=\"precio\" value=\"$precio\" size=\"15\" maxlength=\"15\" style=\"text-align:left\" placeholder=\"Precio\" required>";
     echo "</td> ";
     echo "</tr> ";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Anote la cantidad cobrada (*):</div>";
     echo "</td> ";
     echo "<td width=60%> ";
     echo " <input type=\"text\" name=\"importe_pagado\" value=\"$precio\" size=\"15\" maxlength=\"15\" style=\"text-align:left\" placeholder=\"Importe Pagado\" required>";
     echo "</td> ";
     echo "</tr> ";

     $sqlquery1 = "SELECT
     $tablename1.id as id_c,
     $tablename1.cuenta,
     $tablename1.banco,
     $tablename2.id as id_b,
     $tablename2.nombre as banco
     FROM $tablename1
     left join $tablename2 on $tablename1.banco=$tablename2.id
     where
     $tablename1.baja=0
     order by $tablename1.cuenta
     ";
     $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1: $sqlquery1");

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td td width=20% align=right class=texto>";
     echo "<div align=right>Seleccione la cuenta (si es necesario cambiela):</div>";
     echo "</td>\n";
     echo "<td td width=30%>";
     echo "         <select name=\"cuenta\" required>" ;
     echo "         <option></option>";
     while ($row=mysqli_fetch_array($queryresult1))

     {
     echo "         <option value=\"".$row["id_c"]."\">" . $row["cuenta"] . ' ' . $row["banco"] . "</option>";
     }
     echo "</td> ";
     echo "</tr> ";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "   <td width=30% align=right class=texto>";
     if($ingreso==1)
     {
     echo "Forma de Cobro";
     }
     elseif($ingreso==2)
     {
     echo "Forma de Pago";
     }
     echo "   </td>";
     echo "   <td width=70% align=left>";
     if($forma_p=="")
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\">Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\"  checked>Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred. Int.";
     }
     elseif($forma_p==1)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\"  checked>Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred. Int.";
     }
     elseif($forma_p==2)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\" checked>Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred. Int.";
     }
     elseif($forma_p==3)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\" checked>T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred. Int.";
     }
     elseif($forma_p==4)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\" checked>Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred. Int.";
     }
     elseif($forma_p==5)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\" checked>T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred. Int.";
     }
     elseif($forma_p==6)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\" checked>T. Cred. Int.";
     }
     echo "   </td>";
     echo "   </tr>" ;

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Anote el N�mero de cheque o transferencia:</div>";
     echo "</td> ";
     echo "<td width=60%> ";
     echo "<input type=\"text\" name=\"numero_d\" value=\"$numero_d\" size=\"15\" maxlength=\"15\" placeholder=\"Anote el n�m. de Cheque o Transf.\" tooltipText=\"Si seleccion� Cheque o Tarjeta de Cr�dito, anote el n�mero de cheque o el n�mero de autorización de la tarjeta de cr�dito\">";
     echo "</td> ";
     echo "</tr> ";

     echo " <input type=\"hidden\" name=\"paso\" value=\"20\">";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td colspan=2 align=center> ";
     echo " <input type=\"Submit\" name=\"Siguiente\" value=\"Presione para Continuar\" title=\"Presione para Actualizar la información \">";
     echo "</td> ";
     echo "</tr>\n";
     echo "</table>";
}
elseif($paso==3)
{
//echo"paso 3<br>";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&id_ec=$id_ec&&importe_ec=$importe_ec&&abono_ec=$abono_ec&&registros=$registros&&cuenta1=$cuenta1\" target=\"_self\" class=\"menulinks\" title=\"Para regresar a la lista presione aqui\">REGRESAR</a><br> ";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=4&&id_negocio=$id_negocio&&cuenta=$cuenta&&numero_d=$numero_d&&forma_p=$forma_p&&id_a=$id_a&&tipo_reg=$tipo_reg&&nota=$nota&&pagoANA=$pagoANA&&bloque=$bloque&&mes_hoyPCE=$mes_hoyPCE&&varCE=$varCE&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant&&id_ec=$id_ec&&importe_ec=$importe_ec&&abono_ec=$abono_ec&&registros=$registros&&cuenta1=$cuenta1\" target=\"_self\" class=\"menulinks\" title=\"Para regresar a la lista presione aqui\">OTRO REGISTRO</a><br> ";

    $sqlquery6h = "SELECT
                   $tablenameROC.id as id_roc,
                   $tablenameROC.id_concepto,
                   $tablenameROC.precio,
                   sum($tablenameROC.importe_pagado) as importe_pagado,
                   $tablenameROC.saldo,
                   $tablenameROC.pago_total,
                   $tablenameROC.nota,
                   $tablenameROC.ciclo_escolar,
                   $tablenameOC.concepto,
                   $tablenameOC.id as id_oc
                   FROM $tablenameROC
                   left join $tablenameOC on $tablenameROC.id_concepto=$tablenameOC.id
                   where
                   $tablenameROC.id_alumno=$id_a and
                   $tablenameROC.ciclo_escolar='$ciclo_escolarANA' and
                   $tablenameROC.nota=$nota
                   group by $tablenameROC.id_concepto
                   ";
                   $queryresult6h=mysqli_query($conexion, $sqlquery6h) or die('Error: '.mysqli_error($conexion)."<BR>Query6h: $sqlquery6h");

                   $filas2=mysqli_num_rows($queryresult6h);

    $sqlquery6h1 = "SELECT
                   sum($tablenameROC.importe_pagado) as importe_pagadot
                   FROM $tablenameROC
                   left join $tablenameOC on $tablenameROC.id_concepto=$tablenameOC.id
                   where
                   $tablenameROC.id_alumno=$id_a and
                   $tablenameROC.ciclo_escolar='$ciclo_escolarANA' and
                   $tablenameROC.nota=$nota
                   ";
                   $queryresult6h1=mysqli_query($conexion, $sqlquery6h1) or die('Error: '.mysqli_error($conexion)."<BR>Query6h1: $sqlquery6h1");
                         while($row = mysqli_fetch_array($queryresult6h1))
                         {
                         $importe_pagadot = $row["importe_pagadot"];
                         }

              echo "<font face=tahoma color=#959595>";
              echo "Nivel $escolaridad Grado $grado. Para seleccionar otra cuota presione <b>OTRO REGISTRO</b>, si ya <font color=crimson>NO va a registrar otra cuota presione IMPRIME NOTA para <b>guardar la información</b>, esto es muy importante.</font> Importe Pagado $importe_pagadot";
              echo "</font>";
              echo "<br>";
              echo "</font>";
              echo "<font face=tahoma>";
              echo "<table data-role=\"table\" id=\"table-custom-3\" data-mode=\"columntoggle\" class=\"ui-body-d ui-shadow table-stripe ui-responsive\" data-column-btn-theme=\"b\" data-column-btn-text=\"Ver Columnas...\" data-column-popup-theme=\"a\">";
              {
              echo"<thead>";
              echo"<tr class=\"ui-bar-d\">";
              echo "<th data-priority=\"1\">";
              echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&id_oc=".$row2["id_oc"]."&&paso=31&&id_a=$id_a&&cambiar=1&&id_negocio=$id_negocio&&cuenta=$cuenta&&tipo_reg=2&&forma_p=$forma_p&&numero_d=$numero_d&&grado=$grado&&escolaridad=$escolaridad&&hijo=1&&bloque=1&&pagoANA=$pagoANA&&nota=$nota\" target=\"_self\" class=\"menulinks\" title=\"Para Agregar este concepto presione aqui\">Eliminar en Bloque</a><br> ";
              echo "</th> ";
              echo "</tr> ";
              echo"<tr class=\"ui-bar-d\">";
              echo "<th data-priority=\"2\">";
              echo " Concepto:";
              echo "</th> ";
              echo "<th>";
              echo " Costo:";
              echo "</th> ";
              echo "<th>";
              echo " Importe Pagado:";
              echo "</th> ";
              echo "<th data-priority=\"1\">";
              echo "<br>";
              echo "</th> ";
              echo "<th data-priority=\"1\">";
              echo "<br>";
              echo "</th> ";
              echo "</tr> ";
              echo"</thead>";
              }
              $lista_colores=array('#EBEBEB','#fffffd');
              $num_colores=2;
              $indice=0;
            while (@$row2=mysqli_fetch_array($queryresult6h))
              {
              $color=$lista_colores[$indice % $num_colores]; 
              $indice++;
              echo "<tbody>";
              echo "<tr bgcolor=$color onMouseOver=\"this.style.backgroundColor='#A4A4A4'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
              echo "<th align=left> ";
              echo $row2["concepto"];
              echo "</th\n> ";
              echo "<td align=right> ";
              echo $row2["precio"];
              echo "</td> ";
              echo "<td align=right> ";
              echo $row2["importe_pagado"];
              echo "</td> ";
              echo "<td> ";
              if($tipo_reg=="" or $tipo_reg==1)
              {
              echo "<a href=\"7imprime_lista_pagos_oc.php?id_cap=".$id_cap."&&accion=$accion&&id_negocio=$id_negocio&&nota=$nota&&id_a=$id_a&&ciclo_escolarANA=".$row2["ciclo_escolar"]."&&escolaridad=$escolaridad&&cua_cuo=$cua_cuo&&pagoANA=$pagoANA&&varCE=$varCE\" target=\"_blank\" class=\"menulinks\" title=\"Para impriir el recibo presione aqui\">Imprime Nota</a><br> ";
              }
              elseif($tipo_reg==2)
              {
              echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&accion=$accion&&id_negocio=$id_negocio&&nota=$nota&&id_a=$id_a&&paso=60&&cuenta=$cuenta&&numero_d=$numero_d&&forma_p=$forma_p&&escolaridad=$escolaridad&&cua_cuo=$cua_cuo&&pagoANA=$pagoANA&&ciclo_escolarANA=".$row2["ciclo_escolar"]."\" target=\"_self\" class=\"menulinks\" title=\"Para impriir el recibo presione aqui\">Imprime Nota</a><br> ";
              }
              echo "</td>";
              echo "<td> ";
              echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&accion=$accion&&id_negocio=$id_negocio&&nota=$nota&&id_a=$id_a&&paso=30&&cuenta=$cuenta&&numero_d=$numero_d&&forma_p=$forma_p&&escolaridad=$escolaridad&&id_roc=".$row2["id_roc"]."&&cua_cuo=$cua_cuo&&pagoANA=$pagoANA&&ciclo_escolarANA=".$row2["ciclo_escolar"]."&&tipo_reg=$tipo_reg\" target=\"_self\" class=\"menulinks\" title=\"Para Agregar este concepto presione aqui\">Eliminar</a><br> ";
              echo "</td> ";
              echo "</tr\n>";
              echo"</tbody>";
              }
              echo "   </table>";
              echo "</font>";

}
elseif($paso==4)//CUOTAS ANUALES Y CUADERNOS
{
echo "<div id=\"lista\" style=\"position:absolute; top: 130px; z_index:-1;\">";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";
              $sqlqueryA = "SELECT
               $tablenameA.escolaridad,
               $tablenameA.grado
               FROM $tablenameA
               where
               $tablenameA.id=".$id_a."
               ";
               $queryresultA=mysqli_query($conexion, $sqlqueryA) or die('Error: '.mysqli_error($conexion)."<BR>QueryA: $sqlqueryA");
                         while($row = mysqli_fetch_array($queryresultA))
                         {
                         $escolaridad = $row["escolaridad"];
                         $grado = $row["grado"];
                         }
//echo "varCE=$varCE=";
         if($varCE==2)
         {
               if($escolaridad==3)
               {
                  if($grado==6)
                  {
                   $escolaridad=4;
                   $grado=1;
                  }
                  elseif($grado>=1 and $grado<=5)
                  {
                   $escolaridadl="Primaria";
                   $grado=$grado + 1;
                  }
               }
               elseif($escolaridad==4)
               {
                  if($grado==3)
                  {
                   $escolaridad=7;
                   $grado=1;
                  }
                  elseif($grado>=1 and $grado<=2)
                  {
                   $escolaridadl="Secundaria";
                   $grado=$grado + 1;
                  }
               }
               elseif($escolaridad==2)
               {
                   $escolaridad=3;
                   $grado=1;
               }
               elseif($escolaridad==1)
               {
                   if($grado<=2)
                   {
                   $escolaridad=1;
                   $grado=$grado + 1;
                   }
                   elseif($grado==3)
                   {
                   $escolaridad=2;
                   $grado=1;
                   }
               }
               elseif($escolaridad==0)
               {
                   $escolaridad=1;
                   $grado=1;
               }
               elseif($escolaridad==7)
               {
                  $escolaridad=7;
                  $grado=$grado + 1;
               }
          }

          //echo "escolaridad y grado $escolaridad $grado<br>";

                   $sqlquery6j = "SELECT
                   $tablenameROC.id as id_roc,
                   ($tablenameROC.precio-sum($tablenameROC.importe_pagado)) as saldo_t
                   FROM $tablenameROC
                   where
                   $tablenameROC.id_alumno=$id_a and
                   $tablenameROC.ciclo_escolar='$ciclo_escolarANA' and
                   $tablenameROC.cuotas_libros=1
                   group by $tablenameROC.id_alumno, $tablenameROC.ciclo_escolar
                   ";

                   $queryresult6j=mysqli_query($conexion, $sqlquery6j) or die('Error: '.mysqli_error($conexion)."<BR>Query6j: $sqlquery6j");
                         while($row = mysqli_fetch_array($queryresult6j))
                         {
                         $id_roc = $row["id_roc"];
                         $saldo_t = $row["saldo_t"];
                         }
             //echo "id_roc $id_roc $saldo_t<br>";
             $id_roc=0;
             if($id_roc==0 or $id_roc=="")
             {
               //echo "entro id_roc 0";
               if($escolaridad==7)
               {
                   $sqlquery6b = "SELECT
                   $tablenameOC.id as id_oc,
                   $tablenameOC.concepto as titulo,
                   format($tablenameOC.importe,2) as importe,
                   $tablenameOC.grado,
                   $tablenameOC.ciclo_escolar,
                   $tablenameOC.exepcion,
                   $tablenameOC.cuotas_cuadernos as cuotas_cuadernosOC,
                   if($tablenameOC.escolaridad=1, ' Preescolar' , if($tablenameOC.escolaridad=2, ' Preescolar' , if($tablenameOC.escolaridad=6, ' Preescolar' , if($tablenameOC.escolaridad=3, ' Primaria' , if($tablenameOC.escolaridad=4, ' Secundaria' , if($tablenameOC.escolaridad=7, ' Preparatoria' , if($tablenameOC.escolaridad=0, ' Toda Escuela' , ' '))))))) as escolaridad,
                   if($tablenameOC.grupo=0, ' Ambos', if($tablenameOC.grupo=1, ' A', if($tablenameOC.grupo=2, ' B', if($tablenameOC.grupo=3, ' C', '')))) as grupo
                   FROM $tablenameOC
                   where
                   $tablenameOC.ciclo_escolar='$ciclo_escolarANA' and
                   $tablenameOC.tipo_pago!=8 and   
                   ($tablenameOC.cuotas_cuadernos=1 or $tablenameOC.cuotas_cuadernos=2 or $tablenameOC.cuotas_cuadernos=3) and
                   ($tablenameOC.escolaridad=$escolaridad or $tablenameOC.escolaridad=0) and
                   ($tablenameOC.grado=$grado or $tablenameOC.grado=0) and
                   $tablenameOC.exepcion=0
                   order by $tablenameOC.cuotas_cuadernos DESC, $tablenameOC.orden 
                   ";
               }
               else
               {
                $sqlquery6b = "SELECT
                   $tablenameOC.id as id_oc,
                   $tablenameOC.concepto as titulo,
                   format($tablenameOC.importe,2) as importe,
                   $tablenameOC.grado,
                   $tablenameOC.ciclo_escolar,
                   $tablenameOC.exepcion,
                   $tablenameOC.cuotas_cuadernos as cuotas_cuadernosOC,
                   if($tablenameOC.escolaridad=1, ' Preescolar' , if($tablenameOC.escolaridad=2, ' Preescolar' , if($tablenameOC.escolaridad=6, ' Preescolar' , if($tablenameOC.escolaridad=3, ' Primaria' , if($tablenameOC.escolaridad=4, ' Secundaria' , if($tablenameOC.escolaridad=7, ' Preparatoria' , if($tablenameOC.escolaridad=0, ' Toda Escuela' , ' '))))))) as escolaridad,
                   if($tablenameOC.grupo=0, ' Ambos', if($tablenameOC.grupo=1, ' A', if($tablenameOC.grupo=2, ' B', if($tablenameOC.grupo=3, ' C', '')))) as grupo
                   FROM $tablenameOC
                   where
                   $tablenameOC.ciclo_escolar='$ciclo_escolarANA' and
                   $tablenameOC.tipo_pago!=8 and   
                   ($tablenameOC.cuotas_cuadernos=1 or $tablenameOC.cuotas_cuadernos=2 or $tablenameOC.cuotas_cuadernos=3) and
                   ($tablenameOC.escolaridad=$escolaridad or $tablenameOC.escolaridad=0) and
                   ($tablenameOC.grado=$grado or $tablenameOC.grado=0)
                   order by $tablenameOC.cuotas_cuadernos DESC, $tablenameOC.orden 
                   ";
               }    
                   $queryresult6b=mysqli_query($conexion, $sqlquery6b) or die('Error: '.mysqli_error($conexion)."<BR>Query6b: $sqlquery6b");
                   $filas4=mysqli_num_rows($queryresult6b);

              echo "<font face=tahoma color=#959595>";
              echo "Seleccione la cuota presionando <b>ACEPTAR</b> sobre la línea correspondiente Nivel $escolaridad - Grado $grado.";
              echo "</font>";
              echo "<font face=tahoma>";
              echo "<table data-role=\"table\" id=\"table-custom-3\" data-mode=\"columntoggle\" class=\"ui-body-d ui-shadow table-stripe ui-responsive\" data-column-btn-theme=\"b\" data-column-btn-text=\"Ver Columnas...\" data-column-popup-theme=\"a\">";
              {
              echo"<thead>";
              if($bloque=="" or $bloque==0)
              {
              echo"<tr class=\"ui-bar-d\">";
              echo "<th data-priority=\"1\">";
              echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&id_oc=".$row2["id_oc"]."&&paso=7&&id_a=$id_a&&cambiar=1&&id_negocio=$id_negocio&&cuenta=$cuenta&&tipo_reg=2&&forma_p=$forma_p&&numero_d=$numero_d&&grado=$grado&&escolaridad=$escolaridad&&hijo=1&&ciclo_escolarANA=$ciclo_escolarANA&&bloque=1&&pagoANA=$pagoANA&&mes_hoyPCE=$mes_hoyPCE&&varCE=$varCE&&ceant=$ceant\" target=\"_self\" class=\"menulinks\" title=\"Para Agregar este concepto presione aqui\">Cobro en Bloque</a><br> ";
              echo "</th> ";
              echo "</tr> ";
              }
              echo"<tr class=\"ui-bar-d\">";
              echo "<th data-priority=\"2\">";
              echo " Titulo:";
              echo "</th> ";
              echo "<th>";
              echo " Importe:";
              echo "</th> ";
              echo "<th>";
              echo " Grado y Grupo:";
              echo "</th> ";
              echo "<th data-priority=\"1\">";
              echo "<br>";
              echo "</th> ";
              echo "</tr> ";
              echo"</thead>";
              }
              $lista_colores=array('#EBEBEB','#fffffd');
              $num_colores=2;
              $indice=0;
            while (@$row2=mysqli_fetch_array($queryresult6b))
              {
              $color=$lista_colores[$indice % $num_colores]; 
              $indice++;
              echo "<tbody>";
              echo "<tr bgcolor=$color onMouseOver=\"this.style.backgroundColor='#A4A4A4'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
              echo "<th align=left> ";
              echo $row2["titulo"];
              echo "</th\n> ";
              echo "<td align=right> ";
              echo $row2["importe"];
              echo "</td> ";
              echo "<td align=right> ";
              echo $row2["escolaridad"];
              echo " ";
              echo $row2["grado"];
              echo " ";
              echo $row2["grupo"];
              echo " ";
              echo $row2["ciclo_escolar"];
              echo "</td> ";
              echo "<td> ";
              //echo $row2["id_oc"];
              //echo "<br>";
                if($nota!="")
                {
                   $sqlquery6bx = "SELECT
                   $tablenameROC.id_concepto as id_ocA
                   FROM $tablenameROC
                   where
                   $tablenameROC.ciclo_escolar='$ciclo_escolarANA' and
                   $tablenameROC.id_alumno='$id_a' and
                   $tablenameROC.id_concepto=".$row2["id_oc"]." and
                   $tablenameROC.nota=$nota
                   ";
                   $queryresult6bx=mysqli_query($conexion, $sqlquery6bx) or die('Error: '.mysqli_error($conexion)."<BR>Query6bx: $sqlquery6bx");
                   $filas4a=mysqli_num_rows($queryresult6bx);
                   //echo "filas -- $filas4a<br>";
                }
                else
                {
                  $filas4a=0;
                }

                   if($filas4a>0)
                   {
                    //echo "Ya se registr�";
                    $filas4a=0;
                   }
                   else
                   {
                   echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&id_oc=".$row2["id_oc"]."&&paso=5&&id_a=$id_a&&cambiar=1&&id_negocio=$id_negocio&&cuenta=$cuenta&&tipo_reg=2&&forma_p=$forma_p&&numero_d=$numero_d&&grado=$grado&&escolaridad=$escolaridad&&ciclo_escolarANA=$ciclo_escolarANA&&pagoANA=$pagoANA&&bloque=$bloque&&mes_hoyPCE=$mes_hoyPCE&&varCE=$varCE&&ceant=$ceant\" target=\"_self\" class=\"menulinks\" title=\"Para Agregar este concepto presione aqui\">Aceptar</a><br> ";
                    $filas4a=0;
                   }
              echo "</td>";
              echo "</tr\n>";
              echo"</tbody>";
              }
              echo "   </table>";
              echo "</font>";
             }
             elseif($id_roc>0)
             {
                echo "entro id_roc >0";
                   $sqlquery6h = "SELECT
                   $tablenameROC.id as id_roc,
                   $tablenameROC.id_concepto,
                   $tablenameROC.precio,
                   $tablenameROC.importe_pagado as importe_pagado_incompleto,
                   $tablenameROC.saldo,
                   $tablenameROC.nota,
                   $tablenameROC.pago_total,
                   $tablenameOC.concepto,
                   $tablenameOC.id as id_oc
                   FROM $tablenameROC
                   left join $tablenameOC on $tablenameROC.id_concepto=$tablenameOC.id
                   where
                   $tablenameROC.id_alumno=$id_a and
                   $tablenameROC.ciclo_escolar='$ciclo_escolarANA'
                   ";
                   $queryresult6h=mysqli_query($conexion, $sqlquery6h) or die('Error: '.mysqli_error($conexion)."<BR>Query6h: $sqlquery6h");

                   $filas2=mysqli_num_rows($queryresult6h);

              echo "<font face=tahoma color=#959595>";
              echo "Seleccione la cuota presionando <b>ACEPTAR</b> sobre la lónea correspondiente.";
              echo "</font>";
              echo "<br>";
              echo "</font>";
              echo "<font face=tahoma>";
              echo "<table data-role=\"table\" id=\"table-custom-3\" data-mode=\"columntoggle\" class=\"ui-body-d ui-shadow table-stripe ui-responsive\" data-column-btn-theme=\"b\" data-column-btn-text=\"Ver Columnas...\" data-column-popup-theme=\"a\">";
              {
              echo"<thead>";
              echo"<tr class=\"ui-bar-d\">";
              echo "<th data-priority=\"2\">";
              echo " Concepto:";
              echo "</th> ";
              echo "<th>";
              echo " Costo:";
              echo "</th> ";
              echo "<th>";
              echo " Importe Pagado:";
              echo "</th> ";
              echo "<th data-priority=\"1\">";
              echo "<br>";
              echo "</th> ";
              echo "</tr> ";
              echo"</thead>";
              }
              $lista_colores=array('#EBEBEB','#fffffd');
              $num_colores=2;
              $indice=0;
            while (@$row2=mysqli_fetch_array($queryresult6h))
              {
              $color=$lista_colores[$indice % $num_colores]; 
              $indice++;
              echo "<tbody>";
              echo "<tr bgcolor=$color onMouseOver=\"this.style.backgroundColor='#A4A4A4'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
              echo "<th align=left> ";
              echo $row2["concepto"];
              echo "</th\n> ";
              echo "<td align=right> ";
              echo $row2["precio"];
              echo "</td> ";
              echo "<td align=right> ";
              echo $row2["importe_pagado_incompleto"];
              echo "</td> ";
              echo "<td> ";
              echo "ST $saldo_t<br>";
              //if($saldo_t>0)
              //{
                   echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&id_roc=".$row2["id_roc"]."&&id_oc=".$row2["id_oc"]."&&importe_pagado=".$row2["importe_pagado_incompleto"]."&&paso=2&&id_a=$id_a&&cambiar=2&&precio=".$row2["precio"]."&&accion=$accion&&id_negocio=$id_negocio&&cuenta=$cuenta&&tipo_reg=2&&forma_p=$forma_p&&ciclo_escolarANA=$ciclo_escolarANA&&pagoANA=$pagoANA&&bloque=$bloque&&mes_hoyPCE=$mes_hoyPCE&&varCE=$varCE&&ceant=$ceant\" target=\"_self\" class=\"menulinks\" title=\"Para Agregar este concepto presione aqui\">Aceptar</a><br> ";
              //}
              echo "</td>";
              echo "</tr\n>";
              echo"</tbody>";
              }
              echo "   </table>";
              echo "</font>";
             }

             echo "<br><br>";

             $sqlquery6j = "SELECT
              $tablenameROC.id as id_roc1,
              $tablenameROC.importe_pagado,
              $tablenameROC.nota,
              $tablenameOC.concepto
              FROM $tablenameROC
              left join $tablenameOC on $tablenameROC.id_concepto=$tablenameOC.id
              where 
              $tablenameROC.id_alumno=$id_a and
              $tablenameROC.ciclo_escolar='$ciclo_escolarANA'
              ";

              $queryresult6j=mysqli_query($conexion, $sqlquery6j) or die('Error: '.mysqli_error($conexion)."<BR>Query6j: $sqlquery6j");
              
              echo "<font face=tahoma>";
              echo "<table data-role=\"table\" id=\"table-custom-3\" data-mode=\"columntoggle\" class=\"ui-body-d ui-shadow table-stripe ui-responsive\" data-column-btn-theme=\"b\" data-column-btn-text=\"Ver Columnas...\" data-column-popup-theme=\"a\">";
              {
              echo"<thead>";
              echo "<tr> ";
              echo "<td colspan=11 align=center bgcolor=99cccc class=titulo> <b>";
              echo " Desglose Cuotas Anuales y Cuadernos PAGADOS";
              echo "</b></td> ";
              echo "</tr> ";
              echo"<tr class=\"ui-bar-d\">";
              echo "<th data-priority=\"2\">";
              echo " Recibo:";
              echo "</th> ";
              echo "<th>";
              echo " Concepto:";
              echo "</th> ";
              echo "<th>";
              echo " Importe:";
              echo "</th> ";
              echo "</tr> ";
              echo"</thead>";
              }
              $lista_colores=array('#EBEBEB','#fffffd');
              $num_colores=2;
              $indice=0;
            while (@$row2=mysqli_fetch_array($queryresult6j))
              {
              $color=$lista_colores[$indice % $num_colores]; 
              $indice++;
              echo "<tbody>";
              echo "<tr bgcolor=$color onMouseOver=\"this.style.backgroundColor='#A4A4A4'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
              echo "<th align=center> ";
              echo $row2["nota"];
              echo "</th\n> ";
              echo "<td align=left> ";
              echo $row2["concepto"];
              echo "</td> ";
              echo "<td align=right> ";
              echo $row2["importe_pagado"];
              echo "</td> ";
              echo "</tr\n>";
              echo"</tbody>";
              }
              echo "   </table>";
              echo "</font>";
echo "</div>";              
}
elseif($paso==5)
{
 //echo"paso 5<br>";
     $sqlquery6x = "SELECT
                   $tablenameOC.id as id_oc,
                   $tablenameOC.concepto as titulo,
                   $tablenameOC.importe as precio
                   FROM $tablenameOC
                   where
                   $tablenameOC.id=$id_oc
                   ";
                   $queryresult6x=mysqli_query($conexion, $sqlquery6x) or die('Error: '.mysqli_error($conexion)."<BR>Query6x: $sqlquery6x");
                         while($row = mysqli_fetch_array($queryresult6x))
                         {
                         $titulo = $row["titulo"];
                         $precio = $row["precio"];
                         }


     echo "<table data-role=\"table\" id=\"table-custom-2\" data-mode=\"reflow\" class=\"ui-body-d ui-shadow table-stripe ui-responsive\" data-column-btn-theme=\"b\" data-column-btn-text=\"Ver Columnas...\" data-column-popup-theme=\"a\">";  //

     echo "<tr> ";
          echo "<th colspan=2> ";
          echo "<div align=\"justify\">INSTRUCCIONES: Si el costo de la Cuota Familiar es diferente al que aparece, anote el correcto, y anote la cantidad pagada, al terminar presione el botón <b>\"PRESIONE PARA CONTINUAR\". </b>";
          echo "</th> ";
     echo "</tr> ";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Anote el Precio (*):</div>";
     echo "</td> ";
     echo "<td width=60%> ";
     echo " <input type=\"text\" name=\"precio\" value=\"$precio\" size=\"15\" maxlength=\"15\" style=\"text-align:left\" placeholder=\"Precio\" required>";
     echo "</td> ";
     echo "</tr> ";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Anote la cantidad cobrada (*):</div>";
     echo "</td> ";
     echo "<td width=60%> ";
     echo " <input type=\"text\" name=\"importe_pagado\" value=\"$precio\" size=\"15\" maxlength=\"15\" style=\"text-align:left\" placeholder=\"Importe Pagado\" required>";
     echo "</td> ";
     echo "</tr> ";

     //echo "cuenta $cuenta<br>";

     if($cuenta==0 or $cuenta=="")
     {
     $sqlquery1 = "SELECT
     $tablename1.id as id_c,
     $tablename1.cuenta,
     $tablename1.banco,
     $tablename2.id as id_b,
     $tablename2.nombre as banco
     FROM $tablename1
     left join $tablename2 on $tablename1.banco=$tablename2.id
     where
     $tablename1.baja=0
     order by $tablename1.cuenta
     ";
      $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1: $sqlquery1");

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td td width=20% align=right class=texto>";
     echo "<div align=right>Seleccione la cuenta (si es necesario cambiela):</div>";
     echo "</td>\n";
     echo "<td td width=30%>";
     echo "         <select name=\"cuenta\" required>" ;
     echo "         <option></option>";
     while ($row=mysqli_fetch_array($queryresult1))

     {
     echo "         <option value=\"".$row["id_c"]."\">" . $row["cuenta"] . ' ' . $row["banco"] . "</option>";
     }
     echo "</td> ";
     echo "</tr> ";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "   <td width=30% align=right class=texto>";
     if($ingreso==1)
     {
     echo "Forma de Cobro";
     }
     elseif($ingreso==2)
     {
     echo "Forma de Pago";
     }
     echo "   </td>";
     echo "   <td width=70% align=left>";
     if($forma_p==1)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" checked>Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     }
     elseif($forma_p==2 or $forma_p=="")
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\" checked>Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     }
     elseif($forma_p==3)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\" checked>T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     }
     elseif($forma_p==4)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\" checked>Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     }
     elseif($forma_p==5)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\" checked>T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     }
     elseif($forma_p==6)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\" checked>T. Cred Int";
     }
     echo "   </td>";
     echo "   </tr>" ;

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Anote el N�mero de cheque o transferencia:</div>";
     echo "</td> ";
     echo "<td width=60%> ";
     echo "<input type=\"text\" name=\"numero_d\" value=\"$numero_d\" size=\"15\" maxlength=\"15\" placeholder=\"Anote el n�m. de Cheque o Transf.\" tooltipText=\"Si seleccion� Cheque o Tarjeta de Cr�dito, anote el n�mero de cheque o el n�mero de autorización de la tarjeta de cr�dito\">";
     echo "</td> ";
     echo "</tr> ";
     }
     echo " <input type=\"hidden\" name=\"paso\" value=\"50\">";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td colspan=2 align=center> ";
     echo " <input type=\"Submit\" name=\"Siguiente\" value=\"Presione para Continuar\" title=\"Presione para Actualizar la información \">";
     echo "</td> ";
     echo "</tr>\n";
     echo "</table>";
}
elseif($paso==6)//ESTADOS DE CUENTA
{
echo "<div id=\"lista\" style=\"position:absolute; top: 130px; z_index:-1;\">";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&id_ec=$id_ec&&importe_ec=$importe_ec&&abono_ec=$abono_ec&&registros=$registros&&cuenta1=$cuenta1&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";

echo "<a href=\"7imprime_estado_cuenta_pdf_fn.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&id_alumno=$id_a&&mes_anterior=0&&recargos=0&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_blank\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">GENERAR ESTADO DE CUENTA PDF</a><br> ";
//echo "<a href=\"7imprime_estado_cuenta_pdf_fn.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&id_alumno=$id_a&&mes_anterior=1&&recargos=0&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_blank\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">GENERAR PDF MES ANTERIOR</a><br> ";
//echo "<a href=\"7imprime_estado_cuenta_pdf_fn.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&id_alumno=$id_a&&mes_anterior=2&&recargos=0&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_blank\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">GENERAR PDF 2 MESES ANTES</a><br> ";

   $mes_hoy=date("m");
   
if($id_a==10000)
{
$pagoANA=10;
}
//Colegiaturas------------------------------------------------------------------------------------------------------------------
   
if($pagoANA==9 or $pagoANA==10 or $pagoANA==11 or $pagoANA==1000)
{

    if($id_a<10000)
    {
    //echo "llego 2";
         $sqlqueryA = "SELECT
         upper(concat($tablenameA.apellido_pat, ' ', $tablenameA.apellido_mat, ' ' , $tablenameA.nombre)) as nombre_alumno
         FROM $tablenameA
         where
         $tablenameA.id=".$id_a."
         ";
         $queryresultA=mysqli_query($conexion, $sqlqueryA) or die('Error: '.mysqli_error($conexion)."<BR>QueryA: $sqlqueryA");
         while($row = mysqli_fetch_array($queryresultA))
         {
         $nombre_alumno = $row["nombre_alumno"];

         }


         $sqlquery6 = "SELECT
         format(sum($tablenameRP.cuota),2) as cuota1a,
         sum($tablenameRP.cuota) as cuota2a
         FROM $tablenameRP
         where
         $tablenameRP.id_alumno=".$id_a." and
         $tablenameRP.ciclo_escolar='$ciclo_escolarANA'
         ";
         $queryresult6=mysqli_query($conexion, $sqlquery6) or die('Error: '.mysqli_error($conexion)."<BR>Query6: $sqlquery6");
         while($row = mysqli_fetch_array($queryresult6))
         {
         $titulo = $row["cuota1a"];
         $precio = $row["cuota2a"];
         }

   $sqlquery5 = "SELECT
   $tablenameRP.id as id_rp,
   $tablenameRP.id as id_rp1,
   $tablenameRP.id_alumno,
   $tablenameRP.referencia,
   $tablenameRP.mes,
   format($tablenameRP.cuota, 2) as cuota,
   $tablenameRP.cuota as debe,
   $tablenameRP.forma_p,
   $tablenameRP.numero_d,
   $tablenameRP.institucion,
   $tablenameRP.pago_en,
   $tablenameRP.fecha_pago as fecha_pagoD,
   date_format($tablenameRP.fecha_pago, concat('%d / ', ELT(MONTH($tablenameRP.fecha_pago), 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'), ' / %Y')) as fecha_pago,
   $tablenameRP.ciclo_escolar,
   $tablename2.id as id_bco,
   $tablename2.nombre
   FROM $tablenameRP
   left join $tablename2 on $tablenameRP.institucion=$tablename2.id
   where
   $tablenameRP.id_alumno=".$id_a." and
   $tablenameRP.ciclo_escolar='$ciclo_escolarANA'
   order by $tablenameRP.id DESC
   ";
   $queryresult5=mysqli_query($conexion, $sqlquery5) or die('Error: '.mysqli_error($conexion)."<BR>Query5: $sqlquery5");
 }
 else
 {
 $sqlquery5 = "SELECT
   $tablenameRP.id as id_rp,
   $tablenameRP.id as id_rp1,
   $tablenameRP.id_alumno,
   $tablenameRP.referencia,
   $tablenameRP.mes,
   format($tablenameRP.cuota, 2) as cuota,
   $tablenameRP.cuota as debe,
   $tablenameRP.forma_p,
   $tablenameRP.numero_d,
   $tablenameRP.institucion,
   $tablenameRP.pago_en,
   $tablenameRP.fecha_pago as fecha_pagoD,
   date_format($tablenameRP.fecha_pago, concat('%d / ', ELT(MONTH($tablenameRP.fecha_pago), 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'), ' / %Y')) as fecha_pago,
   $tablenameRP.ciclo_escolar,
   $tablename2.id as id_bco,
   $tablename2.nombre
   FROM $tablenameRP
   left join $tablename2 on $tablenameRP.institucion=$tablename2.id
   where
   $tablenameRP.id_alumno=".$id_a." and
   $tablenameRP.ciclo_escolar='$ciclo_escolarANA'
   order by $tablenameRP.id DESC
   ";
   $queryresult5=mysqli_query($conexion, $sqlquery5) or die('Error: '.mysqli_error($conexion)."<BR>Query5: $sqlquery5");
 }
echo "<div id=\"hc1\" style=\"position:absolute; top: 65px; z-index:-1;\">";  //top -- 480
echo "<br>";

   echo "Nombre del alumno: $nombre_alumno";
   echo "<br><br>";
   echo "Importe total pagado: <b>$titulo</b>";
   echo "<br><br>";

   echo "<font face=tahoma size=1 color=006600>";
   echo "<table width= 175% border=0 align=left id=tabla1>";
     {
     echo "<tr> ";
     echo "<td colspan=11 align=center bgcolor=99cccc class=titulo> <b>";
     echo " Estado de Cuenta Inscripciones y Colegiaturas";
     echo "</b></td> ";
     echo "</tr> ";
     echo "<tr> ";
     echo "<td> <b>";
     echo " ID";
     echo "<td> <b>";
     echo " Importe Pagado:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Mes Pagado:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Fecha de Pago:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Tipo de Pago:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Núm. Docto:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Banco:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Pago en:";
     echo "</b></td> ";
     echo "</tr> ";
     }
     $lista_colores=array('#EBEBEB','#fffffd');
     $num_colores=2;
     $indice=0;
   while (@$row=mysqli_fetch_array($queryresult5))
     {
     $color=$lista_colores[$indice % $num_colores]; 
     $indice++;
     echo "<tr bgcolor=$color onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td> ";
     echo $row["id_rp"];
     echo "</td> ";
     echo "<td align=right> ";
     echo $row["cuota"];
     echo "</td\n> ";
     echo "<td> ";

     $sqlquery6a = "SELECT
         $tablenameRD.colegiatura as coleg
         FROM $tablenameRD
         where
         $tablenameRD.id_reg_pagos=".$row["id_rp1"]."
         ";
         $queryresult6a=mysqli_query($conexion, $sqlquery6a) or die('Error: '.mysqli_error($conexion)."<BR>Query6a: $sqlquery6a");
         while($row1 = mysqli_fetch_array($queryresult6a))
         {
         $coleg = $row1["coleg"];
         }
         //echo "coleg $coleg ";
         //echo $row["id_rp1"];
         //echo "<br>";
     if($row["mes"]==1)
     {
     echo "Agosto";
     }
     elseif($row["mes"]==2)
     {
     echo "Septiembre";
     }
     elseif($row["mes"]==3)
     {
     echo "Octubre";
     }
     elseif($row["mes"]==4)
     {
     echo "Noviembre";
     }
     elseif($row["mes"]==5)
     {
     echo "Diciembre";
     }
     elseif($row["mes"]==6)
     {
     echo "Enero";
     }
     elseif($row["mes"]==7)
     {
     echo "Febrero";
     }
     elseif($row["mes"]==8)
     {
     echo "Marzo";
     }
     elseif($row["mes"]==9)
     {
     echo "Abril";
     }
     elseif($row["mes"]==10)
     {
     echo "Mayo";
     }
     elseif($row["mes"]==11)
     {
     echo "Junio";
     }
     elseif($row["mes"]==12)
     {
     echo "Inscripción Total";
     }
     elseif($row["mes"]==13)
     {
         if($coleg==2)
         {
         echo "1er. Pago de Inscripción";
         }
         else
         {
         echo "Recargos 1er. Pago de Inscripción";
         }
     }
     elseif($row["mes"]==14)
     {
         if($coleg==2)
         {
         echo "2do. Pago de Inscripción";
         }
         else
         {
         echo "Recargos 2do. Pago de Inscripción";
         }
     }
     elseif($row["mes"]==15)
     {
         if($coleg==2)
         {
         echo "3er. Pago de Inscripción";
         }
         else
         {
         echo "Recargos 3er. Pago de Inscripción";
         }
     }
     elseif($row["mes"]==16)
     {
     echo "Pago Anual";
     }
     echo "</td\n> ";
     echo "<td> ";
     echo $row["fecha_pago"];
     echo "</td> ";
     echo "<td> ";
     if($row["forma_p"]==1)
     {
     echo "Cheque";
     }
     elseif($row["forma_p"]==2)
     {
     echo "Efectivo";
     }
     elseif($row["forma_p"]==3)
     {
     echo "Tarjeta de Credito";
     }
     elseif($row["forma_p"]==4)
     {
     echo "Transferencia";
     }
     elseif($row["forma_p"]==5)
     {
     echo "Tarjeta de Débito";
     }
         $sqlquery6 = "SELECT
         $tablenameRD.cuenta
         FROM $tablenameRD
         where
         $tablenameRD.id_reg_pagos=".$row["id_rp"]."
         ";
         $queryresult6=mysqli_query($conexion, $sqlquery6) or die('Error: '.mysqli_error($conexion)."<BR>Query6: $sqlquery6");
         while($row1 = mysqli_fetch_array($queryresult6))
         {
         $cuenta = $row1["cuenta"];
         }

         $sqlquery6a = "SELECT
         $tablename1.cuenta
         FROM $tablename1
         where
         $tablename1.id=$cuenta
         ";
         $queryresult6a=mysqli_query($conexion, $sqlquery6a) or die('Error: '.mysqli_error($conexion)."<BR>Query6a: $sqlquery6a");
         while($row1 = mysqli_fetch_array($queryresult6a))
         {
         $cuenta = $row1["cuenta"];
         }
     echo "<br>$cuenta<br>";
     echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&id_rp=".$row["id_rp"]."&&id_a=".$row["id_alumno"]."&&ciclo_escolarANA=".$row["ciclo_escolar"]."&paso=62&&pagoANA=$pagoANA\" target=\"_self\" class=\"menulinks\" title=\"Para cambiar el status de completo presione aqui\">$cuenta</a><br> ";
     echo "</td> ";
     echo "<td> ";
     if($row["numero_d"]=="NULL")
     {
     echo "";
     }
     elseif($row["numero_d"]!="NULL")
     {
     echo $row["numero_d"];
     }
     $sqlquery6 = "SELECT
     $tablenameRD.factura
     FROM $tablenameRD
     where
     $tablenameRD.id_reg_pagos=".$row["id_rp"]."
     ";
     $queryresult6=mysqli_query($conexion, $sqlquery6) or die('Error: '.mysqli_error($conexion)."<BR>Query6: $sqlquery6");
     while($row1 = mysqli_fetch_array($queryresult6))
     {
     $factura = $row1["factura"];
     }
     echo " Fact.: $factura";
     echo "</td> ";
     echo "<td> ";
     echo $row["nombre"];
     echo "</td\n> ";

     echo "<td> ";
     if($row["pago_en"]==2)
     {
     echo "Banco";
     }
     elseif($row["pago_en"]==1)
     {
     echo "Colegio";
     }
     echo"<br>";
     echo $row["ciclo_escolar"];

     echo "</td> ";


     echo "<td> ";
     $Fp = $row["fecha_pagoD"];

     $fecha_pago = explode("-", $Fp);
     
     $dia_Fp = $fecha_pago[2];
     $mes_Fp = $fecha_pago[1];
     $ako_Fp = $fecha_pago[0];

     //$Dia_Semana = date('w',$row["fecha_pago"]);
     $diaSemana=date("w",mktime(0,0,0,$mes_Fp,$dia_Fp,$ako_Fp));

     $fecha_cierre=date("Y-m-d",mktime(0,0,0,$mes_Fp,$dia_Fp + 1 ,$ako_Fp));
     $hoy=date("Y-m-d");

     if($hoy<$fecha_cierre)
     {
     echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&id_rp=".$row["id_rp"]."&&id_a=".$row["id_alumno"]."&&referencia=".$row["referencia"]."&&ciclo_escolarANA=".$row["ciclo_escolar"]."&&mes=".$row["mes"]."&&debe=".$row["debe"]."&&busca=$busca&&paso=61&&id_negocio=$id_negocio&&escolaridad=$escolaridad&&pagoANA=$pagoANA\" target=\"_self\" class=\"menulinks\" title=\"Para cancelar el registro del cobro presione aqui\" onclick=\"anota_cantidad()\">CANCELAR</a><br> ";
     }
     else
     {
     echo "<font color=navy>";
     echo "Para cancelar comuniquese <br> a Sistemas";
     echo "</font>";
     }
     echo "</td>";


     echo "<td> ";
     echo "<br>";
     echo "</td>";
     echo "<td> ";
     //echo "<a href=\"imprime_recibo.php?id_cap=".$id_cap."&&id_rp=".$row["id_rp"]."&&id_alumno=".$row["id_alumno"]."&&referencia=".$row["referencia"]."&&ciclo_e=".$row["ciclo_escolar"]."&&mes_canc=".$row["mes"]."&&id_negocio=$id_negocio\" target=\"_blank\" class=\"menulinks\" title=\"Para GENERAR el recibo del cobro presione aqui\">RECIBO</a><br> ";
     echo "<a href=\"../giocosa/7fpdf_recibos_col.php?id_cap=".$id_cap."&&id_n=".$row["id_rp"]."&&id_alumno=".$row["id_alumno"]."&&referencia=".$row["referencia"]."&&ciclo_e=".$row["ciclo_escolar"]."&&mes=".$row["mes"]."&&fecha_pago=".$row["fecha_pago"]."&&varCE=$varCE&&pagoANA=$pagoANA\" target=\"_blank\" class=\"menulinks\" title=\"Para imprimir el recibo presione aqui\">Imprimir Recibo</a><br> ";
     echo "</td>";
     }
     echo "</tr\n>";
     echo "<tr> ";
     echo "<td> ";
     echo "<br>";
     echo "</td>";
     echo "<td> ";
     echo "<br>";
     echo "</td>";
     echo "<td> ";
     echo "<br>";
     echo "</td>";
     echo "<td> ";
     echo "<br>";
     echo "</td>";
     echo "</tr\n>";
     echo "   </table>";
     echo "</font>";


     echo "<br><br><br>";
}
//Fin de colegiaturas-----------------------------------------------------------------------------------------------------------


//cuotas------------------------------------------------------------------------------------------------------------------------
if($pagoANA==4 or $pagoANA==1 or $pagoANA==1000)
{
                   $sqlquery6h = "SELECT
                   $tablenameRD.id as id_rd,
                   $tablenameRD.nota as recibo,
                   format($tablenameRD.debe, 2) as importe,
                   $tablenameRD.debe,
                   $tablenameRD.cuenta,
                   $tablenameRD.ciclo_escolar as ciclo_escolarD,
                   if(tipo=1,'CHEQUE', if(tipo=2,'EFECTIVO', if(tipo=3,'T. CREDITO', if(tipo=4,'TRANSFERENCIA', if(tipo=5,'T. DEBITO', 'SIN DATO'))))) as tipo_pago,
                   date_format($tablenameRD.fecha, concat('%d / ', ELT(MONTH($tablenameRD.fecha), 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'), ' / %Y')) as fecha_pago,
                   $tablenameA.id as id_a,
                   $tablenameRD.ciclo_escolar,
                   concat($tablenameA.apellido_pat, ' ', $tablenameA.apellido_mat, ' ', $tablenameA.nombre) as nombre
                   FROM $tablenameRD
                   left join $tablenameA on $tablenameRD.cob_pag=$tablenameA.id
                   where
                   $tablenameRD.cob_pag=$id_a and
                   $tablenameRD.debe>0 and
                   $tablenameRD.nota>0 and
                   $tablenameRD.ciclo_escolar='$ciclo_escolarANA'  and
                   $tablenameRD.tipo<100
                   ";
                   $queryresult6h=mysqli_query($conexion, $sqlquery6h) or die('Error: '.mysqli_error($conexion)."<BR>Query6h: $sqlquery6h");

                   $filas2=mysqli_num_rows($queryresult6h);
              echo "<br>";echo "<br>";echo "<br>";
              echo "<font face=tahoma color=#959595>";
              echo "Seleccione el recibo que va a imprimir presionando <b>ACEPTAR</b> sobre la lónea correspondiente.";
              echo "</font>";
              echo "<br>";
              echo "</font>";
              echo "<font face=tahoma>";
              echo "<table data-role=\"table\" id=\"table-custom-3\" data-mode=\"columntoggle\" class=\"ui-body-d ui-shadow table-stripe ui-responsive\" data-column-btn-theme=\"b\" data-column-btn-text=\"Ver Columnas...\" data-column-popup-theme=\"a\">";
              {
              echo"<thead>";
              echo "<tr> ";
              echo "<td colspan=11 align=center bgcolor=99cccc class=titulo> <b>";
              echo " Estado de Cuenta Cuotas Anuales y Cuadernos";
              echo "</b></td> ";
              echo "</tr> ";
              echo"<tr class=\"ui-bar-d\">";
              echo "<th data-priority=\"2\">";
              echo " Alumno:";
              echo "</th> ";
              echo "<th>";
              echo " Recibo:";
              echo "</th> ";
              echo "<th>";
              echo " Fecha Pago:";
              echo "</th> ";
              echo "<th>";
              echo " Pago en:";
              echo "</th> ";
              echo "</tr> ";
              echo"</thead>";
              }
              $lista_colores=array('#EBEBEB','#fffffd');
              $num_colores=2;
              $indice=0;
            while (@$row2=mysqli_fetch_array($queryresult6h))
              {
              $color=$lista_colores[$indice % $num_colores]; 
              $indice++;
              echo "<tbody>";
              echo "<tr bgcolor=$color onMouseOver=\"this.style.backgroundColor='#A4A4A4'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
              echo "<th align=left> ";
              echo $row2["nombre"];
              echo "</th\n> ";
              echo "<td align=right> ";
              echo $row2["recibo"];
              $nota=$row2["recibo"];
              echo "</td> ";
              echo "<td align=right> ";
              echo $row2["importe"];
              echo "</td> ";
              echo "<td align=right> ";
              echo $row2["fecha_pago"];
              echo "</td> ";
              echo "<td align=right> ";
              echo $row2["tipo_pago"];
              echo "</td> ";
  

              echo "<td> ";
              if($row2["ciclo_escolar"]=="")
              {
              echo "<a href=\"7imprime_lista_pagos_oc.php?id_cap=".$id_cap."&&nota=".$row2["recibo"]."&&id_a=$id_a&&id_negocio=$id_negocio&&ciclo_escolarANA=$ciclo_escolarANA&&bloque=0&&pagoANA=$pagoANA&&varCE=$varCE&&ceant=$ceant\" target=\"_self\" class=\"menulinks\" title=\"Para imprimir recibo presione aqui\">Aceptar e Imprimir</a><br> ";
              }
              else
              {
               echo "<a href=\"7imprime_lista_pagos_oc.php?id_cap=".$id_cap."&&nota=".$row2["recibo"]."&&id_a=$id_a&&id_negocio=$id_negocio&&ciclo_escolarANA=".$row2["ciclo_escolar"]."&&bloque=0&&pagoANA=$pagoANA&&varCE=$varCE&&ceant=$ceant\" target=\"_self\" class=\"menulinks\" title=\"Para imprimir recibo presione aqui\">Aceptar e Imprimir</a><br> ";
              }

              echo "</td>";

              //echo "<td> ";
              //echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&id_rd=".$row2["id_rd"]."&&paso=80&&nota=".$row2["recibo"]."&&id_a=".$row2["id_a"]."&&debe=".$row2["debe"]."&&ciclo_escolarD=".$row2["ciclo_escolarD"]."&&cambiar=1&&cuenta=".$row2["cuenta"]."&&id_negocio=$id_negocio&&tipo_reg=2&&forma_p=$forma_p&&numero_d=$numero_d&&grado=$grado&&escolaridad=$escolaridad&&mes_hoyPCE=$mes_hoyPCE&&varCE=$varCE\" target=\"_self\" class=\"menulinks\" title=\"Para cancelar la operación presione aqui\">Cancelar</a><br> ";
              //echo "</td>";

              echo "</tr\n>";
              echo"</tbody>";
              }
              echo "   </table>";
              echo "</font>";
echo "<br><br>";
              $sqlquery6j = "SELECT
              $tablenameROC.id as id_roc1,
              $tablenameROC.importe_pagado,
              $tablenameROC.nota,
              $tablenameOC.concepto
              FROM $tablenameROC
              left join $tablenameOC on $tablenameROC.id_concepto=$tablenameOC.id
              where 
              $tablenameROC.id_alumno=$id_a and
              $tablenameROC.ciclo_escolar='$ciclo_escolarANA'
              ";

              $queryresult6j=mysqli_query($conexion, $sqlquery6j) or die('Error: '.mysqli_error($conexion)."<BR>Query6j: $sqlquery6j");
              
              echo "<font face=tahoma>";
              echo "<table data-role=\"table\" id=\"table-custom-3\" data-mode=\"columntoggle\" class=\"ui-body-d ui-shadow table-stripe ui-responsive\" data-column-btn-theme=\"b\" data-column-btn-text=\"Ver Columnas...\" data-column-popup-theme=\"a\">";
              {
              echo"<thead>";
              echo "<tr> ";
              echo "<td colspan=11 align=center bgcolor=99cccc class=titulo> <b>";
              echo " Desglose Cuotas Anuales y Cuadernos PAGADOS";
              echo "</b></td> ";
              echo "</tr> ";
              echo"<tr class=\"ui-bar-d\">";
              echo "<th data-priority=\"2\">";
              echo " Recibo:";
              echo "</th> ";
              echo "<th>";
              echo " Concepto:";
              echo "</th> ";
              echo "<th>";
              echo " Importe:";
              echo "</th> ";
              echo "</tr> ";
              echo"</thead>";
              }
              $lista_colores=array('#EBEBEB','#fffffd');
              $num_colores=2;
              $indice=0;
            while (@$row2=mysqli_fetch_array($queryresult6j))
              {
              $color=$lista_colores[$indice % $num_colores]; 
              $indice++;
              echo "<tbody>";
              echo "<tr bgcolor=$color onMouseOver=\"this.style.backgroundColor='#A4A4A4'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
              echo "<th align=center> ";
              echo $row2["nota"];
              echo "</th\n> ";
              echo "<td align=left> ";
              echo $row2["concepto"];
              echo "</td> ";
              echo "<td align=right> ";
              echo $row2["importe_pagado"];
              echo "</td> ";
              echo "</tr\n>";
              echo"</tbody>";
              }
              echo "   </table>";
              echo "</font>"; 

}
//fin de cuotas ----------------------------------------------------------------------------------------------------------------
echo "<br><br><br>";
//Talleres----------------------------------------------------------------------------------------------------------------------
if($pagoANA==12 or $pagoANA==1000)
{
 echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=12&&id_a=$id_a&&editar=0&&ciclo_escolarANA=$ciclo_escolarANA&&pagoANA=$pagoANA&&ceant=$ceant\" target=\"_self\" class=\"menulinks\" title=\"Para regresar a la lista presione aqui\">REGISTRAR OTRO PAGO DE TALLER</a><br> ";
   $sqlquery3 = "SELECT
   $tablenameRPT.id as id_R,
   $tablenameRPT.id_alumno,
   $tablenameRPT.id_taller,
   $tablenameRPT.importe,
   $tablenameRPT.id_mes,
   $tablenameRPT.cuenta,
   $tablenameRPT.observaciones,
   $tablenameRPT.ciclo_escolar as ciclo,
   $tablenameRPT.ako_semestre,
   date($tablenameRPT.fecha_cap) as fecha_registro,
   $tablenameA.id as id_a,
   concat($tablenameA.nombre, ' ',
   $tablenameA.apellido_pat, ' ',
   $tablenameA.apellido_mat) as nombre_alumno1,
   $tablenameT.taller as taller,
   $tablenameM.mes
   FROM $tablenameRPT
   left join $tablenameA on $tablenameRPT.id_alumno=$tablenameA.id
   left join $tablenameT on $tablenameRPT.id_taller=$tablenameT.id
   left join $tablenameM on $tablenameRPT.id_mes=$tablenameM.id
   where
   $tablenameRPT.id_alumno=$id_a and
   $tablenameRPT.ciclo_escolar='$ciclo_escolarANA'
   order by $tablenameRPT.id
   ";
   $queryresult3=mysqlI_query($conexion, $sqlquery3) or die('Error: '.mysqli_error($conexion)."<BR>Query3: $sqlquery3");
         $fecha_reg=date("Y-m-d");
         $id_taller=6;
   $sqlquery3a = "SELECT
   format(sum($tablenameRPT.importe), 2) as cuota1
   FROM $tablenameRPT
   where
   $tablenameRPT.id_alumno=$id_a and
   $tablenameRPT.ciclo_escolar='$ciclo_escolarANA'
   order by $tablenameRPT.id
   ";
   $queryresult3a=mysqli_query($conexion, $sqlquery3a) or die('Error: '.mysqli_error($conexion)."<BR>Query3a: $sqlquery3a");
     while($row1 = mysqli_fetch_array($queryresult3a))
     {
     $cuota1 = $row1["cuota1"];
     }


   echo "Importe total pagado: <b>$cuota1</b>";
   echo "<br><br>";

   echo "<font face=tahoma size=1 color=006600>";
   echo "<table width= 100% border=0 align=left id=tabla1>";
     {
     echo "<tr> ";
     echo "<td colspan=9 align=center bgcolor=99cccc class=titulo> <b>";
     echo " Estado de Cuenta Talleres";
     echo "</b></td> ";
     echo "</tr> ";
     echo "<tr> ";
     echo "<td> <b>";
     echo " id";
     echo "<td> <b>";
     echo " Importe Pagado:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Mes Pagado:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Taller:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Fecha de Pago:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Ciclo Escolar:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Observaciones:";
     echo "</b></td> ";
     echo "</tr> ";
     }
     $lista_colores=array('#EBEBEB','#fffffd');
     $num_colores=2;
     $indice=0;
   while (@$row=mysqli_fetch_array($queryresult3))
     {
     $color=$lista_colores[$indice % $num_colores]; 
     $indice++;
     echo "<tr bgcolor=$color onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td> ";
     echo $row["id_R"];
     echo "</td> ";
     echo "<td align=right> ";
     echo $row["importe"];
     echo "</td\n> ";
     echo "<td> ";
     if($row["id_mes"]<=12)
     {
     echo $row["mes"];
     }
     elseif($row["id_mes"]==14)
     {
     echo "Inscripción";
     }
     elseif($row["id_mes"]==15)
     {
     echo "Pago Semestral";
     }
     echo "</td> ";
     echo "<td align=center> ";
     echo $row["taller"];
     echo "</td> ";
     echo "<td align=center> ";
     echo $row["fecha_registro"];
     echo "</td> ";
     echo "<td align=center> ";
     echo $row["ciclo"];
     echo "</td> ";
     echo "<td align=center> ";
     echo $row["observaciones"];
     echo "</td> ";
     //echo "<td> ";
     //echo "<a href=\"pagos_alumnos_talleres.php?id_cap=".$id_cap."&&id_R=".$row["id_R"]."&&id_a=".$row["id_alumno"]."&&id_taller=".$row["id_taller"]."&&ciclo_escolar1=".$row["ciclo"]."&&id_mes=".$row["id_mes"]."&&cuenta_b=".$row["cuenta"]."&&importe=".$row["importe"]."&&busca=$busca&&paso=20\" target=\"_self\" class=\"menulinks\" title=\"Para cancelar el registro del cobro presione aqui\">CANCELAR</a><br> ";
     //echo "</td>";
     echo "<td> ";
     echo "<a href=\"../giocosa/7imprime_lista_pagos_alumnos_talleres.php?id_cap=".$id_cap."&&id_R=".$row["id_R"]."&&id_a=".$row["id_alumno"]."&&id_taller=".$row["id_taller"]."&&ciclo_escolarANA=".$row["ciclo"]."&&ako_semestre=".$row["ako_semestre"]."&&id_mes=".$row["id_mes"]."&&fecha_reg=".$row["fecha_registro"]."&&cuenta_b=".$row["cuenta"]."&&importe=".$row["importe"]."&&busca=$busca&&paso=20&&pagoANA=$pagoANA\" target=\"_blank\" class=\"menulinks\" title=\"Para imprimir el recibo del cobro presione aqui\">IMPRIMIR</a><br> ";
     echo "</td>";
     }
     echo "</tr\n>";
     echo "   </table>";
     echo "</font>";

     echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br>";
     echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br>";
     echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br>";
     echo "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<br>";
}
//fin talleres------------------------------------------------------------------------------------------------------------------
echo "</div>";
}
elseif($paso==7)
{
//echo"paso 7<br>";
     echo "<table data-role=\"table\" id=\"table-custom-2\" data-mode=\"reflow\" class=\"ui-body-d ui-shadow table-stripe ui-responsive\" data-column-btn-theme=\"b\" data-column-btn-text=\"Ver Columnas...\" data-column-popup-theme=\"a\">";  //

     echo "<tr> ";
          echo "<th colspan=2> ";
          echo "<div align=\"justify\">INSTRUCCIONES: Anote los datos del pago, al terminar presione el botón <b>\"PRESIONE PARA CONTINUAR\". </b>";
          echo "</th> ";
     echo "</tr> ";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     if($cuenta==0 or $cuenta=="")
     {
     $sqlquery1 = "SELECT
     $tablename1.id as id_c,
     $tablename1.cuenta,
     $tablename1.banco,
     $tablename2.id as id_b,
     $tablename2.nombre as banco
     FROM $tablename1
     left join $tablename2 on $tablename1.banco=$tablename2.id
     where
     $tablename1.baja=0
     order by $tablename1.cuenta
     ";
     $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1: $sqlquery1");

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td td width=20% align=right class=texto>";
     echo "<div align=right>Seleccione la cuenta (si es necesario cambiela):</div>";
     echo "</td>\n";
     echo "<td td width=30%>";
     echo "         <select name=\"cuenta\" required>" ;
     echo "         <option></option>";
     while ($row=mysqli_fetch_array($queryresult1))

     {
     echo "         <option value=\"".$row["id_c"]."\">" . $row["cuenta"] . ' ' . $row["banco"] . "</option>";
     }
     echo "</td> ";
     echo "</tr> ";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "   <td width=30% align=right class=texto>";
     if($ingreso==1)
     {
     echo "Forma de Cobro";
     }
     elseif($ingreso==2)
     {
     echo "Forma de Pago";
     }
     echo "   </td>";
     echo "   <td width=70% align=left>";
     if($forma_p==1)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" checked>Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     }
     elseif($forma_p==2 or $forma_p=="")
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\" checked>Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     }
     elseif($forma_p==3)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\" checked>T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     }
     elseif($forma_p==4)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\" checked>Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     }
     elseif($forma_p==5)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\" checked>T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     }
     elseif($forma_p==6)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\" checked>T. Cred Int";
     }
     echo "   </td>";
     echo "   </tr>" ;

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Anote el N�mero de cheque o transferencia:</div>";
     echo "</td> ";
     echo "<td width=60%> ";
     echo "<input type=\"text\" name=\"numero_d\" value=\"$numero_d\" size=\"15\" maxlength=\"15\" placeholder=\"Anote el n�m. de Cheque o Transf.\" tooltipText=\"Si seleccion� Cheque o Tarjeta de Cr�dito, anote el n�mero de cheque o el n�mero de autorización de la tarjeta de cr�dito\">";
     echo "</td> ";
     echo "</tr> ";
     }
     echo " <input type=\"hidden\" name=\"paso\" value=\"70\">";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td colspan=2 align=center> ";
     echo " <input type=\"Submit\" name=\"Siguiente\" value=\"Presione para Continuar\" title=\"Presione para Actualizar la información \">";
     echo "</td> ";
     echo "</tr>\n";
     echo "</table>";
}
elseif($paso==8)//PAP
{
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&id_ec=$id_ec&&importe_ec=$importe_ec&&abono_ec=$abono_ec&&registros=$registros&&cuenta1=$cuenta1\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";
//echo"paso 8<br>";
echo "<table data-role=\"table\" id=\"table-custom-2\" data-mode=\"reflow\" class=\"ui-body-d ui-shadow table-stripe ui-responsive\" data-column-btn-theme=\"b\" data-column-btn-text=\"Ver Columnas...\" data-column-popup-theme=\"a\">";  //

         if($id_ec>0 and $registros==1)
         {
          $otros_c=$abono_ec;
         }
         else if($id_ec>0 and $registros==2)
         {
          $otros_c=$abono_ec;
         }

     echo "<tr> ";
          echo "<th colspan=2> ";
          echo "<div align=\"justify\">INSTRUCCIONES: Si el costo de la Cuota Familiar es diferente al que aparece, anote el correcto, y anote la cantidad pagada, al terminar presione el botón <b>\"PRESIONE PARA CONTINUAR\". </b>";
          echo "</th> ";
     echo "</tr> ";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Anote el Precio (*):</div>";
     echo "</td> ";
     echo "<td width=60%> ";
     echo " <input type=\"text\" name=\"precio\" value=\"$otros_c\" size=\"15\" maxlength=\"15\" style=\"text-align:left\" placeholder=\"Precio\" required>";
     echo "</td> ";
     echo "</tr> ";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Anote la cantidad cobrada (*):</div>";
     echo "</td> ";
     echo "<td width=60%> ";
     echo " <input type=\"text\" name=\"importe_pagado\" value=\"$otros_c\" size=\"15\" maxlength=\"15\" style=\"text-align:left\" placeholder=\"Importe Pagado\" required>";
     echo "</td> ";
     echo "</tr> ";

     $sqlquery1 = "SELECT
     $tablename1.id as id_c,
     $tablename1.cuenta,
     $tablename1.banco,
     $tablename2.id as id_b,
     $tablename2.nombre as banco
     FROM $tablename1
     left join $tablename2 on $tablename1.banco=$tablename2.id
     where
     $tablename1.baja=0
     order by $tablename1.cuenta
     ";
     $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1: $sqlquery1");

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td td width=20% align=right class=texto>";
     echo "<div align=right>Seleccione la cuenta (si es necesario cambiela):</div>";
     echo "</td>\n";
     echo "<td td width=30%>";
     echo "         <select name=\"cuenta\" required>" ;
     echo "         <option></option>";
     while ($row=mysqli_fetch_array($queryresult1))

     {
     echo "         <option value=\"".$row["id_c"]."\">" . $row["cuenta"] . ' ' . $row["banco"] . "</option>";
     }
     echo "</td> ";
     echo "</tr> ";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "   <td width=30% align=right class=texto>";
     if($ingreso==1)
     {
     echo "Forma de Cobro";
     }
     elseif($ingreso==2)
     {
     echo "Forma de Pago";
     }
     echo "   </td>";
     echo "   <td width=70% align=left>";
     if($forma_p==1 or $forma_p=="")
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" checked>Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     }
     elseif($forma_p==2)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\" checked>Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     }
     elseif($forma_p==3)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\" checked>T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     }
     elseif($forma_p==4)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\" checked>Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     }
     elseif($forma_p==5)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\" checked>T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     }
     elseif($forma_p==6)
     {
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\" >T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\" checked>T. Cred Int";
     }
     echo "   </td>";
     echo "   </tr>" ;

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Anote el N�mero de cheque o transferencia:</div>";
     echo "</td> ";
     echo "<td width=60%> ";
     echo "<input type=\"text\" name=\"numero_d\" value=\"$numero_d\" size=\"15\" maxlength=\"15\" placeholder=\"Anote el n�m. de Cheque o Transf.\" tooltipText=\"Si seleccion� Cheque o Tarjeta de Cr�dito, anote el n�mero de cheque o el n�mero de autorización de la tarjeta de cr�dito\">";
     echo "</td> ";
     echo "</tr> ";

     echo " <input type=\"hidden\" name=\"paso\" value=\"20\">";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td colspan=2 align=center> ";
     echo " <input type=\"Submit\" name=\"Siguiente\" value=\"Presione para Continuar\" title=\"Presione para Actualizar la información \">";
     echo "</td> ";
     echo "</tr>\n";
echo "</table>";
}
elseif($paso==9)//colegiaturas
{
echo "<div id=\"lista\" style=\"position:absolute; top: 140px; z_index:-1;\">";  
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";


//http://www.arcoramexico.net/giocosa/pagina11.php?id_cap=1&&id_negocio=14
  $sqlqueryAL = "SELECT
   $tablenameA.id as id_alumno1,
   concat($tablenameA.nombre, ' ',
   $tablenameA.apellido_pat, ' ',
   $tablenameA.apellido_mat) as nombre_alumno,
   $tablenameA.referencia,
   $tablenameA.beca,
   $tablenameA.grado,
   $tablenameA.otros_c,
   $tablenameA.sin_rec,
   $tablenameA.fam as fam_n,
   if($tablenameA.fam=1, ' Primero', if($tablenameA.fam=2, ' Segundo', if($tablenameA.fam=3, ' Tercero', if($tablenameA.fam=4, ' Cuarto', ' ')))) as fam,
   $tablenameA.escolaridad,
   $tablenameE.escolaridad as escolaridad_letra
   FROM $tablenameA
   left join $tablenameE on $tablenameA.escolaridad=$tablenameE.id
   where
   $tablenameA.id='".$id_a."'
   ";
   $resAL=mysqli_query($conexion, $sqlqueryAL) or die('Error: '.mysqli_error($conexion)."<BR>QueryAL: $sqlqueryAL");

   while($row = mysqli_fetch_array($resAL))
   {
   $id_alumno1 = $row["id_alumno1"];
   $nombre_alumno = $row["nombre_alumno"];
   $referencia = $row["referencia"];
   $beca = $row["beca"];
   $grado = $row["grado"];
   $sin_rec = $row["sin_rec"];
   $fam_n = $row["fam_n"];
   $fam = $row["fam"];
   $otros_c = $row["otros_c"];
   $escolaridad = $row["escolaridad"];
   $escolaridad_letra = $row["escolaridad_letra"];
   }

//echo "ESC $escolaridad $grado<br>";
if($varCE==2)
{
    if($escolaridad==1  and $grado==3)
    {
     $escolaridad=2;
     $escolaridad_letra="Preprimaria";
     $grado="1o.";
    }
    elseif($escolaridad==1  and $grado<3)
    {
     $escolaridad=1;
     $escolaridad_letra="Preescolar";
     $gradoA=$grado + 1;
     $grado="$gradoA o.";
     $grado=substr_replace($grado, '', 1, -2);
    }
    elseif($escolaridad==2)
    {
     $escolaridad=3;
     $escolaridad_letra="Primaria";
     $grado="1o.";
    }
    elseif($escolaridad==3 and $grado==6)
    {
     $escolaridad=4;
     $escolaridad_letra="Secundaria";
     $grado="1o.";
    }
    elseif($escolaridad==3 and $grado<6)
    {
     $escolaridad=3;
     $escolaridad_letra="Primaria";
     $gradoA=$grado + 1;
     $grado="$gradoA o.";
     $grado=substr_replace($grado, '', 1, -2);
    }
    elseif($escolaridad==4 and $grado<3)
    {
     $escolaridad=4;
     $gradoA=$grado + 1;
     $grado="$gradoA o.";
     $grado=substr_replace($grado, '', 1, -2);
    }
    elseif($escolaridad==4 and $grado==3)
    {
     $escolaridad=7;
     $escolaridad_letra="Preparatoria";
     $grado="1o.";
    }
    elseif($escolaridad==7 and $grado<6)
    {
     $escolaridad=7;
     $escolaridad_letra="Preparatoria";
     $gradoA=$grado + 1;
     $grado="$gradoA o.";
     $grado=substr_replace($grado, '', 1, -2);
    }
}
elseif($varCE==1)
{
     $grado="$grado o.";
     $grado=substr_replace($grado, '', 1, -2);
}

$nombre_alumno=$nombre_alumno;
echo "($id_alumno1) NOMBRE DEL ALUMNO: $nombre_alumno REFERENCIA: $referencia NIVEL: $grado de $escolaridad_letra <br>";

if($beca>0)
{
echo "Beca $beca%<br>";
}
else
{
 echo "Sin Beca<br>";
}

if($fam_n>0){
 echo "Familia $fam_n <br>";
}

if($otros_c>0){
 echo "PaP $otros_c <br>";
}

 if($beca<100)
 {
     $sqlqueryFD = "SELECT
     $tablenameFD.nombre_factura
     FROM $tablenameFD
     WHERE
     $tablenameFD.id_alumno=$id_a
     ";
     $queryresultFD=mysqli_query($conexion, $sqlqueryFD) or die('Error: '.mysqli_error($conexion)."<BR>QueryFD: $sqlqueryFD");
     while($row = mysqli_fetch_array($queryresultFD))
     {
     $nombre_factura = $row["nombre_factura"];
     }
     $nombre_factura=$nombre_factura;
     if($nombre_factura!=""){
     echo "Datos para Factura: $nombre_factura";
     echo "<br>";}

     //mes=1 agosto, mes=2 sept, mes=3 oct, mes=4 nov, mes=5 dic, mes=6 ene, mes=7 feb, mes=8 marzo, mes=9 abril, mes=10 mayo, mes=11 junio,
     //mes=12 Pago de inscripción completo, mes=13 Primer pago de inscripción parcial, mes=14 Segundo pago de inscripción parcial,  mes=15 Tercer pago de inscripción parcial,
     //mes=16 Pago de colegiatura anual.

     $sqlqueryRP1 = "SELECT
     max($tablenameRP.id) as id_RP
     FROM $tablenameRP
     WHERE
     $tablenameRP.id_alumno=$id_a  and
     $tablenameRP.ciclo_escolar='$ciclo_escolarANA' and
     $tablenameRP.pago_coleg=1 and
     ($tablenameRP.mes!=12 and $tablenameRP.mes!=13 and $tablenameRP.mes!=14 and $tablenameRP.mes!=15)
     ";
     $queryresultRP1=mysqli_query($conexion, $sqlqueryRP1) or die('Error: '.mysqli_error($conexion)."<BR>QueryRP: $sqlqueryRP1");
     while($row = mysqli_fetch_array($queryresultRP1))
     {
     $maximo_mes_pago1 = $row["maximo_mes_pago1"];
     $id_RP = $row["id_RP"];
     if($maximo_mes_pago1==0 or $maximo_mes_pago1=="")
     {
      $maximo_mes_pago1=1;
     }

     echo " <input type=\"hidden\" name=\"maximo_mes_pago1\" value=\"".$maximo_mes_pago1."\">";
     }
     

           if($id_RP>0)
           {
                    $sqlqueryRP = "SELECT
                    max($tablenameRP.mes) as maximo_mes_pago,
                    $tablenameRP.completo,
                    $tablenameRP.cuota,
                    $tablenameRP.id as idRP
                    FROM $tablenameRP
                    WHERE 
                    $tablenameRP.id=$id_RP
                    ";
                    $queryresultRP=mysqli_query($conexion, $sqlqueryRP) or die('Error: '.mysqli_error($conexion)."<BR>QueryRP1: $sqlqueryRP");
                    while($row = mysqli_fetch_array($queryresultRP))
                    {
                    $maximo_mes_pago = $row["maximo_mes_pago"];
                    $completo = $row["completo"];
                    $cuota = $row["cuota"];
                    $maximo_mes_pagoNC=$row["maximo_mes_pago"];
                    $cuotaNC = $row["cuota"];
                    $idRP = $row["idRP"];
                    echo " <input type=\"hidden\" name=\"cuotaNC\" value=\"".$cuota."\">";
                    echo " <input type=\"hidden\" name=\"maximo_mes_pagoNC\" value=\"".$maximo_mes_pago."\">";
                    echo " <input type=\"hidden\" name=\"completo\" value=\"".$completo."\">";
                    echo " <input type=\"hidden\" name=\"idRP\" value=\"".$idRP."\">";
                    }
            }


                                    if($maximo_mes_pago=="")
                                    {
                                       $sqlqueryPM = "SELECT
                                       $tablenamePM.agosto,
                                       $tablenamePM.sept,
                                       $tablenamePM.oct,
                                       $tablenamePM.nov,
                                       $tablenamePM.dic,
                                       $tablenamePM.ene,
                                       $tablenamePM.feb,
                                       $tablenamePM.mar,
                                       $tablenamePM.abril,
                                       $tablenamePM.mayo,
                                       $tablenamePM.junio
                                       FROM $tablenamePM
                                       where
                                       $tablenamePM.id_alum=$id_a and
                                       $tablenamePM.ciclo_escolar='$ciclo_escolarANA'
                                       ";
                                       $queryresultPM=mysqli_query($conexion, $sqlqueryPM) or die('Error: '.mysqli_error($conexion)."<BR>QueryPM: $sqlqueryPM");
                                       $filasPM=mysqli_num_rows($queryresultPM);

                                       if($filasPM>0)
                                       {
                                         while ($rowPM=mysqli_fetch_array($queryresultPM))
                                         {
                                          $agosto=$rowPM["agosto"];
                                          $sept=$rowPM["sept"];
                                          $oct=$rowPM["oct"];
                                          $nov=$rowPM["nov"];
                                          $dic=$rowPM["dic"];
                                          $ene=$rowPM["ene"];
                                          $feb=$rowPM["feb"];
                                          $mar=$rowPM["mar"];
                                          $abril=$rowPM["abril"];
                                          $mayo=$rowPM["mayo"];
                                          $junio=$rowPM["junio"];
                                         }

                                         if($junio=="0.01")
                                         {
                                          $mes_pago=11;
                                         }
                                         elseif($mayo=="0.01")
                                         {
                                          $mes_pago=10;
                                         }
                                         elseif($abril=="0.01")
                                         {
                                          $mes_pago=9;
                                         }
                                         elseif($mar=="0.01")
                                         {
                                          $mes_pago=8;
                                         }
                                         elseif($feb=="0.01")
                                         {
                                          $mes_pago=7;
                                         }
                                         elseif($ene=="0.01")
                                         {
                                          $mes_pago=6;
                                         }
                                         elseif($dic=="0.01")
                                         {
                                          $mes_pago=5;
                                         }
                                         elseif($nov=="0.01")
                                         {
                                          $mes_pago=4;
                                         }
                                         elseif($oct=="0.01")
                                         {
                                          $mes_pago=3;
                                         }
                                         elseif($sept=="0.01")
                                         {
                                          $mes_pago=2;
                                         }
                                         elseif($agosto=="0.01")
                                         {
                                          $mes_pago=1;
                                         }
                                         else
                                         {
                                           $mes_pago="";
                                         }

                                       if($mes_pago=="")
                                       {
                                       $mes_pago=0;
                                       }
                                       }
                                       else
                                       {
                                        $mes_pago=0;
                                       }

                                       $maximo_mes_pago=$mes_pago;
                                    }
     
     $mesHOY=date("m");

     if($mesHOY==1){ $mesPAGOS=6; $mesLetra="Enero";} elseif($mesHOY==2){ $mesPAGOS=7; $mesLetra="Febrero";} elseif($mesHOY==3){ $mesPAGOS=8; $mesLetra="Marzo";} elseif($mesHOY==4){ $mesPAGOS=9; $mesLetra="Abril";} elseif($mesHOY==5){ $mesPAGOS=10; $mesLetra="Mayo";} elseif($mesHOY==6){ $mesPAGOS=11; $mesLetra="Junio";}  elseif($mesHOY==7){ $mesPAGOS=12; $mesLetra="Julio";}  elseif($mesHOY==8){ $mesPAGOS=1; $mesLetra="Agosto";}  elseif($mesHOY==9){ $mesPAGOS=2; $mesLetra="Septiembre";}  elseif($mesHOY==10){ $mesPAGOS=3; $mesLetra="Octubre";}  elseif($mesHOY==11){ $mesPAGOS=4; $mesLetra="Noviembre";}  elseif($mesHOY==12){ $mesPAGOS=5; $mesLetra="Diciembre";}
     if($maximo_mes_pago==1) {$u_mes_pagado="Agosto";} elseif($maximo_mes_pago==2) {$u_mes_pagado="Septiembre";} elseif($maximo_mes_pago==3) {$u_mes_pagado="Octubre";}  elseif($maximo_mes_pago==4) {$u_mes_pagado="Noviembre";}  elseif($maximo_mes_pago==5) {$u_mes_pagado="Diciembre";} elseif($maximo_mes_pago==6) {$u_mes_pagado="Enero";} elseif($maximo_mes_pago==7) {$u_mes_pagado="Febrero";} elseif($maximo_mes_pago==8) {$u_mes_pagado="Marzo";} elseif($maximo_mes_pago==9) {$u_mes_pagado="Abril";} elseif($maximo_mes_pago==10) {$u_mes_pagado="Mayo";} elseif($maximo_mes_pago==11) {$u_mes_pagado="Junio";} elseif($maximo_mes_pago==16) {$u_mes_pagado="Pago Total Anual";}

                  if($maximo_mes_pago=="" or $maximo_mes_pago==0)
                  {
                     
                     $mesesADEUDO=$mesPAGOS;
                  }

     if($maximo_mes_pago==16)
     {
       echo "Pago Anual, no hay adeudo.<br>";
       $panual="Pago Anual, no hay adeudo.";
     }
     else
     {
        
        if($maximo_mes_pago=="" or $maximo_mes_pago==0)
        {
          $u_mes_pagado="Són pagos para el ciclo escolar ";
        }

     echo "Último mes pagado: $u_mes_pagado ($maximo_mes_pago) $ciclo_escolarANA<br>";  //$maximo_mes_pago
     if($maximo_mes_pago=="")
     {
       echo "Són pagos para el ciclo escolar<br>";
       
     }
     else
     {
          
          if($escolaridad==7)
          {
              if($maximo_mes_pago==10)
              {
                $maximo_mes_pago=$maximo_mes_pago + 1;
                
                $mesesADEUDO=0;
              }
              else
              {
              $maximo_mes_pago=$maximo_mes_pago;
              $mesesADEUDO=$mesPAGOS -  ($maximo_mes_pago + 1);
              }
          }
          else
          {
               $mesesADEUDO = $mesPAGOS -  ($maximo_mes_pago + 1);

               if($mesesADEUDO<0)
               {
                  $mesesADEUDO=0;
               }
          }
          $mesesADEUDO=abs($mesesADEUDO);
          echo "Meses adeudo $mesesADEUDO= mes pagos $mesPAGOS -  mmp $maximo_mes_pago<br>";
          echo "Número de Meses de atraso $mesesADEUDO<br>";
     }
     echo "Meses de adeudo $mesesADEUDO<br>";

         $sqlqueryC = "SELECT
         $tablenameC.id,
         $tablenameC.escolaridad,
         $tablenameC.primera_q,
         $tablenameC.segunda_q,
         $tablenameC.agosto_cuota,
         $tablenameC.otros
         FROM $tablenameC
         where
         $tablenameC.escolaridad=".$escolaridad."
         ";
         $resC=mysqli_query($conexion, $sqlqueryC) or die('Error: '.mysqli_error($conexion)."<BR>QueryC981: $sqlqueryC");
         while($row = mysqli_fetch_array($resC))
         {
         $primera_q = $row["primera_q"];
         $segunda_q = $row["segunda_q"];
         $agosto_cuota = $row["agosto_cuota"];
         $otros = $row["otros"];   //Total anual
         }
        
         $diaHOY=date("d");
         echo " <input type=\"hidden\" name=\"diaHOY\" value=\"".$diaHOY."\">";
         
         if($maximo_mes_pago==0)
         {
          $importe = $agosto_cuota;
          $primera_q = $agosto_cuota;
         }
         else
         {
            
                   if($diaHOY<11)  {
                     if($mesesADEUDO==0)
                      {
                         $importe=$primera_q;
                      }
                      else
                      {
                         $importe=$segunda_q;
                      }
                   }else{
                      if($mesesADEUDO==0)
                      {
                         $importe=$segunda_q;
                      }
                      else
                      {
                         $importe=$segunda_q;
                      }
                   }

                   
                   if($maximo_mes_pago==$mesPAGOS)
                   {
                     $importe=$primera_q;
                   }

         }
                 
                 if($fam_n==3)
                 {
                  
                  $importeD = $primera_q * 0.15;
                  
                  $importe=$primera_q - $importeD;
                 }
                 if($fam_n==4)
                 {
                  
                  $importeD = $primera_q * 0.25;
                  
                  $importe=$primera_q - $importeD;
                  
                 }

                 if($fam_n==1)
                 {
                  $importe=$primera_q;
                 }



                 if($beca>0 and $beca<100)
                 {
                    $becaA=100 - $beca;
                    $becaPROC="0.$becaA";

                    $importe = $primera_q  *  $becaPROC;
                  
                 }

                 if($completo==1)
                 {

                     $importeNC=$importe - $cuota; //Importe NO Competo solo diferencia
                 

                 }
                 $importe=round($importe, 0, PHP_ROUND_HALF_UP);
                 
                 $importe_para_informacion=$importe;
          
                 if($mesesADEUDO>=1)
                 {
          
                 $mesesADEUDOMA=$mesesADEUDO;
                 $importeMA=($mesesADEUDOMA * 200);
                 $importe = $importe;   //      + $importeMA
                 }
                 elseif($mesesADEUDO==0)
                 {
                 $importe = $importe;
                 $importeMA=0;
                 }

                 if($mesHOY>8 and ($maximo_mes_pago==0 OR $maximo_mes_pago==""))
                 {
                    //$importeMA=200.00;
                 }
          
                 echo " <input type=\"hidden\" name=\"importeMA\" value=\"".$importeMA."\">";
                 echo " <input type=\"hidden\" name=\"importe_para_informacion\" value=\"".$importe_para_informacion."\">";


         if($redondeo==1)
         {
          $importe=round($importe, 0, PHP_ROUND_HALF_UP);
         }
         
         $mes_hoy=date("m");
         if($mesesADEUDO==1)
         {
            if($diaHOY>10)
            {
              $importeAdeudo=$importe_para_informacion;//$segunda_q
            }
            else
            {
              $importeAdeudo=$importe_para_informacion;//$primera_q
            }
          
         }
         elseif($mesesADEUDO==2)
         {
           $importeAdeudoM1=$importe_para_informacion + 200;   //$segunda_q
           if($mes_hoy==7 or $mes_hoy==9)
           {
              $importeAdeudoM2=0;
           }
           else
           {
            if($diaHOY>10)
            {
             $importeAdeudoM2=$importe_para_informacion;       //$segunda_q
            }
            else
            {
              $importeAdeudoM2=$importe_para_informacion;  //$primera_q
            }
          }
           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2;
          
         }
         elseif($mesesADEUDO==3)
         {
           $importeAdeudoM1=$importe_para_informacion + 400;  // $segunda_q
           $importeAdeudoM2=$importe_para_informacion + 200;  // $segunda_q

           if($mes_hoy==7 or $mes_hoy==9)
           {
              $importeAdeudoM3=0;
           }
           else
           {
            if($diaHOY>10)
            {
              $importeAdeudoM3=$importe_para_informacion;     //$segunda_q
            }
            else
            {
              $importeAdeudoM3=$importe_para_informacion;     //$primera_q
            }
           }

           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3;
          
         }
         elseif($mesesADEUDO==4)
         {
           $importeAdeudoM1=$importe_para_informacion + 600;   //$segunda_q
           $importeAdeudoM2=$importe_para_informacion + 400;   //$segunda_q
           $importeAdeudoM3=$importe_para_informacion + 200;   //$segunda_q
           if($mes_hoy==7 or $mes_hoy==9)
           {
              $importeAdeudoM4=0;
           }
           else
           {
            if($diaHOY>10)
            {
              $importeAdeudoM4=$importe_para_informacion;    //$segunda_q
            }
            else
            {
              $importeAdeudoM4=$importe_para_informacion;    //$primera_q
            }
           }
           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3 + $importeAdeudoM4;
          
         }
         elseif($mesesADEUDO==5)
         {
           $importeAdeudoM1=$importe_para_informacion + 800;    //$segunda_q
           $importeAdeudoM2=$importe_para_informacion + 600;    //$segunda_q
           $importeAdeudoM3=$importe_para_informacion + 400;    //$segunda_q
           $importeAdeudoM4=$importe_para_informacion + 200;    //$segunda_q
           if($mes_hoy==7 or $mes_hoy==9)
           {
              $importeAdeudoM5=0;
           }
           else
           {
            if($diaHOY>10)
            {
              $importeAdeudoM5=$importe_para_informacion;    //$segunda_q
            }
            else
            {
              $importeAdeudoM5=$importe_para_informacion;    //$primera_q
            }
            }
           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3 + $importeAdeudoM4 + $importeAdeudoM5;
          
         }
         elseif($mesesADEUDO==6)
         {
           $importeAdeudoM1=$importe_para_informacion + 1000;  //$segunda_q
           $importeAdeudoM2=$importe_para_informacion + 800;   //$segunda_q
           $importeAdeudoM3=$importe_para_informacion + 600;   //$segunda_q
           $importeAdeudoM4=$importe_para_informacion + 400;   //$segunda_q
           $importeAdeudoM5=$importe_para_informacion + 200;   //$segunda_q
           if($mes_hoy==7 or $mes_hoy==9)
           {
              $importeAdeudoM6=0;
           }
           else
           {
            if($diaHOY>10)
            {
              $importeAdeudoM6=$importe_para_informacion;  //$segunda_q
            }
            else
            {
              $importeAdeudoM6=$importe_para_informacion;  //$primera_q
            }
           }
           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3 + $importeAdeudoM4 + $importeAdeudoM5 + $importeAdeudoM6;
          
         }
         elseif($mesesADEUDO==7)
         {
           $importeAdeudoM1=$importe_para_informacion + 1200;     //$segunda_q
           $importeAdeudoM2=$importe_para_informacion + 1000;     //$segunda_q
           $importeAdeudoM3=$importe_para_informacion + 800;      //$segunda_q
           $importeAdeudoM4=$importe_para_informacion + 600;      //$segunda_q
           $importeAdeudoM5=$importe_para_informacion + 400;      //$segunda_q
           $importeAdeudoM6=$importe_para_informacion + 200;      //$segunda_q
           if($mes_hoy==7 or $mes_hoy==9)
           {
              $importeAdeudoM7=0;
           }
           else
           {
            if($diaHOY>10)
            {
              $importeAdeudoM7=$importe_para_informacion;         //$segunda_q
            }
            else
            {
              $importeAdeudoM7=$importe_para_informacion;         //$primera_q
            }
           }
           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3 + $importeAdeudoM4 + $importeAdeudoM5 + $importeAdeudoM6 + $importeAdeudoM7;
          
         }
         elseif($mesesADEUDO==8)
         {
           $importeAdeudoM1=$importe_para_informacion + 1400;     //$segunda_q
           $importeAdeudoM2=$importe_para_informacion + 1200;     //$segunda_q
           $importeAdeudoM3=$importe_para_informacion + 1000;      //$segunda_q
           $importeAdeudoM4=$importe_para_informacion + 800;      //$segunda_q
           $importeAdeudoM5=$importe_para_informacion + 600;      //$segunda_q
           $importeAdeudoM6=$importe_para_informacion + 400;      //$segunda_q
           $importeAdeudoM7=$importe_para_informacion + 200;      //$segunda_q
           if($mes_hoy==7 or $mes_hoy==9)
           {
              $importeAdeudoM8=0;
           }
           else
           {
            if($diaHOY>10)
            {
              $importeAdeudoM8=$importe_para_informacion;         //$segunda_q
            }
            else
            {
              $importeAdeudoM8=$importe_para_informacion;         //$primera_q
            }
           }
           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3 + $importeAdeudoM4 + $importeAdeudoM5 + $importeAdeudoM6 + $importeAdeudoM7 + $importeAdeudoM8;
          
         }
         elseif($mesesADEUDO==9)
         {
           $importeAdeudoM1=$importe_para_informacion + 1600;     //$segunda_q
           $importeAdeudoM2=$importe_para_informacion + 1400;     //$segunda_q
           $importeAdeudoM3=$importe_para_informacion + 1200;      //$segunda_q
           $importeAdeudoM4=$importe_para_informacion + 1000;      //$segunda_q
           $importeAdeudoM5=$importe_para_informacion + 800;      //$segunda_q
           $importeAdeudoM6=$importe_para_informacion + 600;      //$segunda_q
           $importeAdeudoM7=$importe_para_informacion + 400;      //$segunda_q
           $importeAdeudoM8=$importe_para_informacion + 200;      //$segunda_q
           if($mes_hoy==7 or $mes_hoy==9)
           {
              $importeAdeudoM9=0;
           }
           else
           {
            if($diaHOY>10)
            {
              $importeAdeudoM9=$importe_para_informacion;         //$segunda_q
            }
            else
            {
              $importeAdeudoM9=$importe_para_informacion;         //$primera_q
            }
           }
           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3 + $importeAdeudoM4 + $importeAdeudoM5 + $importeAdeudoM6 + $importeAdeudoM7 + $importeAdeudoM8  + $importeAdeudoM9;
          
         }

     $importeAdeudo=number_format($importeAdeudo,2);
     echo " Importe de adeudo a la fecha: $importeAdeudo<br>";
     }

  }

     $sqlqueryPM = "SELECT
         $tablenamePM.id as existe
         FROM $tablenamePM
         where
         $tablenamePM.id_alum=$id_alumno1 and
         $tablenamePM.ciclo_escolar='$ciclo_escolarANA'
         ";
         $resPM=mysqli_query($conexion, $sqlqueryPM) or die('Error: '.mysqli_error($conexion)."<BR>QueryC981: $sqlqueryPM");

         while($row = mysqli_fetch_array($resPM))
         {
         $existe = $row["existe"];
         }

         //Verifico si exite el registro en la tabla pagos_men
         if($existe>0)
         {
              //obtengo la información
              $sqlqueryPM1 = "SELECT
              $tablenamePM.id,
              $tablenamePM.total,
              $tablenamePM.anual,
              $tablenamePM.agosto,
              $tablenamePM.sept,
              $tablenamePM.oct,
              $tablenamePM.nov,
              $tablenamePM.dic,
              $tablenamePM.ene,
              $tablenamePM.feb,
              $tablenamePM.mar,
              $tablenamePM.abril,
              $tablenamePM.mayo,
              $tablenamePM.junio
              FROM $tablenamePM
              where
              $tablenamePM.id_alum=$id_alumno1 and
              $tablenamePM.ciclo_escolar='$ciclo_escolarANA'
              ";
              $resPM1=mysqli_query($conexion, $sqlqueryPM1) or die('Error: '.mysqli_error($conexion)."<BR>QueryPM1: $sqlqueryPM1");

              while($row1 = mysqli_fetch_array($resPM1))
              {
              $total = $row1["total"];
              $anual = $row1["anual"];
              $agosto = $row1["agosto"];
              $sept = $row1["sept"];
              $oct = $row1["oct"];
              $nov = $row1["nov"];
              $dic = $row1["dic"];
              $ene = $row1["ene"];
              $feb = $row1["feb"];
              $mar = $row1["mar"];
              $abril = $row1["abril"];
              $mayo = $row1["mayo"];
              $junio = $row1["junio"];
              }

              $pagado = $anual + $agosto + $sep + $oct + $nov + $dic + $ene + $feb + $mar + $abril + $mayo + $junio;
              $saldo =  $total - $pagado;

              $total=number_format($total,2) ;
              $pagado=number_format($pagado,2);
              $saldo=number_format($saldo,2);

              if($anual==0)
              {
              
              }
              else
              {
               echo "Monto pagado anual $pagado<br>";
              }
         }
         else
         {
            //si no exite el registro lo activo con el monto total de colegiaturas
            $graba2="insert into $tablenamePM (id, id_alum, ciclo_escolar, referencia, total)
                                  values (Null, $id_a, '$ciclo_escolarANA', '$referencia', '$otros')";

            if (!mysqli_query($conexion, $graba2)) {
            echo "Hay un error al grabar la información, el error ya fue reportado, favor de intentar mas tarde... <br>";
            $error= 'LÍNEA: ' . __LINE__ . ' <BR>ARCHIVO: ' . __FILE__ . " <BR> 'MySQL dice: " . mysqli_error($conexion);
            echo "$error<br>";
            exit;
            }

         }

         $proximo_mes_pago = $maximo_mes_pago + 1;

         
         if($completo==1)
         {
            $importe=$importeNC;
            $proximo_mes_pago=$maximo_mes_pagoNC;
            $importeMA=0;
            echo " <input type=\"hidden\" name=\"pago_complementario\" value=\"1\">";
         }


        
         echo "<table width= 100% border=0 align=left>";
         echo "<tr> ";
         echo "<td width=30% align=center class=texto>";
         if($importeAdeudo>0)
         {
         $importe_total=$importe + $importeMA;
         $importe_total=number_format($importe_total,2);
         echo "<font size=3 color=crimson>";
         
         echo "</font>";
         }
         echo "</td> ";
         echo "<td width=70% align=center class=texto>";
         echo "<br>";
         echo "</td> ";
         echo "</tr> ";

         echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
         echo "   <td width=30% align=right class=texto>";




         if($proximo_mes_pago==1) {$p_mes_pagar="Agosto";} elseif($proximo_mes_pago==2) {$p_mes_pagar="Septiembre";} elseif($proximo_mes_pago==3) {$p_mes_pagar="Octubre";}  elseif($proximo_mes_pago==4) {$p_mes_pagar="Noviembre";}  elseif($proximo_mes_pago==5) {$p_mes_pagar="Diciembre";} elseif($proximo_mes_pago==6) {$p_mes_pagar="Enero";} elseif($proximo_mes_pago==7) {$p_mes_pagar="Febrero";} elseif($proximo_mes_pago==8) {$p_mes_pagar="Marzo";} elseif($proximo_mes_pago==9) {$p_mes_pagar="Abril";} elseif($proximo_mes_pago==10) {$p_mes_pagar="Mayo";} elseif($proximo_mes_pago==11) {$p_mes_pagar="Junio";}
         echo " <input type=\"hidden\" name=\"mes\" value=\"".$proximo_mes_pago."\">";


         if($id_alumno<10000)
         {
            if($beca==100)
            {
               echo "Becado 100";
            }
            elseif($maximo_mes_pago==16)
            {
               $leyenda=$panual;
               $importe=0;
            }
            elseif($proximo_mes_pago==12)
            {
              $leyenda="Sin adeudos";
              $importe=0;
            }
            else
            {
              echo "Pago Correspondiente al Mes de <i><b>$p_mes_pagar ($proximo_mes_pago) $ciclo_escolarANA</b></i>";
            }
         }
         else
         {
         echo "<i><b>Pago NO identificado</b></i>";
         }

         $importe_comparar=$importe;
         echo " <input type=\"hidden\" name=\"importe_comparar\" value=\"".$importe_comparar."\">";

         if($leyenda!="")
         {
         echo "<i><b> $leyenda</b></i>";
         }
         if($leyenda1!="")
         {
         echo "<i><b> <font color=crimson> $leyenda1 </font></b></i>";
         }

         if($id_ec>0 and $registros==1)
         {
          $importe=$abono_ec;
         }
         else if($id_ec>0 and $registros==2)
         {
          $importe=$abono_ec;
         }

              echo "   <td width=70% align=left>";
            if($registros==1)
            {
              echo "    <input type=\"text\" name=\"cuota\" value=\"$importe\" size=\"15\" maxlength=\"15\" readonly> ";
            }
            else
            {
              echo "    <input type=\"text\" name=\"cuota\" value=\"$importe\" size=\"15\" maxlength=\"15\"> ";
            }  
              echo "<input type=\"radio\" name=\"mes_pt\" value=\"1\" checked> Pago Mensual ";
              echo "<input type=\"radio\" name=\"mes_pt\" value=\"2\" > Pago Anual";
              echo "   </td>";
              echo "   </tr>" ;

                   echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
                   echo "   <td width=30% align=right class=texto>";
                   echo "El Pago fué";
                   echo "   </td>";
                   echo "   <td width=70% align=left>";
                   echo "<input type=\"radio\" name=\"completo\" value=\"0\" checked>Completo";
                   echo "<input type=\"radio\" name=\"completo\" value=\"1\">Parcial";
                   echo "   </td>";
                   echo "   </tr>" ;
        
        $activo_cuenta=1; //para poder elegir la cuenta de banco poner 1
        if($activo_cuenta==1) {          
            if($registros>0){  
              if($escolaridad==1 or $escolaridad==2 or $escolaridad==3 or $escolaridad==4){
                   $sqlquery1 = "SELECT
                   $tablename1.id as id_c,
                   $tablename1.cuenta,
                   $tablename1.banco,
                   $tablename2.id as id_b,
                   $tablename2.nombre as banco
                   FROM $tablename1
                   left join $tablename2 on $tablename1.banco=$tablename2.id
                   where
                   $tablename1.id=$cuenta1
                   order by $tablename1.cuenta
                   ";
                   $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1: $sqlquery1");
              }
              else if($escolaridad==7){
                $sqlquery1 = "SELECT
                $tablename1.id as id_c,
                $tablename1.cuenta,
                $tablename1.banco,
                $tablename2.id as id_b,
                $tablename2.nombre as banco
                FROM $tablename1
                left join $tablename2 on $tablename1.banco=$tablename2.id
                where
                $tablename1.id=$cuenta1
                order by $tablename1.cuenta
                ";
                $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1: $sqlquery1");
              }     
            }  
            else{
              if($escolaridad==1 or $escolaridad==2 or $escolaridad==3 or $escolaridad==4){
                $sqlquery1 = "SELECT
                $tablename1.id as id_c,
                $tablename1.cuenta,
                $tablename1.banco,
                $tablename2.id as id_b,
                $tablename2.nombre as banco
                FROM $tablename1
                left join $tablename2 on $tablename1.banco=$tablename2.id
                where
                ($tablename1.id=1 or $tablename1.id=4 or $tablename1.id=13 or $tablename1.id=18)
                order by $tablename1.cuenta
                ";
                $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1: $sqlquery1");
                }
                else if($escolaridad==7){
                  $sqlquery1 = "SELECT
                  $tablename1.id as id_c,
                  $tablename1.cuenta,
                  $tablename1.banco,
                  $tablename2.id as id_b,
                  $tablename2.nombre as banco
                  FROM $tablename1
                  left join $tablename2 on $tablename1.banco=$tablename2.id
                  where
                  ($tablename1.id=17 or $tablename1.id=5 or $tablename1.id=14 or $tablename1.id=19)
                  order by $tablename1.cuenta
                  ";
                  $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1: $sqlquery1");
                }     
            }

            if($registros>0){  
              if($escolaridad==1 or $escolaridad==2 or $escolaridad==3 or $escolaridad==4){
                   $sqlquery1 = "SELECT
                   $tablename1.id as id_c,
                   $tablename1.cuenta,
                   $tablename1.banco,
                   $tablename2.id as id_b,
                   $tablename2.nombre as banco
                   FROM $tablename1
                   left join $tablename2 on $tablename1.banco=$tablename2.id
                   where
                   $tablename1.id=$cuenta1
                   order by $tablename1.cuenta
                   ";
                   $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1: $sqlquery1");
              }
              else if($escolaridad==7){
                $sqlquery1 = "SELECT
                $tablename1.id as id_c,
                $tablename1.cuenta,
                $tablename1.banco,
                $tablename2.id as id_b,
                $tablename2.nombre as banco
                FROM $tablename1
                left join $tablename2 on $tablename1.banco=$tablename2.id
                where
                $tablename1.id=$cuenta1
                order by $tablename1.cuenta
                ";
                $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1: $sqlquery1");
              }     
              while($row1 = mysqli_fetch_array($queryresult1))
              {
              $id_c = $row1["id_c"];
              $cuenta = $row1["cuenta"];
              }
            }  

                   echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
                   echo "<td td width=20% align=right class=texto>";
                   echo "<div align=right>Seleccione la cuenta (si es necesario cambiela):</div>";
                   echo "</td>\n";
                   echo "<td td width=30%>";
                   echo "         <select name=\"cuenta_temp\" required>" ;
                  if($registros>0)
                  {
                   echo "         <option  value=$id_c>$cuenta</option>";
                  }else{
                    echo "         <option></option>";
                  } 
                   while ($row=mysqli_fetch_array($queryresult1))
              
                   {
                   echo "         <option value=\"".$row["id_c"]."\">" . $row["cuenta"] . ' ' . $row["banco"] . "</option>";
                   }
                   echo "</td> ";
                   echo "</tr> ";
        } //fin de activo_cuenta  


              if(($cuota_sf==0 or $cuota_sf=="") and $mes<100)
              {
                   echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
                   echo "   <td width=30% align=right class=texto>";
                   echo "Forma de Pago";
                   echo "   </td>";
                   echo "   <td width=70% align=left>";
                  if($id_ec>0)
                  {
                   echo "<input type=\"radio\" name=\"forma_p\" value=\"1\">Cheque";
                   echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
                   echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
                   echo "<input type=\"radio\" name=\"forma_p\" value=\"4\"  checked>Transferencia";
                   echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
                   echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
                  }
                  else 
                  {
                    echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" >Cheque";
                    echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
                    echo "<input type=\"radio\" name=\"forma_p\" value=\"3\" checked>T. Cred.";
                    echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
                    echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
                    echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
                   }
                   echo "   </td>";
                   echo "   </tr>" ;

                   echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
                   echo "<td width=40% class=texto> ";
                   echo "<div align=\"right\">Anote el Número de cheque, Transferencia o Autorización:</div>";
                   echo "</td> ";
                   echo "<td width=60%> ";
                   echo "<input type=\"text\" name=\"numero_d\" value=\"$numero_d\" size=\"15\" maxlength=\"15\" autocomplete=\"off\">";
                   echo "</td> ";
                   echo "</tr> ";

                   $sqlqueryBco = "SELECT
                   $tablename2.id,
                   $tablename2.nombre
                   FROM $tablename2
                   order by $tablename2.nombre
                   ";
                   $resBco=mysqli_query($conexion, $sqlqueryBco) or die('Error: '.mysqli_error($conexion)."<BR>QueryBco: $sqlqueryBco");

                   echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
                   echo "<td td width=40% align=right class=texto>";
                   echo "<div align=right>Seleccione la Institución Bancaria:</div>";
                   echo "</td>\n";
                   echo "<td td width=60%>";
                   echo "         <select name=\"institu\" >" ;
                   echo "         <option></option>";
                   while ($row=mysqli_fetch_array($resBco))

                   {
                   echo "         <option value=\"".$row["id"]."\">" . $row["nombre"] . "</option>";
                   }
                   echo "</td>\n";
                   echo "</tr>\n";

                   echo "<tr>";
                   echo "<td width=40% align=right class=texto>";
                   echo "<div>Pago en: </div>";
                   echo "</td>";
                   echo "<td width=60%>";
                   if($id_ec>0)
                   {
                   echo "<input type=\"radio\" name=\"pago_en\" value=\"1\"> Escuela ";
                   echo "<input type=\"radio\" name=\"pago_en\" value=\"2\"  checked> Banco";
                   }
                   else
                   {
                   echo "<input type=\"radio\" name=\"pago_en\" value=\"1\" checked> Escuela ";
                   echo "<input type=\"radio\" name=\"pago_en\" value=\"2\"> Banco";
                   }
                   echo "</td>";
                   echo " </tr> ";
              }
                   echo "<tr>";
                   echo "   <td colspan=2>";
                   echo "<hr style=\"color: #0056b2;\" />  ";
                   echo "   </td>";
                   echo "</tr>";

              //$importeMA=0;
              echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
              echo "   <td width=30% align=right class=texto>";
              echo "Importe por <b> $mesesADEUDOMA </b> meses de recargos:";
              echo "   </td>";
              echo "   <td width=70% align=left>";
              echo "    <input type=\"text\" name=\"importeMA\" value=\"$importeMA\" size=\"15\" maxlength=\"15\"> ";
              echo "   </td>";
              echo "   </tr>" ;

              if(($cuota_sf==0 or $cuota_sf=="") and $mes<100)
              {
                   echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
                   echo "   <td width=30% align=right class=texto>";
                   echo "Forma de Pago";
                   echo "   </td>";
                   echo "   <td width=70% align=left>";
                   echo "<input type=\"radio\" name=\"forma_pMA\" value=\"1\">Cheque";
                   echo "<input type=\"radio\" name=\"forma_pMA\" value=\"2\" checked>Efectivo";
                   echo "<input type=\"radio\" name=\"forma_pMA\" value=\"3\">T. Cred.";
                   echo "<input type=\"radio\" name=\"forma_pMA\" value=\"4\">Transferencia";
                   echo "<input type=\"radio\" name=\"forma_pMA\" value=\"5\">T. Débito";
                   echo "<input type=\"radio\" name=\"forma_pMA\" value=\"6\">T. Cred Int";
                   echo "   </td>";
                   echo "   </tr>" ;



                   echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
                   echo "<td width=40% class=texto> ";
                   echo "<div align=\"right\">Anote el Número de cheque, Transferencia o Autorización:</div>";
                   echo "</td> ";
                   echo "<td width=60%> ";
                   echo "<input type=\"text\" name=\"numero_dMA\" value=\"$numero_dMA\" size=\"15\" maxlength=\"15\" autocomplete=\"off\">";
                   echo "</td> ";
                   echo "</tr> ";

                   $sqlqueryBco = "SELECT
                   $tablename2.id,
                   $tablename2.nombre
                   FROM $tablename2
                   order by $tablename2.nombre
                   ";
                   $resBco=mysqli_query($conexion, $sqlqueryBco) or die('Error: '.mysqli_error($conexion)."<BR>QueryBco: $sqlqueryBco");

                   echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
                   echo "<td td width=40% align=right class=texto>";
                   echo "<div align=right>Seleccione la Insitución Bancaria:</div>";
                   echo "</td>\n";
                   echo "<td td width=60%>";
                   echo "         <select name=\"instituMA\" >" ;
                   echo "         <option></option>";
                   while ($row=mysqli_fetch_array($resBco))

                   {
                   echo "         <option value=\"".$row["id"]."\">" . $row["nombre"] . "</option>";
                   }
                   echo "</td>\n";
                   echo "</tr>\n";

              }

                   echo "<tr>";
                   echo "   <td colspan=2>";
                   echo "<hr style=\"color: #0056b2;\" />  ";
                   echo "   </td>";
                   echo "</tr>";

                   $ako4=date("Y");
                   $mes4=date("m");
                   $dia4=date("d");
                   $dia_semana=date("N");   //1 para lunes 7 para domingo

                   if($dia_semana==1)
                   {
                   $diaAnterior = date('d', strtotime('-3 day')) ;
                   }
                   elseif($dia_semana==7)
                   {
                   $diaAnterior = date('d', strtotime('-2 day')) ;
                   }
                   else
                   {
                   $diaAnterior = date('d', strtotime('-1 day')) ;
                   }
                   //echo "dia $dia4 mes $mes4<br>";
                   if($dia4==1 and $mes4==1)
                   {
                   $ako4=$ako4 - 1;
                   $mes4=12;
                   $diaAnterior = 31 ;
                   }
                   
                   if($dia_semana==1 and $dia4==1)
                   {
                   $diaAnterior = date('d', strtotime('-3 day')) ;
                   $mes4 = date('m', strtotime('-1 month')) ;
                   }
                   
                   
                  $dia_minimo="$ako4-$mes4-$diaAnterior";
                   
                  $fecha_hoy=date("Y-m-d");

                  $newDate = date("Y-m-d", strtotime($fecha_trans));
                  if($dia_semana==1)
                  {
                    $FechaAnt = date("Y-m-d",strtotime ( '-3 day' , strtotime ( $fecha_hoy ) ) );
                  } 
                  elseif($dia_semana==7)
                  {
                    $FechaAnt = date("Y-m-d",strtotime ( '-2 day' , strtotime ( $fecha_hoy ) ) );
                  } 
                  else{
                    $FechaAnt = date("Y-m-d",strtotime ( '-1 day' , strtotime ( $fecha_hoy ) ) );  
                  }

                   echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
                   echo "   <td width=30% align=right class=texto>";
                   echo "Fecha";
                   echo "   </td>";
                   echo "   <td width=70% align=left>";
                   echo "<input type=\"date\" name=\"fecha_registro_pago\" step=\"1\"  max=\"$fecha_hoy\" min=\"$FechaAnt\" value=\"$fecha_hoy\">";

                   echo "   </td>";
                   echo "   </tr>" ;

                   echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
                   echo "   <td width=30% align=right class=texto>";
                   echo "Referencia";
                   echo "   </td>";
                   echo "   <td width=70% align=left>";
                   echo "    <input type=\"text\" name=\"referencia\" value=\"$referencia\" size=\"20\" maxlength=\"20\" readonly> ";
                   echo "   </td>";
                   echo "   </tr>" ;

                   echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
                   echo "   <td width=30% align=right class=texto>";
                   echo "Solicita Factura";
                   echo "   </td>";
                   echo "   <td width=70% align=left>";
                   echo "<input type=\"radio\" name=\"solicita_factura\" value=\"1\">SI";
                   echo "   </td>";
                   echo "   </tr>" ;



                   echo " <input type=\"hidden\" name=\"paso\" value=\"90\">";

                   echo "<tr> ";
                   echo "<td align=center colspan=2> ";
                   echo " <input type=\"submit\" name=\"Siguiente\" value=\"Presione para Registrar\" title=\"Presione para Registrar \" >";
                   echo "</td> ";
                   echo "</tr>\n";
                   echo "   </table>";

echo "</div>";

}
elseif($paso==9.1)
{
//echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles\" target=\"_self\" class=\"menulinks\" title=\"Para regresar a la lista presione aqui\">REGRESAR</a><br> ";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";
              echo "<table width= 100% border=0 align=left>";
              echo "<tr>";
                   echo "   <td colspan=2>";
                   echo "<br>  ";
                   echo "   </td>";
                   echo "</tr>";
                   echo "<tr>";
                   echo "   <td colspan=2>";
                   echo "<br>  ";
                   echo "   </td>";
                   echo "</tr>";

              echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
              echo "   <td width=30% align=right class=texto>";
              echo "Anote el importe del pago no identificado";
              echo "   </td>";
              echo "   <td width=70% align=left>";
              echo "    <input type=\"text\" name=\"cuota\" value=\"$importe\" size=\"15\" maxlength=\"15\"> ";
              echo "   </td>";
              echo "   </tr>" ;

                   echo "<tr>";
                   echo "   <td colspan=2>";
                   echo "<br>  ";
                   echo "   </td>";
                   echo "</tr>";


              if(($cuota_sf==0 or $cuota_sf=="") and $mes<100)
              {
              //inicia fecha
              $todayy=date("d");

                   if($todayy>5)
                     {
                     $fecha = date("Y-m-j");
                     $nuevafecha = strtotime ( "-5 day" , strtotime ( $fecha ) ) ;
                     $nuevafecha = date ( "Y-m-j" , $nuevafecha );
                     $dato = explode("-", $nuevafecha);
                     $akos_hoy=$dato[0];
                     $meses_hoy=$dato[1];
                     $dias_hoy=$dato[2];
                     }
                   else
                     {
                      $fecha = date("Y-m-j");
                      $nuevafecha = strtotime ( "-5 day" , strtotime ( $fecha ) ) ;
                      $nuevafecha = date ( "Y-m-j" , $nuevafecha );
                      $dato = explode("-", $nuevafecha);
                      $akos_hoy=$dato[0];
                      $meses_hoy=$dato[1];
                      $dias_hoy=1;
                     }

                      $tnameD="dias";
                      $tnameM="mesesc";
                      $tnameK="akos";
                     //echo "dh -- $dias_hoy";


                     $mes_actual=date("m");
                     //$mes_actual=5;
                     $hoy=date("d");
                     //$hoy=2;
                        $dia_semana=date("N");
                     //$dia_semana=4;
                        if($dia_semana==1)
                        {
                         $dia_anterior = $hoy - 5;
                        }
                        elseif($dia_semana==2)
                        {
                         $dia_anterior = $hoy - 5;
                        }
                        elseif($dia_semana==3)
                        {
                         $dia_anterior = $hoy - 5;
                        }
                        elseif($dia_semana==4)
                        {
                         $dia_anterior = $hoy - 3;
                        }
                        elseif($dia_semana==5)
                        {
                         $dia_anterior= $hoy - 3;
                        }
                        elseif($dia_semana==7)
                        {
                         $dia_anterior= $hoy - 3;
                        }

                     $sqlqueryDIAS = "SELECT
                        $tnameD.id as id_dia_conx,
                        $tnameD.dia as dia_conx
                        FROM $tnameD 
                        where
                        ($tnameD.dia>=$dia_anterior and $tnameD.dia<=$hoy)
                        ";
                        $queryresultDIAS=mysqli_query($conexion, $sqlqueryDIAS) or die('Error: '.mysqli_error($conexion)."<BR>QueryDIAS: $sqlqueryDIAS");

                      $sqlqueryMESES = "SELECT
                        $tnameM.id as id_mes_conx,
                        $tnameM.mes as mes_conx
                        FROM $tnameM
                        where $tnameM.id=$mes_actual
                        ";
                        $queryresultMESES=mysqli_query($conexion, $sqlqueryMESES) or die('Error: '.mysqli_error($conexion)."<BR>QueryMESES: $sqlqueryMESES");

                      $sqlqueryAKOS = "SELECT
                        $tnameK.id as id_ako_conx,
                        $tnameK.ako as ako_conx
                        FROM $tnameK
                        where $tnameK.id>=$akos_hoy
                        ";
                        $queryresultAKOS=mysqli_query($conexion, $sqlqueryAKOS) or die('Error: '.mysqli_error($conexion)."<BR>QueryAKOS: $sqlqueryAKOS");


                        $sqlqueryDIAS10 = "SELECT
                        $tnameD.id as id_dia_var,
                        $tnameD.dia as dia_var
                        FROM $tnameD
                        where
                        $tnameD.dia=$hoy
                        ";
                        $queryresultDIAS10=mysqli_query($conexion, $sqlqueryDIAS10) or die('Error: '.mysqli_error($conexion)."<BR>QueryDIAS10: $sqlqueryDIAS10");
                         while($row = mysqli_fetch_array($queryresultDIAS10))
                         {
                         $id_dia_var = $row["id_dia_var"];
                         $dia_var = $row["dia_var"];
                         }


                     echo "<tr>";
                     echo "   <td width=30% align=right class=texto>";
                     echo "Fecha";
                     echo "   </td>";
                     echo "<td width=70% align=center>";
                     echo "<table width= 32% border=0 align=left id=tabla1>";
                     echo "<tr>";
                     echo "<td width=8%>";
                     echo "         <select name=\"fecha_dia\">" ;
                     echo "         <option value=$id_dia_var>$dia_var</option>";
                     while ($row=mysqli_fetch_array($queryresultDIAS))

                     {
                     echo "         <option value=\"".$row["id_dia_conx"]."\">" . $row["dia_conx"] . "</option>";
                     }
                     echo "</td>\n";
                     $dia_de_hoy=date("d");
                     $mes_hoy=date("m");

                        $sqlqueryMESES10 = "SELECT
                        $tnameM.id as id_mes_var,
                        $tnameM.mes as mes_var
                        FROM $tnameM 
                        where
                        $tnameM.id=$mes_hoy
                        ";
                        $queryresultMESES10=mysqli_query($conexion, $sqlqueryMESES10) or die('Error: '.mysqli_error($conexion)."<BR>QueryMESES10: $sqlqueryMESES10");
                         while($row = mysqli_fetch_array($queryresultMESES10))
                         {
                         $id_mes_var = $row["id_mes_var"];
                         $mes_var = $row["mes_var"];
                         }

                     echo "<td width=14%>";
                     echo "         <select name=\"fecha_mes\">" ;
                     echo "         <option value=$id_mes_var>$mes_var</option>";
                     while ($row=mysqli_fetch_array($queryresultMESES))

                     {
                     echo "         <option value=\"".$row["id_mes_conx"]."\">" . $row["mes_conx"] . "</option>";
                     }
                     echo "</td>\n";


                        $akos_hoy=date("Y");
                        $sqlqueryAKOS10 = "SELECT
                        $tnameK.id as id_ako_var,
                        $tnameK.ako as ako_var
                        FROM $tnameK
                        where
                        $tnameK.id=$akos_hoy
                        ";
                        $queryresultAKOS10=mysqli_query($conexion, $sqlqueryAKOS10) or die('Error: '.mysqli_error($conexion)."<BR>QueryAKOS10: $sqlqueryAKOS10");
                         while($row = mysqli_fetch_array($queryresultAKOS10))
                         {
                         $id_ako_var = $row["id_ako_var"];
                         $ako_var = $row["ako_var"];
                         }

                     echo "<td width=10%>";
                     echo "         <select name=\"fecha_ako\">" ;
                     echo "         <option value=$id_ako_var>$ako_var</option>";
                     while ($row=mysqli_fetch_array($queryresultAKOS))

                     {
                     echo "         <option value=\"".$row["id_ako_conx"]."\">" . $row["ako_conx"] . "</option>";
                     }
                     echo "</td>\n";
                     echo "</tr>\n";
                     echo "</table>";
                   echo "   </td>";
                   echo "   </tr>" ;

                   //fin de fecha
              }

              $ako=date("Y");
              $akomas=$ako + 1;
              $akomenos=$ako - 1;
                  $tablenameES="escuela";
                  $sqlqueryES = "SELECT
                  $tablenameES.ciclo_escolar,
                  $tablenameES.anterior_ce 
                  FROM $tablenameES
                  ";
                  $resES=mysqli_query($conexion, $sqlqueryES) or die('Error: '.mysqli_error($conexion)."<BR>QueryES: $sqlqueryES");

                    while($rowES = mysqli_fetch_array($resES))
                    {
                      $ciclo_escolarN = $rowES["ciclo_escolar"];
                      $ciclo_escolarANA = $rowES["anterior_ce"];
                    }
              
              echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
              echo "   <td width=30% align=right class=texto>";
              echo "Ciclo escolar:";
              echo "   </td>";
              echo "   <td width=60% align=left>";
              
              echo "<input type=\"radio\" name=\"ciclo_escolarANA\" value=\"$ciclo_escolarANA\">$ciclo_escolarANA";
              echo "<input type=\"radio\" name=\"ciclo_escolarANA\" value=\"$ciclo_escolarN\" checked>$ciclo_escolarN";
            

                   echo " <input type=\"hidden\" name=\"paso\" value=\"91\">";

                   echo "<tr> ";
                   echo "<td align=center colspan=2> ";
                   echo " <input type=\"submit\" name=\"Siguiente\" value=\"Presione para Registrar\" title=\"Presione para Registrar \">";
                   echo "</td> ";
                   echo "</tr>\n";
                   echo "   </table>";
}
elseif($paso==10)//INSCRIPCION TOTAL Y PARCIAL
{
echo "<div id=\"lista\" style=\"position:absolute; top: 130px; z_index:-1;\">";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&id_ec=$id_ec&&importe_ec=$importe_ec&&abono_ec=$abono_ec&&registros=$registros&&cuenta1=$cuenta1&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";

   $sqlqueryAL = "SELECT
   $tablenameA.id as id_alumno1,
   concat($tablenameA.nombre, ' ',
   $tablenameA.apellido_pat, ' ',
   $tablenameA.apellido_mat) as nombre_alumno,
   $tablenameA.referencia,
   $tablenameA.beca,
   $tablenameA.grado,
   $tablenameA.otros_c,
   $tablenameA.sin_rec,
   $tablenameA.ciclo_e,
   $tablenameA.fam as fam_n,
   if($tablenameA.fam=1, ' Primero', if($tablenameA.fam=2, ' Segundo', if($tablenameA.fam=3, ' Tercero', if($tablenameA.fam=4, ' Cuarto', ' ')))) as fam,
   $tablenameA.escolaridad,
   $tablenameE.escolaridad as escolaridad_letra
   FROM $tablenameA
   left join $tablenameE on $tablenameA.escolaridad=$tablenameE.id
   where
   $tablenameA.id='".$id_a."'
   ";
   $resAL=mysqli_query($conexion, $sqlqueryAL) or die('Error: '.mysqli_error($conexion)."<BR>QueryAL: $sqlqueryAL");

   while($row = mysqli_fetch_array($resAL))
   {
   $id_alumno1 = $row["id_alumno1"];
   $nombre_alumno = $row["nombre_alumno"];
   $referencia = $row["referencia"];
   $beca = $row["beca"];
   $grado = $row["grado"];
   $sin_rec = $row["sin_rec"];
   $fam_n = $row["fam_n"];
   $fam = $row["fam"];
   $ciclo_e = $row["ciclo_e"];
   $escolaridad = $row["escolaridad"];
   $escolaridad_letra = $row["escolaridad_letra"];
   }

   echo " <input type=\"hidden\" name=\"referencia\" value=\"".$referencia."\">";
   echo " <input type=\"hidden\" name=\"escolaridad_al\" value=\"".$escolaridad_al."\">";

//Para alumno nuevos, compruebo si ya pagaron inscripcion del ciclo escolar actual
$sqlqueryT1 = "SELECT
   $tablename6.id,
   $tablename6.insc as insc00,
   $tablename6.insc1 as insc01,
   $tablename6.insc2 as insc02,
   $tablename6.insc3 as insc03
   FROM $tablename6
   where
   $tablename6.referencia='".$referencia."' and
   $tablename6.ciclo_escolar='".$ciclo_escolarANA."'
   ";
   $resT1=mysqli_query($conexion, $sqlqueryT1) or die('Error: '.mysqli_error($conexion)."<BR>QueryT1: $sqlqueryT1");
   while($row = mysqli_fetch_array($resT1))
   {
    $id = $row["id"];
    $insc00 = $row["insc00"];
    $insc01 = $row["insc01"];
    $insc02 = $row["insc02"];
    $insc03 = $row["insc03"];
   }

$mes_hoy=date("m");

   $escolaridad1=$escolaridad;
   $mes_hoy=date("m") ;

   if($varCE==2)
   {
               if($escolaridad==3)
               {
                  if($grado==6)
                  {
                   $escolaridad=4;
                   $escolaridad_letra="Secundaria";
                   $grado=1;
                  }
                  elseif($grado>=1 and $grado<=5)
                  {
                   $escolaridad_letra="Primaria";
                   $grado=$grado + 1;
                  }
               }
               elseif($escolaridad==4)
               {
                  if($grado==3)
                  {

                   $escolaridad=7;
                   $escolaridad_letra="Preparatoria";
                   $grado=1;
                  }
                  elseif($grado>=1 and $grado<=2)
                  {
                   $escolaridad_letra="Secundaria";
                   $grado=$grado + 1;
                  }
               }
               elseif($escolaridad==2)
               {

                   $escolaridad=3;
                   $escolaridad_letra="Primaria";
                   $grado=1;
               }
               elseif($escolaridad==1)
               {
                   if($grado<=2)
                   {
                   $grado=$grado + 1;
                   }
                   elseif($grado==3)
                   {
                   $escolaridad=2;
                   $grado=1;
                   }
               }
               elseif($escolaridad==0)
               {
                   $escolaridad=1;
                   $grado=1;
               }
               elseif($escolaridad==7)
               {
                  $escolaridad=7;
                  $escolaridad_letra="Preparatoria";
                  $grado=$grado + 1;
               }
   }
   echo " <input type=\"hidden\" name=\"escolaridad\" value=\"".$escolaridad."\">";

   $sqlqueryT11 = "SELECT
   $tablename6.id,
   ($tablename6.insc +
   $tablename6.insc1 +
   $tablename6.insc2 +
   $tablename6.insc3 ) as insc_ant
   FROM $tablename6
   where
   $tablename6.referencia='".$referencia."'
   group by $tablename6.id_alum
   ";
   $resT11=mysqli_query($conexion, $sqlqueryT11) or die('Error: '.mysqli_error($conexion)."<BR>QueryT11: $sqlqueryT11");
   while($row1 = mysqli_fetch_array($resT11))
   {
    $insc_ant = $row1["insc_ant"];
   }

    $sqlquery21 = "SELECT
    $tablenameC.id,
    $tablenameC.insc,
    $tablenameC.inscripcion,
    $tablenameC.inscripcion_desc,
    $tablenameC.fecha_limite_desc,
    $tablenameC.insc1 as insc11,
    $tablenameC.insc2 as insc22,
    $tablenameC.insc3 as insc33
    FROM $tablenameC
    where
    $tablenameC.escolaridad=".$escolaridad."
    ";
    $res21=mysqli_query($conexion, $sqlquery21) or die('Error: '.mysqli_error($conexion)."<BR>Query21: $sqlquery21");
    while($row = mysqli_fetch_array($res21))
    {
    $insc = $row["insc"];
    $inscripcion = $row["inscripcion"];
    $inscripcion_desc = $row["inscripcion_desc"];
    $fecha_limite_desc = $row["fecha_limite_desc"];
    $insc11 = $row["insc11"];
    $insc22 = $row["insc22"];
    $insc33 = $row["insc33"];
    }

   $hoy=date("Y-m-d");

   if($tipo_insc==1)  //Inscripción total
   {
       if($insc_ant>0)
       {
           $sqlqueryT111 = "SELECT
           $tablename6.id,
           $tablename6.insc,
           $tablename6.insc1,
           $tablename6.insc2,
           $tablename6.insc3
           FROM $tablename6
           where
           $tablename6.referencia='".$referencia."' and
           $tablename6.ciclo_escolar='$ciclo_escolarANA'
           ";
           $resT111=mysqli_query($conexion, $sqlqueryT111) or die('Error: '.mysqli_error($conexion)."<BR>QueryT111: $sqlqueryT111");
           while($row11 = mysqli_fetch_array($resT111))
           {
            $inscTOTAL = $row11["insc"];
            $inscTOTAL1 = $row11["insc1"];
            $inscTOTAL2 = $row11["insc2"];
            $inscTOTAL3 = $row11["insc3"];
           }

            if($inscTOTAL==0 or $inscTOTAL=="")
            {
              $mes_letra="Pago de Reinscripción Completa";
                 if($fecha_limite_desc>=$hoy)
                 {
                    $cuota1=$inscripcion_desc;
                    $cuota=$inscripcion_desc;
                 }
                 else
                 {
                    $cuota1=$inscripcion;
                    $cuota=$inscripcion;
                 }
             }
             else
             {
                $mes_letra="Ya está completo el pago de isncripción";
                $cuota1=0.00;
                $cuota=0.00;
             }

             if($inscTOTAL1>0 and $inscTOTAL2>0 and $inscTOTAL3>0)
             {
                $mes_letra="Ya está completo el pago de isncripción";
                $cuota1=0.00;
                $cuota=0.00;
             }

       }
       else
       {
             $mes_letra="Pago de Reinscripción Total";
             $cuota=$insc;
       }
       echo " <input type=\"hidden\" name=\"tipo_p\" value=\"12\">";
   }
   elseif($tipo_insc==2)  //Inscripción parcial
   {
          $sqlqueryT111 = "SELECT
          $tablename6.id,
          $tablename6.insc,
          $tablename6.insc1,
          $tablename6.insc2,
          $tablename6.insc3
          FROM $tablename6
          where
          $tablename6.referencia='".$referencia."' and
          $tablename6.ciclo_escolar='$ciclo_escolarANA'
          ";
          $resT111=mysqli_query($conexion, $sqlqueryT111) or die('Error: '.mysqli_error($conexion)."<BR>QueryT111: $sqlqueryT111");
          while($row11 = mysqli_fetch_array($resT111))
          {
           $inscTOTAL = $row11["insc"];
           $insc1 = $row11["insc1"];
           $insc2 = $row11["insc2"];
           $insc3 = $row11["insc3"];
          }

          if($insc1>0)
          {
           $inscrip=1;
          }

          if($insc2>0)
          {
           $inscrip=2;
          }

          if($insc3>0)
          {
           $inscrip=3;
          }

          function porcentaje($cantidad,$porciento,$decimales){
          return ($cantidad*$porciento/100);
          }

             if($inscTOTAL==0 or $inscTOTAL=="")
             {
                      if($inscrip=="")
                      {
                          $mes_letra="Primer pago de Reinscripción";
                          $recargos_letra="Recargos Primer pago de Reinscripción";
                          $cuota=$insc11;
                         // echo "mes hoy $mes_hoy<br>";
                          $meses1 = $mes_hoy - 3;  //marzo
                         //  echo "meses1 $meses1<br>";
                          if($meses1>0) {
                            $cuota1=$insc11;
                            $incremento = $meses1 * 5;
                          //   echo "incremento --- $incremento<br>";
                            $porciento =  porcentaje($cuota1,$incremento,2);
                           //  echo "el $incremento por ciento de $cuota1 es ".$porciento.", con dos decimales<br>";
                            $cuota = $cuota1 + $porciento;
                           //  echo "Cuota $cuota<br>";
                          }
                          echo " <input type=\"hidden\" name=\"tipo_p\" value=\"13\">";
                      }
                      elseif($inscrip==1)
                      {
                      $mes_letra="Segundo pago de Reinscripción";
                      $recargos_letra="Recargos Segundo pago de Reinscripción";
                            $meses1 = $mes_hoy - 4;  //abril

                            $cuota1=$insc22;
                            if($meses1>0) {
                            $incremento = $meses1 * 5;
                            $porciento =  porcentaje($cuota1,$incremento,2);
                            }
                            $cuota=$cuota1 + $porciento;

                            echo " <input type=\"hidden\" name=\"tipo_p\" value=\"14\">";
                      }
                      elseif($inscrip==2)
                      {
                      $mes_letra="Tercer pago de Reinscripción";
                      $recargos_letra="Recargos Tercer pago de Reinscripción";
                            $meses1 = $mes_hoy - 5;  //mayo

                            $cuota1=$insc33;
                            if($meses1>0) {
                            $incremento = $meses1 * 5;
                            $porciento =  porcentaje($cuota1,$incremento,2);
                            }
                            $cuota=$cuota1 + $porciento;

                            echo " <input type=\"hidden\" name=\"tipo_p\" value=\"15\">";
                      }
                      elseif($inscrip==3)
                      {
                      $mes_letra="Ya se tienen tres pagos registrados";
                      $cuota=0.00;
                      }
              }
              elseif($inscTOTAL>0)
             {
                 $mes_letra="El pago de la inscripción está completo";
                 $cuota=0.00;
             }
   }

   //echo "llego hasta aqui --------------------- $escolaridad --- $grado - $escolaridadl";



echo " <input type=\"hidden\" name=\"mes\" value=\"".$mes."\">";

echo "($id_alumno1) NOMBRE DEL ALUMNO: $nombre_alumno REFERENCIA: $referencia NIVEL: $escolaridad_letra  $grado  <br>";

//pago inscripcion parcial total
$cuotaA=$cuota;
$cuota=number_format($cuota, 2);
if($tipo_insc==1)
{
echo "Importe total a pagar <b><font color=crimson>$cuota</font></b>";
}
elseif($tipo_insc==2)
{
echo "Importe a pagar <b><font color=crimson>$cuota</font></b>";
$cuota1=$cuota;
}

         if($id_ec>0 and $registros==1)
         {
          $cuotaA=$abono_ec;
         }
         else if($id_ec>0 and $registros==2)
         {
          $cuotaA=$abono_ec;
         }

echo "<table width= 100% border=0 align=left>";
if($tipo_p<=5)
{
echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
echo "   <td width=30% align=right class=texto>";

echo "<i><b>$mes_letra </b></i>";

if($leyenda!="")
{
echo "<i><b>, $leyenda</b></i>";
}

echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"text\" name=\"cuota\" value=\"$cuotaA\" size=\"15\" maxlength=\"15\"> ";
echo "   </td>";
echo "   </tr>" ;

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "   <td width=30% align=right class=texto>";
     echo "Referencia";
     echo "   </td>";
     echo "   <td width=70% align=left>";
     echo "    <input type=\"text\" name=\"referencia\" value=\"$referencia\" size=\"20\" maxlength=\"20\" readonly> ";
     echo "   </td>";
     echo "   </tr>" ;


//inicia fecha
              $todayy=date("d");

                   if($todayy>5)
                     {
                     $fecha = date("Y-m-j");
                     $nuevafecha = strtotime ( "-5 day" , strtotime ( $fecha ) ) ;
                     $nuevafecha = date ( "Y-m-j" , $nuevafecha );
                     $dato = explode("-", $nuevafecha);
                     $akos_hoy=$dato[0];
                     $meses_hoy=$dato[1];
                     $dias_hoy=$dato[2];
                     }
                   else
                     {
                      $fecha = date("Y-m-j");
                      $nuevafecha = strtotime ( "-5 day" , strtotime ( $fecha ) ) ;
                      $nuevafecha = date ( "Y-m-j" , $nuevafecha );
                      $dato = explode("-", $nuevafecha);
                      $akos_hoy=$dato[0];
                      $meses_hoy=$dato[1];
                      $dias_hoy=1;
                     }

                      $tnameD="dias";
                      $tnameM="mesesc";
                      $tnameK="akos";
                     //echo "dh -- $dias_hoy";


                     $mes_actual=date("m");
                     //$mes_actual=5;
                     $hoy=date("d");
                     //$hoy=2;
                        $dia_semana=date("N");
                     //$dia_semana=4;
                        if($dia_semana==1)
                        {
                         $dia_anterior = $hoy - 5;
                        }
                        elseif($dia_semana==2)
                        {
                         $dia_anterior = $hoy - 5;
                        }
                        elseif($dia_semana==3)
                        {
                         $dia_anterior = $hoy - 5;
                        }
                        elseif($dia_semana==4)
                        {
                         $dia_anterior = $hoy - 3;
                        }
                        elseif($dia_semana==5)
                        {
                         $dia_anterior= $hoy - 3;
                        }
                        elseif($dia_semana==7)
                        {
                         $dia_anterior= $hoy - 3;
                        }

                        if($dia_anterior==0)
                        {
                          $dia_anterior=1;
                        }


                     $sqlqueryDIAS = "SELECT
                        $tnameD.id as id_dia_conx,
                        $tnameD.dia as dia_conx
                        FROM $tnameD 
                        where
                        ($tnameD.dia>=$dia_anterior and $tnameD.dia<=$hoy)
                        ";
                        $queryresultDIAS=mysqli_query($conexion, $sqlqueryDIAS) or die('Error: '.mysqli_error($conexion)."<BR>QueryDIAS: $sqlqueryDIAS");

                      $sqlqueryMESES = "SELECT
                        $tnameM.id as id_mes_conx,
                        $tnameM.mes as mes_conx
                        FROM $tnameM
                        where $tnameM.id=$mes_actual
                        ";
                        $queryresultMESES=mysqli_query($conexion, $sqlqueryMESES) or die('Error: '.mysqli_error($conexion)."<BR>QueryMESES: $sqlqueryMESES");

                      $sqlqueryAKOS = "SELECT
                        $tnameK.id as id_ako_conx,
                        $tnameK.ako as ako_conx
                        FROM $tnameK
                        where $tnameK.id>=$akos_hoy
                        ";
                        $queryresultAKOS=mysqli_query($conexion, $sqlqueryAKOS) or die('Error: '.mysqli_error($conexion)."<BR>QueryAKOS: $sqlqueryAKOS");


                        $sqlqueryDIAS10 = "SELECT
                        $tnameD.id as id_dia_var,
                        $tnameD.dia as dia_var
                        FROM $tnameD
                        where
                        $tnameD.dia=$hoy
                        ";
                        $queryresultDIAS10=mysqli_query($conexion, $sqlqueryDIAS10) or die('Error: '.mysqli_error($conexion)."<BR>QueryDIAS10: $sqlqueryDIAS10");
                         while($row = mysqli_fetch_array($queryresultDIAS10))
                         {
                         $id_dia_var = $row["id_dia_var"];
                         $dia_var = $row["dia_var"];
                         }


                     echo "<tr>";
                     echo "   <td width=30% align=right class=texto>";
                     echo "Fecha";
                     echo "   </td>";
                     echo "<td width=70% align=center>";
                     echo "<table width= 32% border=0 align=left id=tabla1>";
                     echo "<tr>";
                     echo "<td width=8%>";
                     echo "         <select name=\"fecha_dia\">" ;
                     echo "         <option value=$id_dia_var>$dia_var</option>";
                     while ($row=mysqli_fetch_array($queryresultDIAS))

                     {
                     echo "         <option value=\"".$row["id_dia_conx"]."\">" . $row["dia_conx"] . "</option>";
                     }
                     echo "</td>\n";
                     $dia_de_hoy=date("d");
                     $mes_hoy=date("m");

                        $sqlqueryMESES10 = "SELECT
                        $tnameM.id as id_mes_var,
                        $tnameM.mes as mes_var
                        FROM $tnameM 
                        where
                        $tnameM.id=$mes_hoy
                        ";
                        $queryresultMESES10=mysqli_query($conexion, $sqlqueryMESES10) or die('Error: '.mysqli_error($conexion)."<BR>QueryMESES10: $sqlqueryMESES10");
                         while($row = mysqli_fetch_array($queryresultMESES10))
                         {
                         $id_mes_var = $row["id_mes_var"];
                         $mes_var = $row["mes_var"];
                         }

                     echo "<td width=14%>";
                     echo "         <select name=\"fecha_mes\">" ;
                     echo "         <option value=$id_mes_var>$mes_var</option>";
                     while ($row=mysqli_fetch_array($queryresultMESES))

                     {
                     echo "         <option value=\"".$row["id_mes_conx"]."\">" . $row["mes_conx"] . "</option>";
                     }
                     echo "</td>\n";


                        $akos_hoy=date("Y");
                        $sqlqueryAKOS10 = "SELECT
                        $tnameK.id as id_ako_var,
                        $tnameK.ako as ako_var
                        FROM $tnameK
                        where
                        $tnameK.id=$akos_hoy
                        ";
                        $queryresultAKOS10=mysqli_query($conexion, $sqlqueryAKOS10) or die('Error: '.mysqli_error($conexion)."<BR>QueryAKOS10: $sqlqueryAKOS10");
                         while($row = mysqli_fetch_array($queryresultAKOS10))
                         {
                         $id_ako_var = $row["id_ako_var"];
                         $ako_var = $row["ako_var"];
                         }

                     echo "<td width=10%>";
                     echo "         <select name=\"fecha_ako\">" ;
                     echo "         <option value=$id_ako_var>$ako_var</option>";
                     while ($row=mysqli_fetch_array($queryresultAKOS))

                     {
                     echo "         <option value=\"".$row["id_ako_conx"]."\">" . $row["ako_conx"] . "</option>";
                     }
                     echo "</td>\n";
                     echo "</tr>\n";
                     echo "</table>";
                   echo "   </td>";
                   echo "   </tr>" ;

                   //fin de fecha


     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "   <td width=30% align=right class=texto>";
     echo "Reinscripción / Inscripción";
     echo "   </td>";
     echo "   <td width=70% align=left>";

   $tablenameES="escuela";
   $sqlqueryES = "SELECT
   $tablenameES.proximo_ce
   FROM $tablenameES
   ";
   $resES=mysqli_query($conexion, $sqlqueryES) or die('Error: '.mysqli_error($conexion)."<BR>QueryES: $sqlqueryES");

    while($rowES = mysqli_fetch_array($resES))
    {
    $proximo_ce = $rowES["proximo_ce"];
    }
      if($ciclo_e != $proximo_ce)     
      {          
        //if($insc_ant==0)
       //{
        //echo "<input type=\"radio\" name=\"inscripcion\" value=\"1\">Re-inscripción";
        //echo "<input type=\"radio\" name=\"inscripcion\" value=\"2\" checked>Inscripción";
        //}
        //elseif($insc_ant>0){
        echo "<input type=\"radio\" name=\"inscripcion\" value=\"1\" checked>Re-inscripción";
        echo "<input type=\"radio\" name=\"inscripcion\" value=\"2\">Inscripción";
        //}
      }  
      else
      {
        echo "<input type=\"radio\" name=\"inscripcion\" value=\"1\">Re-inscripción";
        echo "<input type=\"radio\" name=\"inscripcion\" value=\"2\" checked>Inscripción";
      }
     echo "   </td>";
     echo "   </tr>" ;


     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "   <td width=30% align=right class=texto>";
     echo "Forma de Pago";
     echo "   </td>";
     echo "   <td width=70% align=left>";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"1\" checked>Cheque";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"2\">Efectivo";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_p\" value=\"6\">T. Cred Int";
     echo "   </td>";
     echo "   </tr>" ;

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Anote el Número de cheque o transferencia:</div>";
     echo "</td> ";
     echo "<td width=60%> ";
     echo "<input type=\"text\" name=\"numero_d\" value=\"$numero_d\" size=\"15\" maxlength=\"15\" >";
     echo "</td> ";
     echo "</tr> ";

   $sqlqueryBco = "SELECT
   $tablename2.id,
   $tablename2.nombre
   FROM $tablename2
   order by $tablename2.nombre
   ";
   $resBco=mysqli_query($conexion, $sqlqueryBco) or die('Error: '.mysqli_error($conexion)."<BR>QueryBco: $sqlqueryBco");


     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td td width=40% align=right class=texto>";
     echo "<div align=right>Seleccione la Insitución Bancaria:</div>";
     echo "</td>\n";
     echo "<td td width=60%>";
     echo "         <select name=\"institu\" >" ;
     echo "         <option></option>";
     while ($row=mysqli_fetch_array($resBco))

     {
     echo "         <option value=\"".$row["id"]."\">" . $row["nombre"] . "</option>";
     }
     echo "</td>\n";
     echo "</tr>\n";

     $tablenameLOG="login";
     $sqlqueryLOG = "SELECT
     $tablenameLOG.nivel as nivel_A
     FROM $tablenameLOG
     where
     $tablenameLOG.id=".$id_cap."
     ";
     $resLOG=mysqli_query($conexion, $sqlqueryLOG) or die('Error: '.mysqli_error($conexion)."<BR>Query21: $sqlqueryLOG");
     while($rowLOG = mysqli_fetch_array($resLOG))
     {
     $nivel_A = $rowLOG["nivel_A"];
     echo "<input type=\"hidden\" name=\"nivel_A\" value=\"$nivel_A\" size=\"15\" maxlength=\"15\" >";
     }

     //echo "nivel_A $nivel_A<br>";
     if($nivel_A==1)
     {
     echo "<tr>";
     echo "<td width=40% align=right class=texto>";
     echo "<div>Pago en:</div>";
     echo "</td>";
     echo "<td width=60%>";
     if($pago_en=="" or $pago_en==1)
     {
     echo "<input type=\"radio\" name=\"pago_en\" value=\"1\" checked> Escuela ";
     echo "<input type=\"radio\" name=\"pago_en\" value=\"2\" > Banco";
     }
     elseif($pago_en==2)
     {
     echo "<input type=\"radio\" name=\"pago_en\" value=\"1\" > Escuela ";
     echo "<input type=\"radio\" name=\"pago_en\" value=\"2\" checked> Banco";
     }
     echo "</td>";
     echo " </tr> ";
     }
     elseif($nivel_A==3)
     {
     echo "<tr>";
     echo "<td width=40% align=right class=texto>";
     echo "<div>Pago en:</div>";
     echo "</td>";
     echo "<td width=60%>";
     if($pago_en=="" or $pago_en==1)
     {
     echo "<input type=\"radio\" name=\"pago_en\" value=\"1\" checked> Escuela ";
     echo "<input type=\"radio\" name=\"pago_en\" value=\"2\" > Banco";
     }
     elseif($pago_en==2)
     {
     echo "<input type=\"radio\" name=\"pago_en\" value=\"1\" > Escuela ";
     echo "<input type=\"radio\" name=\"pago_en\" value=\"2\" checked> Banco";
     }
     echo "</td>";
     echo " </tr> ";
     }

  //RECARGOS---------------------------------------------------------------------------------------------------------------------
     echo "<tr>";
     echo "<td colspan=2>";
     ECHO " <HR COLOR=CRIMSON>";
     echo "</d>";
     echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "   <td width=30% align=right class=texto>";

     echo "<i><b>$recargos_letra </b></i>";

     if($leyenda!="")
     {
     echo "<i><b>, $leyenda</b></i>";
     }

     if($ciclo_escolarANA=="2019-2020")
     {
         //$porciento=0;
     }
     echo "   </td>";
     echo "   <td width=70% align=left>";
     echo "    <input type=\"text\" name=\"porciento\" value=\"$porciento\" size=\"15\" maxlength=\"15\"> ";
     echo "   </td>";
     echo "   </tr>" ;

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "   <td width=30% align=right class=texto>";
     echo "Forma de Pago";
     echo "   </td>";
     echo "   <td width=70% align=left>";
     echo "<input type=\"radio\" name=\"forma_pMA\" value=\"1\">Cheque";
     echo "<input type=\"radio\" name=\"forma_pMA\" value=\"2\" checked>Efectivo";
     echo "<input type=\"radio\" name=\"forma_pMA\" value=\"3\">T. Cred.";
     echo "<input type=\"radio\" name=\"forma_pMA\" value=\"4\">Transferencia";
     echo "<input type=\"radio\" name=\"forma_pMA\" value=\"5\">T. Débito";
     echo "<input type=\"radio\" name=\"forma_pMA\" value=\"6\">T. Cred Int";
     echo "   </td>";
     echo "   </tr>" ;

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Anote el Número de cheque o transferencia:</div>";
     echo "</td> ";
     echo "<td width=60%> ";
     echo "<input type=\"text\" name=\"numero_dMA\" value=\"$numero_dMA\" size=\"15\" maxlength=\"15\" >";
     echo "</td> ";
     echo "</tr> ";

   $sqlqueryBco1 = "SELECT
   $tablename2.id,
   $tablename2.nombre
   FROM $tablename2
   order by $tablename2.nombre
   ";
   $resBco1=mysqli_query($conexion, $sqlqueryBco1) or die('Error: '.mysqli_error($conexion)."<BR>QueryBco1: $sqlqueryBco1");


     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td td width=40% align=right class=texto>";
     echo "<div align=right>Seleccione la Insitución Bancaria:</div>";
     echo "</td>\n";
     echo "<td td width=60%>";
     echo "         <select name=\"instituMA\" >" ;
     echo "         <option></option>";
     while ($row=mysqli_fetch_array($resBco1))

     {
     echo "         <option value=\"".$row["id"]."\">" . $row["nombre"] . "</option>";
     }
     echo "</td>\n";
     echo "</tr>\n";


 //FIN RECARGOS

     echo " <input type=\"hidden\" name=\"paso\" value=\"100\">";

     echo "<tr> ";
     echo "<td align=center colspan=2> ";
     echo " <input type=\"submit\" name=\"Siguiente\" value=\"Presione para Registrar\" title=\"Presione para Registrar \">";
     echo "</td> ";
     echo "</tr>\n";

     echo "   </table>";
}
elseif($tipo_p==6)
{
     echo "<tr> ";
     echo "<td align=center colspan=2> ";
     echo " Este alumno ya tiene registrado el pago de Inscripción completo, use por favor el Menú Superior.";
     echo "</td> ";
     echo "</tr>\n";
     echo "   </table>";
}
echo "</div>";
}
elseif($paso==12)//TALLERES
{
echo "<div id=\"lista\" style=\"position:absolute; top: 130px; z_index:-1;\">";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";

$mes_hoy=date("m");

$sqlqueryT1 = "SELECT
          $tablenameAT.id as id_t,
          $tablenameAT.id_taller,
          $tablenameAT.costo,
          $tablenameAT.ako_semestre,
          $tablenameT.taller
          FROM $tablenameAT
          left join $tablenameT on $tablenameAT.id_taller=$tablenameT.id
          where
          $tablenameAT.id_alumno=$id_a and
          $tablenameAT.ciclo_escolar='$ciclo_escolarANA'
          ";
          $queryresultT1=mysqli_query($conexion, $sqlqueryT1) or die('Error: '.mysqli_error($conexion)."<BR>QueryT1: $sqlqueryT1");

          echo "<br>";
              echo "<font face=tahoma color=#959595>";
              echo "Para registrar el pago presione <b>ACEPTAR</b> sobre la línea correspondiente. Para dar de alta un nuevo taller presione Registar Taller";
              echo "</font>";
              echo "<br>";
              echo "</font>";
              echo "<font face=tahoma>";
          echo "<table data-role=\"table\" id=\"table-custom-3\" data-mode=\"columntoggle\" class=\"ui-body-d ui-shadow table-stripe ui-responsive\" data-column-btn-theme=\"b\" data-column-btn-text=\"Ver Columnas...\" data-column-popup-theme=\"a\">";
              {
              echo"<thead>";
              echo"<tr class=\"ui-bar-d\">";
              echo "<th data-priority=\"2\">";
              echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&id_a=$id_a&&ciclo_escolarANA=$ciclo_escolarANA&&paso=12.1&&pagoANA=12&&ceant=$ceant\" target=\"_self\"  title=\"Para registrar un alumno al taller presione aqui\"> Alta de alumno a taller</a>  ";
              echo "</th> ";
              echo "</tr> ";
              echo"<tr class=\"ui-bar-d\">";
              echo "<th data-priority=\"2\">";
              echo " Taller:";
              echo "</th> ";
              echo "<th>";
              echo " Semestre:";
              echo "</th> ";
              echo "<th>";
              echo " Monto Pagado:";
              echo "</th> ";
              echo "</tr> ";
              echo"</thead>";
              }
              $lista_colores=array('#EBEBEB','#fffffd');
              $num_colores=2;
              $indice=0;
            while (@$row2=mysqli_fetch_array($queryresultT1))
              {
              $color=$lista_colores[$indice % $num_colores]; 
              $indice++;
              echo "<tbody>";
              echo "<tr bgcolor=$color onMouseOver=\"this.style.backgroundColor='#A4A4A4'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
              echo "<th align=left> ";
              echo $row2["taller"];
              echo "</th\n> ";
              echo "<td align=right> ";
              echo $row2["ako_semestre"];
              echo "</td> ";
              echo "<td align=right> ";
              $sqlqueryT = "SELECT
              sum($tablenameRPT.importe) as importe
              FROM $tablenameRPT
              where
              $tablenameRPT.id_alumno=$id_a and
              $tablenameRPT.ako_semestre='".$row2["ako_semestre"]."' and
              $tablenameRPT.id_taller='".$row2["id_taller"]."'
              ";
              $queryresultT=mysqli_query($conexion, $sqlqueryT) or die('Error: '.mysqli_error($conexion)."<BR>QueryT: $sqlqueryT");
              while($rowRPT = mysqli_fetch_array($queryresultT))
              {
              $importe = $rowRPT["importe"];
              }
              echo "$importe";
              echo "</td> ";
              $sem=substr($row2["ako_semestre"], -1, 1);


              if($mes_hoy>=1 and $mes_hoy<=6 and $sem==1)
              {
              echo "<td align=right> ";
              echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&id_a=$id_a&&ciclo_escolarANA=$ciclo_escolarANA&&id_taller=".$row2["id_taller"]."&&ako_semestre=".$row2["ako_semestre"]."&&paso=12.4&&pagoANA=$pagoANA&&ceant=$ceant\" target=\"_self\" class=\"menulinks\" title=\"Para imprimir recibo presione aqui\">Registar pago</a><br> ";
              echo "</td> ";
              }
              elseif(($mes_hoy>=7 and $mes_hoy<=12) or ($mes_hoy==1 and $sem==2))
              {
              echo "<td align=right> ";
              echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&id_a=$id_a&&ciclo_escolarANA=$ciclo_escolarANA&&id_taller=".$row2["id_taller"]."&&ako_semestre=".$row2["ako_semestre"]."&&paso=12.4&&pagoANA=$pagoANA&&ceant=$ceant\" target=\"_self\" class=\"menulinks\" title=\"Para imprimir recibo presione aqui\">Registar pago1</a><br> ";
              echo "</td> ";
              }

              echo "</tr\n>";
              echo"</tbody>";
              }
          echo "   </table>";
echo "</div>";          
}
elseif($paso==12.1)
{
echo "<div id=\"lista\" style=\"position:absolute; top: 130px; z_index:-1;\">";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";

  if($editar==2)
  {
   $sqlquery = "SELECT
   $tablenameT.id as id_t,
   $tablenameT.taller as taller,
   $tablenameT.costo as costo
   FROM $tablenameT
   where
   $tablenameT.id=$id_taller
   ";
   $queryresult=mysqli_query($conexion, $sqlquery) or die('Error: '.mysqli_error($conexion)."<BR>Query: $sqlquery");
          while($row11 = mysqli_fetch_array($queryresult))
          {
           $id_t = $row11["id_t"];
           $taller = $row11["taller"];
           $costo = $row11["costo"];
          }
  }

  if($id_taller_cambiar>0)
  {
   $sqlqueryC = "SELECT
   $tablenameT.id as id_t,
   $tablenameT.taller as taller_actual,
   $tablenameT.costo as costo
   FROM $tablenameT
   where
   $tablenameT.id=$id_taller_cambiar
   ";
   $queryresultC=mysqli_query($conexion, $sqlqueryC) or die('Error: '.mysqli_error($conexion)."<BR>QueryC: $sqlqueryC");
          while($row12 = mysqli_fetch_array($queryresultC))
          {
           $id_t = $row12["id_t"];
           $taller = $row12["taller_actual"];
           $costo = $row12["costo"];
          }
  }

   $sqlquery1 = "SELECT
   $tablenameA.id as id_a,
   concat($tablenameA.nombre, ' ',
   $tablenameA.apellido_pat, ' ',
   $tablenameA.apellido_mat) as nombre_alumno
   FROM $tablenameA
   where
   $tablenameA.id=$id_a
   ";

   $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1: $sqlquery1");
          while($row13 = mysqli_fetch_array($queryresult1))
          {
           $id_a = $row13["id_a"];
           $nombre_alumno = $row13["nombre_alumno"];
          }


  $sqlquery2 = "SELECT
   $tablenameT.id as id_tc,
   $tablenameT.taller as taller_c,
   $tablenameT.costo as costo_c
   FROM $tablenameT
   where
   $tablenameT.alta=0
   ";
   $queryresult2=mysqli_query($conexion, $sqlquery2) or die('Error: '.mysqli_error($conexion)."<BR>Query2: $sqlquery2");

       echo "<font face=tahoma size=1>";
       echo "<table width= 100% border=0 align=left id=tabla1>";
       echo "<tr> ";
          echo "<td colspan=16 class=titulo> ";
         if($id_taller_cambiar=="")
         {
          echo "<div align=\"justify\">INSTRUCCIONES: Seleccione el taller al cual va a Incribir al Alumno $nombre_alumno, al terminar presione el botón <b>\"PRESIONE PARA CONTINUAR\"</b>";
         }
         elseif($id_taller_cambiar>0)
         {
          echo "<div align=\"justify\">INSTRUCCIONES: Para cambiar el taller $taller_actual del Alumno $nombre_alumno, seleccione el nuevo taller y al terminar presione el botón <b>\"PRESIONE PARA CONTINUAR\"</b>";
         }
          echo "</td> ";
       echo "</tr> ";

       echo "<tr>";
       echo "<td colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</td>";
       echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td td width=20% align=right class=texto>";
     echo "<div align=right>Seleccione el Taller:</div>";
     echo "</td>\n";
     echo "<td td width=30%>";
     echo "         <select name=\"id_taller\">" ;
     echo "         <option></option>";
     while ($row=mysqli_fetch_array($queryresult2))

     {
     echo "         <option value=\"".$row["id_tc"]."\">" . $row["taller_c"] . "</option>";
     }
     echo "</td> ";
     echo "</tr> ";


       echo "<tr>";
       echo "<td colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</td>";
       echo "</tr>";


       echo "<tr>";
       echo "<td colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</td>";
       echo "</tr>";

       echo " <input type=\"hidden\" name=\"paso\" value=\"12.2\">";


     echo "<tr> ";
     echo "<td colspan=2 align=center> ";
     echo " <input type=\"Submit\" name=\"Siguiente\" value=\"Presione para Continuar\" title=\"Presione para Actualizar la información \">";
     echo "</td> ";
     echo "</tr>\n";

      echo "</table>";
      echo "</font>";
echo "</div>";
}
elseif($paso==12.2)
{
echo "<div id=\"lista\" style=\"position:absolute; top: 130px; z_index:-1;\">";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";

  $sqlquery = "SELECT
   $tablenameT.id as id_t,
   $tablenameT.taller as taller,
   $tablenameT.costo as importe
   FROM $tablenameT
   where
   $tablenameT.id=$id_taller
   ";
   $queryresult=mysqli_query($conexion, $sqlquery) or die('Error: '.mysqli_error($conexion)."<BR>Query: $sqlquery");
          while($row13 = mysqli_fetch_array($queryresult))
          {
           $id_t = $row13["id_t"];
           $taller = $row13["taller"];
           $importe = $row13["importe"];
          }

       echo "<font face=tahoma size=1>";
       echo "<table width= 100% border=0 align=left id=tabla1>";
       echo "<tr> ";
          echo "<td colspan=16 class=titulo> ";
          echo "<div align=\"justify\">INSTRUCCIONES: La cuota que debe de cobrar para el taller <b>$taller</b>, para el alumno <b>$nombre_alumno</b>,  sale en la forma de captura, pero puede cambiarla si es necesario y al terminar presione el botón <b>\"PRESIONE PARA CONTINUAR\"</b>";
          if($actualizado==1)
          {
           echo "<div align=\"justify\"><font color=crimson>La Inforamción NO ha sido almacenada, por favor revise sus datos y vuelva a presionar el botón <b>\"PRESIONE PARA CONTINUAR\"</b>.</font>";
          }

          echo "</td> ";
       echo "</tr> ";

       echo "<tr>";
       echo "<td colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</td>";
       echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Anote el importe a cobrar:</div>";
     echo "</td> ";
     echo "<td width=60%> ";
     echo " <input type=\"text\" name=\"importe\" value=\"$importe\" size=\"15\" maxlength=\"15\" style=\"text-align:left\" tooltipText=\"Anote el Area\">";
     echo "</td> ";
     echo "</tr> ";


       echo "<tr>";
       echo "<td colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</td>";
       echo "</tr>";

       echo " <input type=\"hidden\" name=\"paso\" value=\"122\">";


     echo "<tr> ";
     echo "<td colspan=2 align=center> ";
     echo " <input type=\"Submit\" name=\"Siguiente\" value=\"Presione para Continuar\" title=\"Presione para Actualizar la información \">";
     echo "</td> ";
     echo "</tr>\n";

      echo "</table>";
echo "</div>";
}
elseif($paso==12.4)
{
echo "<div id=\"lista\" style=\"position:absolute; top: 130px; z_index:-1;\">";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";

  $sqlquery = "SELECT
   $tablenameAT.costo as importe
   FROM $tablenameAT
   where
   $tablenameAT.id_taller=$id_taller and
   $tablenameAT.id_alumno=$id_a and
   $tablenameAT.ako_semestre='$ako_semestre' and
   $tablenameAT.ciclo_escolar='$ciclo_escolarANA'
   ";
   $queryresult=mysqli_query($conexion, $sqlquery) or die('Error: '.mysqli_error($conexion)."<BR>Query: $sqlquery");
   while($row1 = mysqli_fetch_array($queryresult))
   {
   $importe = $row1["importe"];
   }

   $sqlquery3f = "SELECT
   sum($tablenameRPT.importe) as cuota_pagada
   FROM $tablenameRPT
   where
   $tablenameRPT.id_alumno=$id_a and
   $tablenameRPT.id_taller=$id_taller and
   $tablenameRPT.ako_semestre='$ako_semestre' AND
   $tablenameRPT.ciclo_escolar='$ciclo_escolarANA' and
   $tablenameRPT.id_mes<>14
   order by $tablenameRPT.id
   ";
   $queryresult3f=mysqli_query($conexion, $sqlquery3f) or die('Error: '.mysqli_error($conexion)."<BR>Query3f: $sqlquery3f");
   while($row = mysqli_fetch_array($queryresult3f))
   {
   $cuota_pagada = $row["cuota_pagada"];
   }

   if($cuota_pagada>0)
   {
   $importe=$importe - $cuota_pagada;
   }

   $sqlquery1 = "SELECT
   $tablenameA.id as id_a,
   upper(concat($tablenameA.nombre, ' ',
   $tablenameA.apellido_pat, ' ',
   $tablenameA.apellido_mat)) as nombre_alumno
   FROM $tablenameA
   where
   $tablenameA.id=$id_a
   ";

   $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1: $sqlquery1");
   while($row = mysqli_fetch_array($queryresult1))
   {
   $nombre_alumno = $row["nombre_alumno"];
   }


  $sqlquery2 = "SELECT
   $tablenameM.id as id_m,
   $tablenameM.mes
   FROM $tablenameM
   ";
   $queryresult2=mysqli_query($conexion, $sqlquery2) or die('Error: '.mysqli_error($conexion)."<BR>Query2: $sqlquery2");

   $sqlqueryBco = "SELECT
   $tablename2.id,
   $tablename2.nombre
   FROM $tablename2
   order by $tablename2.nombre
   ";
   $resBco=mysqli_query($conexion, $sqlqueryBco) or die('Error: '.mysqli_error($conexion)."<BR>QueryBco: $sqlqueryBco");

       echo "<font face=tahoma size=1>";
       echo "<table width= 100% border=0 align=left id=tabla1>";
       echo "<tr>";
       echo "<td colspan=2>";
       echo "<hr color=navy /> ";
       echo "<left> ";
       echo "</td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td colspan=2 class=tituloPrinc>";
       echo "Registro de Pago de Cuotas para Talleres";
       echo "</td>";
       echo "</tr>";
       echo "<tr>";
       echo "<td colspan=2>";
       echo "<hr color=gold width=50% align=left />";
       echo "</left> ";
       echo "</td>";
       echo "</tr>";
       echo "<tr> ";
          echo "<td colspan=16 class=titulo> ";
          echo "<div align=\"justify\">INSTRUCCIONES: La cuota que debe de cobrar para el taller <b>$taller</b>, para el alumno <b>$nombre_alumno</b>,  sale en la forma de captura, pero puede cambiarla si es necesario, seleccione el mes que va a cobrar y al terminar presione el botón <b>\"PRESIONE PARA CONTINUAR\"</b>";
          if($actualizado==1)
          {
           echo "<div align=\"justify\"><font color=crimson>La Inforamción NO ha sido almacenada, por favor revise sus datos y vuelva a presionar el botón <b>\"PRESIONE PARA CONTINUAR\"</b>.</font>";
          }

          echo "</td> ";
       echo "</tr> ";

       echo "<tr>";
       echo "<td colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</td>";
       echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     if($importe==0)
     {
     echo "<div align=\"right\">No hay adeudo:</div>";
     }
     elseif($importe>0)
     {
     echo "<div align=\"right\">Anote el importe a cobrar:</div>";
     }
     echo "</td> ";
     echo "<td width=60%> ";
     echo " <input type=\"text\" name=\"importe\" value=\"$importe\" size=\"15\" maxlength=\"15\" style=\"text-align:left\" tooltipText=\"Anote el Area\">";
     echo "</td> ";
     echo "</tr> ";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td td width=20% align=right class=texto>";
     echo "<div align=right>Seleccione el Mes a Cobrar:</div>";
     echo "</td>\n";
     echo "<td td width=30%>";
     echo "         <select name=\"id_mes\">" ;
     echo "         <option></option>";
     while ($row=mysqli_fetch_array($queryresult2))

     {
     echo "         <option value=\"".$row["id_m"]."\">" . $row["mes"] . "</option>";
     }
     echo "</td> ";
     echo "</tr> ";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "   <td width=30% align=right class=texto>";
     echo "Pago de:";
     echo "   </td>";
     echo "   <td width=70% align=left>";
     echo "<input type=\"radio\" name=\"pago_de\" value=\"1\">Mensualidad";
     echo "<input type=\"radio\" name=\"pago_de\" value=\"2\">Inscripción";
     echo "<input type=\"radio\" name=\"pago_de\" value=\"3\" checked>Pago Semestral";
     echo "   </td>";
     echo "   </tr>" ;

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Anote observaciones:</div>";
     echo "</td> ";
     echo "<td width=60%> ";
     echo " <input type=\"text\" name=\"observaciones\" value=\"$observaciones\" size=\"75\" maxlength=\"250\" style=\"text-align:left\" >";
     echo "</td> ";
     echo "</tr> ";

       echo "<tr>";
       echo "<td colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</td>";
       echo "</tr>";

       echo " <input type=\"hidden\" name=\"paso\" value=\"120\">";


     echo "<tr> ";
     echo "<td colspan=2 align=center> ";
     echo " <input type=\"Submit\" name=\"Siguiente\" value=\"Presione para Continuar\" title=\"Presione para Actualizar la información \">";
     echo "</td> ";
     echo "</tr>\n";

     echo "</table>";
echo "</div>";     
}
elseif($paso==14)//ACTUALIZA PARA COBROS DE COLEGUIATURAS
{
echo "<div id=\"lista\" style=\"position:absolute; top: 130px; z_index:-1;\">";  
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";

     $query = "SELECT
                $tablename3.id as id_mes,
                $tablename3.mes_escolar,
                $tablename3.mes
                FROM $tablename3
                ";
                $result1=mysqli_query($conexion, $query) or die('Error: '.mysqli_error($conexion)."<BR>Query: $query");

  echo "<div id='alinea'>";
     echo "<table>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#AFAFAF'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Seleccione el mes a partir del cual se va a cobrar la colegiatura:</div>";
     echo "</td> ";
     echo "<td width=60% align=left>";
     echo "         <select name=\"mes\" onchange='submit()'>" ;
     echo "         <option></option>";
     while ($row=mysqli_fetch_array($result1))

     {
     echo "         <option value=\"".$row["id_mes"]."\">" . $row["mes"] . "</option>";
     }
     echo "</td> ";
     echo "</tr> ";


     echo " <input type=\"hidden\" name=\"paso\" value=\"140\">";

     echo "</table>";
  echo "</div>";
echo "</div>";  
}
elseif($paso==15)//ACTUALIZA PARA FACTURAS
{
echo "<div id=\"lista\" style=\"position:absolute; top: 130px; z_index:-1;\">";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" id=\"id_p14\" title=\"Para regresar a la lista presione aqui\">REGRESAR</a><br> ";

 $sqlqueryDF = "SELECT
   $tablenameDF.id_alumno,
   $tablenameDF.nombre_factura,
   $tablenameDF.rfc,
   $tablenameDF.curp_alumno,
   $tablenameDF.calle,
   $tablenameDF.num_ext,
   $tablenameDF.num_int,
   $tablenameDF.correo_electronico,
   $tablenameDF.id_cp,
   $tablenameDF.alta
   FROM $tablenameDF
   WHERE
   $tablenameDF.id_alumno=$id_a
   ";

   $resultDF=mysqli_query($conexion, $sqlqueryDF) or die('Error: '.mysqli_error($conexion)."<BR>QueryDF: $sqlqueryDF");
   while($row = mysqli_fetch_array($resultDF))
   {
   $id_alumno = $row["id_alumno"];
   $nombre_factura = $row["nombre_factura"];
   $rfc = $row["rfc"];
   $curp_alumno = $row["curp_alumno"];
   $calle = $row["calle"];
   $num_ext = $row["num_ext"];
   $num_int = $row["num_int"];
   $id_cp = $row["id_cp"];
   $correo_electronico = $row["correo_electronico"];
   $alta = $row["alta"];
   }

if($id_alumno>0)
{
echo " <input type=\"hidden\" name=\"editar\" value=\"2\">";
$sqlqueryCP = "SELECT
   $tablenameCP.id as id_cp,
   concat($tablenameCP.codigo, ' ',
   $tablenameCP.colonia, ' ',
   $tablenameCP.municipio) as codigo
   FROM $tablenameCP
   WHERE
   $tablenameCP.id=$id_cp
   ";
   $resultCP=mysqli_query($conexion, $sqlqueryCP) or die('Error: '.mysqli_error($conexion)."<BR>QueryCP: $sqlqueryCP");

   while($row = mysqli_fetch_array($resultCP))
   {
   $id_cp = $row["id_cp"];
   $codigo = $row["codigo"];
   }
}
else
{
 echo " <input type=\"hidden\" name=\"editar\" value=\"1\">";
}


//$nombre_fact=utf8_decode($nombre_fact);
echo "<table width= 100% border=0 align=left id=tabla1>";
echo "<tr> ";
echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "Nombre <font color=crimson>*</font>";
echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"text\" name=\"nombre_factura\" value=\"$nombre_factura\" size=\"30\" maxlength=\"150\" placeholder=\"Nombre para Facturación\" style=\"text-transform:uppercase;\" onkeyup=\"javascript:this.value=this.value.toUpperCase();\" Required> ";
echo "   </td>";
echo "   </tr>" ;

echo "<tr> ";
echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "RFC para facturación <font color=crimson>*</font>";
echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"text\" name=\"rfc\" value=\"$rfc\" size=\"15\" maxlength=\"15\" placeholder=\"RFC para Facturación\" style=\"text-transform:uppercase;\" onkeyup=\"javascript:this.value=this.value.toUpperCase();\" Required> ";
echo "   </td>";
echo "   </tr>" ;

echo "<tr> ";
echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "CURP <font color=crimson>*</font>";
echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"text\" name=\"curp_alumno\" value=\"$curp_alumno\" size=\"30\" maxlength=\"30\" placeholder=\"CURP\" style=\"text-transform:uppercase;\" Required> ";
echo "   </td>";
echo "   </tr>" ;

echo "<tr> ";
echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "Correo Electrónico <font color=crimson>*</font>";
echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"email\" name=\"correo_electronico\" value=\"$correo_electronico\" size=\"30\" maxlength=\"100\" placeholder=\"Correo\" Required> ";
echo "   </td>";
echo "   </tr>" ;

echo "<tr> ";
echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "Calle <font color=crimson>*</font>";
echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"text\" name=\"calle\" value=\"$calle\" size=\"30\" maxlength=\"100\" placeholder=\"Calle Domicilio\" style=\"text-transform:uppercase;\" Required> ";
echo "   </td>";
echo "   </tr>" ;

echo "<tr> ";
echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "Núm. Exterior <font color=crimson>*</font>";
echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"text\" name=\"num_ext\" value=\"$num_ext\" size=\"15\" maxlength=\"15\" placeholder=\"Número Exterior\" style=\"text-transform:uppercase;\" Required> ";
echo "   </td>";
echo "   </tr>" ;

echo "<tr> ";
echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "Núm. Interior <font color=crimson>*</font>";
echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"text\" name=\"num_int\" value=\"$num_int\" size=\"15\" maxlength=\"15\" placeholder=\"Número Interior\" style=\"text-transform:uppercase;\" > ";
echo "   </td>";
echo "   </tr>" ;

if($todo_cp=="" or $todo_cp==0)
{
$sqlqueryCP = "SELECT
   $tablenameCP.id as id_cp,
   concat($tablenameCP.codigo, ' ', $tablenameCP.colonia, ' ', $tablenameCP.municipio) as codigo
   FROM $tablenameCP
   where
   ($tablenameCP.estado=9 or $tablenameCP.estado=15)
   ";
   $queryresultCP=mysqli_query($conexion, $sqlqueryCP) or die('Error: '.mysqli_error($conexion)."<BR>QueryCP: $sqlqueryCP");
}
elseif($todo_cp==1)
{
$sqlqueryCP = "SELECT
   $tablenameCP.id as id_cp,
   concat($tablenameCP.codigo, ' ', $tablenameCP.colonia, ' ', $tablenameCP.municipio) as codigo
   FROM $tablenameCP
   ";
   $queryresultCP=mysqli_query($conexion, $sqlqueryCP) or die('Error: '.mysqli_error($conexion)."<BR>QueryCP: $sqlqueryCP");
}

                               echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
                               echo "<td td width=30% align=right class=texto1 >";
                               echo "<div align=right>Seleccione el Codigo Postal y Colonia: <font color=crimson>*</font></div>";
                               echo "</td>\n";
                               echo "<td td width=70%>";
                               echo "         <select name=\"codigo\" Required> " ;
                               echo "         <option value=$id_cp>$codigo</option>";
                               while ($rowG=mysqli_fetch_array($queryresultCP))

                               {
                               echo "         <option value=\"".$rowG["id_cp"]."\">" . $rowG["codigo"] . "</option>";
                               }
                               echo "</td>\n";
                               echo "</tr>\n";


echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
echo "   <td width=30% align=right class=texto1>";
echo "Para dar de baja";
echo "   </td>";
echo "   <td width=60% align=left>";
if ($alta==0)
{
echo "<input type=\"radio\" name=\"alta\" value=\"0\" checked>Alta";
echo "<input type=\"radio\" name=\"alta\" value=\"1\" >Baja";
}
elseif ($alta==1)
{
echo "<input type=\"radio\" name=\"alta\" value=\"0\" >SI";
echo "<input type=\"radio\" name=\"alta\" value=\"1\" checked>NO";
}
echo "   </tr>" ;




echo " <input type=\"hidden\" name=\"paso\" value=\"150\">";
echo "   </tr>" ;
     echo "<tr> ";
     echo "<td> ";
     echo "<p>&nbsp;</p>";
     echo "</td> ";
     echo "<td> ";
     echo " &nbsp;";
     echo "</td> ";
     echo "</tr>\n";
     echo "<tr> ";
     echo "<td align=center colspan=2> ";
     echo " <input type=\"submit\" name=\"Siguiente\" value=\"Presione para Guardar la información\" title=\"Presione para Guardar la información\">";
     echo "</td> ";
     echo "</tr>\n";

echo "   </table>";
echo "</div>";
}
elseif($paso==16)//ACTUALIZA PARA NO IDENTIFICADOS
{
echo "<div id=\"lista\" style=\"position:absolute; top: 130px; z_index:-1;\">";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";

   $mes_hoy=date("m");

 $sqlquery5 = "SELECT
   $tablenameRP.id as id_rp,
   $tablenameRP.id as id_rp1,
   $tablenameRP.id_alumno,
   $tablenameRP.referencia,
   $tablenameRP.mes,
   format($tablenameRP.cuota, 2) as cuota,
   $tablenameRP.cuota as debe,
   $tablenameRP.forma_p,
   $tablenameRP.numero_d,
   $tablenameRP.institucion,
   $tablenameRP.pago_en,
   $tablenameRP.fecha_pago as fecha_pagoD,
   date_format($tablenameRP.fecha_pago, concat('%d / ', ELT(MONTH($tablenameRP.fecha_pago), 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'), ' / %Y')) as fecha_pago,
   $tablenameRP.ciclo_escolar,
   $tablename2.id as id_bco,
   $tablename2.nombre
   FROM $tablenameRP
   left join $tablename2 on $tablenameRP.institucion=$tablename2.id
   where
   $tablenameRP.id_alumno=10000 and
   $tablenameRP.ciclo_escolar='$ciclo_escolarANA'
   order by $tablenameRP.id DESC
   ";
   $queryresult5=mysqli_query($conexion, $sqlquery5) or die('Error: '.mysqli_error()."<BR>Query5: $sqlquery5");

echo "<div id=\"hc1\" style=\"position:absolute; top: 20px; z-index:-1;\">";  //top -- 480
echo "<br>";

   echo "<font face=tahoma size=1 color=006600>";
   echo "<table width= 100% border=0 align=left id=tabla1>";
     {
     echo "<tr> ";
     echo "<td colspan=11 align=center bgcolor=99cccc class=titulo> <b>";
     echo " Estado de Cuenta Inscripciones y Colegiaturas";
     echo "</b></td> ";
     echo "</tr> ";
     echo "<tr> ";
     echo "<td> <b>";
     echo " id";
     echo "<td> <b>";
     echo " Importe Pagado:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Mes Pagado:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Fecha de Pago:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Tipo de Pago:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Núm. Docto:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Banco:";
     echo "</b></td> ";
     echo "<td> <b>";
     echo " Pago en:";
     echo "</b></td> ";
     echo "</tr> ";
     }
     $lista_colores=array('#EBEBEB','#fffffd');
     $num_colores=2;
     $indice=0;
   while (@$row=mysqli_fetch_array($queryresult5))
     {
     $color=$lista_colores[$indice % $num_colores]; 
     $indice++;
     echo "<tr bgcolor=$color onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td> ";
     echo $row["id_rp"];
     echo "</td> ";
     echo "<td align=right> ";
     echo $row["cuota"];
     echo "</td\n> ";
     echo "<td> ";
     if($row["mes"]==1)
     {
     echo "Agosto";
     }
     elseif($row["mes"]==2)
     {
     echo "Septiembre";
     }
     elseif($row["mes"]==3)
     {
     echo "Octubre";
     }
     elseif($row["mes"]==4)
     {
     echo "Noviembre";
     }
     elseif($row["mes"]==5)
     {
     echo "Diciembre";
     }
     elseif($row["mes"]==6)
     {
     echo "Enero";
     }
     elseif($row["mes"]==7)
     {
     echo "Febrero";
     }
     elseif($row["mes"]==8)
     {
     echo "Marzo";
     }
     elseif($row["mes"]==9)
     {
     echo "Abril";
     }
     elseif($row["mes"]==10)
     {
     echo "Mayo";
     }
     elseif($row["mes"]==11)
     {
     echo "Junio";
     }
     elseif($row["mes"]==12)
     {
     echo "Inscripción Total";
     }
     elseif($row["mes"]==13)
     {
     echo "1er. Pago de Inscripción";
     }
     elseif($row["mes"]==14)
     {
     echo "2do. Pago de Inscripción";
     }
     elseif($row["mes"]==15)
     {
     echo "3er. Pago de Inscripción";
     }
     elseif($row["mes"]==16)
     {
     echo "Pago Anual";
     }
     echo "</td\n> ";
     echo "<td> ";
     echo $row["fecha_pago"];
     echo "</td> ";
     echo "<td> ";
     if($row["forma_p"]==1)
     {
     echo "Cheque";
     }
     elseif($row["forma_p"]==2)
     {
     echo "Efectivo";
     }
     elseif($row["forma_p"]==3)
     {
     echo "Tarjeta de Credito";
     }
     elseif($row["forma_p"]==4)
     {
     echo "Transferencia";
     }
     elseif($row["forma_p"]==5)
     {
     echo "Tarjeta de Débito";
     }
         $sqlquery6 = "SELECT
         $tablenameRD.cuenta
         FROM $tablenameRD
         where
         $tablenameRD.id_reg_pagos=".$row["id_rp"]."
         ";
         $queryresult6=mysqli_query($conexion, $sqlquery6) or die('Error: '.mysqli_error($conexion)."<BR>Query6: $sqlquery6");
         while($row1 = mysqli_fetch_array($queryresult6))
         {
         $cuenta = $row1["cuenta"];
         }

         $sqlquery6a = "SELECT
         $tablename1.cuenta
         FROM $tablename1
         where
         $tablename1.id=$cuenta
         ";
         $queryresult6a=mysqli_query($conexion, $sqlquery6a) or die('Error: '.mysqli_error($conexion)."<BR>Query6a: $sqlquery6a");
         while($row1 = mysqli_fetch_array($queryresult6a))
         {
         $cuenta = $row1["cuenta"];
         }
     echo "<br>$cuenta";
     echo "</td> ";
     echo "<td> ";
     if($row["numero_d"]=="NULL")
     {
     echo "";
     }
     elseif($row["numero_d"]!="NULL")
     {
     echo $row["numero_d"];
     }
     $sqlquery6 = "SELECT
     $tablenameRD.factura
     FROM $tablenameRD
     where
     $tablenameRD.id_reg_pagos=".$row["id_rp"]."
     ";
     $queryresult6=mysqli_query($conexion, $sqlquery6) or die('Error: '.mysqli_error($conexion)."<BR>Query6: $sqlquery6");
     while($row1 = mysqli_fetch_array($queryresult6))
     {
     $factura = $row1["factura"];
     }
     echo " Fact.: $factura";
     echo "</td> ";
     echo "<td> ";
     echo $row["nombre"];
     echo "</td\n> ";

     echo "<td> ";
     if($row["pago_en"]==2)
     {
     echo "Banco";
     }
     elseif($row["pago_en"]==1)
     {
     echo "Colegio";
     }
     echo"<br>";
     echo $row["ciclo_escolar"];

     echo "</td> ";


     echo "<td> ";
     $Fp = $row["fecha_pagoD"];

     $fecha_pago = explode("-", $Fp);
     
     $dia_Fp = $fecha_pago[2];
     $mes_Fp = $fecha_pago[1];
     $ako_Fp = $fecha_pago[0];

     //$Dia_Semana = date('w',$row["fecha_pago"]);
     $diaSemana=date("w",mktime(0,0,0,$mes_Fp,$dia_Fp,$ako_Fp));

     $fecha_cierre=date("Y-m-d",mktime(0,0,0,$mes_Fp,$dia_Fp + 1 ,$ako_Fp));
     $hoy=date("Y-m-d");
     echo "</td>";


     echo "<td> ";
     echo "<br>";
     echo "</td>";
     echo "<td> ";
     echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&id_rp=".$row["id_rp"]."&&id_a=$id_a&&paso=16.1&&varCE=$varCE&&pagoANA=$pagoANA&&ciclo_escolarANA=$ciclo_escolarANA&&cuota=".$row["debe"]."\" target=\"_self\" class=\"menulinks\" title=\"Para actualizar la información presione aqui\">Actualizar Colegiaturas</a><br> ";
     echo "</td>";
     echo "<td> ";
     echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&id_rp=".$row["id_rp"]."&&id_a=$id_a&&paso=16.2&&varCE=$varCE&&pagoANA=$pagoANA&&ciclo_escolarANA=$ciclo_escolarANA&&varCE=$varCE&&cuota=".$row["debe"]."&&ceant=$ceant\" target=\"_self\" class=\"menulinks\" title=\"Para actualizar la inforamación presione aqui\">Actualizar Incripciones (En Construcción)</a><br> ";
     echo "</td>";
     }
     echo "</tr\n>";
     echo "<tr> ";
     echo "<td> ";
     echo "<br>";
     echo "</td>";
     echo "<td> ";
     echo "<br>";
     echo "</td>";
     echo "<td> ";
     echo "<br>";
     echo "</td>";
     echo "<td> ";
     echo "<br>";
     echo "</td>";
     echo "</tr\n>";
     echo "   </table>";
     echo "</font>";


     echo "<br><br><br>";
echo "</div>";     
}
elseif($paso==16.1)
{
//echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles\" target=\"_self\" class=\"menulinks\" title=\"Para regresar a la lista presione aqui\">REGRESAR</a><br> ";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";


  $sqlqueryAL = "SELECT
   $tablenameA.id as id_alumno1,
   concat($tablenameA.nombre, ' ',
   $tablenameA.apellido_pat, ' ',
   $tablenameA.apellido_mat) as nombre_alumno,
   $tablenameA.referencia,
   $tablenameA.beca,
   $tablenameA.grado,
   $tablenameA.otros_c,
   $tablenameA.sin_rec,
   $tablenameA.fam as fam_n,
   if($tablenameA.fam=1, ' Primero', if($tablenameA.fam=2, ' Segundo', if($tablenameA.fam=3, ' Tercero', if($tablenameA.fam=4, ' Cuarto', ' ')))) as fam,
   $tablenameA.escolaridad,
   $tablenameE.escolaridad as escolaridad_letra
   FROM $tablenameA
   left join $tablenameE on $tablenameA.escolaridad=$tablenameE.id
   where
   $tablenameA.id='".$id_a."'
   ";
   $resAL=mysqli_query($conexion, $sqlqueryAL) or die('Error: '.mysqli_error($conexion)."<BR>QueryAL: $sqlqueryAL");

   while($row = mysqli_fetch_array($resAL))
   {
   $id_alumno1 = $row["id_alumno1"];
   $nombre_alumno = $row["nombre_alumno"];
   $referencia = $row["referencia"];
   $beca = $row["beca"];
   $grado = $row["grado"];
   $sin_rec = $row["sin_rec"];
   $fam_n = $row["fam_n"];
   $fam = $row["fam"];
   $otros_c = $row["otros_c"];
   $escolaridad = $row["escolaridad"];
   $escolaridad_letra = $row["escolaridad_letra"];
   }

//echo "ESC $escolaridad $grado<br>";
if($varCE==2)
{
    if($escolaridad==1  and $grado==3)
    {
     $escolaridad=2;
     $escolaridad_letra="Preprimaria";
     $grado="1o.";
    }
    elseif($escolaridad==1  and $grado<3)
    {
     $escolaridad=1;
     $escolaridad_letra="Preescolar";
     $gradoA=$grado + 1;
     $grado="$gradoA o.";
     $grado=substr_replace($grado, '', 1, -2);
    }
    elseif($escolaridad==2)
    {
     $escolaridad=3;
     $escolaridad_letra="Primaria";
     $grado="1o.";
    }
    elseif($escolaridad==3 and $grado==6)
    {
     $escolaridad=4;
     $escolaridad_letra="Secundaria";
     $grado="1o.";
    }
    elseif($escolaridad==3 and $grado<6)
    {
     $escolaridad=3;
     $escolaridad_letra="Primaria";
     $gradoA=$grado + 1;
     $grado="$gradoA o.";
     $grado=substr_replace($grado, '', 1, -2);
    }
    elseif($escolaridad==4 and $grado<3)
    {
     $escolaridad=4;
     $gradoA=$grado + 1;
     $grado="$gradoA o.";
     $grado=substr_replace($grado, '', 1, -2);
    }
    elseif($escolaridad==4 and $grado==3)
    {
     $escolaridad=7;
     $escolaridad_letra="Preparatoria";
     $grado="1o.";
    }
    elseif($escolaridad==7 and $grado<6)
    {
     $escolaridad=7;
     $escolaridad_letra="Preparatoria";
     $gradoA=$grado + 1;
     $grado="$gradoA o.";
     $grado=substr_replace($grado, '', 1, -2);
    }
}
elseif($varCE==1)
{
     $grado="$grado o.";
     $grado=substr_replace($grado, '', 1, -2);
}
echo " <input type=\"hidden\" name=\"escolaridad\" value=\"".$escolaridad."\">";
$nombre_alumno=$nombre_alumno;
echo "($id_alumno1) NOMBRE DEL ALUMNO: $nombre_alumno REFERENCIA: $referencia NIVEL: $grado de $escolaridad_letra <br>";

if($beca>0)
{
echo "Beca $beca%<br>";
}
else
{
 echo "Sin Beca<br>";
}

if($fam_n>0){
 echo "Familia $fam_n <br>";
}

if($otros_c>0){
 echo "PaP $otros_c <br>";
}

 if($beca<100)
 {
     $sqlqueryFD = "SELECT
     $tablenameFD.nombre_factura
     FROM $tablenameFD
     WHERE
     $tablenameFD.id_alumno=$id_a
     ";
     $queryresultFD=mysqli_query($conexion, $sqlqueryFD) or die('Error: '.mysqli_error($conexion)."<BR>QueryFD: $sqlqueryFD");
     while($row = mysqli_fetch_array($queryresultFD))
     {
     $nombre_factura = $row["nombre_factura"];
     }
     $nombre_factura=$nombre_factura;
     if($nombre_factura!=""){
     echo "Datos para Factura: $nombre_factura";
     echo "<br>";}

     //mes=1 agosto, mes=2 sept, mes=3 oct, mes=4 nov, mes=5 dic, mes=6 ene, mes=7 feb, mes=8 marzo, mes=9 abril, mes=10 mayo, mes=11 junio,
     //mes=12 Pago de inscripción completo, mes=13 Primer pago de inscripción parcial, mes=14 Segundo pago de inscripción parcial,  mes=15 Tercer pago de inscripción parcial,
     //mes=16 Pago de colegiatura anual.

     $sqlqueryRP1 = "SELECT
     max($tablenameRP.mes) as maximo_mes_pago1
     FROM $tablenameRP
     WHERE
     $tablenameRP.id_alumno=$id_a  and
     $tablenameRP.ciclo_escolar='$ciclo_escolarANA' and
     ($tablenameRP.mes!=12 and $tablenameRP.mes!=13 and $tablenameRP.mes!=14 and $tablenameRP.mes!=15)
     ";
     $queryresultRP1=mysqli_query($conexion, $sqlqueryRP1) or die('Error: '.mysqli_error($conexion)."<BR>QueryRP: $sqlqueryRP1");
     while($row = mysqli_fetch_array($queryresultRP1))
     {
     $maximo_mes_pago1 = $row["maximo_mes_pago1"];
     echo " <input type=\"hidden\" name=\"maximo_mes_pago1\" value=\"".$maximo_mes_pago1."\">";
     }

     if($maximo_mes_pago1=="")
     {
       $sqlqueryRP1 = "SELECT
       max($tablenameRP.mes) as maximo_mes_pago1
       FROM $tablenameRP
       WHERE
       $tablenameRP.id_alumno=$id_a  and
       $tablenameRP.ciclo_escolar='$ciclo_escolarANA' and
       ($tablenameRP.mes=12 or $tablenameRP.mes=13 or $tablenameRP.mes=14 or $tablenameRP.mes=15)
       ";
       $queryresultRP1=mysqli_query($conexion, $sqlqueryRP1) or die('Error: '.mysqli_error($conexion)."<BR>QueryRP: $sqlqueryRP1");
       while($row = mysqli_fetch_array($queryresultRP1))
       {
       $maximo_mes_pago1 = $row["maximo_mes_pago1"];
       echo " <input type=\"hidden\" name=\"maximo_mes_pago1\" value=\"".$maximo_mes_pago1."\">";
       }

       $maximo_mes_pago1=12;
     }



     //echo "id_rp1 $id_rp1<br>";
     $sqlqueryRP = "SELECT
     max($tablenameRP.mes) as maximo_mes_pago,
     $tablenameRP.completo,
     $tablenameRP.cuota
     FROM $tablenameRP
     WHERE
     $tablenameRP.id_alumno=$id_a  and
     $tablenameRP.ciclo_escolar='$ciclo_escolarANA' and
     $tablenameRP.pago_coleg=1 and
     $tablenameRP.mes=$maximo_mes_pago1
     ";
     $queryresultRP=mysqli_query($conexion, $sqlqueryRP) or die('Error: '.mysqli_error($conexion)."<BR>QueryRP: $sqlqueryRP");
     while($row = mysqli_fetch_array($queryresultRP))
     {
     $maximo_mes_pago = $row["maximo_mes_pago"];
     $completo = $row["completo"];
     $cuota = $row["cuota"];
     $maximo_mes_pagoNC=$row["maximo_mes_pago"];
     $cuotaNC = $row["cuota"];
     echo " <input type=\"hidden\" name=\"cuotaNC\" value=\"".$cuotaNC."\">";
     echo " <input type=\"hidden\" name=\"maximo_mes_pagoNC\" value=\"".$maximo_mes_pagoNC."\">";
     }
     //echo "mpp $maximo_mes_pago -- c $completo<br>";


                                    if($maximo_mes_pago=="")
                                    {
                                       $sqlqueryPM = "SELECT
                                       $tablenamePM.agosto,
                                       $tablenamePM.sept,
                                       $tablenamePM.oct,
                                       $tablenamePM.nov,
                                       $tablenamePM.dic,
                                       $tablenamePM.ene,
                                       $tablenamePM.feb,
                                       $tablenamePM.mar,
                                       $tablenamePM.abril,
                                       $tablenamePM.mayo,
                                       $tablenamePM.junio
                                       FROM $tablenamePM
                                       where
                                       $tablenamePM.id_alum=$id_a and
                                       $tablenamePM.ciclo_escolar='$ciclo_escolarANA'
                                       ";
                                       $queryresultPM=mysqli_query($conexion, $sqlqueryPM) or die('Error: '.mysqli_error($conexion)."<BR>QueryPM: $sqlqueryPM");
                                       $filasPM=mysqli_num_rows($queryresultPM);

                                       if($filasPM>0)
                                       {
                                         while ($rowPM=mysqli_fetch_array($queryresultPM))
                                         {
                                          $agosto=$rowPM["agosto"];
                                          $sept=$rowPM["sept"];
                                          $oct=$rowPM["oct"];
                                          $nov=$rowPM["nov"];
                                          $dic=$rowPM["dic"];
                                          $ene=$rowPM["ene"];
                                          $feb=$rowPM["feb"];
                                          $mar=$rowPM["mar"];
                                          $abril=$rowPM["abril"];
                                          $mayo=$rowPM["mayo"];
                                          $junio=$rowPM["junio"];
                                         }

                                         if($junio=="0.01")
                                         {
                                          $mes_pago=11;
                                         }
                                         elseif($mayo=="0.01")
                                         {
                                          $mes_pago=10;
                                         }
                                         elseif($abril=="0.01")
                                         {
                                          $mes_pago=9;
                                         }
                                         elseif($mar=="0.01")
                                         {
                                          $mes_pago=8;
                                         }
                                         elseif($feb=="0.01")
                                         {
                                          $mes_pago=7;
                                         }
                                         elseif($ene=="0.01")
                                         {
                                          $mes_pago=6;
                                         }
                                         elseif($dic=="0.01")
                                         {
                                          $mes_pago=5;
                                         }
                                         elseif($nov=="0.01")
                                         {
                                          $mes_pago=4;
                                         }
                                         elseif($oct=="0.01")
                                         {
                                          $mes_pago=3;
                                         }
                                         elseif($sept=="0.01")
                                         {
                                          $mes_pago=2;
                                         }
                                         elseif($agosto=="0.01")
                                         {
                                          $mes_pago=1;
                                         }
                                         else
                                         {
                                           $mes_pago="";
                                         }

                                       if($mes_pago=="")
                                       {
                                       $mes_pago=0;
                                       }
                                       }
                                       else
                                       {
                                        $mes_pago=0;
                                       }

                                       $maximo_mes_pago=$mes_pago;
                                    }

     $mesHOY=date("m");

     if($mesHOY==1){ $mesPAGOS=6; $mesLetra="Enero";} elseif($mesHOY==2){ $mesPAGOS=7; $mesLetra="Febrero";} elseif($mesHOY==3){ $mesPAGOS=8; $mesLetra="Marzo";} elseif($mesHOY==4){ $mesPAGOS=9; $mesLetra="Abril";} elseif($mesHOY==5){ $mesPAGOS=10; $mesLetra="Mayo";} elseif($mesHOY==6){ $mesPAGOS=11; $mesLetra="Junio";}  elseif($mesHOY==7){ $mesPAGOS=12; $mesLetra="Julio";}  elseif($mesHOY==8){ $mesPAGOS=1; $mesLetra="Agosto";}  elseif($mesHOY==9){ $mesPAGOS=2; $mesLetra="Septiembre";}  elseif($mesHOY==10){ $mesPAGOS=3; $mesLetra="Octubre";}  elseif($mesHOY==11){ $mesPAGOS=4; $mesLetra="Noviembre";}  elseif($mesHOY==12){ $mesPAGOS=5; $mesLetra="Diciembre";}
     if($maximo_mes_pago==1) {$u_mes_pagado="Agosto";} elseif($maximo_mes_pago==2) {$u_mes_pagado="Septiembre";} elseif($maximo_mes_pago==3) {$u_mes_pagado="Octubre";}  elseif($maximo_mes_pago==4) {$u_mes_pagado="Noviembre";}  elseif($maximo_mes_pago==5) {$u_mes_pagado="Diciembre";} elseif($maximo_mes_pago==6) {$u_mes_pagado="Enero";} elseif($maximo_mes_pago==7) {$u_mes_pagado="Febrero";} elseif($maximo_mes_pago==8) {$u_mes_pagado="Marzo";} elseif($maximo_mes_pago==9) {$u_mes_pagado="Abril";} elseif($maximo_mes_pago==10) {$u_mes_pagado="Mayo";} elseif($maximo_mes_pago==11) {$u_mes_pagado="Junio";} elseif($maximo_mes_pago==16) {$u_mes_pagado="Pago Total Anual";}


     if($maximo_mes_pago==16)
     {
       echo "Pago Anual, no hay adeudo.<br>";
       $panual="Pago Anual, no hay adeudo.";
     }
     else
     {
        //echo "ump - $u_mes_pagado  --- $maximo_mes_pago<br>";
        if($maximo_mes_pago=="" or $maximo_mes_pago==0)
        {
          $u_mes_pagado="Són pagos para el ciclo escolar ";
        }

     echo "Último mes pagado: $u_mes_pagado $ciclo_escolarANA<br>";  //$maximo_mes_pago 
     if($maximo_mes_pago=="")
     {
         echo "Sin adeudos<br>";
     }
     else
     {
          //echo "mmpp1 -- $maximo_mes_pago <br> ";
          //$maximo_mes_pago=$maximo_mes_pago + 1;
          $mesesADEUDO=$mesPAGOS -  $maximo_mes_pago;
          $mesesADEUDO=abs($mesesADEUDO);
          echo "Meses adeudo $mesesADEUDO= mes pagos $mesPAGOS -  mmp $maximo_mes_pago<br>";
          echo "Meses de adeudo $mesesADEUDO<br>";
     }


         $sqlqueryC = "SELECT
         $tablenameC.id,
         $tablenameC.escolaridad,
         $tablenameC.primera_q,
         $tablenameC.segunda_q,
         $tablenameC.agosto_cuota,
         $tablenameC.otros
         FROM $tablenameC
         where
         $tablenameC.escolaridad=".$escolaridad."
         ";
         $resC=mysqli_query($conexion, $sqlqueryC) or die('Error: '.mysqli_error($conexion)."<BR>QueryC981: $sqlqueryC");
         while($row = mysqli_fetch_array($resC))
         {
         $primera_q = $row["primera_q"];
         $segunda_q = $row["segunda_q"];
         $agosto_cuota = $row["agosto_cuota"];
         $otros = $row["otros"];   //Total anual
         }
         //echo " ........ pq-$primera_q sq-$segunda_q .... ";
         $diaHOY=date("d");
         echo " <input type=\"hidden\" name=\"diaHOY\" value=\"".$diaHOY."\">";
         //echo "mmp -- $maximo_mes_pago<br>";
         if($maximo_mes_pago==0)
         {
          $importe = $agosto_cuota;
          $primera_q = $agosto_cuota;
         }
         else
         {
            //if($completo==0)
            //{
                   if($diaHOY<11)  {
                     if($mesesADEUDO==0)
                      {
                         $importe=$primera_q;
                      }
                      else
                      {
                         $importe=$segunda_q;
                      }
                   }else{

                         $importe=$segunda_q;
                   }
            //}

         }



                 //echo "id_a $id_a importe inicial // $importe // ";
                 //echo " -- fam // $fam_n // --";
                 if($fam_n==3)
                 {
                  //echo "PQ $primera_q<br>";
                  $importeD = $primera_q * 0.15;
                  //echo "importeD3 $importeD -- $primera_q<br>";
                  $importe=$primera_q - $importeD;
                  //echo "I15 $importe=$importe - $importeD<br>";
                  //echo " -- pq // $primera_q // -- 0.15 -- importe fam // $importe //  --";
                 }
                 if($fam_n==4)
                 {
                  //echo "PQ $primera_q<br>";
                  $importeD = $primera_q * 0.25;
                  //echo "importeD4 $importeD --- $primera_q<br>";
                  $importe=$primera_q - $importeD;
                  //echo "I25 $importe=$importe - $importeD<br>";
                  //echo " -- pq // $primera_q // -- 0.25 -- importe fam // $importe //  --";
                 }

                 if($fam_n==1)
                 {
                  $importe=$primera_q;
                  //echo "F1 $importe<br>";
                 }
                 //echo " importe fam1 // $importe // ";

                 //echo " beca // $beca // ";
                 if($beca>0 and $beca<100)
                 {
                    $becaA=100 - $beca;
                    $becaPROC="0.$becaA";

                   //if($diaHOY>1 and $diaHOY<11)
                   //{
                    $importe = $primera_q  *  $becaPROC;
                   //}
                   //else
                   //{
                    //$importe = $segunda_q  *  $becaPROC;
                   //}

                    //if($fam_n==1)
                    //{
                     //$importe = $primera_q  *  $becaPROC;
                    //}
                 }

                 if($completo==1)
                 {
                     $importeNC=$importe - $cuota; //Importe NO Competo solo diferencia
                     //echo "importe $importeNC=$importe - $cuota";
                 }
                 //echo "completo $completo -- $importeNC=$segunda_q - $cuota";
                 $importe_para_informacion=$importe;

                 //echo " -- Importe colegiatura // $importe // -- ";

                 if($mesesADEUDO>=2)
                 {
                 $mesesADEUDOMA=$mesesADEUDO-1;
                 //$importeMA=($mesesADEUDOMA * 200);
                 $importeMA=0;
                 $importe = $importe ;   //+ $importeMA
                 }
                 elseif($mesesADEUDO==1)
                 {
                 $importe = $importe;
                 $importeMA=0;
                 }
                 //echo "adeudos // $mesesADEUDOMA - $importeMA // importe total // $importe //<br>";


                 //echo "Importe adeudo mes $importeMA importe para inforamción $importe_para_informacion<br>";
                 echo " <input type=\"hidden\" name=\"importeMA\" value=\"".$importeMA."\">";
                 echo " <input type=\"hidden\" name=\"importe_para_informacion\" value=\"".$importe_para_informacion."\">";


         if($redondeo==1)
         {
          //$importe=round($importe)  ;
          $importe=round($importe, 0, PHP_ROUND_HALF_UP);
         }

         if($mesesADEUDO==1)
         {
            if($diaHOY>10)
            {
              $importeAdeudo=$importe_para_informacion;//$segunda_q
            }
            else
            {
              $importeAdeudo=$importe_para_informacion;//$primera_q
            }
            //echo "E1---- $importeAdeudo ------";
         }
         elseif($mesesADEUDO==2)
         {
           $importeAdeudoM1=$importe_para_informacion + 200;   //$segunda_q
            if($diaHOY>10)
            {
             $importeAdeudoM2=$importe_para_informacion;       //$segunda_q
            }
            else
            {
              $importeAdeudoM2=$importe_para_informacion;  //$primera_q
            }
           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2;
           //echo "E2---- $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 ------";
         }
         elseif($mesesADEUDO==3)
         {
           $importeAdeudoM1=$importe_para_informacion + 400;  // $segunda_q
           $importeAdeudoM2=$importe_para_informacion + 200;  // $segunda_q
            if($diaHOY>10)
            {
              $importeAdeudoM3=$importe_para_informacion;     //$segunda_q
            }
            else
            {
              $importeAdeudoM3=$importe_para_informacion;     //$primera_q
            }
           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3;
           //echo "E3---- $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3 ------";
         }
         elseif($mesesADEUDO==4)
         {
           $importeAdeudoM1=$importe_para_informacion + 600;   //$segunda_q
           $importeAdeudoM2=$importe_para_informacion + 400;   //$segunda_q
           $importeAdeudoM3=$importe_para_informacion + 200;   //$segunda_q
            if($diaHOY>10)
            {
              $importeAdeudoM4=$importe_para_informacion;    //$segunda_q
            }
            else
            {
              $importeAdeudoM4=$importe_para_informacion;    //$primera_q
            }
           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3 + $importeAdeudoM4;
           //echo "E4---- $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3  + $importeAdeudoM4 ------";
         }
         elseif($mesesADEUDO==5)
         {
           $importeAdeudoM1=$importe_para_informacion + 800;    //$segunda_q
           $importeAdeudoM2=$importe_para_informacion + 600;    //$segunda_q
           $importeAdeudoM3=$importe_para_informacion + 400;    //$segunda_q
           $importeAdeudoM4=$importe_para_informacion + 200;    //$segunda_q
            if($diaHOY>10)
            {
              $importeAdeudoM5=$importe_para_informacion;    //$segunda_q
            }
            else
            {
              $importeAdeudoM5=$importe_para_informacion;    //$primera_q
            }
           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3 + $importeAdeudoM4 + $importeAdeudoM5;
           //echo "E5---- $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3  + $importeAdeudoM4  + $importeAdeudoM5 ------";
         }
         elseif($mesesADEUDO==6)
         {
           $importeAdeudoM1=$importe_para_informacion + 1000;  //$segunda_q
           $importeAdeudoM2=$importe_para_informacion + 800;   //$segunda_q
           $importeAdeudoM3=$importe_para_informacion + 600;   //$segunda_q
           $importeAdeudoM4=$importe_para_informacion + 400;   //$segunda_q
           $importeAdeudoM5=$importe_para_informacion + 200;   //$segunda_q
            if($diaHOY>10)
            {
              $importeAdeudoM6=$importe_para_informacion;  //$segunda_q
            }
            else
            {
              $importeAdeudoM6=$importe_para_informacion;  //$primera_q
            }
           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3 + $importeAdeudoM4 + $importeAdeudoM5 + $importeAdeudoM6;
           //echo "E6---- $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3  + $importeAdeudoM4  + $importeAdeudoM5  + $importeAdeudoM6 ------";
         }
         elseif($mesesADEUDO==7)
         {
           $importeAdeudoM1=$importe_para_informacion + 1200;     //$segunda_q
           $importeAdeudoM2=$importe_para_informacion + 1000;     //$segunda_q
           $importeAdeudoM3=$importe_para_informacion + 800;      //$segunda_q
           $importeAdeudoM4=$importe_para_informacion + 600;      //$segunda_q
           $importeAdeudoM5=$importe_para_informacion + 400;      //$segunda_q
           $importeAdeudoM6=$importe_para_informacion + 200;      //$segunda_q
            if($diaHOY>10)
            {
              $importeAdeudoM7=$importe_para_informacion;         //$segunda_q
            }
            else
            {
              $importeAdeudoM7=$importe_para_informacion;         //$primera_q
            }
           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3 + $importeAdeudoM4 + $importeAdeudoM5 + $importeAdeudoM6 + $importeAdeudoM7;
           //echo "E7---- $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3  + $importeAdeudoM4  + $importeAdeudoM5  + $importeAdeudoM6 + $importeAdeudoM7 ------";
         }
         elseif($mesesADEUDO==8)
         {
           $importeAdeudoM1=$importe_para_informacion + 1400;     //$segunda_q
           $importeAdeudoM2=$importe_para_informacion + 1200;     //$segunda_q
           $importeAdeudoM3=$importe_para_informacion + 1000;      //$segunda_q
           $importeAdeudoM4=$importe_para_informacion + 800;      //$segunda_q
           $importeAdeudoM5=$importe_para_informacion + 600;      //$segunda_q
           $importeAdeudoM6=$importe_para_informacion + 400;      //$segunda_q
           $importeAdeudoM7=$importe_para_informacion + 200;      //$segunda_q
            if($diaHOY>10)
            {
              $importeAdeudoM8=$importe_para_informacion;         //$segunda_q
            }
            else
            {
              $importeAdeudoM8=$importe_para_informacion;         //$primera_q
            }
           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3 + $importeAdeudoM4 + $importeAdeudoM5 + $importeAdeudoM6 + $importeAdeudoM7 + $importeAdeudoM8;
           //echo "E7---- $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3  + $importeAdeudoM4  + $importeAdeudoM5  + $importeAdeudoM6 + $importeAdeudoM7 ------";
         }
         elseif($mesesADEUDO==9)
         {
           $importeAdeudoM1=$importe_para_informacion + 1600;     //$segunda_q
           $importeAdeudoM2=$importe_para_informacion + 1400;     //$segunda_q
           $importeAdeudoM3=$importe_para_informacion + 1200;      //$segunda_q
           $importeAdeudoM4=$importe_para_informacion + 1000;      //$segunda_q
           $importeAdeudoM5=$importe_para_informacion + 800;      //$segunda_q
           $importeAdeudoM6=$importe_para_informacion + 600;      //$segunda_q
           $importeAdeudoM7=$importe_para_informacion + 400;      //$segunda_q
           $importeAdeudoM8=$importe_para_informacion + 200;      //$segunda_q
            if($diaHOY>10)
            {
              $importeAdeudoM9=$importe_para_informacion;         //$segunda_q
            }
            else
            {
              $importeAdeudoM9=$importe_para_informacion;         //$primera_q
            }
           $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3 + $importeAdeudoM4 + $importeAdeudoM5 + $importeAdeudoM6 + $importeAdeudoM7 + $importeAdeudoM8  + $importeAdeudoM9;
           //echo "E7---- $importeAdeudo=$importeAdeudoM1 + $importeAdeudoM2 + $importeAdeudoM3  + $importeAdeudoM4  + $importeAdeudoM5  + $importeAdeudoM6 + $importeAdeudoM7 ------";
         }

     $importeAdeudo=number_format($importeAdeudo,2);
     echo "Importe de adeudo a la fecha: $importeAdeudo<br>";
     }

  }

     $sqlqueryPM = "SELECT
         $tablenamePM.id as existe
         FROM $tablenamePM
         where
         $tablenamePM.id_alum=$id_alumno1 and
         $tablenamePM.ciclo_escolar='$ciclo_escolarANA'
         ";
         $resPM=mysqli_query($conexion, $sqlqueryPM) or die('Error: '.mysqli_error($conexion)."<BR>QueryC981: $sqlqueryPM");

         while($row = mysqli_fetch_array($resPM))
         {
         $existe = $row["existe"];
         }

         //Verifico si exite el registro en la tabla pagos_men
         if($existe>0)
         {
              //obtengo la información
              $sqlqueryPM1 = "SELECT
              $tablenamePM.id,
              $tablenamePM.total,
              $tablenamePM.anual,
              $tablenamePM.agosto,
              $tablenamePM.sept,
              $tablenamePM.oct,
              $tablenamePM.nov,
              $tablenamePM.dic,
              $tablenamePM.ene,
              $tablenamePM.feb,
              $tablenamePM.mar,
              $tablenamePM.abril,
              $tablenamePM.mayo,
              $tablenamePM.junio
              FROM $tablenamePM
              where
              $tablenamePM.id_alum=$id_alumno1 and
              $tablenamePM.ciclo_escolar='$ciclo_escolarANA'
              ";
              $resPM1=mysqli_query($conexion, $sqlqueryPM1) or die('Error: '.mysqli_error($conexion)."<BR>QueryPM1: $sqlqueryPM1");

              while($row1 = mysqli_fetch_array($resPM1))
              {
              $total = $row1["total"];
              $anual = $row1["anual"];
              $agosto = $row1["agosto"];
              $sept = $row1["sept"];
              $oct = $row1["oct"];
              $nov = $row1["nov"];
              $dic = $row1["dic"];
              $ene = $row1["ene"];
              $feb = $row1["feb"];
              $mar = $row1["mar"];
              $abril = $row1["abril"];
              $mayo = $row1["mayo"];
              $junio = $row1["junio"];
              }

              $pagado = $anual + $agosto + $sep + $oct + $nov + $dic + $ene + $feb + $mar + $abril + $mayo + $junio;
              $saldo =  $total - $pagado;

              $total=number_format($total,2) ;
              $pagado=number_format($pagado,2);
              $saldo=number_format($saldo,2);
              //echo "Total $total<br>";

              if($anual==0)
              {
              //echo "Monto pagado $pagado<br>";
              //echo "Saldo a la fecha $saldo";
              }
              else
              {
               //echo "Monto pagado anual $pagado<br>";
              }
         }
         else
         {
            //si no exite el registro lo activo con el monto total de colegiaturas
            $graba2="insert into $tablenamePM (id, id_alum, ciclo_escolar, referencia, total)
                                  values (Null, $id_a, '$ciclo_escolarANA', '$referencia', '$otros')";

            if (!mysqli_query($conexion, $graba2)) {
            echo "Hay un error al grabar la información, el error ya fue reportado, favor de intentar mas tarde... <br>";
            $error= 'LÍNEA: ' . __LINE__ . ' <BR>ARCHIVO: ' . __FILE__ . " <BR> 'MySQL dice: " . mysqli_error($conexion);
            echo "$error<br>";
            exit;
            }

         }

         $proximo_mes_pago = $maximo_mes_pago + 1;

         //echo " Completo $completo -- $importeNC --- $maximo_mes_pagoNC";

         if($completo==1)
         {
            $importe=$importeNC;
            $proximo_mes_pago=$maximo_mes_pagoNC;
            $importeMA=0;
            echo " <input type=\"hidden\" name=\"pago_complementario\" value=\"1\">";
         }


         //echo "ia -- $importeAdeudo";
         echo "<table width= 100% border=0 align=left>";
         echo "<tr> ";
         echo "<td width=30% align=center class=texto>";

         if($importeAdeudo>0)
         {
         $importe_total=$importe + $importeMA;
         echo " <input type=\"hidden\" name=\"importe_totalSF\" value=\"$importe_total\">";
         $importe_total=number_format($importe_total,2);
         echo "<font size=3 color=crimson>";
         echo "Importe total a pagar $importe_total<br>";


         echo "</font>";
         }
         echo "</td> ";
         echo "<td width=70% align=center class=texto>";
         echo "<br>";
         echo "</td> ";
         echo "</tr> ";

         echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
         echo "   <td width=30% align=right class=texto>";

            $sqlquery5c = "SELECT
            $tablenameRP.id as id_reg,
            $tablenameRP.cuota
            FROM $tablenameRP
            where
            $tablenameRP.id=$id_rp
            ";
            $queryresult5c=mysqli_query($conexion, $sqlquery5c) or die('Error: '.mysqli_error($conexion)."<BR>Query5c: $sqlquery5c");
            while($row = mysqli_fetch_array($queryresult5c))
            {
            $cuota = $row["cuota"];
            }

         if($proximo_mes_pago==1) {$p_mes_pagar="Agosto";} elseif($proximo_mes_pago==2) {$p_mes_pagar="Septiembre";} elseif($proximo_mes_pago==3) {$p_mes_pagar="Octubre";}  elseif($proximo_mes_pago==4) {$p_mes_pagar="Noviembre";}  elseif($proximo_mes_pago==5) {$p_mes_pagar="Diciembre";} elseif($proximo_mes_pago==6) {$p_mes_pagar="Enero";} elseif($proximo_mes_pago==7) {$p_mes_pagar="Febrero";} elseif($proximo_mes_pago==8) {$p_mes_pagar="Marzo";} elseif($proximo_mes_pago==9) {$p_mes_pagar="Abril";} elseif($proximo_mes_pago==10) {$p_mes_pagar="Mayo";} elseif($proximo_mes_pago==11) {$p_mes_pagar="Junio";}
         echo " <input type=\"hidden\" name=\"mes\" value=\"".$proximo_mes_pago."\">";

         if($id_alumno<10000)
         {
            if($beca==100)
            {
               echo "Becado 100";
            }
            elseif($maximo_mes_pago==16)
            {
               $leyenda=$panual;
               $importe=0;
            }
            elseif($proximo_mes_pago==12)
            {
              $leyenda="Sin adeudos";
              $importe=0;
            }
            else
            {
              echo "Pago Correspondiente al Mes de <i><b>$p_mes_pagar ($proximo_mes_pago) $ciclo_escolarANA</b></i>";
            }
         }

           echo " <input type=\"hidden\" name=\"cuota_or\" value=\"".$cuota."\">";

         if($cuota>$importe)
         {
           $resto=$cuota-($importe + $importeMA);
           echo " <input type=\"hidden\" name=\"resto\" value=\"".$resto."\">";
           $cuota=$importe;
         }
         //echo "Resto $resto<br>";
         if($resto>0)
         {
          $importeNI=$cuota;
         }
         else
         {
          $importeNI=$cuota-$importeMA;
         }
         //echo "imp $importeNI=$cuota-$importeMA<br>";
         //echo "import $importe --  $importeNI  --- $importeMA ----- $resto<br>";
         if($resto>0)
         {
          $restoF=number_format($resto,2);
          echo "<br>Se aplica otro importe sin identificar por $restoF";
         }
         if($leyenda!="")
         {
         echo "<i><b>$leyenda </b></i><br>";
         }

              echo "   <td width=70% align=left>";
              echo "    <input type=\"text\" name=\"cuota\" value=\"$importeNI\" size=\"15\" maxlength=\"15\"> ";
              echo "   </td>";
              echo "   </tr>" ;

                   echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
                   echo "   <td width=30% align=right class=texto>";
                   echo "El Pago fué";
                   echo "   </td>";
                   echo "   <td width=70% align=left>";
                   echo "<input type=\"radio\" name=\"completo\" value=\"0\" checked>Completo";
                   echo "<input type=\"radio\" name=\"completo\" value=\"1\">Parcial";
                   echo "   </td>";
                   echo "   </tr>" ;

                   echo "<tr>";
                   echo "   <td colspan=2>";
                   echo "<br>  ";
                   echo "   </td>";
                   echo "</tr>";

              echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
              echo "   <td width=30% align=right class=texto>";
              echo "Meses de atraso <b> $mesesADEUDOMA </b>";
              echo "   </td>";
              echo "   <td width=70% align=left>";
              echo "    <input type=\"text\" name=\"importeMA\" value=\"$importeMA\" size=\"15\" maxlength=\"15\"> ";
              echo "   </td>";
              echo "   </tr>" ;


                   echo "<tr>";
                   echo "   <td colspan=2>";
                   echo "<hr style=\"color: #0056b2;\" />  ";
                   echo "   </td>";
                   echo "</tr>";

                   echo " <input type=\"hidden\" name=\"paso\" value=\"161\">";

                   echo "<tr> ";
                   echo "<td align=center colspan=2> ";
                   echo " <input type=\"submit\" name=\"Siguiente\" value=\"Presione para Registrar\" title=\"Presione para Registrar \">";
                   echo "</td> ";
                   echo "</tr>\n";
                   echo "   </table>";
}
elseif($paso==16.2)
{
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&id_ec=$id_ec&&importe_ec=$importe_ec&&abono_ec=$abono_ec&&registros=$registros&&cuenta1=$cuenta1&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";
   $sqlqueryAL = "SELECT
   $tablenameA.id as id_alumno1,
   concat($tablenameA.nombre, ' ',
   $tablenameA.apellido_pat, ' ',
   $tablenameA.apellido_mat) as nombre_alumno,
   $tablenameA.referencia,
   $tablenameA.beca,
   $tablenameA.grado,
   $tablenameA.otros_c,
   $tablenameA.sin_rec,
   $tablenameA.fam as fam_n,
   if($tablenameA.fam=1, ' Primero', if($tablenameA.fam=2, ' Segundo', if($tablenameA.fam=3, ' Tercero', if($tablenameA.fam=4, ' Cuarto', ' ')))) as fam,
   $tablenameA.escolaridad,
   $tablenameE.escolaridad as escolaridad_letra
   FROM $tablenameA
   left join $tablenameE on $tablenameA.escolaridad=$tablenameE.id
   where
   $tablenameA.id='".$id_a."'
   ";
   $resAL=mysqli_query($conexion, $sqlqueryAL) or die('Error: '.mysqli_error($conexion)."<BR>QueryAL: $sqlqueryAL");

   while($row = mysqli_fetch_array($resAL))
   {
   $id_alumno1 = $row["id_alumno1"];
   $nombre_alumno = $row["nombre_alumno"];
   $referencia = $row["referencia"];
   $beca = $row["beca"];
   $grado = $row["grado"];
   $sin_rec = $row["sin_rec"];
   $fam_n = $row["fam_n"];
   $fam = $row["fam"];
   $escolaridad = $row["escolaridad"];
   $escolaridad_letra = $row["escolaridad_letra"];
   }

   echo " <input type=\"hidden\" name=\"referencia\" value=\"".$referencia."\">";
   echo " <input type=\"hidden\" name=\"escolaridad_al\" value=\"".$escolaridad_al."\">";

//Para alumno nuevos, compruebo si ya pagaron inscripcion del ciclo escolar actual
$sqlqueryT1 = "SELECT
   $tablename6.id,
   $tablename6.insc as insc00,
   $tablename6.insc1 as insc01,
   $tablename6.insc2 as insc02,
   $tablename6.insc3 as insc03
   FROM $tablename6
   where
   $tablename6.referencia='".$referencia."' and
   $tablename6.ciclo_escolar='".$ciclo_escolarANA."'
   ";
   $resT1=mysqli_query($conexion, $sqlqueryT1) or die('Error: '.mysqli_error($conexion)."<BR>QueryT1: $sqlqueryT1");
   while($row = mysqli_fetch_array($resT1))
   {
    $id = $row["id"];
    $insc00 = $row["insc00"];
    $insc01 = $row["insc01"];
    $insc02 = $row["insc02"];
    $insc03 = $row["insc03"];
   }

$mes_hoy=date("m");

   $escolaridad1=$escolaridad;
   $mes_hoy=date("m") ;


   if($varCE==2)
   {
               if($escolaridad==3)
               {
                  if($grado==6)
                  {
                   $escolaridad=4;
                   $escolaridad_letra="Secundaria";
                   $grado=1;
                  }
                  elseif($grado>=1 and $grado<=5)
                  {
                   $escolaridad_letra="Primaria";
                   $grado=$grado + 1;
                  }
               }
               elseif($escolaridad==4)
               {
                  if($grado==3)
                  {

                   $escolaridad=7;
                   $escolaridad_letra="Preparatoria";
                   $grado=1;
                  }
                  elseif($grado>=1 and $grado<=2)
                  {
                   $escolaridad_letra="Secundaria";
                   $grado=$grado + 1;
                  }
               }
               elseif($escolaridad==2)
               {

                   $escolaridad=3;
                   $escolaridad_letra="Primaria";
                   $grado=1;
               }
               elseif($escolaridad==1)
               {
                   if($grado<=2)
                   {
                   $grado=$grado + 1;
                   }
                   elseif($grado==3)
                   {
                   $escolaridad=2;
                   $grado=1;
                   }
               }
               elseif($escolaridad==0)
               {
                   $escolaridad=1;
                   $grado=1;
               }
               elseif($escolaridad==7)
               {
                  $escolaridad=7;
                  $escolaridad_letra="Preparatoria";
                  $grado=$grado + 1;
               }
   }
   echo " <input type=\"hidden\" name=\"escolaridad\" value=\"".$escolaridad."\">";
   

   $sqlqueryT11 = "SELECT
   $tablename6.id,
   ($tablename6.insc +
   $tablename6.insc1 +
   $tablename6.insc2 +
   $tablename6.insc3 ) as insc_ant
   FROM $tablename6
   where
   $tablename6.referencia='".$referencia."'  
   group by $tablename6.id_alum
   ";
   $resT11=mysqli_query($conexion, $sqlqueryT11) or die('Error: '.mysqli_error($conexion)."<BR>QueryT11: $sqlqueryT11");
   while($row1 = mysqli_fetch_array($resT11))
   {
    $insc_ant = $row1["insc_ant"];
   }

    $sqlquery21 = "SELECT
    $tablenameC.id,
    $tablenameC.insc,
    $tablenameC.inscripcion,
    $tablenameC.inscripcion_desc,
    $tablenameC.fecha_limite_desc,
    $tablenameC.insc1 as insc11,
    $tablenameC.insc2 as insc22,
    $tablenameC.insc3 as insc33
    FROM $tablenameC
    where
    $tablenameC.escolaridad=".$escolaridad."
    ";
    $res21=mysqli_query($conexion, $sqlquery21) or die('Error: '.mysqli_error($conexion)."<BR>Query21: $sqlquery21");
    while($row = mysqli_fetch_array($res21))
    {
    $insc = $row["insc"];
    $inscripcion = $row["inscripcion"];
    $inscripcion_desc = $row["inscripcion_desc"];
    $fecha_limite_desc = $row["fecha_limite_desc"];
    $insc11 = $row["insc11"];
    $insc22 = $row["insc22"];
    $insc33 = $row["insc33"];
    }

   $hoy=date("Y-m-d");

   if($insc03>0)
   {
    $tipo_insc=3;
   } 
   elseif($insc02>0)
   {
    $tipo_insc=2;
   } 
   elseif($insc01>0)
   {
    $tipo_insc=1;
   } 

   if($insc00>0)
   {
    $tipo_insc=0;
   } 

   //si no hay pago es nada 

   if($tipo_insc==0)  //Inscripción total
   {
    $mes_letra="No hay Pago de Reinscripción";
   }
   elseif($tipo_insc==0)  //Inscripción total
   {
       if($insc_ant>0)
       {
           $sqlqueryT111 = "SELECT
           $tablename6.id,
           $tablename6.insc,
           $tablename6.insc1,
           $tablename6.insc2,
           $tablename6.insc3
           FROM $tablename6
           where
           $tablename6.referencia='".$referencia."' and
           $tablename6.ciclo_escolar='$ciclo_escolarANA'
           ";
           $resT111=mysqli_query($conexion, $sqlqueryT111) or die('Error: '.mysqli_error($conexion)."<BR>QueryT111: $sqlqueryT111");
           while($row11 = mysqli_fetch_array($resT111))
           {
            $inscTOTAL = $row11["insc"];
            $inscTOTAL1 = $row11["insc1"];
            $inscTOTAL2 = $row11["insc2"];
            $inscTOTAL3 = $row11["insc3"];
           }

            if($inscTOTAL==0 or $inscTOTAL=="")
            {
              $mes_letra="Pago de Reinscripción Completa";
                 if($fecha_limite_desc>=$hoy)
                 {
                    $cuota1=$inscripcion_desc;
                    $cuota=$inscripcion_desc;
                 }
                 else
                 {
                    $cuota1=$inscripcion;
                    $cuota=$inscripcion;
                 }
             }
             else
             {
                $mes_letra="Ya está completo el pago de isncripción";
                $cuota1=0.00;
                $cuota=0.00;
             }

             if($inscTOTAL1>0 and $inscTOTAL2>0 and $inscTOTAL3>0)
             {
                $mes_letra="Ya est� completo el pago de isncripción";
                $cuota1=0.00;
                $cuota=0.00;
             }

       }
       else
       {
             $mes_letra="Pago de Reinscripción Total";
             $cuota=$insc;
       }
       echo " <input type=\"hidden\" name=\"tipo_p\" value=\"12\">";
   }
   elseif($tipo_insc>=1)  //Inscripción parcial
   {
          $sqlqueryT111 = "SELECT
          $tablename6.id,
          $tablename6.insc,
          $tablename6.insc1,
          $tablename6.insc2,
          $tablename6.insc3
          FROM $tablename6
          where
          $tablename6.referencia='".$referencia."' and
          $tablename6.ciclo_escolar='$ciclo_escolarANA'
          ";
          $resT111=mysqli_query($conexion, $sqlqueryT111) or die('Error: '.mysqli_error($conexion)."<BR>QueryT111: $sqlqueryT111");
          while($row11 = mysqli_fetch_array($resT111))
          {
           $inscTOTAL = $row11["insc"];
           $insc1 = $row11["insc1"];
           $insc2 = $row11["insc2"];
           $insc3 = $row11["insc3"];
          }

          if($insc1>0)
          {
           $inscrip=1;
          }

          if($insc2>0)
          {
           $inscrip=2;
          }

          if($insc3>0)
          {
           $inscrip=3;
          }

          function porcentaje($cantidad,$porciento,$decimales){
          return ($cantidad*$porciento/100);
          }

             if($inscTOTAL==0 or $inscTOTAL=="")
             {
                      if($inscrip=="")
                      {
                          $mes_letra="Primer pago de Reinscripción";
                          $recargos_letra="Recargos Primer pago de Reinscripción";
                          $cuota=$insc11;
                         // echo "mes hoy $mes_hoy<br>";
                          $meses1 = $mes_hoy - 3;  //marzo
                         //  echo "meses1 $meses1<br>";
                          if($meses1>0) {
                            $cuota1=$insc11;
                            $incremento = $meses1 * 5;
                          //   echo "incremento --- $incremento<br>";
                            $porciento =  porcentaje($cuota1,$incremento,2);
                           //  echo "el $incremento por ciento de $cuota1 es ".$porciento.", con dos decimales<br>";
                            $cuota = $cuota1 + $porciento;
                           //  echo "Cuota $cuota<br>";
                          }
                          echo " <input type=\"hidden\" name=\"tipo_p\" value=\"13\">";
                      }
                      elseif($inscrip==1)
                      {
                      $mes_letra="Segundo pago de Reinscripción";
                      $recargos_letra="Recargos Segundo pago de Reinscripción";
                            $meses1 = $mes_hoy - 4;  //abril

                            $cuota1=$insc22;
                            if($meses1>0) {
                            $incremento = $meses1 * 5;
                            $porciento =  porcentaje($cuota1,$incremento,2);
                            }
                            $cuota=$cuota1 + $porciento;

                            echo " <input type=\"hidden\" name=\"tipo_p\" value=\"14\">";
                      }
                      elseif($inscrip==2)
                      {
                      $mes_letra="Tercer pago de Reinscripción";
                      $recargos_letra="Recargos Tercer pago de Reinscripción";
                            $meses1 = $mes_hoy - 5;  //mayo

                            $cuota1=$insc33;
                            if($meses1>0) {
                            $incremento = $meses1 * 5;
                            $porciento =  porcentaje($cuota1,$incremento,2);
                            }
                            $cuota=$cuota1 + $porciento;

                            echo " <input type=\"hidden\" name=\"tipo_p\" value=\"15\">";
                      }
                      elseif($inscrip==3)
                      {
                      $mes_letra="Ya se tienen tres pagos registrados";
                      $cuota=0.00;
                      }
              }
              elseif($inscTOTAL>0)
             {
                 $mes_letra="El pago de la inscripción está completo";
                 $cuota=0.00;
             }
   }
   
   //echo "llego hasta aqui --------------------- $escolaridad --- $grado - $escolaridadl";



echo " <input type=\"hidden\" name=\"mes\" value=\"".$mes."\">";

echo "($id_alumno1) NOMBRE DEL ALUMNO: $nombre_alumno REFERENCIA: $referencia NIVEL: $escolaridad_letra  $grado  <br>";

//pago inscripcion parcial total
$cuotaA=$cuota;
$cuota=number_format($cuota, 2);
if($tipo_insc==1)
{
echo "Importe total a pagar <b><font color=crimson>$cuota</font></b>";
}
elseif($tipo_insc==2)
{
echo "Importe a pagar <b><font color=crimson>$cuota</font></b>";
$cuota1=$cuota;
}

echo "<table width= 100% border=0 align=left>";
if($tipo_p<=5)
{
echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
echo "   <td width=30% align=right class=texto>";

echo "<i><b>$mes_letra </b></i>";

if($leyenda!="")
{
echo "<i><b>, $leyenda</b></i>";
}

echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"text\" name=\"cuota\" value=\"$cuotaA\" size=\"15\" maxlength=\"15\"> ";
echo "   </td>";
echo "   </tr>" ;

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "   <td width=30% align=right class=texto>";
     echo "Reinscripción / Inscripción";
     echo "   </td>";
     echo "   <td width=70% align=left>";
     if($insc_ant==0)
     {
     echo "<input type=\"radio\" name=\"inscripcion\" value=\"1\">Re-inscripción";
     echo "<input type=\"radio\" name=\"inscripcion\" value=\"2\" checked>Inscripción";
     }
     elseif($insc_ant>0){
     echo "<input type=\"radio\" name=\"inscripcion\" value=\"1\" checked>Re-inscripción";
     echo "<input type=\"radio\" name=\"inscripcion\" value=\"2\">Inscripción";
     }
     echo "   </td>";
     echo "   </tr>" ;

     echo " <input type=\"hidden\" name=\"paso\" value=\"162\">";

     echo "<tr> ";
     echo "<td align=center colspan=2> ";
     echo " <input type=\"submit\" name=\"Siguiente\" value=\"Presione para Registrar\" title=\"Presione para Registrar \">";
     echo "</td> ";
     echo "</tr>\n";

     echo "   </table>";
}
elseif($tipo_p==6)
{
     echo "<tr> ";
     echo "<td align=center colspan=2> ";
     echo " Este alumno ya tiene registrado el pago de Inscripción completo, use por favor el Menú Superior.";
     echo "</td> ";
     echo "</tr>\n";
     echo "   </table>";
}
}
elseif($paso==17)//REGISTRO Y EDICION DE DATOS ALUMNOS
{
echo "<div id=\"lista\" style=\"position:absolute; top: 130px; z_index:-1;\">";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";

echo "Datos Requeridos <font color=crimson>*</font>";
if ($editar==2)
{
//echo "entro";
$sqlquery = "SELECT
   $tablenameA.id,
   $tablenameA.nombre,
   $tablenameA.apellido_pat,
   $tablenameA.apellido_mat,
   $tablenameA.alta,
   $tablenameA.referencia,
   $tablenameA.escolaridad as escolaridad1,
   $tablenameA.grado as grado1,
   $tablenameA.grupo,
   $tablenameA.curp,
   $tablenameA.beca,
   $tablenameA.otros_c,
   $tablenameA.fam,
   $tablenameA.cuota_esp1,
   $tablenameA.cuota_esp2,
   $tablenameA.sin_rec,
   $tablenameA.fecha_nac,
   $tablenameA.correo_e_p,
   $tablenameA.correo_e_m,
   $tablenameA.nombre_padre,
   $tablenameA.nombre_madre,
   $tablenameG.grado as grado1a,
   $tablenameE.escolaridad as escolaridad1a
   FROM $tablenameA
   left join $tablenameG on $tablenameA.grado=$tablenameG.id
   left join $tablenameE on $tablenameA.escolaridad=$tablenameE.id
   WHERE
   $tablenameA.id=$id_a
   ";

   $result=mysqli_query($conexion, $sqlquery) or die('Error: '.mysqli_error($conexion)."<BR>Query: $sqlquery");
   while($row1 = mysqli_fetch_array($result))
   {
   $id = $row1["id"];
   $nombre = $row1["nombre"];
   $apellido_pat = $row1["apellido_pat"];
   $apellido_mat = $row1["apellido_mat"];
   $alta = $row1["alta"];
   $referencia = $row1["referencia"];
   $escolaridad1 = $row1["escolaridad1"];
   $escolaridad1a = $row1["escolaridad1a"]; 
   $grado1 = $row1["grado1"];
   $grupo = $row1["grupo"];
   $curp = $row1["curp"];
   $beca = $row1["beca"];
   $otros_c = $row1["otros_c"];

   $fam = $row1["fam"];
   $cuota_esp1 = $row1["cuota_esp1"];
   $cuota_esp2 = $row1["cuota_esp2"];
   $sin_rec = $row1["sin_rec"];
   $grado1a = $row1["grado1a"];
   
   $nombre_madre = $row1["nombre_madre"];
   $nombre_padre = $row1["nombre_padre"];
   $correo_e_p = $row1["correo_e_p"];
   $correo_e_m = $row1["correo_e_m"];
   $fecha_nac = $row1["fecha_nac"];
   }
}      
//$nombre=utf8_decode($nombre);
//$apellido_pat=utf8_decode($apellido_pat);
//$apellido_mat=utf8_decode($apellido_mat);
echo "<table width= 100% border=0 align=left id=tabla1>";
echo "<tr> ";
echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "Nombre <font color=crimson>*</font>";
echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"text\" name=\"nombre\" value=\"$nombre\" size=\"30\" maxlength=\"30\" placeholder=\"Nombre del alumno\" style=\"text-transform:uppercase;\" onkeyup=\"javascript:this.value=this.value.toUpperCase();\" Required> ";
echo "   </td>";
echo "   </tr>" ;
//$nombre=utf8_decode($nombre);
echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "Apellido Paterno <font color=crimson>*</font>";
echo "   </td>";
echo "   <td width=70% align=left>";
//$apellido_pat=utf8_decode($apellido_pat);
echo "    <input type=\"text\" name=\"apellido_pat\" value=\"$apellido_pat\" size=\"30\" maxlength=\"30\" placeholder=\"Apellido Paterno del alumno\" style=\"text-transform:uppercase;\" onkeyup=\"javascript:this.value=this.value.toUpperCase();\" Required> ";
echo "   </td>";
echo "   </tr>" ;
echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "Apellido Materno <font color=crimson>*</font>";
echo "   </td>";
echo "   <td width=70% align=left>";
//$apellido_mat=utf8_decode($apellido_mat);
echo "    <input type=\"text\" name=\"apellido_mat\" value=\"$apellido_mat\" size=\"30\" maxlength=\"30\" placeholder=\"Apellido Materno del alumno\" style=\"text-transform:uppercase;\" onkeyup=\"javascript:this.value=this.value.toUpperCase();\" Required> ";
echo "   </td>";
echo "   </tr>" ;
echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "Referencia <font color=crimson>*</font>";
echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"text\" name=\"referencia\" value=\"$referencia\" size=\"20\" maxlength=\"20\" placeholder=\"Referencia del Alumnos\" style=\"text-transform:uppercase;\" onkeyup=\"javascript:this.value=this.value.toUpperCase();\" Required> ";
echo "   </td>";
echo "   </tr>" ;
echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "CURP";
echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"text\" name=\"curp\" value=\"$curp\" size=\"20\" maxlength=\"20\" placeholder=\"CURP del Alumnos\" style=\"text-transform:uppercase;\" onkeyup=\"javascript:this.value=this.value.toUpperCase();\"> ";
echo "   </td>";
echo "   </tr>" ;


                               $sqlqueryE = "SELECT
                               $tablenameE.id,
                               $tablenameE.escolaridad
                               FROM $tablenameE
                               where
                               $tablenameE.activo=0
                               ";
                               $queryresultE=mysqli_query($conexion, $sqlqueryE) or die('Error: '.mysqli_error($conexion)."<BR>QueryE: $sqlqueryE");
                               echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
                               echo "<td td width=30% align=right class=texto1>";
                               echo "<div align=right>Seleccione la escolaridad: <font color=crimson>*</font></div>";
                               echo "</td>\n";
                               echo "<td td width=70%>";
                               echo "         <select name=\"escolaridad\" Required>" ;
                               echo "         <option value=$escolaridad1>$escolaridad1a </option>";
                               while ($rowG=mysqli_fetch_array($queryresultE))

                               {
                               echo "         <option value=\"".$rowG["id"]."\">" . $rowG["escolaridad"] . "</option>";
                               }
                               echo "</td>\n";
                               echo "</tr>\n";


                               $sqlqueryG = "SELECT
                               $tablenameG.id,
                               $tablenameG.grado
                               FROM $tablenameG
                               ";
                               $queryresultG=mysqli_query($conexion, $sqlqueryG) or die('Error: '.mysqli_error($conexion)."<BR>QueryG: $sqlqueryG");
                               echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
                               echo "<td td width=30% align=right class=texto1 >";
                               echo "<div align=right>Seleccione el Grado: <font color=crimson>*</font></div>";
                               echo "</td>\n";
                               echo "<td td width=70%>";
                               echo "         <select name=\"grado\" Required> " ;
                               echo "         <option value=$grado1>$grado1a</option>";
                               while ($rowG=mysqli_fetch_array($queryresultG))

                               {
                               echo "         <option value=\"".$rowG["id"]."\">" . $rowG["grado"] . "</option>";
                               }
                               echo "</td>\n";
                               echo "</tr>\n";

             echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
                  echo "<td width=30% align=right class=texto1>";
                      echo "<div align=right>Seleccione el Grupo:</div>";
                  echo "</td>";
                  echo "<td width=70% align=left>";
                      echo "<select name=grupo class=\"inputglobal\" >";
                               if ($grupo==1)
                               {
                               echo "<option value='00'>";
                               echo "<option value='1' selected>A";
                               echo "<option value='2'>B";
                               echo "<option value='3'>C";
                               }
                               elseif ($grupo==2)
                               {
                               echo "<option value='00'>";
                               echo "<option value='1'>A";
                               echo "<option value='2' selected>B";
                               echo "<option value='3'>C";
                               }
                               elseif ($grupo==3)
                               {
                               echo "<option value='00'>";
                               echo "<option value='1'>A";
                               echo "<option value='2'>B";
                               echo "<option value='3' selected>C";
                               }
                               else
                               {
                               echo "<option value='00'>";
                               echo "<option value='1'>A";
                               echo "<option value='2'>B";
                               echo "<option value='3'>C";
                               }
                      echo "</select>";
                  echo "</td>";
             echo "</tr>";


echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "Beca";
echo "   </td>";

echo "   <td width=70% align=left>";
if($id_cap==1)
{
echo "    <input type=\"text\" name=\"beca\" value=\"$beca\" size=\"11\" maxlength=\"11\" placeholder=\"Anote el porcentaje de beca solo anote números\"> ";
}
else
{
echo "    <input type=\"text\" name=\"beca\" value=\"$beca\" size=\"11\" maxlength=\"11\" placeholder=\"Anote el porcentaje de beca solo anote números\" disabled> ";
}

echo "   </td>";
echo "   </tr>" ;
echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "PAP";
echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"text\" name=\"otros_c\" value=\"$otros_c\" size=\"11\" placeholder=\"Anote el importe de los cagos extras\"> ";
echo "   </td>";
echo "   </tr>" ;

                  echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
                  echo "<td width=30% align=right class=texto1>";
                  echo "<div align=right>Seleccione si Tiene 3 Hermanos o más en el Colegio:</div>";
                  echo "</td>";
                  echo "<td width=70% align=left>";
                      echo "<select name=fam class=\"inputglobal\" tooltipText=\"Si el alumno seleccionado tiene tres o mas hermanos, seleccione si es el mas pequeño y se le asigna el descuento Mas pequeño(a), si el alumno no es el mas pequeño pero está en esta condición seleccione Mas grande\">";
                               if ($fam==0)
                               {
                               echo "<option value='00'>";
                               echo "<option value='1'>Primero o Segundo";
                               echo "<option value='3'>Tercero";
                               echo "<option value='4'>Cuarto";
                               }
                               elseif($fam==1)
                               {
                               echo "<option value='00'>";
                               echo "<option value='1' selected>Primero o Segundo";
                               echo "<option value='3'>Tercero";
                               echo "<option value='4'>Cuarto";
                               }
                               elseif($fam==3)
                               {
                               echo "<option value='00'>";
                               echo "<option value='1'>Primero o Segundo";
                               echo "<option value='3' selected>Tercero";
                               echo "<option value='4'>Cuarto";
                               }
                               elseif($fam==4)
                               {
                               echo "<option value='00'>";
                               echo "<option value='1'>Primero o Segundo";
                               echo "<option value='3'>Tercero";
                               echo "<option value='4' selected>Cuarto";
                               }
                      echo "</select>";
                  echo "</td>";
                  echo "</tr>";

echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
echo "   <td width=30% align=right class=texto1>";
echo "Sin Recargos (Marcar como SI cuando sea FAMILIAR)";
echo "   </td>";
echo "   <td width=60% align=left>";
if ($sin_rec==0)
{
echo "<input type=\"radio\" name=\"sin_rec\" value=\"1\">SI";
echo "<input type=\"radio\" name=\"sin_rec\" value=\"0\" checked>NO";
}
elseif ($sin_rec==1)
{
echo "<input type=\"radio\" name=\"sin_rec\" value=\"1\" checked>SI";
echo "<input type=\"radio\" name=\"sin_rec\" value=\"0\" >NO";
}

if($editar==1)
{
         $ako=date("Y");
         $akomas=$ako + 1;
         $akomenos=$ako - 1;

         $ciclo_escolarANA="$akomenos-$ako";
         $ciclo_escolarN="$ako-$akomas";
echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
echo "   <td width=30% align=right class=texto1>";
echo "Ciclo escolar en el que inicia:";
echo "   </td>";
echo "   <td width=60% align=left>";
if ($ciclo_e==0)
{
echo "<input type=\"radio\" name=\"ciclo_e\" value=\"$ciclo_escolarANA\" checked>$ciclo_escolarANA";
echo "<input type=\"radio\" name=\"ciclo_e\" value=\"$ciclo_escolarN\" >$ciclo_escolarN";
}
}

echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "Nombre de la madre <font color=crimson>*</font>";
echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"text\" name=\"nombre_madre\" value=\"$nombre_madre\" size=\"50\" maxlength=\"59\" placeholder=\"Nombre de la Madre\"  Required> ";
echo "   </td>";
echo "   </tr>" ;

echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "Correo electrónco de la madre <font color=crimson>*</font>";
echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"email\" name=\"correo_e_m\" value=\"$correo_e_m\" size=\"50\" maxlength=\"99\" placeholder=\"Correo Electrónico de la Madre\"  Required> ";
echo "   </td>";
echo "   </tr>" ;

echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "Nombre del padre <font color=crimson>*</font>";
echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"text\" name=\"nombre_padre\" value=\"$nombre_padre\" size=\"50\" maxlength=\"59\" placeholder=\"Nombre del Padre\"  Required> ";
echo "   </td>";
echo "   </tr>" ;

echo "   <tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\">";
echo "   <td width=30% align=right class=texto1>";
echo "Correo electrónco del padre <font color=crimson>*</font>";
echo "   </td>";
echo "   <td width=70% align=left>";
echo "    <input type=\"email\" name=\"correo_e_p\" value=\"$correo_e_p\" size=\"50\" maxlength=\"99\" placeholder=\"Correo electrónico del Padre\"  Required> ";
echo "   </td>";
echo "   </tr>" ;



echo " <input type=\"hidden\" name=\"paso\" value=\"170\">";
echo "   </tr>" ;
     echo "<tr> ";
     echo "<td> ";
     echo "<p>&nbsp;</p>";
     echo "</td> ";
     echo "<td> ";
     echo " &nbsp;";
     echo "</td> ";
     echo "</tr>\n";
     echo "<tr> ";
     echo "<td align=center colspan=2> ";
     echo " <input type=\"submit\" name=\"Siguiente\" value=\"Presione para Guardar la información\" title=\"Presione para Guardar la información\">";
     echo "</td> ";
     echo "</tr>\n";

echo "   </table>";
echo "</div>";
}
elseif($paso==18)//DOCUMENTACION
{
  echo "<div id=\"lista\" style=\"position:absolute; top: 130px; z_index:-1;\">";  
  echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&editar=0&&grado=$grado&&grupo=$grupo&&escolaridad=$escolaridad&&ingles=$ingles&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";
  
  $sqlqueryA = "SELECT
  upper(concat($tablenameA.apellido_pat, ' ', $tablenameA.apellido_mat, ' ' , $tablenameA.nombre)) as nombre_alumno
  FROM $tablenameA
  where
  $tablenameA.id=".$id_a."
  ";
  $queryresultA=mysqli_query($conexion, $sqlqueryA) or die('Error: '.mysqli_error($conexion)."<BR>QueryA: $sqlqueryA");
  while($row = mysqli_fetch_array($queryresultA))
  {
  $nombre_alumno = $row["nombre_alumno"];
  }

  $sqlqueryDO = "SELECT
   $tablenameDO.id,
   $tablenameDO.contrato,
   $tablenameDO.reglamento,
   $tablenameDO.documentacion,
   $tablenameDO.aut_taller_sex,
   $tablenameDO.aut_imagen_video,
   $tablenameDO.aut_transporte_hospital,
   $tablenameDO.aut_google
   FROM $tablenameDO
   where 
   $tablenameDO.id_alumno=$id_a and
   $tablenameDO.ciclo_escolar='$ciclo_escolarANA'
   ";
   $resDO=mysqli_query($conexion, $sqlqueryDO) or die('Error: '.mysqli_error($conexion)."<BR>QueryDO: $sqlqueryDO");
    while($row = mysqli_fetch_array($resDO))
    {
    $contrato = utf8_decode($row["contrato"]);
    $reglamento = utf8_decode($row["reglamento"]);
    $documentacion = utf8_decode($row["documentacion"]);

    $aut_taller_sex = utf8_decode($row["aut_taller_sex"]);
    $aut_imagen_video = utf8_decode($row["aut_imagen_video"]);
    $aut_transporte_hospital = utf8_decode($row["aut_transporte_hospital"]);
    $aut_google = utf8_decode($row["aut_google"]);
    }



  echo "NOMBRE DEL ALUMNO: $nombre_alumno<br>";

  echo "<table width= 100% border=0 align=left id=tabla1>";
    echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
    echo "   <td width=30% align=right class=texto1>";
    echo "Documentación";
    echo "   </td>";
    echo "   <td width=60% align=left>";
    if($documentacion==1)
    {
      echo "<input type=\"radio\" name=\"doctos\" value=\"1\" checked>SI";
    }
    else{
      echo "<input type=\"radio\" name=\"doctos\" value=\"1\">NO";
    }
    echo "   </td>";
    echo "</tr>";

    echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
    echo "   <td width=30% align=right class=texto1>";
    echo "Contrato";
    echo "   </td>";
    echo "   <td width=60% align=left>";
    if($contrato==1)
    {
      echo "<input type=\"radio\" name=\"contrato\" value=\"1\" checked>SI";
    }
    else{
      echo "<input type=\"radio\" name=\"contrato\" value=\"1\">NO";
    }
    echo "   </td>";
    echo "</tr>";

    echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
    echo "   <td width=30% align=right class=texto1>";
    echo "Reglamento";
    echo "   </td>";
    echo "   <td width=60% align=left>";
    if($reglamento==1)
    {
      echo "<input type=\"radio\" name=\"reglamento\" value=\"1\" checked>SI";
    }
    else{
      echo "<input type=\"radio\" name=\"reglamento\" value=\"1\">NO";
    }
    echo "   </td>";
    echo "</tr>";

    echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
echo "   <td width=30% align=right class=texto1>";
echo "Autorización Taller de Sexualidad";
echo "   </td>";
echo "   <td width=60% align=left>";
if($aut_taller_sex==1)
{
  echo "<input type=\"radio\" name=\"aut_taller_sex\" value=\"1\" checked>Autorizado";
  echo "<input type=\"radio\" name=\"aut_taller_sex\" value=\"0\" >NO Autorizado";
}
else{
  echo "<input type=\"radio\" name=\"aut_taller_sex\" value=\"1\">Autorizado";
  echo "<input type=\"radio\" name=\"aut_taller_sex\" value=\"0\"checked>NO Autorizado";
}
echo "   </td>";
echo "</tr>";

echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
echo "   <td width=30% align=right class=texto1>";
echo "Autorización Imagen y Video";
echo "   </td>";
echo "   <td width=60% align=left>";
if($aut_imagen_video==1)
{
  echo "<input type=\"radio\" name=\"aut_imagen_video\" value=\"1\" checked>Autorizado";
  echo "<input type=\"radio\" name=\"aut_imagen_video\" value=\"0\" >NO Autorizado";
}
else{
  echo "<input type=\"radio\" name=\"aut_imagen_video\" value=\"1\">Autorizado";
  echo "<input type=\"radio\" name=\"aut_imagen_video\" value=\"0\"checked>NO Autorizado";
}
echo "   </td>";
echo "</tr>";


echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
echo "   <td width=30% align=right class=texto1>";
echo "Autorización Transporte al Hospital";
echo "   </td>";
echo "   <td width=60% align=left>";
if($aut_transporte_hospital==1)
{
  echo "<input type=\"radio\" name=\"aut_transporte_hospital\" value=\"1\" checked>Autorizado";
  echo "<input type=\"radio\" name=\"aut_transporte_hospital\" value=\"0\" >NO Autorizado";
}
else{
  echo "<input type=\"radio\" name=\"aut_transporte_hospital\" value=\"1\">Autorizado";
  echo "<input type=\"radio\" name=\"aut_transporte_hospital\" value=\"0\"checked>NO Autorizado";
}
echo "   </td>";
echo "</tr>";


echo "<tr onMouseOver=\"this.style.backgroundColor='#EBEBEB'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
echo "   <td width=30% align=right class=texto1>";
echo "Autorización Google";
echo "   </td>";
echo "   <td width=60% align=left>";
if($aut_google==1)
{
  echo "<input type=\"radio\" name=\"aut_google\" value=\"1\" checked>Autorizado";
  echo "<input type=\"radio\" name=\"aut_google\" value=\"0\" >NO Autorizado";
}
else{
  echo "<input type=\"radio\" name=\"aut_google\" value=\"1\">Autorizado";
  echo "<input type=\"radio\" name=\"aut_google\" value=\"0\"checked>NO Autorizado";
}

echo "   </td>";
echo "</tr>";


    echo " <input type=\"hidden\" name=\"paso\" value=\"180\">";
    echo "   </tr>" ;
     echo "<tr> ";
     echo "<td> ";
     echo "<p>&nbsp;</p>";
     echo "</td> ";
     echo "<td> ";
     echo " &nbsp;";
     echo "</td> ";
     echo "</tr>\n";
     echo "<tr> ";
     echo "<td align=center colspan=2> ";
     echo " <input type=\"submit\" name=\"Siguiente\" value=\"Presione para Guardar la información\" title=\"Presione para Guardar la información\">";
     echo "</td> ";
     echo "</tr>\n";
  echo "</table>";
echo "</div>";  
}
elseif($paso==19)
{

    $sqlqueryEC1 = "SELECT
        $tablenameECC.id as id_ec,
        $tablenameECC.cuenta,
        $tablenameECC.cuenta as cuentaL,
        $tablenameECC.fecha,
        $tablenameECC.hora,
        $tablenameECC.sucursal,
        $tablenameECC.descripcion,
        $tablenameECC.importe,
        $tablenameECC.abono,
        $tablenameECC.saldo,
        $tablenameECC.referencia,
        $tablenameECC.concepto,
        $tablenameECC.fecha1,
        $tablenameECC.descripcion1,
        $tablenameECC.id_rd,
        $tablenameECC.id_rd1,
        $tablenameECC.id_rd1,
        $tablenameECC.cuenta1
        FROM $tablenameECC
        where
        ($tablenameECC.cuenta like '%92001382342%' or $tablenameECC.cuenta like '%65503362164%' or $tablenameECC.cuenta like '%92001413110%' or $tablenameECC.cuenta like'%65504923257%'  or $tablenameECC.cuenta like'%036180500230%' OR $tablenameECC.cuenta like '%BBVAJUV%' OR $tablenameECC.cuenta like '%BBVASOC%' OR $tablenameECC.cuenta like '%036180500255%') and
        $tablenameECC.id_rd=0 and
        $tablenameECC.abono>0 and
        $tablenameECC.id>4675 
        order by
        $tablenameECC.id
        ";

       $queryresultEC1=mysqli_query($conexion, $sqlqueryEC1) or die('Error: '.mysqli_error($conexion)."<BR>QueryEC1: $sqlqueryEC1");
  
  echo "<div id=\"lista\" style=\"position:absolute; top: 100px; z_index:-1;\">";
  //echo "<div id=\"demo\"> ";
     echo "<font face=Calibri>";
     echo "<table width= 100% border=0 align=left id=tabla1>";
     {
     echo "<tr> ";
     echo "<td class=alertHd> <b>";
     echo " Id:";
     echo "</b></td> ";
     echo "<td class=alertHd> <b>";
     echo " Cuenta:";
     echo "</b></td> ";
     echo "<td class=alertHd> <b>";
     echo " Fecha:";
     echo "</b></td> ";
     echo "<td class=alertHd> <b>";
     echo " Descripción:";
     echo "</b></td> ";
     echo "<td class=alertHd> <b>";
     echo " Cargo:";
     echo "</b></td> ";
     echo "<td class=alertHd> <b>";
     echo " Abono:";
     echo "</b></td> ";
     echo "<td class=alertHd> <b>";
     echo " Referencia:";
     echo "</b></td> ";
     echo "<td class=alertHd> <b>";
     echo " ";
     echo "</b></td> ";
     echo "<td class=alertHd> <b>";
     echo " ";
     echo "</b></td> ";
     echo "</tr> ";
     }
     $lista_colores=array('#EBEBEB','#fffffd');
     $num_colores=2;
     $indice=0;
   while (@$row=mysqli_fetch_array($queryresultEC1))
     {
     $color=$lista_colores[$indice % $num_colores]; 
     $indice++;
     echo "<tr bgcolor=$color onMouseOver=\"this.style.backgroundColor='#808080'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td align=left class=alertBod> ";
     echo $row["id_ec"];
     echo "</td> ";
     echo "<td align=left class=alertBod> ";
     echo $row["cuentaL"];
     echo "</td> ";
     echo "<td class=alertBod> ";
     echo $row["fecha"];
     echo "</td\n> ";
     echo "<td class=alertBod> ";
     echo $row["descripcion"];
     echo "</td\n> ";
     echo "<td class=alertBod> ";
     echo $row["importe"];
     echo "</td\n> ";
     echo "<td class=alertBod align=right> ";
     echo $row["abono"];
     echo "</td\n> ";
     echo "<td class=alertBod> ";
     echo $row["concepto"];
     echo "</td\n> ";
     if($row["id_rd"]==0)
     {
     echo "<td> ";
     echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&id_ec=".$row["id_ec"]."&&paso=0&&importe_ec=".$row["importe"]."&&abono_ec=".$row["abono"]."&&registros=1&&cuenta1=".$row["cuenta1"]."&&fecha_trans=".$row["fecha"]."\" target=\"_self\" class=\"menulinks\" title=\"Para hacer un solo registro por esta cantidad\">Un Registro</a><br> ";
     echo "</td>";
     echo "<td> ";
     echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&id_ec=".$row["id_ec"]."&&paso=0&&importe_ec=".$row["importe"]."&&abono_ec=".$row["abono"]."&&registros=2&&cuenta1=".$row["cuenta1"]."&&fecha_trans=".$row["fecha"]."\" target=\"_self\" class=\"menulinks\" title=\"Para hacer mas de un registro por esta cantidad\">Mas Registros</a><br> ";
     echo "</td>";
     
     echo "<td> ";
     echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=$id_cap&&id_a=10000&&paso=9.1&&tipo_reg=2&&cuenta=18&&forma_p=4&&pago_en=2&&referecncia='AAAAAA000'&&id_ec=$id_ec&&importe=".$row["importe"]." \" target=\"_self\"  title=\"Para registrar pagos NO identificados presione aqui\"> NO IDENTIFICADOS JUVENTUD</a>  ";
     echo "</td>";
     echo "<td> ";
     echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=$id_cap&&id_a=10000&&paso=9.1&&tipo_reg=2&&cuenta=19&&forma_p=4&&pago_en=2&&referecncia='AAAAAA000'&&id_ec=$id_ec&&importe=".$row["importe"]." \" target=\"_self\"  title=\"Para registrar pagos NO identificados presione aqui\"> NO IDENTIFICADOS SOCIEDAD</a>  ";
     echo "</td>";
     }
     else
     {
     echo "<td> ";
     echo "Conciliado<br> ";
     echo "</td>";
     }
     echo "</tr\n>";
     }
     echo "</table>";
     echo "</font>";
  echo "</div>";   
}  
elseif($paso==21)//REGISTRO PAP
{
echo "<div id=\"lista\" style=\"position:absolute; top: 130px; z_index:-1;\">";
echo "<a href=\"7E_cobro_otras_cuotas_codigo.php?id_cap=".$id_cap."&&paso=0&&id_negocio=$id_negocio&&id_personal=$id_personal&&ciclo_escolarANA=$ciclo_escolarANA&&ceant=$ceant\" target=\"_self\" title=\"Para regresar a la lista presione aqui\" id=\"id_p14\">REGRESAR</a><br> ";

     $sqlqueryPAP = "SELECT
     $tablenamePAP.id as id_pap,
     $tablenamePAP.inicio,
     $tablenamePAP.fin,
     $tablenamePAP.monto
     FROM $tablenamePAP
     where
     $tablenamePAP.id_alumno=$id_a and
     $tablenamePAP.ciclo_escolar='$ciclo_escolarANA'
     ";
     $queryresultPAP=mysqli_query($conexion, $sqlqueryPAP) or die('Error: '.mysqli_error($conexion)."<BR>QueryPAP: $sqlqueryPAP");
     while($row1 = mysqli_fetch_array($queryresultPAP))
     {
     $id_pap = $row1["id_pap"];
     $inicio = $row1["inicio"];
     $fin = $row1["fin"];
     $monto = $row1["monto"];
     }
     
     if($id_pap>0)
     {
          $sqlquery11 = "SELECT
               $tablename3.id as id_me,
               $tablename3.mes_escolar as mes_escolarp,
               $tablename3.mes as mesp
               FROM $tablename3
               where
               $tablename3.mes_escolar=$inicio
               ";
               $queryresult11=mysqli_query($conexion, $sqlquery11) or die('Error: '.mysqli_error($conexion)."<BR>Query11 $sqlquery11");
               while($row1 = mysqli_fetch_array($queryresult11))
               {
               $mes_escolarp = $row1["mes_escolarp"];
               $mesp = $row1["mesp"];
               }
               
         echo " <input type=\"hidden\" name=\"ingreso\" value=\"2\">";
     }

     echo "<table data-role=\"table\" id=\"table-custom-2\" data-mode=\"reflow\" class=\"ui-body-d ui-shadow table-stripe ui-responsive\" data-column-btn-theme=\"b\" data-column-btn-text=\"Ver Columnas...\" data-column-popup-theme=\"a\">";  //

     echo "<tr> ";
          echo "<th colspan=2> ";
          echo "<div align=\"justify\">INSTRUCCIONES: Anote el Importe a pagar por PAP, seleccione el mes en que comienza en el Programa, si va a Cancelar seleccione el mes en que se cancela <b>\"PRESIONE PARA CONTINUAR\". </b>";
          echo "</th> ";
     echo "</tr> ";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#c0c0c0'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td width=40% class=texto> ";
     echo "<div align=\"right\">Anote el MMonto a pagar por PAP:</div>";
     echo "</td> ";
     echo "<td width=60%> ";
     echo " <input type=\"text\" name=\"monto\" value=\"$monto\" size=\"15\" maxlength=\"15\" style=\"text-align:left\" placeholder=\"Anote el monto\" required>";
     echo "</td> ";
     echo "</tr> ";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     $sqlquery1 = "SELECT
               $tablename3.id as id_me,
               $tablename3.mes_escolar,
               $tablename3.mes
               FROM $tablename3
               ";
               $queryresult1=mysqli_query($conexion, $sqlquery1) or die('Error: '.mysqli_error($conexion)."<BR>Query1 $sqlquery1");

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td td width=20% align=right class=texto>";
     echo "<div align=right>Seleccione el mes de inicio al programa:</div>";
     echo "</td>\n";
     echo "<td td width=30%>";
     echo "         <select name=\"pap_inicio\" required>" ;
     echo "         <option value=$mes_escolarp>$mesp</option>";
     while ($row=mysqli_fetch_array($queryresult1))
     {
     echo "         <option value=\"".$row["mes_escolar"]."\">" . $row["mes"] . ' ' . $row["banco"] . "</option>";
     }
     echo "</td> ";
     echo "</tr> ";
     
     $sqlquery1a = "SELECT
               $tablename3c.id as id_mec,
               $tablename3c.mes_escolar as mes_escolarc,
               $tablename3c.mes as mesc
               FROM $tablename3c
               ";
               $queryresult1a=mysqli_query($conexion, $sqlquery1a) or die('Error: '.mysqli_error($conexion)."<BR>Query1a $sqlquery1a");

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td td width=20% align=right class=texto>";
     echo "<div align=right>Seleccione el mes en que terminara con el programa (último mes que deberón de pagar):</div>";
     echo "</td>\n";
     echo "<td td width=30%>";
     echo "         <select name=\"pap_fin\">" ;
     echo "         <option></option>";
     while ($row=mysqli_fetch_array($queryresult1a))

     {
     echo "         <option value=\"".$row["mes_escolarc"]."\">" . $row["mesc"] . ' ' . $row["banco"] . "</option>";
     }
     echo "</td> ";
     echo "</tr> ";


     echo " <input type=\"hidden\" name=\"paso\" value=\"210\">";

     echo "<tr>";
       echo "<th colspan=2>";
       echo "<hr color=crimson width=100% align=left />";
       echo "</left> ";
       echo "</th>";
     echo "</tr>";

     echo "<tr onMouseOver=\"this.style.backgroundColor='#99FF14'\" onMouseOut=\"this.style.backgroundColor=''\"> ";
     echo "<td colspan=2 align=center> ";
     echo " <input type=\"Submit\" name=\"Siguiente\" value=\"Presione para Continuar\" title=\"Presione para Actualizar la información \">";
     echo "</td> ";
     echo "</tr>\n";
     echo "</table>";
echo "</div>";
}
?>
</div>
</form>
</body>
</html>
