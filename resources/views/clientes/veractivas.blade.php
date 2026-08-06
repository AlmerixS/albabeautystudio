@extends('layouts.app')


@section('title','Dashboard')


@section('content')

<div class="row">
    <div class="col-12">
        <div class="container">                        
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm">
                            <h3 class="text-center"> Bienvenido a tu seccion de clientes deshabilitados</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<hr class="my-5 text-success">

<div class="row">
    @foreach ($veractivas->where('Estado', 'Deshabilitado') as $clientere)    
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
                    <form action="{{route('clientes.activar', $clientere->id)}}" method="POST" class="btn-group" id="activaform">
                        @csrf
                        @method('PATCH')
                        <button type="button" class="btn btn-outline-danger" id="btnac">Activar</button>
                    </form>
                    </div>
                </div>
            </div>
        </div>
       @endforeach
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('btnac').addEventListener('click', function(event) {
        event.preventDefault();

            Swal.fire({
                title: "¿Estás seguro/a?",
                text: "Este Cliente Volver a Activarse para nuevas citas!",
                icon: "question",
                showCancelButton: true,
                confirmButtonText: "Sí, Activar",
                cancelButtonText: "Cancelar"
            }).then((result) => {
                if(result.isConfirmed) {
                    document.getElementById('activaform').submit();
                }
            });
            
            });
</script>
@endsection
