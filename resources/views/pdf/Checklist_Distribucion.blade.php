<!doctype html>
<html lang="es">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <style>
         @page {
            margin: 0.60cm 0cm 0cm;
        }

        body {
            margin: 2cm 1cm 1cm;
            font-family: Verdana, Geneva, Tahoma, sans-serif;
        }

        /* table{
            margin: 0cm 0cm 0cm;
        } */

        .page-break {
	    page-break-after: always;
      	}

     header {
            position: fixed;
            top: 0cm;
            left: 0cm;
            right: 0cm;
            height: 5cm;
            color: #05941d;
            line-height: 50px;
        }

     .color{
        background-color: black;
     }
     .naranja{
        background-color: orange;
     }

      hr, .grosor{
          height: 2px;
          background-color: black;
     }
     .cabecera{
        background-color: #a6e7a9;
     }
     .verde{
        background-color: #05941d;
     }
     .gris{
        background-color: gray;
     }
     .grisclaro{
        background-color: #E8E8E8;
     }
     .tamaño_letra{
        font-size: 10px;
     }
     .verticalText {
        writing-mode: vertical-lr;
        transform: rotate(90deg);
        }

        footer {
            position: fixed;
            bottom: 0cm;
            left: 0cm;
            right: 0cm;
            /* height: 1cm; */
            text-align: left;
            line-height: 10px;
        }
    </style>

    <title>Checklist de Inspección de Transporte</title>
  </head>
  <body>
    <header>
        <table>
            <td>
                <img src="img/logo.png" width="250">
            </td>
            <td>
            <h1 class="mt-2" style="color: #333">Checklist de Inspección</h1>
            </td>
            </table>
    </header>

<table width="100%" class="pt-3" cellspacing="0" cellpadding="3" style="font-size: 13px">
        <tr>
            <th class="border-2 border-dark text-center">
                Fecha de solicitud
            </th>
            <th class="border-2 border-dark text-center">
                Tipo de Flota
            </th>
            <th class="border-2 border-dark text-center">
                Tipo de Inspección
            </th>
            <th class="border-2 border-dark text-center">
                Almacen
            </th>
        </tr>
      <tr>
        <td class="border-2 border-dark text-center">
            {{ $checklist->fecha }}
        </td>
        <td class="border-2 border-dark text-center">
            {{$checklist->tipo_flota}}
        </td>
        <td class="border-2 border-dark text-center">
            {{$checklist->tipo_check}}
        </td>
        <td class="border-2 border-dark text-center">
            {{$checklist->Almacen->name}}
        </td>
      </tr>
      <tr>
        <th colspan="2" class="border-2 border-dark text-center">
            Conductor
        </th>
        <th class="border-2 border-dark text-center">
            Placa
        </th>
        <th class="border-2 border-dark text-center">
            km
        </th>
      </tr>
      <tr>
        <td colspan="2" class="border-2 border-dark text-center">
            {{$checklist->Empleado->name}} {{$checklist->Empleado->lastname}}
        </td>
        <td class="border-2 border-dark text-center">
            {{$checklist->Placa->name}}
        </td>
        <td  class="border-2 border-dark text-center">
            {{$checklist->km}}
        </td>
      </tr>
</table>


<table width="100%" class="pt-3" cellspacing="0" cellpadding="3" style="font-size: 13px">
<tr>
<th colspan="2" class="border-2 border-dark text-center" style="background-color:#05941d; color:white">Generalidades</th>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Estado del parabrisas
    </th>
    <td class="border-2 border-dark text-center">
     {{ $checklist->parabrisa }}
    </td>
</tr>
<tr>
<th colspan="2" class="border-2 border-dark text-center" style="background-color:#b9b9b9;">Estado del retrovisor y punto ciego</th>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Retrovisor Derecho
    </th>
    <td class="border-2 border-dark text-center">
       {{ $checklist->Retrovisor_derecho }}
    </td>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Retrovisor Izquierdo
    </th>
    <td class="border-2 border-dark text-center">
       {{ $checklist->Retrovisor_izquierdo }}
    </td>
</tr>
    <th class="border-2 border-dark text-center">
    Punto ciego derecho
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->puntoCiego_derecho }}
    </td>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
        Punto ciego izquierdo
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->puntoCiego_izquierdo }}
    </td>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Estado y funcionalidad de limpiaparabrisas
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->limpiaparabrisa }}
    </td>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Estado de caja fuerte
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->caja_fuerte }}
    </td>
</tr>
</table>

<table width="100%" class="pt-3" cellspacing="0" cellpadding="3" style="font-size: 13px">
<tr>
    <th colspan="2" class="border-2 border-dark text-center" style="background-color:#05941d; color:white">Luces</th>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
        Luces Bajas y Altas
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistLuces->luces_baja }}
    </td>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Neblineros
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistLuces->neblinero }}
    </td>
</tr>
<tr>
<th colspan="2" class="border-2 border-dark text-center" style="background-color:#b9b9b9;">Estado de las luces Direccionales</th>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Direccional Derecha
    </th>
    <td class="border-2 border-dark text-center">
       {{ $checklist->checklistLuces->direccional_derecho}}
    </td>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Direccional Izquierda
    </th>
    <td class="border-2 border-dark text-center">
       {{ $checklist->checklistLuces->direccional_izquierdo }}
    </td>
</tr>
<tr>
<th class="border-2 border-dark text-center">
   Luces de parqueo
    </th>
    <td class="border-2 border-dark text-center">
       {{ $checklist->checklistLuces->luces_parqueo}}
    </td>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Luces de freno
    </th>
    <td class="border-2 border-dark text-center">
       {{ $checklist->checklistLuces->luces_freno}}
    </td>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Cinta o luces reflectivas
    </th>
    <td class="border-2 border-dark text-center">
       {{ $checklist->checklistLuces->luces_reflectivo}}
    </td>
</tr>
<tr>
<th colspan="2" class="border-2 border-dark text-center" style="background-color:#b9b9b9;">Estado de faros</th>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Faro derecho
    </th>
    <td class="border-2 border-dark text-center">
       {{ $checklist->checklistLuces->faro_derecho}}
    </td>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Faro izquierdo
    </th>
    <td class="border-2 border-dark text-center">
       {{ $checklist->checklistLuces->faro_izquierdo}}
    </td>
</tr>
</table>

<table width="100%" class="pt-3" cellspacing="0" cellpadding="3" style="font-size: 13px">
<tr>
    <th colspan="2" class="border-2 border-dark text-center" style="background-color:#05941d; color:white">Mecánica del automotor</th>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Estado de frenos
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistAutomotores->frenos}}
    </td>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Freno de energencia
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistAutomotores->freno_emergente}}
    </td>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Nivel de liquido de freno
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistAutomotores->liquido_freno}}
    </td>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Nivel de aceite de Motor
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistAutomotores->aceite_motor}}
    </td>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Nivel de liquido refrigerante
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistAutomotores->liquido_refrigerante}}
    </td>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Estado de la balloneta
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistAutomotores->balloneta}}
    </td>
</tr>
</table>

<table width="100%" class="pt-3" cellspacing="0" cellpadding="3" style="font-size: 13px">
<tr>
    <th colspan="2" class="border-2 border-dark text-center" style="background-color:#05941d; color:white">
    Sonido de alerta.
    </th>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Estado de Bocina
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistSonido->bocina}}
    </td>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    Alarma de reto
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistSonido->retro}}
    </td>
</tr>
</table>

<table width="100%" class="pt-3" cellspacing="0" cellpadding="3" style="font-size: 13px">
<tr>
    <th colspan="2" class="border-2 border-dark text-center" style="background-color:#05941d; color:white">
    Herramientas y accesorios.
    </th>
</tr>
<tr>
<th class="border-2 border-dark text-center">
    Llanta de emergencia
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistHerramienta->llanta_emergencia}}
    </td>
</tr>
<tr>
<th class="border-2 border-dark text-center">
    Elevador Hidráulico (Gata)
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistHerramienta->hidraulica}}
    </td>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Cinturón de Seguridad
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistHerramienta->cinturon_seguridad}}
    </td>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Estado del Extintor
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistHerramienta->extintor}}
    </td>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Estado del Velocímetro
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistHerramienta->velocimetro}}
    </td>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Estado de triángulos y Tranca (traba llantas)
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistHerramienta->traba_llantas}}
    </td>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Estado de Conos de seguridad
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistHerramienta->cono_seguridad}}
    </td>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Linterna de Emergencia
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistHerramienta->linterna_emergencia}}
    </td>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Martillo de seguridad
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistHerramienta->martillo_emergencia}}
    </td>
</tr>
</table>

<table width="100%" class="pt-3" cellspacing="0" cellpadding="3" style="font-size: 13px">
<tr>
    <th colspan="2" class="border-2 border-dark text-center" style="background-color:#05941d; color:white">
    Limpieza y orden del vehículo interno y externo.
    </th>
</tr>
<tr>
    <th colspan="2" class="border-2 border-dark text-center" style="background-color:#b9b9b9;">
    Limpieza y aseo interior/exterior del furgón o Quilla.
    </th>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Lavado Techo
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistLimpieza->techo_lavado}}
    </td>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Lavado de Carpa
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistLimpieza->carpa_lavado}}
    </td>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Furgón o quilla sin basura o similar (libre de vidrios)
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistLimpieza->furgon_sinbasura}}
    </td>
</tr>
<tr>
    <th colspan="2" class="border-2 border-dark text-center" style="background-color:#b9b9b9;">
    Limpieza y estado de la cabina .
    </th>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Interior de cabina limpia
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistLimpieza->interior_cabina}}
    </td>
</tr>
<tr>
<th class="border-2 border-dark text-center">
Interior de cabina ordenada
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistLimpieza->interior_cabina_orden}}
    </td>
</tr>
</table>

<table width="100%" class="pt-3" cellspacing="0" cellpadding="3" style="font-size: 13px">
<tr>
    <th colspan="2" class="border-2 border-dark text-center" style="background-color:#05941d; color:white">
    Equipo de Primeros Auxilios.
    </th>
</tr>
<tr>
<th class="border-2 border-dark text-center">
  Vehículo cuenta con botiquín de primeros auxilios
    </th>
    <td class="border-2 border-dark text-center">
    {{ $checklist->checklistauxiliar->validacion_botiquin}}
    </td>
</tr>
</table>

<table width="100%" class="pt-3" cellspacing="0" cellpadding="3" style="font-size: 13px">
<tr>
    <th colspan="2" class="border-2 border-dark text-center" style="background-color:#05941d; color:white">
    Responsabilidades del conductor.
    </th>
</tr>
<tr>
    <th class="border-2 border-dark text-center">
    He revisado la carga y acepto el estado de la misma al salir de planta
    </th>
    <td class="border-2 border-dark text-center">
   {{ $checklist->checklistauxiliar->carpa_salida}}
    </td>
</tr>
</table>
    {{-- <h1 class="text-center">1. Datos Generales</h1>
    <hr class="grosor"/> --}}



       {{-- <footer>
        <p class="fw-bold">FCME-0174
            Rev. 02 </p>
       </footer> --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <script type="text/php">
        if ( isset($pdf) ) {
            $pdf->page_script('
                $font = $fontMetrics->get_font("Arial, Helvetica, sans-serif", "normal");
                $pdf->text(270, 820, "Pág $PAGE_NUM de $PAGE_COUNT", $font, 10);
            ');
        }
	</script>
  </body>
</html>
