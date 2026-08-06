@extends('layouts.app')

@section('title','Registrar Cita')

@section('content')

<div class="container">
    <div class="row">
        <div class="col-12">

            <div class="card">
                <div class="card-body">
                    <h3 class="text-center">
                        <b>Registrar Nueva Cita para {{$cliente->nombre .' '. $cliente->apellido}}</b>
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


                    <form action="{{ route('citas.store') }}" method="POST">
                        @csrf


                        <div class="row">


                            {{-- Cliente seleccionado --}}
                            <div class="col-12 my-2">

                                <label>
                                    <strong>Cliente</strong>
                                </label>

                                <input 
                                    type="text"
                                    class="form-control"
                                    value="{{ $cliente->nombre }} {{ $cliente->apellido }}"
                                    readonly>


                                <input 
                                    type="hidden"
                                    name="cliente_id"
                                    value="{{ $cliente->id }}">

                            </div>



                            <div class="col-12 my-2">

                                <label>
                                    <strong>Zonas de Láser</strong>
                                </label>

                                <textarea 
                                    name="zonas" 
                                    rows="2" 
                                    class="form-control"></textarea>

                            </div>



                            <div class="col-md-4 my-2">

                                <label>
                                    <strong>Precio</strong>
                                </label>

                                <input 
                                    type="number" 
                                    step="0.01" 
                                    name="precio" 
                                    class="form-control">

                            </div>



                            <div class="col-md-4 my-2">

                                <label>
                                    <strong>Abono (Opcional)</strong>
                                </label>

                                <input 
                                    type="number" 
                                    step="0.01" 
                                    name="abono" 
                                    class="form-control">

                            </div>



                            <div class="col-md-4 my-2">

                                <label>
                                    <strong>Hora</strong>
                                </label>

                                <input 
                                    type="time" 
                                    name="hora" 
                                    class="form-control">

                            </div>



                            <div class="col-12 my-2">

                                <label>
                                    <strong>Fecha de Cita</strong>
                                </label>

                                <input 
                                    type="date" 
                                    name="fecha_cita" 
                                    class="form-control">

                            </div>



                            <div class="col-12 mt-4">

                                <button class="btn btn-outline-success w-100">
                                    Registrar Cita
                                </button>


                                <a href="{{ route('clientes.index') }}"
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


@endsection