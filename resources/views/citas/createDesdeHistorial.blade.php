@extends('layouts.app')

@section('title', 'Nueva cita - ' . $cliente->nombre)

@section('content')

<style>

    .cita-hero {
        background: linear-gradient(135deg, #fff4f7, #ffffff);
        border: 0;
        border-radius: 20px;
    }

    .cita-icono {
        width: 58px;
        height: 58px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: #f8d7e2;
        color: #c94775;
        font-size: 1.4rem;
    }

    .cliente-seleccionado {
        background: #fff;
        border: 1px solid #f1d1dc;
        border-radius: 14px;
        padding: 15px 18px;
    }

    .cliente-seleccionado .cliente-icono {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fce7ee;
        color: #c94775;
        font-size: 1.1rem;
    }

    .cliente-seleccionado .cliente-nombre {
        font-weight: 700;
        color: #495057;
    }

    .cliente-seleccionado small {
        color: #8b6572;
    }

    .formulario-cita {
        border: 0;
        border-radius: 18px;
    }

    .seccion-cita {
        background: #f8f9fa;
        border-radius: 14px;
        padding: 20px;
    }

    .titulo-seccion-cita {
        font-size: .9rem;
        font-weight: 700;
        color: #495057;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 1rem;
    }

</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .cita-hero {
        background: linear-gradient(135deg, #342126, #211f24);
    }

    [data-bs-theme="dark"] .cita-icono {
        background: #342127;
        color: #dc89a6;
    }

    [data-bs-theme="dark"] .cliente-seleccionado {
        background: #211f24;
        border: 1px solid #49353b;
    }

    [data-bs-theme="dark"] .cliente-seleccionado .cliente-icono {
        background: #342127;
        color: #dc89a6;
    }

    [data-bs-theme="dark"] .cliente-seleccionado .cliente-nombre {
        color: #c9ced2;
    }

    [data-bs-theme="dark"] .cliente-seleccionado small {
        color: #bfa6af;
    }

    [data-bs-theme="dark"] .seccion-cita {
        background: #16181a;
    }

    [data-bs-theme="dark"] .titulo-seccion-cita {
        color: #c9ced2;
    }
</style>


@php

    $tieneTratamiento = old('tratamiento') ? true : false;

    $tieneAbono = old('abono', 0) > 0;

@endphp


<div class="container my-4">


    {{-- ==========================================================
         ENCABEZADO
    =========================================================== --}}

    <div class="card cita-hero shadow-sm mb-4">

        <div class="card-body p-4 p-md-5">

            <div class="d-flex align-items-center">

                <span class="cita-icono me-3">

                    <i class="fa-solid fa-calendar-plus"></i>

                </span>


                <div>

                    <h2 class="mb-1">
                        Registrar nueva cita
                    </h2>

                    <p class="text-muted mb-0">
                        Programa una nueva cita para el cliente seleccionado.
                    </p>

                </div>

            </div>


            {{-- CLIENTE DEL HISTORIAL --}}

            <div class="cliente-seleccionado mt-4">

                <div class="d-flex align-items-center">

                    <div class="cliente-icono me-3">

                        <i class="fa-solid fa-user"></i>

                    </div>


                    <div>

                        <small>
                            Cliente de esta cita
                        </small>

                        <div class="cliente-nombre">

                            {{ $cliente->nombre }}
                            {{ $cliente->apellido }}

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- ==========================================================
         ERRORES
    =========================================================== --}}

    @if ($errors->any())

        <div class="alert alert-danger border-0 shadow-sm">

            <div class="d-flex gap-2">

                <i class="fa-solid fa-circle-exclamation fs-5"></i>

                <div>

                    <strong>
                        Revisa los siguientes campos:
                    </strong>

                    <ul class="mb-0 mt-2">

                        @foreach ($errors->all() as $error)

                            <li>
                                {{ $error }}
                            </li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif



    {{-- ==========================================================
         FORMULARIO
    =========================================================== --}}

    <div class="card formulario-cita shadow-sm">

        <div class="card-body p-3 p-md-4">

            <form
                action="{{ route('citas.storeDesdeHistorial', $cliente->id) }}"
                method="POST"
            >

                @csrf


                {{-- ==================================================
                     SERVICIO
                =================================================== --}}

                <div class="seccion-cita mb-4">

                    <p class="titulo-seccion-cita">

                        <i class="fa-solid fa-spa text-primary me-1"></i>

                        Servicio y tratamiento

                    </p>


                    <div class="row g-3">


                        {{-- ZONAS --}}

                        <div class="col-12">

                            <label
                                for="zonas"
                                class="form-label fw-semibold"
                            >

                                Zonas a trabajar

                                <span class="text-danger">
                                    *
                                </span>

                            </label>


                            <textarea
                                name="zonas"
                                id="zonas"
                                rows="2"
                                class="form-control @error('zonas') is-invalid @enderror"
                                placeholder="Ej.: Axilas, bikini y piernas"
                                required
                            >{{ old('zonas') }}</textarea>

                        </div>



                        {{-- TRATAMIENTO --}}

                        <div class="col-12">

                            <div class="form-check form-switch">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    role="switch"
                                    id="esTratamiento"
                                    @checked($tieneTratamiento)
                                >

                                <label
                                    class="form-check-label fw-semibold"
                                    for="esTratamiento"
                                >

                                    Esta cita pertenece a un tratamiento por sesiones

                                </label>

                            </div>


                            <small class="text-muted">

                                Ejemplo: Depilación láser, sesión 2 de 6.

                            </small>

                        </div>



                        {{-- CAMPOS DEL TRATAMIENTO --}}

                        <div id="camposTratamiento">

                            <div class="row g-3">


                                <div class="col-12 col-md-4">

                                    <label
                                        for="tratamiento"
                                        class="form-label fw-semibold"
                                    >

                                        Tratamiento

                                    </label>


                                    <input
                                        type="text"
                                        id="tratamiento"
                                        name="tratamiento"
                                        class="form-control @error('tratamiento') is-invalid @enderror"
                                        value="{{ old('tratamiento') }}"
                                        placeholder="Ej.: Depilación láser"
                                    >

                                </div>


                                <div class="col-6 col-md-4">

                                    <label
                                        for="sesiones_totales"
                                        class="form-label fw-semibold"
                                    >

                                        Sesiones totales

                                    </label>


                                    <input
                                        type="number"
                                        id="sesiones_totales"
                                        name="sesiones_totales"
                                        min="1"
                                        max="100"
                                        class="form-control @error('sesiones_totales') is-invalid @enderror"
                                        value="{{ old('sesiones_totales') }}"
                                        placeholder="Ej.: 6"
                                    >

                                </div>


                                <div class="col-6 col-md-4">

                                    <label
                                        for="numero_sesion"
                                        class="form-label fw-semibold"
                                    >

                                        Número de sesión

                                    </label>


                                    <input
                                        type="number"
                                        id="numero_sesion"
                                        name="numero_sesion"
                                        min="1"
                                        max="100"
                                        class="form-control @error('numero_sesion') is-invalid @enderror"
                                        value="{{ old('numero_sesion') }}"
                                        placeholder="Ej.: 1"
                                    >

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                {{-- ==================================================
                     FECHA Y PAGO
                =================================================== --}}

                <div class="seccion-cita mb-4">

                    <p class="titulo-seccion-cita">

                        <i class="fa-solid fa-calendar-days text-primary me-1"></i>

                        Fecha y pago

                    </p>


                    <div class="row g-3">


                        {{-- FECHA --}}

                        <div class="col-12 col-md-4">

                            <label
                                for="fecha_cita"
                                class="form-label fw-semibold"
                            >

                                Fecha de cita

                                <span class="text-danger">
                                    *
                                </span>

                            </label>


                            <input
                                type="date"
                                id="fecha_cita"
                                name="fecha_cita"
                                class="form-control @error('fecha_cita') is-invalid @enderror"
                                value="{{ old('fecha_cita', now()->format('Y-m-d')) }}"
                                required
                            >

                        </div>



                        {{-- HORA --}}

                        <div class="col-12 col-md-4">

                            <label
                                for="hora"
                                class="form-label fw-semibold"
                            >

                                Hora

                                <span class="text-danger">
                                    *
                                </span>

                            </label>


                            <input
                                type="time"
                                id="hora"
                                name="hora"
                                class="form-control @error('hora') is-invalid @enderror"
                                value="{{ old('hora') }}"
                                required
                            >

                        </div>



                        {{-- PRECIO --}}

                        <div class="col-12 col-md-4">

                            <label
                                for="precio"
                                class="form-label fw-semibold"
                            >

                                Precio total

                                <span class="text-danger">
                                    *
                                </span>

                            </label>


                            <div class="input-group">

                                <span class="input-group-text">
                                    L.
                                </span>


                                <input
                                    type="number"
                                    step="0.01"
                                    min="0.01"
                                    id="precio"
                                    name="precio"
                                    class="form-control @error('precio') is-invalid @enderror"
                                    value="{{ old('precio') }}"
                                    placeholder="0.00"
                                    required
                                >

                            </div>

                        </div>



                        {{-- ABONO --}}

                        <div class="col-12 col-md-6">

                            <label
                                for="abono"
                                class="form-label fw-semibold"
                            >

                                Abono inicial

                                <span class="text-muted">
                                    (opcional)
                                </span>

                            </label>


                            <div class="input-group">

                                <span class="input-group-text">
                                    L.
                                </span>


                                <input
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    id="abono"
                                    name="abono"
                                    class="form-control @error('abono') is-invalid @enderror"
                                    value="{{ old('abono') }}"
                                    placeholder="0.00"
                                >

                            </div>

                        </div>



                        {{-- FORMA DE PAGO --}}

                        <div
                            class="col-12 col-md-6"
                            id="contenedorFormaPago"
                        >

                            <label
                                for="forma_pago"
                                class="form-label fw-semibold"
                            >

                                Forma de pago del abono

                            </label>


                            <select
                                id="forma_pago"
                                name="forma_pago"
                                class="form-select @error('forma_pago') is-invalid @enderror"
                            >

                                <option value="">
                                    Seleccione una opción
                                </option>


                                <option
                                    value="Efectivo"
                                    @selected(old('forma_pago') === 'Efectivo')
                                >
                                    Efectivo
                                </option>


                                <option
                                    value="Transferencia"
                                    @selected(old('forma_pago') === 'Transferencia')
                                >
                                    Transferencia
                                </option>

                            </select>

                        </div>

                    </div>

                </div>



                {{-- ==================================================
                     BOTONES
                =================================================== --}}

                <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 border-top pt-3">


                    <a
                        href="{{ route('citas.historial', $cliente->id) }}"
                        class="btn btn-outline-secondary"
                    >

                        <i class="fa-solid fa-arrow-left me-1"></i>

                        Regresar al historial

                    </a>


                    <button
                        type="submit"
                        class="btn btn-primary px-4"
                    >

                        <i class="fa-solid fa-calendar-check me-1"></i>

                        Registrar cita

                    </button>

                </div>


            </form>

        </div>

    </div>

</div>



<script>

    const esTratamiento =
        document.getElementById('esTratamiento');

    const camposTratamiento =
        document.getElementById('camposTratamiento');

    const tratamiento =
        document.getElementById('tratamiento');

    const sesionesTotales =
        document.getElementById('sesiones_totales');

    const numeroSesion =
        document.getElementById('numero_sesion');


    const abono =
        document.getElementById('abono');

    const contenedorFormaPago =
        document.getElementById('contenedorFormaPago');

    const formaPago =
        document.getElementById('forma_pago');



    function configurarTratamiento() {

        const activo =
            esTratamiento.checked;


        camposTratamiento.classList.toggle(
            'd-none',
            !activo
        );


        [
            tratamiento,
            sesionesTotales,
            numeroSesion
        ].forEach(campo => {

            campo.disabled = !activo;

            campo.required = activo;

        });

    }



    function configurarFormaPago() {

        const tieneAbono =
            Number(abono.value) > 0;


        contenedorFormaPago.classList.toggle(
            'd-none',
            !tieneAbono
        );


        formaPago.disabled =
            !tieneAbono;


        formaPago.required =
            tieneAbono;


        if (!tieneAbono) {

            formaPago.value = '';

        }

    }



    esTratamiento.addEventListener(
        'change',
        configurarTratamiento
    );


    abono.addEventListener(
        'input',
        configurarFormaPago
    );


    configurarTratamiento();

    configurarFormaPago();

</script>

@endsection