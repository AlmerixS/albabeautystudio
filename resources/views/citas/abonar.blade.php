@extends('layouts.app')

@section('title', 'Registrar Abono')

@section('content')

<div class="container py-4">

    {{-- ENCABEZADO --}}
    <div class="alba-encabezado mb-4">
        <div class="d-flex align-items-center">
            <div class="alba-icono verde me-3">
                <i class="fa-solid fa-money-bill-wave"></i>
            </div>
            <div>
                <h3>Registrar abono</h3>
                <p>
                    @if($cita->cliente)
                        {{ $cita->cliente->nombre }}
                        {{ $cita->cliente->apellido }}
                    @else
                        {{ $cita->cliente_manual }}
                    @endif
                </p>
            </div>
        </div>
    </div>


    {{-- INFORMACIÓN DE LA CITA --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <strong>Información de la cita</strong>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <strong>Cliente:</strong>

                    @if($cita->cliente)
                        {{ $cita->cliente->nombre }}
                        {{ $cita->cliente->apellido }}
                    @else
                        {{ $cita->cliente_manual }}
                    @endif
                </div>


                <div class="col-md-6 mb-3">
                    <strong>Zonas:</strong>
                    {{ $cita->zonas }}
                </div>


                <div class="col-md-4 mb-3">
                    <strong>Precio:</strong>

                    <span class="fw-semibold">
                        L. {{ number_format($cita->precio, 2) }}
                    </span>
                </div>


                <div class="col-md-4 mb-3">
                    <strong>Abonado:</strong>

                    <span class="text-success">
                        L. {{ number_format($cita->abono ?? 0, 2) }}
                    </span>
                </div>


                <div class="col-md-4 mb-3">
                    <strong>Saldo pendiente:</strong>

                    <span class="{{ $cita->saldo_pendiente > 0 ? 'text-danger' : 'text-success' }}">
                        L. {{ number_format($cita->saldo_pendiente, 2) }}
                    </span>
                </div>

            </div>

        </div>
    </div>


    {{-- REGISTRAR NUEVO ABONO --}}
    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <strong>Registrar nuevo abono</strong>
        </div>

        <div class="card-body">

            @if($cita->saldo_pendiente > 0)

                <form action="{{ route('citas.abonar', $cita->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')


                    <div class="row">

                        {{-- MONTO --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                <strong>Monto a abonar</strong>
                            </label>

                            <input
                                type="number"
                                name="monto"
                                class="form-control"
                                required
                                min="0.01"
                                max="{{ $cita->saldo_pendiente }}"
                                step="0.01"
                                placeholder="0.00"
                            >

                            <small class="text-muted">
                                Máximo:
                                L. {{ number_format($cita->saldo_pendiente, 2) }}
                            </small>

                        </div>


                        {{-- FORMA DE PAGO --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                <strong>Forma de pago</strong>
                            </label>

                            <select
                                name="forma_pago"
                                class="form-select"
                                required
                            >
                                <option value="">Seleccione...</option>
                                <option value="Efectivo">Efectivo</option>
                                <option value="Transferencia">
                                    Transferencia
                                </option>
                            </select>

                        </div>


                        {{-- OBSERVACIONES --}}
                        <div class="col-md-4 mb-3">

                            <label class="form-label">
                                <strong>Observaciones</strong>
                            </label>

                            <input
                                type="text"
                                name="observaciones"
                                class="form-control"
                                maxlength="1000"
                                placeholder="Opcional"
                            >

                        </div>

                    </div>


                    <button
                        type="submit"
                        class="btn btn-success w-100"
                    >
                        Registrar Abono
                    </button>

                </form>

            @else

                <div class="alert alert-success text-center mb-0">
                    <strong>
                        Esta cita ya está completamente pagada.
                    </strong>
                </div>

            @endif

        </div>

    </div>


    {{-- HISTORIAL DE ABONOS --}}
    <div class="card shadow-sm">

        <div class="card-header d-flex justify-content-between align-items-center">

            <strong>
                Historial de abonos
            </strong>

            <span class="badge bg-primary">
                {{ $cita->pagos->count() }}
                {{ $cita->pagos->count() == 1 ? 'abono' : 'abonos' }}
            </span>

        </div>


        <div class="card-body p-0">

            @if($cita->pagos->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover mb-0">

                        <thead class="table-light">

                            <tr>
                                <th>#</th>
                                <th>Fecha</th>
                                <th>Monto</th>
                                <th>Forma de pago</th>
                                <th>Observaciones</th>
                            </tr>

                        </thead>


                        <tbody>

                            @foreach($cita->pagos->sortByDesc('fecha_pago') as $pago)

                                <tr>

                                    <td>
                                        {{ $loop->iteration }}
                                    </td>


                                    <td>
                                        {{ $pago->fecha_pago->format('d/m/Y h:i A') }}
                                    </td>


                                    <td>

                                        <strong class="text-success">
                                            L.
                                            {{ number_format($pago->monto, 2) }}
                                        </strong>

                                    </td>


                                    <td>

                                        @if($pago->forma_pago === 'Efectivo')

                                            <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis">
                                                Efectivo
                                            </span>

                                        @elseif($pago->forma_pago === 'Transferencia')

                                            <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis">
                                                Transferencia
                                            </span>

                                        @else

                                            <span class="badge bg-secondary">
                                                {{ $pago->forma_pago }}
                                            </span>

                                        @endif

                                    </td>


                                    <td>
                                        {{ $pago->observaciones ?: 'Sin observaciones' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>


                        <tfoot class="table-light">

                            <tr>

                                <th colspan="2" class="text-end">
                                    Total abonado:
                                </th>

                                <th class="text-success">

                                    L.
                                    {{ number_format($cita->pagos->sum('monto'), 2) }}

                                </th>

                                <th colspan="2"></th>

                            </tr>

                        </tfoot>

                    </table>

                </div>

            @else

                <div class="text-center p-4">

                    <p class="text-muted mb-0">
                        Esta cita todavía no tiene abonos registrados.
                    </p>

                </div>

            @endif

        </div>

    </div>


    {{-- CANCELAR --}}
    <div class="mt-3">

        <a
            href="{{ route('citas.index') }}"
            class="btn btn-secondary w-100"
        >
            Volver a citas
        </a>

    </div>

</div>

@endsection