@extends('layouts.app')


@section('content')


<div class="container">


<h2>
Viajes de Compra
</h2>


<a href="{{route('compras.create')}}"
class="btn btn-primary">

Nuevo Viaje

</a>



<table class="table mt-4">


<thead>

<tr>

<th>Nombre</th>

<th>Fecha</th>

<th>Ciudad</th>

<th>Estado</th>

<th></th>

</tr>

</thead>



<tbody>


@foreach($compras as $compra)


<tr>


<td>
{{$compra->nombre}}
</td>


<td>
{{$compra->fecha}}
</td>


<td>
{{$compra->ciudad}}
</td>


<td>
{{$compra->estado}}
</td>



<td>


<a href="{{ route('compras.show',$compra) }}"
class="btn btn-success">

Administrar productos

</a>




<form action="{{route('compras.destroy',$compra)}}"
method="POST"
style="display:inline">


@csrf

@method('DELETE')


<button class="btn btn-danger">

Eliminar

</button>


</form>


</td>


</tr>


@endforeach


</tbody>


</table>


</div>


@endsection