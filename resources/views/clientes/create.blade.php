@extends('layouts.app')


@section('title','Dashboard')


@section('content')

<div class="row">
    <div class="col-12">
        <div class="container">
            <div class="card">
                <div class="card-body">
                    <h2 class="text-center text-success">Bienvenido al registro de clientes <i class="fa-solid fa-person"></i></h2>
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
                    <form action="{{route('clientes.store')}}" method="post">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <label for=""><b>Dni (Opcional)</b></label>
                                <input type="text" name="dni" class="form-control">
                            </div>
                            <hr class="my-4 text-success" >
                            <div class="col-12">
                                <label for=""><b>Nombre</b></label>
                                <input type="text" name="nombre" class="form-control">
                            </div>
                            <hr class="my-4 text-success" >
                            <div class="col-12">
                                <label for=""><b>Apellido</b></label>
                                <input type="text" name="apellido" class="form-control">
                            </div>
                            <hr class="my-4 text-success">
                             <div class="row">
                                <div class="col-md-4">
                                    <label>Código de país</label>
                                    <select name="codigo_pais" class="form-select" required>
                                        <option value="504">🇭🇳 +504 Honduras</option>
                                        <option value="503">🇸🇻 +503 El Salvador</option>
                                        <option value="502">🇬🇹 +502 Guatemala</option>
                                        <option value="501">🇧🇿 +501 Belice</option>
                                        <option value="505">🇳🇮 +505 Nicaragua</option>
                                        <option value="506">🇨🇷 +506 Costa Rica</option>
                                        <option value="507">🇵🇦 +507 Panamá</option>
                                        <option value="52">🇲🇽 +52 México</option>
                                        <option value="1">🇺🇸 +1 Estados Unidos</option>
                                    </select>
                                </div>

                                <div class="col-md-8">
                                    <label>Número</label>
                                    <input type="text"
                                        name="telefono"
                                        class="form-control"
                                        placeholder="Ej: 32980991"
                                        required>
                                </div>
                            </div>
                            <hr class="my-4 text-success">
                            <div class="col-12">
                                <label for=""><strong><b>Sexo (Opcional)</b></strong></label>
                                <select name="sexo" id="sexo" class="form-control">
                                    <option value="femenino" class="form-control">Femenino</option>
                                    <option value="masculino" class="form-control">Masculino</option>
                                </select>
                            </div>
                            <hr class="my-3 text-success">
                            <div class="col-12">
                                <button type="submit" class="btn btn-outline-success">Ingresar</button>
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