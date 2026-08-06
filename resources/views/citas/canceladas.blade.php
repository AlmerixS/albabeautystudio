@extends('layouts.app')


@section('title','Dashboard')


@section('content')

<style>
    #btnre{
        color: #ca05ca;
        border: #ca05ca 2px solid;
    }
    #btnre:hover{
        background: #ca05ca;
        color: black;
    } 
</style>
<div class="container">
    <div class="row">
        <div class="col-12 text-center">
            <div class="card">
                <div class="card-body">
                    <h3 class="text-danger">Bienvenido a tu Gestion de Citas Canceladas <b class="text-primary">{{Auth::user()->name}} <i class="fa-regular fa-bell"></i></b></h3>
                </div>
            </div>
        </div>
    </div>
</div>
<br>

<div class="container text-center">
    <div class="row text-center">
        <div class="col-12 text-center">
            <div class="card text-center">
                <div class="card-body">
                    <div class="row">
                        <div class="col-12">
                            <a href="{{route('citas.index')}}" class="btn btn-outline  w-100 " id="btnre"><i class="fas fa-long-arrow-alt-left"></i>  Regresar</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<br>
<div class="container text-center">
    <div class="row text-center">
        <div class="col-12 text-center">
            <div class="card text-center">
                <div class="card-body">
                    <label for=""><span><b>Buscar Citas Canceladas <i class="fas fa-search text-primary"></i></b></span></label>
                    <form action="{{route('citas.verPagadas')}}" method="get">
                         <div class="row">
                            <div class="col-md-8">
                                <input type="text" class="form-control" value="{{old('buscar', $buscar)}}" name="buscar" placeholder="Buscar....">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-outline-primary w-100">Buscar <i class="fas fa-search"></i></button>
                            </div>
                            <div class="col-md-2">
                                <a href="{{route('citas.verPagadas')}}" class="btn btn-outline-danger w-100">Resetear <i class="fas fa-redo"></i></a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<br>
<style>
    #btn3{
            background-color: white;
            border: rgb(231, 43, 43) solid 1px;
            color: rgb(231, 43, 43);
         }
    #btn3:hover{
            background-color: rgb(231, 43, 43);
            color: black;
    }
    #btn2{
            background-color: white;
            border: green solid 1px;
            color: green;
         }
    #btn2:hover{
            background-color: green;
            color: black;
    } 
     #btn4{
            background-color: white;
            border: rgb(238, 93, 207) solid 1px;
            color:rgb(238, 93, 207);
         }
    #btn4:hover{
            background-color: rgb(238, 93, 207);
            color: black;
    }          
</style>
<div class="row">
    <div class="col-12">
        <div class="card">

            <div class="card-body">

                <div class="row">

                    @forelse($citas->where('estado', 'Cancelada') as $cita)

                        <div class="col-12 col-md-4">

                            <div class="card my-3">

                                <div class="card-header">
                                    @if($cita->cliente)
                                        <h4>
                                            {{ $cita->cliente->nombre }} 
                                            {{ $cita->cliente->apellido }}
                                            <br>
                                            {{ $cita->fecha_cita }} - {{ $cita->hora }}
                                        </h4>
                                    @else
                                        <h4>
                                            {{ $cita->cliente_manual }}
                                            <br>
                                            {{ $cita->fecha_cita }} - {{ $cita->hora }}
                                        </h4>
                                    @endif
                                </div>


                                <div class="card-body">

                                    <h5 class="card-title">
                                        Zonas a Trabajar: {{ $cita->zonas }}
                                    </h5>

                                    <p class="card-text">
                                        Precio:
                                        <b>Lps. {{ $cita->precio }}</b>
                                    </p>

                                    <p class="card-text">
                                        Abono:
                                        <b>Lps. {{ $cita->abono }}</b>
                                    </p>

                                    <p class="card-text">
                                        Saldo Pendiente:
                                        <b>
                                            Lps. {{ $cita->precio - $cita->abono }}
                                        </b>
                                    </p>


                                    <div class="btn-group" role="group">

                                        <a href="{{route('citas.edit', $cita->id)}}" 
                                           class="btn btn-outline-info">
                                            Editar
                                        </a>


                                        <form action="{{route('citas.cancelar', $cita->id)}}" method="POST">
                                            @csrf
                                            @method('PUT')

                                            <button type="submit" class="btn btn-outline" id="btn3">
                                                Cancelar
                                            </button>

                                        </form>


                                        <a href="{{route('citas.abonar', $cita)}}" 
                                           class="btn btn-outline" id="btn3">
                                            Abonar
                                        </a>


                                        <a href="{{ route('citas.pdf',$cita->id) }}" 
                                           target="_blank"
                                           class="btn btn-outline-danger">
                                            PDF 
                                            <i class="fa-solid fa-file-pdf"></i>
                                        </a>


                                    </div>

                                </div>

                            </div>

                        </div>


                    @empty

                        <div class="col-12">
                            <div class="alert alert-warning mt-3">
                                No se encontraron citas con el criterio de búsqueda "{{ $buscar }}".
                            </div>
                        </div>

                    @endforelse


                </div>

            </div>

        </div>
    </div>
</div>



<script src="sweetalert2.all.min.js"></script>
<script>
    const alerta = document.getElementById('btndes').addEventListener('click', function() {
            Swal.fire({
                title: "¿Estás seguro/a?",
                text: "Este Cliente permanecera deshabilitado hasta nuevo cambio!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Sí, Deshabilitar",
                cancelButtonText: "Cancelar"
            })});
</script>
@endsection
