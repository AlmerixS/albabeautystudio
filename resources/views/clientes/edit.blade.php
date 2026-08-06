@extends('layouts.app')


@section('title','Dashboard')


@section('content')

<div class="row">
    <div class="col-12">
        <div class="container">
            <div class="card">
                <div class="card-body">
                    <h2 class="text-center text-success">Editar Cliente -> {{$buscarcliente->nombre .' - '. $buscarcliente->apellido}} <i class="fa-solid fa-person"></i></h2>
                </div>
            </div>
        </div>
    </div>
</div>
<br>
<div class="row">
    <div class="col-12">
        <div class="container">
            <div class="card">
                <div class="card-body">
                    <form action="{{route('clientes.update', $buscarcliente->id)}}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-12">
                                <label for=""><b>Dni (Opcional)</b></label>
                                <input type="text" name="dni" class="form-control" value="{{$buscarcliente->dni}}">
                            </div>
                            <hr class="my-4 text-success" >
                            <div class="col-12">
                                <label for=""><b>Nombre</b></label>
                                <input type="text" name="nombre" class="form-control" value="{{$buscarcliente->nombre}}">
                            </div>
                            <hr class="my-4 text-success" >
                            <div class="col-12">
                                <label for=""><b>Apellido</b></label>
                                <input type="text" name="apellido" class="form-control" value="{{$buscarcliente->apellido}}">
                            </div>
                            <hr class="my-4 text-success">
                              <div class="col-12">
                                <label for=""><b>Telefono</b></label>
                                <input type="text" name="telefono" class="form-control" value="{{$buscarcliente->telefono}}">
                            </div>
                            <hr class="my-4 text-success">
                            <div class="col-12">
                                <label for=""><strong><b>Sexo (Opcional)</b></strong></label>
                                <select name="sexo" id="sexo" class="form-control">
                                    <option value="femenino" {{ $buscarcliente->sexo == 'femenino' ? 'selected' : ''}} class="form-control">Femenino</option>
                                    <option value="masculino" {{ $buscarcliente->sexo == 'masculino' ? 'selected' : ''}} class="form-control">Masculino</option>
                                </select>
                            </div>
                            <hr class="my-3 text-success">
                            <div class="col-12">
                                <button type="submit" class="btn btn-outline-info">Editar</button>
                                <a href="{{route('clientes.index')}}" class="btn btn-outline-danger">Regresar</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection