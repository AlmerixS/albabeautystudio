@extends('layouts.app')

@section('title','Editar Cita')

@section('content')

<div class="container">
    <div class="row">
        <div class="col-12">

            <div class="card">
                <div class="card-body">

                    <h3 class="text-center">
                        <b>Editar Cita</b>
                    </h3>

                </div>
            </div>

        </div>
    </div>
</div>


<br>


<div class="container">

<div class="row">

<div class="col-12">


<div class="card">

<div class="card-body">


<form action="{{ route('citas.update',$cita->id) }}" method="POST">

@csrf
@method('PUT')


<div class="row">


{{-- Tipo cliente --}}
<div class="col-12 my-2">

<label>
<strong>Tipo de Cliente</strong>
</label>


<select id="tipoCliente" class="form-control">


<option value="registrado"
{{ $cita->cliente_id ? 'selected' : '' }}>
Cliente Registrado
</option>


<option value="nuevo"
{{ $cita->cliente_manual ? 'selected' : '' }}>
Cliente Nuevo
</option>


</select>

</div>



{{-- Cliente registrado --}}

<div class="col-12 my-2 
{{ $cita->cliente_manual ? 'd-none' : '' }}"
id="clienteRegistrado">


<label>
<strong>Cliente</strong>
</label>


<select name="cliente_id" class="form-control">


<option value="">
Seleccione cliente
</option>


@foreach($clientes as $cliente)

<option value="{{ $cliente->id }}"
{{ $cita->cliente_id == $cliente->id ? 'selected':'' }}>

{{ $cliente->nombre }} {{ $cliente->apellido }}

</option>

@endforeach


</select>


</div>



{{-- Cliente manual --}}

<div class="col-12 my-2 
{{ $cita->cliente_manual ? '' : 'd-none' }}"
id="clienteNuevo">


<label>
<strong>Nombre del Cliente</strong>
</label>


<input 
type="text"
class="form-control"
name="cliente_manual"
value="{{ $cita->cliente_manual }}">


</div>




<div class="col-12 my-2">


<label>
<strong>Zonas</strong>
</label>


<textarea 
name="zonas"
class="form-control"
rows="2">{{ $cita->zonas }}</textarea>


</div>




<div class="col-md-6 my-2">


<label>
<strong>Precio</strong>
</label>


<input 
type="number"
step="0.01"
name="precio"
class="form-control"
value="{{ $cita->precio }}">


</div>




<div class="col-md-6 my-2">


<label>
<strong>Abono</strong>
</label>


<input 
type="number"
class="form-control"
value="{{ $cita->abono }}"
readonly>


</div>




<div class="col-md-6 my-2">


<label>
<strong>Hora</strong>
</label>


<input 
type="time"
name="hora"
class="form-control"
value="{{ $cita->hora }}">


</div>



<div class="col-md-6 my-2">


<label>
<strong>Fecha</strong>
</label>


<input 
type="date"
name="fecha_cita"
class="form-control"
value="{{ $cita->fecha_cita }}">


</div>



<div class="col-12 mt-3">


<button type="submit" class="btn btn-outline-success w-100">

Actualizar Cita

</button>


<a href="{{route('citas.index')}}"
class="btn btn-outline-danger w-100 mt-3">

Regresar

</a>


</div>


</div>


</form>


</div>

</div>


</div>

</div>

</div>



<script>


document.addEventListener('DOMContentLoaded',()=>{


const tipoCliente=document.getElementById('tipoCliente');

const registrado=document.getElementById('clienteRegistrado');

const nuevo=document.getElementById('clienteNuevo');


const selectCliente=document.querySelector('[name="cliente_id"]');

const inputCliente=document.querySelector('[name="cliente_manual"]');



tipoCliente.addEventListener('change',function(){


if(this.value=="registrado"){


registrado.classList.remove('d-none');

nuevo.classList.add('d-none');


inputCliente.value="";


}else{


registrado.classList.add('d-none');

nuevo.classList.remove('d-none');


selectCliente.value="";


}


});


});


</script>


@endsection