@extends('layouts.app')


@section('title','Dashboard')


@section('content')

<div class="row">
    <div class="col-12">
        <div class="container">
            <div class="card">
                <div class="card-body">
                    <h3 class="text-center">Bienvenido a tu seccion de clientes</h3>
                </div>
            </div>
        </div>
    </div>
</div>
<hr class="my-5 text-success">
<div class="row">
    <div class="col-12">
        <div class="card text-center">
            <div class="card-body">
                <label for="" ><b><strong >Buscar Cliente Registrado</strong></b></label>
                <input type="text" class="form-control">
            </div>
        </div>
    </div>
</div>
<br>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <a href="{{route('clientes.create')}}" class="btn btn-outline-success d-grid">Nuevo Cliente</a>
            </div>
        </div>
    </div>
</div>

<br>

<div class="row">
    @foreach ($clientes->where('Estado', 'Activo') as $clientere)    
        <div class="col-12 col-md-4 my-3">
            <div class="card">
                <div class="card-body">
                    <h5>Cliente: {{$clientere->nombre.' - '. $clientere->apellido}}</h5>
                    <hr>
                    <p>Dni: {{$clientere->dni}}</p>
                    <p>Telefono: {{$clientere->telefono}}</p>
                    <p>Sexo: {{$clientere->sexo}}</p>
                    <hr>
                    <div class="btn-group" role="group" aria-label="Basic example">
                    <a href="{{route('clientes.edit', $clientere->id)}}" class="btn btn-outline-info">Editar <i class="fa-solid fa-pen"></i></a>
                    <form action="{{route('clientes.deshabilitar', $clientere->id)}}" 
                    method="POST" 
                    class="btn-group form-deshabilitar">

                    @csrf
                    @method('PATCH')
                                        
                    <button type="submit" class="btn btn-outline-danger">
                        Deshabilitar
                    </button>

                </form>
                 <a href="{{ route('citas.nuevaCliente', $clientere->id) }}" class="btn btn-outline-primary">Nueva cita <i class="fa-solid fa-heart-circle-plus"></i></a>
                    <a href="https://wa.me/{{preg_replace('/[^0-9]/', '', $clientere->telefono)}}" class="btn btn-outline-success" target="_blank"><i class="fa-brands fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
       @endforeach
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>

document.querySelectorAll('.form-deshabilitar').forEach(form => {

    form.addEventListener('submit', function(e){

        e.preventDefault();

        Swal.fire({
            title: "¿Deshabilitar cliente?",
            text: "El cliente dejará de estar disponible pero no se eliminará.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Sí, deshabilitar",
            cancelButtonText: "Cancelar"
        }).then((result)=>{

            if(result.isConfirmed){

                form.submit();

            }

        });

    });

});

</script>
@endsection
