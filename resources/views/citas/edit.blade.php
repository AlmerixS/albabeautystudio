@extends('layouts.app')

@section('title', 'Editar cita')

@section('content')

@php
    $tipoClienteInicial = old(
        'cliente_manual',
        $cita->cliente_manual
    ) ? 'nuevo' : 'registrado';

    $tratamientoActual = old('tratamiento', $cita->tratamiento);

    $tieneTratamiento = !empty($tratamientoActual);

    $totalAbonado = $cita->pagos->sum('monto');
@endphp

<style>
    .encabezado-cita {
        background: linear-gradient(135deg, #fff4f7, #ffffff);
    }

    .icono-cita {
        background: #f8d7e2;
        color: #c94775;
    }

    [data-bs-theme="dark"] .encabezado-cita {
        background: linear-gradient(135deg, #342128, #211f24);
    }

    [data-bs-theme="dark"] .icono-cita {
        background: #3d2730;
        color: #e88fb0;
    }
</style>

<div class="container my-4">

    <div class="card border-0 shadow-sm mb-4"
         style="border-radius: 18px; overflow: hidden;">
        <div class="card-body p-4 encabezado-cita">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex align-items-center">
                    <div class="rounded-3 me-3 d-flex align-items-center justify-content-center icono-cita"
                         style="width: 54px; height: 54px;">
                        <i class="fa-solid fa-pen-to-square fs-4"></i>
                    </div>

                    <div>
                        <h2 class="mb-1">Editar cita</h2>
                        <p class="text-muted mb-0">
                            Actualiza la información sin alterar el historial de pagos.
                        </p>
                    </div>
                </div>

                <a href="{{ route('citas.index') }}"
                   class="btn btn-outline-secondary">
                    <i class="fa-solid fa-arrow-left me-1"></i>
                    Regresar
                </a>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="fa-solid fa-circle-check me-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <strong>Revisa los siguientes campos:</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        {{-- Formulario --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 18px;">
                <div class="card-body p-3 p-md-4">

                    <form action="{{ route('citas.update', $cita) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <h5 class="mb-3">
                            <i class="fa-solid fa-user text-primary me-1"></i>
                            Cliente
                        </h5>

                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Tipo de cliente</label>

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
                                <label class="form-label fw-semibold">Cliente</label>

                                <select name="cliente_id"
                                        id="cliente_id"
                                        class="form-select">
                                    <option value="">Seleccione un cliente</option>

                                    @foreach($clientes as $cliente)
                                        <option value="{{ $cliente->id }}"
                                            @selected(old('cliente_id', $cita->cliente_id) == $cliente->id)>
                                            {{ $cliente->nombre }} {{ $cliente->apellido }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12" id="clienteNuevo">
                                <label class="form-label fw-semibold">
                                    Nombre del cliente
                                </label>

                                <input type="text"
                                       name="cliente_manual"
                                       id="cliente_manual"
                                       class="form-control"
                                       value="{{ old('cliente_manual', $cita->cliente_manual) }}"
                                       placeholder="Nombre completo del cliente">
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-3 mt-4">
                            <i class="fa-solid fa-spa text-primary me-1"></i>
                            Servicio y tratamiento
                        </h5>

                        <div class="row g-3 mb-4">
                            <div class="col-12">
                                <label class="form-label fw-semibold">
                                    Zonas a trabajar
                                </label>

                                <textarea name="zonas"
                                          class="form-control"
                                          rows="2"
                                          required>{{ old('zonas', $cita->zonas) }}</textarea>
                            </div>

                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input type="checkbox"
                                           class="form-check-input"
                                           role="switch"
                                           id="esTratamiento"
                                           @checked($tieneTratamiento)>

                                    <label class="form-check-label fw-semibold"
                                           for="esTratamiento">
                                        Tratamiento por sesiones
                                    </label>
                                </div>
                            </div>

                            <div id="camposTratamiento">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Tratamiento
                                        </label>

                                        <input type="text"
                                               id="tratamiento"
                                               name="tratamiento"
                                               class="form-control"
                                               value="{{ old('tratamiento', $cita->tratamiento) }}"
                                               placeholder="Ej.: Depilación láser">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Sesiones totales
                                        </label>

                                        <input type="number"
                                               id="sesiones_totales"
                                               name="sesiones_totales"
                                               min="1"
                                               max="100"
                                               class="form-control"
                                               value="{{ old('sesiones_totales', $cita->sesiones_totales) }}">
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">
                                            Número de sesión
                                        </label>

                                        <input type="number"
                                               id="numero_sesion"
                                               name="numero_sesion"
                                               min="1"
                                               max="100"
                                               class="form-control"
                                               value="{{ old('numero_sesion', $cita->numero_sesion) }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-3 mt-4">
                            <i class="fa-solid fa-calendar-days text-primary me-1"></i>
                            Fecha y precio
                        </h5>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Fecha</label>

                                <input type="date"
                                       name="fecha_cita"
                                       class="form-control"
                                       value="{{ old('fecha_cita', $cita->fecha_cita->format('Y-m-d')) }}"
                                       required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Hora</label>

                                <input type="time"
                                       name="hora"
                                       class="form-control"
                                       value="{{ old('hora', $cita->hora) }}"
                                       required>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Precio total</label>

                                <div class="input-group">
                                    <span class="input-group-text">L.</span>

                                    <input type="number"
                                           step="0.01"
                                           min="0.01"
                                           name="precio"
                                           class="form-control"
                                           value="{{ old('precio', $cita->precio) }}"
                                           required>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-4">
                            <a href="{{ route('citas.index') }}"
                               class="btn btn-outline-secondary">
                                Cancelar
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-1"></i>
                                Guardar cambios
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>

        {{-- Resumen e historial --}}
        <div class="col-lg-4">

            <div class="card border-0 shadow-sm mb-4" style="border-radius: 18px;">
                <div class="card-body">
                    <h5 class="mb-3">
                        <i class="fa-solid fa-wallet text-success me-1"></i>
                        Resumen de pago
                    </h5>

                    <p class="d-flex justify-content-between">
                        <span class="text-muted">Precio total</span>
                        <strong>L. {{ number_format($cita->precio, 2) }}</strong>
                    </p>

                    <p class="d-flex justify-content-between">
                        <span class="text-muted">Total abonado</span>
                        <strong class="text-success">
                            L. {{ number_format($totalAbonado, 2) }}
                        </strong>
                    </p>

                    <p class="d-flex justify-content-between mb-3">
                        <span class="text-muted">Saldo pendiente</span>
                        <strong class="{{ $cita->saldo_pendiente > 0 ? 'text-danger' : 'text-success' }}">
                            L. {{ number_format($cita->saldo_pendiente, 2) }}
                        </strong>
                    </p>

                    @if($cita->saldo_pendiente > 0 && $cita->estado !== 'Cancelada')
                        <a href="{{ route('citas.abonar', $cita) }}"
                           class="btn btn-success w-100">
                            <i class="fa-solid fa-money-bill-wave me-1"></i>
                            Registrar abono
                        </a>
                    @endif
                </div>
            </div>

            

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

    tipoCliente.addEventListener('change', configurarTipoCliente);
    esTratamiento.addEventListener('change', configurarTratamiento);

    configurarTipoCliente();
    configurarTratamiento();
</script>

@endsection