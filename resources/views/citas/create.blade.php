@extends('layouts.app')

@section('title', 'Registrar cita')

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

    [data-bs-theme="dark"] .seccion-cita {
        background: #16181a;
    }

    [data-bs-theme="dark"] .titulo-seccion-cita {
        color: #c9ced2;
    }
</style>

@php
    $tipoClienteInicial = old('cliente_manual') ? 'nuevo' : 'registrado';
    $tieneTratamiento = old('tratamiento') ? true : false;
    $tieneAbono = old('abono', 0) > 0;
@endphp

<div class="container my-4">

    <div class="card cita-hero shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex align-items-center">
                <span class="cita-icono me-3">
                    <i class="fa-solid fa-calendar-plus"></i>
                </span>

                <div>
                    <h2 class="mb-1">Registrar nueva cita</h2>
                    <p class="text-muted mb-0">
                        Programa la cita, registra el pago inicial y configura sesiones si aplica.
                    </p>
                </div>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <div class="d-flex gap-2">
                <i class="fa-solid fa-circle-exclamation fs-5"></i>

                <div>
                    <strong>Revisa los siguientes campos:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <div class="card formulario-cita shadow-sm">
        <div class="card-body p-3 p-md-4">

            <form action="{{ route('citas.store') }}" method="POST">
                @csrf

                {{-- Cliente --}}
                <div class="seccion-cita mb-4">
                    <p class="titulo-seccion-cita">
                        <i class="fa-solid fa-user text-primary me-1"></i>
                        Cliente
                    </p>

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="tipoCliente" class="form-label fw-semibold">
                                Tipo de cliente
                            </label>

                            <select id="tipoCliente" class="form-select">
                                <option value="registrado"
                                    @selected($tipoClienteInicial === 'registrado')>
                                    Cliente registrado
                                </option>

                                <option value="nuevo"
                                    @selected($tipoClienteInicial === 'nuevo')>
                                    Cliente nuevo
                                </option>
                            </select>
                        </div>

                        <div class="col-12" id="clienteRegistrado">
                            <label for="cliente_id" class="form-label fw-semibold">
                                Seleccionar cliente
                            </label>

                            <select name="cliente_id"
                                    id="cliente_id"
                                    class="form-select @error('cliente_id') is-invalid @enderror">
                                <option value="">Seleccione un cliente</option>

                                @foreach($clientes as $cliente)
                                    <option value="{{ $cliente->id }}"
                                        @selected(old('cliente_id') == $cliente->id)>
                                        {{ $cliente->nombre }} {{ $cliente->apellido }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12" id="clienteNuevo">
                            <label for="cliente_manual" class="form-label fw-semibold">
                                Nombre del cliente
                            </label>

                            <input type="text"
                                   id="cliente_manual"
                                   class="form-control @error('cliente_manual') is-invalid @enderror"
                                   name="cliente_manual"
                                   value="{{ old('cliente_manual') }}"
                                   placeholder="Ingrese el nombre completo del cliente">
                        </div>
                    </div>
                </div>

                {{-- Servicio --}}
                <div class="seccion-cita mb-4">
                    <p class="titulo-seccion-cita">
                        <i class="fa-solid fa-spa text-primary me-1"></i>
                        Servicio y tratamiento
                    </p>

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="zonas" class="form-label fw-semibold">
                                Zonas a trabajar <span class="text-danger">*</span>
                            </label>

                            <textarea name="zonas"
                                      id="zonas"
                                      rows="2"
                                      class="form-control @error('zonas') is-invalid @enderror"
                                      placeholder="Ej.: Axilas, bikini y piernas"
                                      required>{{ old('zonas') }}</textarea>
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input"
                                       type="checkbox"
                                       role="switch"
                                       id="esTratamiento"
                                       @checked($tieneTratamiento)>

                                <label class="form-check-label fw-semibold"
                                       for="esTratamiento">
                                    Esta cita pertenece a un tratamiento por sesiones
                                </label>
                            </div>

                            <small class="text-muted">
                                Ejemplo: Depilación láser, sesión 2 de 6.
                            </small>
                        </div>

                        <div id="camposTratamiento">
                            <div class="row g-3">
                                <div class="col-12 col-md-4">
                                    <label for="tratamiento" class="form-label fw-semibold">
                                        Tratamiento
                                    </label>

                                    <input type="text"
                                           id="tratamiento"
                                           name="tratamiento"
                                           class="form-control @error('tratamiento') is-invalid @enderror"
                                           value="{{ old('tratamiento') }}"
                                           placeholder="Ej.: Depilación láser">
                                </div>

                                <div class="col-6 col-md-4">
                                    <label for="sesiones_totales" class="form-label fw-semibold">
                                        Sesiones totales
                                    </label>

                                    <input type="number"
                                           id="sesiones_totales"
                                           name="sesiones_totales"
                                           min="1"
                                           max="100"
                                           class="form-control @error('sesiones_totales') is-invalid @enderror"
                                           value="{{ old('sesiones_totales') }}"
                                           placeholder="Ej.: 6">
                                </div>

                                <div class="col-6 col-md-4">
                                    <label for="numero_sesion" class="form-label fw-semibold">
                                        Número de sesión
                                    </label>

                                    <input type="number"
                                           id="numero_sesion"
                                           name="numero_sesion"
                                           min="1"
                                           max="100"
                                           class="form-control @error('numero_sesion') is-invalid @enderror"
                                           value="{{ old('numero_sesion') }}"
                                           placeholder="Ej.: 1">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Cita y pago --}}
                <div class="seccion-cita mb-4">
                    <p class="titulo-seccion-cita">
                        <i class="fa-solid fa-calendar-days text-primary me-1"></i>
                        Fecha y pago
                    </p>

                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label for="fecha_cita" class="form-label fw-semibold">
                                Fecha de cita <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   id="fecha_cita"
                                   name="fecha_cita"
                                   class="form-control @error('fecha_cita') is-invalid @enderror"
                                   value="{{ old('fecha_cita', now()->format('Y-m-d')) }}"
                                   required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="hora" class="form-label fw-semibold">
                                Hora <span class="text-danger">*</span>
                            </label>

                            <input type="time"
                                   id="hora"
                                   name="hora"
                                   class="form-control @error('hora') is-invalid @enderror"
                                   value="{{ old('hora') }}"
                                   required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="precio" class="form-label fw-semibold">
                                Precio total <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <span class="input-group-text">L.</span>

                                <input type="number"
                                       step="0.01"
                                       min="0.01"
                                       id="precio"
                                       name="precio"
                                       class="form-control @error('precio') is-invalid @enderror"
                                       value="{{ old('precio') }}"
                                       placeholder="0.00"
                                       required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="abono" class="form-label fw-semibold">
                                Abono inicial <span class="text-muted">(opcional)</span>
                            </label>

                            <div class="input-group">
                                <span class="input-group-text">L.</span>

                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       id="abono"
                                       name="abono"
                                       class="form-control @error('abono') is-invalid @enderror"
                                       value="{{ old('abono') }}"
                                       placeholder="0.00">
                            </div>
                        </div>

                        <div class="col-12 col-md-6" id="contenedorFormaPago">
                            <label for="forma_pago" class="form-label fw-semibold">
                                Forma de pago del abono
                            </label>

                            <select id="forma_pago"
                                    name="forma_pago"
                                    class="form-select @error('forma_pago') is-invalid @enderror">
                                <option value="">Seleccione una opción</option>

                                <option value="Efectivo"
                                    @selected(old('forma_pago') === 'Efectivo')>
                                    Efectivo
                                </option>

                                <option value="Transferencia"
                                    @selected(old('forma_pago') === 'Transferencia')>
                                    Transferencia
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 border-top pt-3">
                    <a href="{{ route('citas.index') }}"
                       class="btn btn-outline-secondary">
                        <i class="fa-solid fa-arrow-left me-1"></i>
                        Regresar
                    </a>

                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-calendar-check me-1"></i>
                        Registrar cita
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

<script>
    const tipoCliente = document.getElementById('tipoCliente');
    const clienteRegistrado = document.getElementById('clienteRegistrado');
    const clienteNuevo = document.getElementById('clienteNuevo');

    const selectCliente = document.getElementById('cliente_id');
    const inputClienteManual = document.getElementById('cliente_manual');

    const esTratamiento = document.getElementById('esTratamiento');
    const camposTratamiento = document.getElementById('camposTratamiento');

    const tratamiento = document.getElementById('tratamiento');
    const sesionesTotales = document.getElementById('sesiones_totales');
    const numeroSesion = document.getElementById('numero_sesion');

    const abono = document.getElementById('abono');
    const contenedorFormaPago = document.getElementById('contenedorFormaPago');
    const formaPago = document.getElementById('forma_pago');

    function configurarTipoCliente() {
        const esClienteNuevo = tipoCliente.value === 'nuevo';

        clienteRegistrado.classList.toggle('d-none', esClienteNuevo);
        clienteNuevo.classList.toggle('d-none', !esClienteNuevo);

        selectCliente.disabled = esClienteNuevo;
        inputClienteManual.disabled = !esClienteNuevo;

        selectCliente.required = !esClienteNuevo;
        inputClienteManual.required = esClienteNuevo;
    }

    function configurarTratamiento() {
        const activo = esTratamiento.checked;

        camposTratamiento.classList.toggle('d-none', !activo);

        [tratamiento, sesionesTotales, numeroSesion].forEach(campo => {
            campo.disabled = !activo;
            campo.required = activo;
        });
    }

    function configurarFormaPago() {
        const tieneAbono = Number(abono.value) > 0;

        contenedorFormaPago.classList.toggle('d-none', !tieneAbono);

        formaPago.disabled = !tieneAbono;
        formaPago.required = tieneAbono;

        if (!tieneAbono) {
            formaPago.value = '';
        }
    }

    tipoCliente.addEventListener('change', configurarTipoCliente);
    esTratamiento.addEventListener('change', configurarTratamiento);
    abono.addEventListener('input', configurarFormaPago);

    configurarTipoCliente();
    configurarTratamiento();
    configurarFormaPago();
</script>

@endsection