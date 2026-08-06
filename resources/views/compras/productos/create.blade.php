@extends('layouts.app')


@section('content')


<div class="container py-4">


<div class="card shadow">


<div class="card-header">

<h4>
Agregar producto a:
{{ $compra->nombre }}
</h4>

</div>



<div class="card-body">


<form method="POST"
action="{{ route('compras.detalles.store',$compra) }}">

@csrf



<div class="row">


{{-- Tipo de producto --}}

<div class="col-md-12 mb-3">

<label class="form-label">
Tipo de producto
</label>


<select 
id="tipo_producto"
class="form-select">


<option value="existente">
Producto existente
</option>


<option value="nuevo">
Producto nuevo
</option>


</select>

</div>



{{-- PRODUCTO EXISTENTE --}}


<div 
class="col-md-12 mb-3"
id="contenedor_existente">


<label class="form-label">
Seleccionar producto
</label>


<select 
name="producto_id"
class="form-select">


<option value="">
Seleccione producto
</option>



@foreach($productos as $producto)

<option value="{{ $producto->id }}">

{{ $producto->nombre }}

</option>


@endforeach


</select>


</div>





{{-- PRODUCTO NUEVO --}}


<div 
id="contenedor_nuevo"
style="display:none;">



<div class="row">


<div class="col-md-4 mb-3">


<label class="form-label">
Nombre producto
</label>


<input 
type="text"
name="nombre_producto"
class="form-control">

</div>



<div class="col-md-4 mb-3">


<label class="form-label">
Marca
</label>


<input 
type="text"
name="marca"
class="form-control">

</div>



<div class="col-md-4 mb-3">


<label class="form-label">
Categoría
</label>


<input 
type="text"
name="categoria"
class="form-control">

</div>


</div>


</div>





{{-- DATOS DE COMPRA --}}


<div class="col-md-4 mb-3">

<label class="form-label">
Cantidad
</label>


<input 
type="number"
name="cantidad"
class="form-control"
required>


</div>




<div class="col-md-4 mb-3">

<label class="form-label">
Precio compra USD
</label>


<input 
type="number"
step="0.01"
name="precio_compra_usd"
class="form-control"
required>


</div>





<div class="col-md-4 mb-3">

<label class="form-label">
Precio venta
</label>


<input 
type="number"
step="0.01"
name="precio_venta"
class="form-control"
required>


</div>




</div>



<button class="btn btn-primary">

Guardar producto

</button>



</form>



</div>


</div>


</div>



<script>


document
.getElementById('tipo_producto')
.addEventListener('change',function(){



let existente =
document.getElementById('contenedor_existente');


let nuevo =
document.getElementById('contenedor_nuevo');



if(this.value === 'nuevo')
{

existente.style.display='none';

nuevo.style.display='block';


}
else
{

existente.style.display='block';

nuevo.style.display='none';


}



});



</script>


@endsection