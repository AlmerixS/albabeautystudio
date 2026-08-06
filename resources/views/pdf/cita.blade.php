<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

    <title>Reporte de Cita</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
        }


        .titulo {
            font-size: 22px;
            font-weight: bold;
        }


        .logo-img {
            width: 80px;
            height: 80px;
        }


        .header-table {
            width: 100%;
            border: none;
            margin-bottom: 20px;
        }


        .header-table td {
            border: none;
            padding: 0;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }


        table, th, td {
            border: 1px solid #000;
        }


        th {
            background-color: #eeeeee;
            text-align: center;
        }


        th, td {
            padding: 8px;
        }


        .section-title {
            background-color: #eeeeee;
            font-weight: bold;
            text-align: center;
        }


        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 12px;
        }


    </style>

</head>


<body>


<!-- ENCABEZADO -->

<table class="header-table">

    <tr>

        <td style="width:70%;">

            <div class="titulo">
                REPORTE ALBA BEAUTY
            </div>

            <p>
                Fecha de generación:
                {{ date('d/m/Y') }}
            </p>

        </td>


        <td style="width:30%; text-align:right;">

            <img 
                
                class="logo-img"
                alt="Logo Alba Beauty">

        </td>


    </tr>

</table>



<!-- INFORMACIÓN DE LA CITA -->

<table>


<tr>

    <th colspan="2">
        INFORMACIÓN DEL CLIENTE
    </th>

</tr>


<tr>

    <td>
        Cliente
    </td>


    <td>

        @if($cita->cliente)

            {{ $cita->cliente->nombre }}
            {{ $cita->cliente->apellido }}

        @else

            {{ $cita->cliente_manual }}

        @endif

    </td>

</tr>



<tr>

    <td>
        Fecha de cita
    </td>


    <td>
        {{ $cita->fecha_cita }}
    </td>

</tr>



<tr>

    <td>
        Hora
    </td>


    <td>
        {{ $cita->hora }}
    </td>

</tr>



<tr>

    <td>
        Estado
    </td>


    <td>
        {{ $cita->estado }}
    </td>

</tr>



<tr>

    <td>
        Zonas a trabajar
    </td>


    <td>
        {{ $cita->zonas }}
    </td>

</tr>



<tr>

    <td>
        Precio del servicio
    </td>


    <td>
        Lps. {{ number_format($cita->precio,2) }}
    </td>

</tr>



<tr>

    <td>
        Abono realizado
    </td>


    <td>
        Lps. {{ number_format($cita->abono,2) }}
    </td>

</tr>



<tr>

    <td>
        Saldo pendiente
    </td>


    <td>
        Lps. {{ number_format($cita->precio - $cita->abono,2) }}
    </td>

</tr>



</table>




<div class="footer">

    <p>
        Gracias por confiar en Alba Beauty
    </p>

</div>



</body>
</html>