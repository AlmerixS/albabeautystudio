<!DOCTYPE html>
<html>

<head>

<meta charset="utf-8">

<title>Reporte de Citas</title>


<style>

body {
    font-family: Arial;
    font-size: 12px;
}


table {

    width:100%;
    border-collapse: collapse;

}


table, th, td {

    border:1px solid black;

}


th {

    background:#eeeeee;

}


th,td {

    padding:6px;

}


</style>


</head>


<body>


<h2 style="text-align:center">
    Reporte General de Citas
</h2>


<p>
Fecha:
{{ date('d/m/Y') }}
</p>


<table>


<tr>

<th>
Cliente
</th>


<th>
Fecha
</th>


<th>
Hora
</th>


<th>
Precio
</th>


<th>
Abono
</th>


<th>
Saldo
</th>

</tr>



@foreach($citas as $cita)


<tr>


<td>

@if($cita->cliente)

{{ $cita->cliente->nombre }}
{{ $cita->cliente->apellido }}

@else

{{ $cita->cliente_manual }}

@endif

</td>



<td>
{{ $cita->fecha_cita }}
</td>



<td>
{{ $cita->hora }}
</td>



<td>
Lps. {{ number_format($cita->precio,2) }}
</td>



<td>
Lps. {{ number_format($cita->abono,2) }}
</td>



<td>
Lps. {{ number_format($cita->precio-$cita->abono,2) }}
</td>


</tr>


@endforeach



</table>


</body>

</html>