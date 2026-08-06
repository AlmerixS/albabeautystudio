@extends('layouts.app')

@section('title','Registrar Abono')

@section('content')

<div class="container">


    <h2 class="text-center mb-4">

        Registrar Abono de

        @if($cita->cliente)

            {{ $cita->cliente->nombre }}
            {{ $cita->cliente->apellido }}

        @else

            {{ $cita->cliente_manual }}

        @endif

    </h2>



    <div class="card">

        <div class="card-body">


            <p>
                <strong>Cliente:</strong>

                @if($cita->cliente)

                    {{ $cita->cliente->nombre }}
                    {{ $cita->cliente->apellido }}

                @else

                    {{ $cita->cliente_manual }}

                @endif

            </p>



            <p>
                <strong>Zonas:</strong>
                {{ $cita->zonas }}
            </p>


            <p>
                <strong>Precio:</strong>
                Lps. {{ number_format($cita->precio,2) }}
            </p>



            <p>
                <strong>Abono actual:</strong>
                Lps. {{ number_format($cita->abono ?? 0,2) }}
            </p>



            <p>
                <strong>Saldo pendiente:</strong>
                Lps. {{ number_format($cita->saldo_pendiente,2) }}
            </p>


        </div>

    </div>




    <form action="{{ route('citas.abonar',$cita->id) }}"
          method="POST"
          class="mt-3">


        @csrf
        @method('PUT')



        <div class="mb-3">


            <label>
                <strong>Monto a Abonar</strong>
            </label>


            <input

                type="number"

                name="monto"

                class="form-control"

                required

                min="1"

                max="{{ $cita->saldo_pendiente }}"

                step="0.01"

            >


        </div>




        <button type="submit"
                class="btn btn-success w-100">

            Registrar Abono

        </button>



        <a href="{{ route('citas.index') }}"
           class="btn btn-secondary w-100 mt-2">

            Cancelar

        </a>


    </form>



</div>


@endsection