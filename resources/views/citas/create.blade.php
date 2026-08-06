@extends('layouts.app')

@section('title','Registrar Cita')

@section('content')

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h3 class="text-center"><b>Registrar Nueva Cita</b></h3>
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

                    <form action="{{ route('citas.store') }}" method="POST">
                        @csrf

                        <div class="row">

                            {{-- Tipo de cliente --}}
                            <div class="col-12 my-2">
                                <label><strong>Tipo de Cliente</strong></label>
                                <select id="tipoCliente" class="form-control">
                                    <option value="registrado">Cliente Registrado</option>
                                    <option value="nuevo">Cliente Nuevo</option>
                                </select>
                            </div>

                            {{-- Cliente registrado --}}
                            <div class="col-12 my-2" id="clienteRegistrado">
                                <label><strong>Cliente</strong></label>
                                <select name="cliente_id" id="cliente" class="form-control">
                                    @foreach($clientes as $cliente)
                                        <option value="{{ $cliente->id }}">
                                            {{ $cliente->nombre }} {{ $cliente->apellido }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Cliente nuevo --}}
                            <div class="col-12 my-2 d-none" id="clienteNuevo">
                                <label><strong>Nombre del Cliente</strong></label>
                                <input
                                    type="text"
                                    class="form-control"
                                    name="cliente_manual"
                                    placeholder="Ingrese el nombre del cliente">
                            </div>

                            <div class="col-12 my-2">
                                <label><strong>Zonas de Láser</strong></label>
                                <textarea name="zonas" rows="2" class="form-control"></textarea>
                            </div>

                            <div class="col-md-4 my-2">
                                <label><strong>Precio</strong></label>
                                <input type="number" step="0.01" name="precio" class="form-control">
                            </div>

                            <div class="col-md-4 my-2">
                                <label><strong>Abono (Opcional)</strong></label>
                                <input type="number" step="0.01" name="abono" class="form-control">
                            </div>

                            <div class="col-md-4 my-2">
                                <label><strong>Hora</strong></label>
                                <input type="time" name="hora" class="form-control">
                            </div>

                            <div class="col-12 my-2">
                                <label><strong>Fecha de Cita</strong></label>
                                <input type="date" name="fecha_cita" class="form-control">
                            </div>

                            <div class="col-12 mt-4">
                                <button class="btn btn-outline-success w-100">
                                    Registrar Cita
                                </button>

                                <a href="{{ route('citas.index') }}"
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

document.addEventListener('DOMContentLoaded',function(){

    const tipo = document.getElementById('tipoCliente');

    const registrado = document.getElementById('clienteRegistrado');
    const nuevo = document.getElementById('clienteNuevo');

    const selectCliente = document.querySelector('[name="cliente_id"]');
    const inputCliente = document.querySelector('[name="cliente_manual"]');

    tipo.addEventListener('change',function(){

        if(this.value == "registrado"){

            registrado.classList.remove('d-none');
            nuevo.classList.add('d-none');

            inputCliente.value = "";

        }else{

            registrado.classList.add('d-none');
            nuevo.classList.remove('d-none');

            selectCliente.value = "";

        }

    });

});

</script>

@endsection