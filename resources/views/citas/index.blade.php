@extends('layouts.app')


@section('title','Dashboard')


@section('content')

<div class="container">
    <div class="row">
        <div class="col-12 text-center">
            <div class="card">
                <div class="card-body">
                    <h3>Bienvenido a tu Gestion de Citas <b class="text-primary">{{Auth::user()->name}} <i class="fa-regular fa-bell"></i></b></h3>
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
                        <div class="col-md-8">
                            <a href="{{route('citas.create')}}" class="btn btn-outline-success  w-100 "><i class="fas fa-file-invoice"></i> Nueva Cita</a>
                        </div>
                        <div class="col-md-2">
                            <a href="{{route('citas.verPagadas')}}" class="btn btn-outline-info w-100">Ver Pagadas</a>
                        </div>
                        <div class="col-md-2">
                            <a href="{{route('citas.canceladas')}}" class="btn btn-outline-danger w-100">Ver Canceladas</a>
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
                    <label for=""><h4><b>Buscar Cita  <i class="fas fa-search text-primary"></i></b></h4></label>
                    <form action="{{route('citas.index')}}" method="get">
                         <div class="row">
                            <div class="col-md-8">
                                <input type="text" class="form-control" value="{{old('buscar', $buscar)}}" name="buscar" placeholder="Buscar....">
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-outline-primary w-100">Buscar <i class="fas fa-search"></i></button>
                            </div>
                            <div class="col-md-2">
                                <a href="{{route('citas.index')}}" class="btn btn-outline-danger w-100">Resetear <i class="fas fa-redo"></i></a>
                            </div>
                        </div>
                    </form>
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
                    <h4>Reporte de Citas</h4>
                    <hr>
                    <form action="{{ route('citas.reporte') }}" method="GET">
                        <div class="row">
                            <div class="col-md-5">
                                <label>Fecha Inicio</label>
                                <input 
                                    type="date" 
                                    name="fecha_inicio" 
                                    class="form-control"
                                    required>
                            </div>
                            <div class="col-md-5">
                                <label>Fecha Final</label>
                                <input 
                                    type="date" 
                                    name="fecha_fin" 
                                    class="form-control"
                                    required>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button class="btn btn-primary w-100">
                                    Generar Reporte
                                </button>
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
            border: rgb(238, 93, 207) solid 1px;
            color:rgb(238, 93, 207);
         }
    #btn3:hover{
            background-color: rgb(172, 0, 134);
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

                    @forelse($citas->where('estado', 'Pendiente') as $cita)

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
