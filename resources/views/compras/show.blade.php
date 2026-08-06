@extends('layouts.app')


@section('content')


<div class="container py-4">


<div class="card shadow">


<div class="card-header d-flex justify-content-between">


<h4>
{{ $compra->nombre }}
</h4>


<a href="{{ route('compras.detalles.create',$compra) }}"
class="btn btn-success">

Agregar producto

</a>


</div>



<div class="card-body">


<div class="row mb-4">


<div class="col-md-3">

<strong>Fecha</strong>

<p>
{{ $compra->fecha }}
</p>

</div>


<div class="col-md-3">

<strong>Ciudad</strong>

<p>
{{ $compra->ciudad }}
</p>

</div>



<div class="col-md-3">

<strong>Moneda</strong>

<p>
{{ $compra->moneda }}
</p>

</div>



<div class="col-md-3">

<strong>Tipo cambio</strong>

<p>
{{ number_format($compra->tipo_cambio,2) }}
</p>

</div>


</div>



<hr>



<h5>
Productos del viaje
</h5>



<table class="table table-bordered mt-3">


<thead class="table-dark">


<tr>

<th>
Producto
</th>

<th>
Cantidad
</th>


<th>
Costo
</th>


<th>
Precio Venta
</th>


<th>
Existencia
</th>


</tr>


</thead>



<tbody>


@forelse($compra->detalles as $detalle)


<tr>


<td>

{{ $detalle->producto->nombre ?? 'Sin producto'}}

</td>


<td>

{{ $detalle->cantidad }}

</td>


<td>

L.
{{ number_format($detalle->costo_unitario ?? 0,2) }}

</td>


<td>

L.
{{ number_format($detalle->precio_venta,2) }}

</td>


<td>

{{ $detalle->existencia }}

</td>



</tr>



@empty


<tr>

<td colspan="5"
class="text-center">

No hay productos registrados

</td>


</tr>



@endforelse



</tbody>


</table>



</div>


</div>


</div>


@endsection