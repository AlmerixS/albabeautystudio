@extends('layouts.app')


@section('content')

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="container py-4">

    <div class="card shadow">

        <div class="card-header">
            <h4 class="mb-0">
                Nuevo Viaje de Compra
            </h4>
        </div>


        <div class="card-body">


            <form action="{{ route('compras.store') }}" method="POST">

                @csrf


                <div class="row">


                    {{-- Nombre del viaje --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Nombre del viaje
                        </label>

                        <input 
                            type="text"
                            name="nombre"
                            class="form-control"
                            placeholder="Ej: Miami Agosto 2026"
                            value="{{ old('nombre') }}"
                            required
                        >

                    </div>



                    {{-- Fecha --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Fecha de compra
                        </label>

                        <input 
                            type="date"
                            name="fecha"
                            class="form-control"
                            value="{{ old('fecha', date('Y-m-d')) }}"
                            required
                        >

                    </div>



                    {{-- País --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            País
                        </label>


                        <input 
                            type="text"
                            name="pais"
                            class="form-control"
                            value="{{ old('pais','Estados Unidos') }}"
                        >

                    </div>



                    {{-- Ciudad --}}
                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Ciudad
                        </label>


                        <input 
                            type="text"
                            name="ciudad"
                            class="form-control"
                            placeholder="Ej: Miami"
                            value="{{ old('ciudad') }}"
                        >

                    </div>



                    {{-- Moneda --}}
                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Moneda
                        </label>


                        <select 
                            name="moneda"
                            class="form-select"
                        >

                            <option value="USD">
                                Dólares (USD)
                            </option>


                            <option value="EUR">
                                Euros (EUR)
                            </option>


                            <option value="HNL">
                                Lempiras (HNL)
                            </option>


                        </select>


                    </div>



                    {{-- Tipo de cambio --}}
                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Tipo de cambio
                        </label>


                        <input 
                            type="number"
                            step="0.0001"
                            name="tipo_cambio"
                            class="form-control"
                            placeholder="Ej: 26.35"
                            value="{{ old('tipo_cambio') }}"
                            required
                        >


                    </div>



                    {{-- Gastos generales --}}
                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Porcentaje de gasto (%)
                        </label>

                        <input
                            type="number"
                            step="0.01"
                            name="porcentaje_gasto"
                            class="form-control"
                            value="{{ old('porcentaje_gasto', 14) }}"
                        >


                    </div>



                    {{-- Observaciones --}}
                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Observaciones
                        </label>


                        <textarea 
                            name="observaciones"
                            class="form-control"
                            rows="3"
                            placeholder="Notas del viaje..."
                        >{{ old('observaciones') }}</textarea>


                    </div>


                </div>



                <div class="d-flex justify-content-between">


                    <a href="{{ route('compras.index') }}"
                       class="btn btn-secondary">

                        Cancelar

                    </a>



                    <button 
                        type="submit"
                        class="btn btn-primary">

                        Guardar Viaje

                    </button>


                </div>


            </form>


        </div>

    </div>

</div>


@endsection