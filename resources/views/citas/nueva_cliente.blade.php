@extends('layouts.app')

@section('title', 'Registrar Nueva Cita')

@section('content')

<style>

    /* =========================
       CONTENEDOR PRINCIPAL
    ========================= */

    .nueva-cita-container {
        max-width: 1100px;
        margin: 0 auto;
    }


    /* =========================
       ENCABEZADO
    ========================= */

    .cita-header {
        background: linear-gradient(135deg, #fff4f7 0%, #ffffff 100%);
        border: 1px solid #f3d5df;
        border-radius: 22px;
        padding: 30px;
        margin-bottom: 25px;
        box-shadow: 0 8px 25px rgba(201, 71, 117, 0.08);
    }

    .cita-header-content {
        display: flex;
        align-items: center;
        gap: 18px;
    }

    .cita-header-icon {
        width: 62px;
        height: 62px;
        min-width: 62px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8d7e2;
        color: #c94775;
        font-size: 1.5rem;
    }

    .cita-header h2 {
        margin: 0;
        color: #343a40;
        font-weight: 700;
        font-size: 1.7rem;
    }

    .cita-header p {
        margin: 5px 0 0;
        color: #8b6572;
    }


    /* =========================
       CLIENTE
    ========================= */

    .cliente-card {
        margin-top: 25px;
        background: #ffffff;
        border: 1px solid #f1d1dc;
        border-radius: 16px;
        padding: 16px 18px;
    }

    .cliente-card-content {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .cliente-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fce7ee;
        color: #c94775;
        font-size: 1.15rem;
    }

    .cliente-label {
        font-size: .78rem;
        color: #9b7180;
        margin-bottom: 2px;
    }

    .cliente-nombre {
        font-size: 1rem;
        font-weight: 700;
        color: #495057;
    }


    /* =========================
       FORMULARIO
    ========================= */

    .formulario-cita {
        background: #ffffff;
        border: 0;
        border-radius: 20px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .06);
        overflow: hidden;
    }

    .formulario-body {
        padding: 30px;
    }


    /* =========================
       SECCIONES
    ========================= */

    .seccion-cita {
        background: #fafafa;
        border: 1px solid #f1e5e9;
        border-radius: 16px;
        padding: 24px;
        margin-bottom: 22px;
    }

    .titulo-seccion {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 22px;
        color: #495057;
        font-weight: 700;
        font-size: 1rem;
    }

    .titulo-seccion-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fce7ee;
        color: #c94775;
    }


    /* =========================
       CAMPOS
    ========================= */

    .form-label {
        color: #495057;
        margin-bottom: 7px;
    }

    .form-control,
    .form-select {
        border: 1px solid #ddd5d8;
        border-radius: 10px;
        min-height: 45px;
        transition: all .2s ease;
    }

    textarea.form-control {
        min-height: 90px;
        resize: vertical;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #e58aaa;
        box-shadow: 0 0 0 .2rem rgba(229, 138, 170, .15);
    }

    .input-group-text {
        background: #fce7ee;
        border-color: #ddd5d8;
        color: #c94775;
        font-weight: 600;
    }


    /* =========================
       TRATAMIENTO
    ========================= */

    .tratamiento-switch {
        background: #ffffff;
        border: 1px solid #f1d5df;
        border-radius: 12px;
        padding: 14px 16px;
    }

    .tratamiento-switch .form-check-input {
        cursor: pointer;
    }

    .tratamiento-switch .form-check-input:checked {
        background-color: #d95c88;
        border-color: #d95c88;
    }

    .tratamiento-ayuda {
        color: #8b6572;
        font-size: .82rem;
        margin-top: 7px;
        display: block;
    }


    /* =========================
       BOTONES
    ========================= */

    .acciones-cita {
        border-top: 1px solid #eeeeee;
        padding-top: 22px;
        margin-top: 5px;
    }

    .btn-cancelar {
        border-radius: 10px;
        padding: 10px 20px;
    }

    .btn-registrar {
        border: 0;
        border-radius: 10px;
        padding: 10px 25px;
        background: linear-gradient(135deg, #d95c88, #c94775);
        color: white;
        font-weight: 600;
        transition: all .2s ease;
    }

    .btn-registrar:hover {
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 6px 15px rgba(201, 71, 117, .25);
    }


    /* =========================
       ERRORES
    ========================= */

    .alert-danger {
        border-radius: 14px;
    }


    /* =========================
       RESPONSIVE
    ========================= */

    @media (max-width: 768px) {

        .cita-header {
            padding: 22px;
        }

        .cita-header h2 {
            font-size: 1.35rem;
        }

        .formulario-body {
            padding: 18px;
        }

        .seccion-cita {
            padding: 18px;
        }

        .acciones-cita {
            flex-direction: column;
        }

        .acciones-cita .btn {
            width: 100%;
        }

    }

</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .cita-header {
        background: linear-gradient(135deg, #342126 0%, #211f24 100%);
        border: 1px solid #48343a;
    }

    [data-bs-theme="dark"] .cita-header-icon {
        background: #342127;
        color: #dc89a6;
    }

    [data-bs-theme="dark"] .cita-header h2 {
        color: #d0d4d9;
    }

    [data-bs-theme="dark"] .cita-header p {
        color: #bfa6af;
    }

    [data-bs-theme="dark"] .cliente-card {
        background: #211f24;
        border: 1px solid #49353b;
    }

    [data-bs-theme="dark"] .cliente-icon {
        background: #342127;
        color: #dc89a6;
    }

    [data-bs-theme="dark"] .cliente-label {
        color: #c0a5af;
    }

    [data-bs-theme="dark"] .cliente-nombre {
        color: #c9ced2;
    }

    [data-bs-theme="dark"] .formulario-cita {
        background: #211f24;
    }

    [data-bs-theme="dark"] .seccion-cita {
        background: #181818;
        border: 1px solid #433439;
    }

    [data-bs-theme="dark"] .titulo-seccion {
        color: #c9ced2;
    }

    [data-bs-theme="dark"] .titulo-seccion-icon {
        background: #342127;
        color: #dc89a6;
    }

    [data-bs-theme="dark"] .form-label {
        color: #c9ced2;
    }

    [data-bs-theme="dark"] .form-control,
    [data-bs-theme="dark"] .form-select {
        border: 1px solid #443e40;
    }

    [data-bs-theme="dark"] .input-group-text {
        background: #342127;
        border-color: #443e40;
        color: #dc89a6;
    }

    [data-bs-theme="dark"] .tratamiento-switch {
        background: #211f24;
        border: 1px solid #48343b;
    }

    [data-bs-theme="dark"] .tratamiento-ayuda {
        color: #bfa6af;
    }

    [data-bs-theme="dark"] .acciones-cita {
        border-top: 1px solid #3b3b3b;
    }
</style>

<div class="nueva-cita-container">

```
{{-- =========================
     ENCABEZADO
========================= --}}

<div class="cita-header">

    <div class="cita-header-content">

        <div class="cita-header-icon">
            <i class="fa-solid fa-calendar-plus"></i>
        </div>

        <div>

            <h2>
                Registrar nueva cita
            </h2>

            <p>
                Programa una nueva cita para el cliente seleccionado.
            </p>

        </div>

    </div>


    {{-- Cliente seleccionado --}}

    <div class="cliente-card">

        <div class="cliente-card-content">

            <div class="cliente-icon">
                <i class="fa-solid fa-user"></i>
            </div>

            <div>

                <div class="cliente-label">
                    Cliente seleccionado
                </div>

                <div class="cliente-nombre">

                    {{ $cliente->nombre }}
                    {{ $cliente->apellido }}

                </div>

            </div>

        </div>

    </div>

</div>


{{-- =========================
     ERRORES DE VALIDACIÓN
========================= --}}

@if ($errors->any())

    <div class="alert alert-danger border-0 shadow-sm mb-4">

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


{{-- =========================
     FORMULARIO
========================= --}}

<div class="card formulario-cita">

    <div class="formulario-body">

        <form
            action="{{ route('citas.storeDesdeHistorial', $cliente->id) }}"
            method="POST"
        >

            @csrf


            {{-- =========================
                 SERVICIO
            ========================= --}}

            <div class="seccion-cita">

                <div class="titulo-seccion">

                    <div class="titulo-seccion-icon">

                        <i class="fa-solid fa-spa"></i>

                    </div>

                    <span>
                        Servicio y tratamiento
                    </span>

                </div>


                <div class="row g-4">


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
                            rows="3"
                            class="form-control @error('zonas') is-invalid @enderror"
                            placeholder="Ej.: Axilas, bikini y piernas"
                            required
                        >{{ old('zonas') }}</textarea>

                        @error('zonas')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- TRATAMIENTO --}}

                    <div class="col-12">

                        <div class="tratamiento-switch">

                            <div class="form-check form-switch mb-0">

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    role="switch"
                                    id="esTratamiento"
                                    @checked(old('tratamiento'))
                                >

                                <label
                                    class="form-check-label fw-semibold"
                                    for="esTratamiento"
                                >

                                    Esta cita pertenece a un tratamiento por sesiones

                                </label>

                            </div>

                            <span class="tratamiento-ayuda">

                                <i class="fa-solid fa-circle-info me-1"></i>

                                Activa esta opción si el cliente está realizando
                                un tratamiento dividido en varias sesiones.

                            </span>

                        </div>

                    </div>


                    {{-- CAMPOS DEL TRATAMIENTO --}}

                    <div
                        class="col-12"
                        id="camposTratamiento"
                    >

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
                                    name="tratamiento"
                                    id="tratamiento"
                                    class="form-control @error('tratamiento') is-invalid @enderror"
                                    value="{{ old('tratamiento') }}"
                                    placeholder="Ej.: Depilación láser"
                                >

                                @error('tratamiento')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            <div class="col-12 col-md-4">

                                <label
                                    for="sesiones_totales"
                                    class="form-label fw-semibold"
                                >
                                    Sesiones totales
                                </label>

                                <input
                                    type="number"
                                    name="sesiones_totales"
                                    id="sesiones_totales"
                                    min="1"
                                    max="100"
                                    class="form-control @error('sesiones_totales') is-invalid @enderror"
                                    value="{{ old('sesiones_totales') }}"
                                    placeholder="Ej.: 6"
                                >

                                @error('sesiones_totales')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            <div class="col-12 col-md-4">

                                <label
                                    for="numero_sesion"
                                    class="form-label fw-semibold"
                                >
                                    Número de sesión
                                </label>

                                <input
                                    type="number"
                                    name="numero_sesion"
                                    id="numero_sesion"
                                    min="1"
                                    max="100"
                                    class="form-control @error('numero_sesion') is-invalid @enderror"
                                    value="{{ old('numero_sesion') }}"
                                    placeholder="Ej.: 1"
                                >

                                @error('numero_sesion')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =========================
                 FECHA Y PAGO
            ========================= --}}

            <div class="seccion-cita">

                <div class="titulo-seccion">

                    <div class="titulo-seccion-icon">

                        <i class="fa-solid fa-calendar-days"></i>

                    </div>

                    <span>
                        Fecha y pago
                    </span>

                </div>


                <div class="row g-4">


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
                            name="fecha_cita"
                            id="fecha_cita"
                            class="form-control @error('fecha_cita') is-invalid @enderror"
                            value="{{ old('fecha_cita', now()->format('Y-m-d')) }}"
                            required
                        >

                        @error('fecha_cita')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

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
                            name="hora"
                            id="hora"
                            class="form-control @error('hora') is-invalid @enderror"
                            value="{{ old('hora') }}"
                            required
                        >

                        @error('hora')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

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
                                name="precio"
                                id="precio"
                                class="form-control @error('precio') is-invalid @enderror"
                                value="{{ old('precio') }}"
                                placeholder="0.00"
                                required
                            >

                        </div>

                        @error('precio')

                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    {{-- ABONO --}}

                    <div class="col-12 col-md-6">

                        <label
                            for="abono"
                            class="form-label fw-semibold"
                        >

                            Abono inicial

                            <span class="text-muted fw-normal">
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
                                name="abono"
                                id="abono"
                                class="form-control @error('abono') is-invalid @enderror"
                                value="{{ old('abono') }}"
                                placeholder="0.00"
                            >

                        </div>

                        @error('abono')

                            <div class="text-danger small mt-1">
                                {{ $message }}
                            </div>

                        @enderror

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
                            name="forma_pago"
                            id="forma_pago"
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

                        @error('forma_pago')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>

                </div>

            </div>


            {{-- =========================
                 BOTONES
            ========================= --}}

            <div class="acciones-cita d-flex justify-content-between align-items-center gap-3">

                <a
                    href="{{ route('citas.historial', $cliente->id) }}"
                    class="btn btn-outline-secondary btn-cancelar"
                >

                    <i class="fa-solid fa-arrow-left me-1"></i>

                    Regresar al historial

                </a>


                <button
                    type="submit"
                    class="btn btn-registrar"
                >

                    <i class="fa-solid fa-calendar-check me-1"></i>

                    Registrar cita

                </button>

            </div>


        </form>

    </div>

</div>
```

</div>

{{-- =========================
JAVASCRIPT
========================= --}}

<script>

    document.addEventListener('DOMContentLoaded', function () {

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


        /* =========================
           TRATAMIENTO
        ========================= */

        function configurarTratamiento() {

            const activo =
                esTratamiento.checked;

            camposTratamiento.classList.toggle(
                'd-none',
                !activo
            );

            tratamiento.disabled =
                !activo;

            sesionesTotales.disabled =
                !activo;

            numeroSesion.disabled =
                !activo;

            tratamiento.required =
                activo;

            sesionesTotales.required =
                activo;

            numeroSesion.required =
                activo;

        }


        /* =========================
           FORMA DE PAGO
        ========================= */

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

    });

</script>

@endsection
