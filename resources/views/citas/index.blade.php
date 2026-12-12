@extends('layouts.app')


@section('title', 'Citas pendientes')


@section('content')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600;700&display=swap"rel="stylesheet">


<style>
    .bienvenida-citas {
        background: linear-gradient(135deg, #ffffff, #fdf5f8);
        border: 1px solid #f1dce3;
        border-radius: 18px;
        overflow: hidden;
    }

    .bienvenida-citas h3 {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #2b2d31;
        letter-spacing: -.4px;
    }

    .nombre-usuario {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        color: #c94775;
    }

    .icono-bienvenida {
        width: 52px;
        height: 52px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f8dde7;
        border-radius: 50%;
        color: #c94775;
        font-size: 1.35rem;
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .bienvenida-citas {
        background: linear-gradient(135deg, #211f24, #342128);
        border: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .bienvenida-citas h3 {
        color: #d5d7da;
    }

    [data-bs-theme="dark"] .nombre-usuario {
        color: #dc89a6;
    }

    [data-bs-theme="dark"] .icono-bienvenida {
        background: #342128;
        color: #dc89a6;
    }
</style>

<div class="container my-1">
    <div class="row">
        <div class="col-12">
            <div class="card bienvenida-citas shadow-sm">
                <div class="card-body p-4 p-md-5">
                    <div class="d-flex align-items-center justify-content-center gap-3">
                        <span class="icono-bienvenida">
                            <i class="fa-regular fa-bell"></i>
                        </span>

                        <h3 class="mb-0">
                            Bienvenido a tu gestión de citas,
                            <span class="nombre-usuario">
                                {{ Auth::user()->name }}
                            </span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<br>
<div class="container my-2">

    {{-- Acciones principales --}}
    <div class="card citas-panel shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center mb-4">
                <span class="panel-title-icon bg-primary-subtle text-primary me-3">
                    <i class="fas fa-calendar-days"></i>
                </span>

                <div>
                    <h4 class="mb-0">Gestión de citas</h4>
                    <small class="text-muted">
                        Crea y consulta las citas registradas.
                    </small>
                </div>
            </div>

            <div class="row g-3 acciones-principales">
                <div class="col-12 col-md-6">
                    <a href="{{ route('citas.create') }}"
                       class="btn btn-primary w-100">
                        <i class="fas fa-file-invoice"></i>
                        <span>Nueva cita</span>
                    </a>
                </div>

                <div class="col-6 col-md-3">
                    <a href="{{ route('citas.verPagadas') }}"
                       class="btn btn-outline-success w-100">
                        <i class="fas fa-circle-check"></i>
                        <span>Pagadas</span>
                    </a>
                </div>

                <div class="col-6 col-md-3">
                    <a href="{{ route('citas.historialGeneral') }}"
                       class="btn btn-outline-secondary w-100">
                        <i class="fas fa-box-archive"></i>
                        <span>Historial</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Buscador --}}
    <div class="card citas-panel shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex align-items-center mb-3">
                <span class="panel-title-icon bg-primary-subtle text-primary me-3">
                    <i class="fas fa-search"></i>
                </span>

                <div>
                    <h4 class="mb-0">Buscar cita</h4>
                    <small class="text-muted">
                        Busca por cliente registrado, cliente manual o zona.
                    </small>
                </div>
            </div>

            <form action="{{ route('citas.index') }}" method="GET">
                <div class="row g-2">
                    <div class="col-12 col-md-8">
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-search text-muted"></i>
                            </span>

                            <input type="text"
                                   class="form-control"
                                   value="{{ old('buscar', $buscar) }}"
                                   name="buscar"
                                   placeholder="Ej.: María López o Facial">
                        </div>
                    </div>

                    <div class="col-6 col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            Buscar
                        </button>
                    </div>

                    <div class="col-6 col-md-2">
                        <a href="{{ route('citas.index') }}"
                           class="btn btn-outline-secondary w-100">
                            <i class="fas fa-rotate-left me-1"></i>
                            Limpiar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Reporte --}}
    <div class="card citas-panel reporte-panel shadow-sm">
        <div class="card-body">
            <div class="d-flex align-items-center mb-4">
                <span class="panel-title-icon bg-primary-subtle text-primary me-3">
                    <i class="fas fa-chart-line"></i>
                </span>

                <div>
                    <h4 class="mb-0">Reporte de citas</h4>
                    <small class="text-muted">
                        Genera un reporte seleccionando un rango de fechas.
                    </small>
                </div>
            </div>

            <form action="{{ route('citas.reporte') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-12 col-md-4">
                        <label for="fecha_inicio" class="form-label fw-semibold">
                            Fecha de inicio
                        </label>

                        <input type="date"
                               id="fecha_inicio"
                               name="fecha_inicio"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="fecha_fin" class="form-label fw-semibold">
                            Fecha final
                        </label>

                        <input type="date"
                               id="fecha_fin"
                               name="fecha_fin"
                               class="form-control"
                               required>
                    </div>

                    <div class="col-12 col-md-4">
                        <button type="submit" class="btn btn-outline-primary w-100">
                            <i class="fas fa-file-chart-column me-1"></i>
                            Generar reporte
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

</div>
<br>
<style>
    .citas-contenedor {
        background: #f8f9fa;
        border: 0;
        border-radius: 18px;
    }

    .cita-card {
        border: 0;
        border-radius: 14px;
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .cita-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 .75rem 1.5rem rgba(0, 0, 0, .10) !important;
    }

    .cita-card .card-header {
        background: linear-gradient(135deg, #fdf5f8, #ffffff);
        border-bottom: 1px solid #f1dce3;
    }

    .cita-info {
        background-color: #f8f9fa;
        border-radius: 10px;
        padding: 12px;
    }

    .cita-info p:last-child {
        margin-bottom: 0;
    }

    .acciones-cita .btn {
        border-radius: 8px;
    }
    
    #nene{
        color: #c94775;
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .citas-contenedor {
        background: #16181a;
    }

    [data-bs-theme="dark"] .cita-card .card-header {
        background: linear-gradient(135deg, #342128, #211f24);
        border-bottom: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .cita-info {
        background-color: #16181a;
    }

    [data-bs-theme="dark"] #nene {
        color: #dc89a6;
    }
</style>
<div class="row">
    <div class="col-12">
        <div class="card citas-contenedor shadow-sm">
            <div class="card-body p-3 p-md-4">

                <div class="row">
                    @forelse($citas as $cita)

                        @php
                            $nombreCliente = $cita->cliente
                                ? $cita->cliente->nombre . ' ' . $cita->cliente->apellido
                                : $cita->cliente_manual;

                            $abono = $cita->abono ?? 0;
                            $saldo = $cita->precio - $abono;
                        @endphp

                        <div class="col-12 col-md-6 col-xl-4 mb-4">
                            <div class="card cita-card shadow-sm h-100">

                                <div class="card-header p-3">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div>
                                            <h5 class="fw-bold mb-1">
                                                <i class="fa-solid fa-user me-1" id="nene"></i>
                                                {{ $nombreCliente }}
                                            </h5>

                                            <small class="text-muted">
                                                <i class="fa-solid fa-calendar-days me-1"></i>
                                                {{ optional($cita->fecha_cita)->format('d/m/Y') }}

                                                <span class="mx-1">•</span>

                                                <i class="fa-solid fa-clock me-1"></i>
                                                {{ \Illuminate\Support\Str::substr($cita->hora, 0, 5) }}
                                            </small>
                                        </div>

                                        <span class="estado estado-pendiente">
                                            {{ $cita->estado }}
                                        </span>
                                    </div>
                                </div>

                                <div class="card-body p-3 d-flex flex-column">

                                    <div class="mb-3">
                                        <span class="text-muted small d-block mb-1">
                                            <i class="fa-solid fa-spa text-primary me-1"></i>
                                            ZONAS A TRABAJAR
                                        </span>

                                        <strong>{{ $cita->zonas }}</strong>
                                    </div>

                                    <div class="cita-info mb-3">
                                        <p class="d-flex justify-content-between">
                                            <span class="text-muted">Precio</span>
                                            <strong>
                                                Lps. {{ number_format($cita->precio, 2) }}
                                            </strong>
                                        </p>

                                        <p class="d-flex justify-content-between">
                                            <span class="text-muted">Abono</span>
                                            <strong class="text-success">
                                                Lps. {{ number_format($abono, 2) }}
                                            </strong>
                                        </p>

                                        <p class="d-flex justify-content-between">
                                            <span class="text-muted">Saldo pendiente</span>
                                            <strong class="{{ $saldo > 0 ? 'text-danger' : 'text-success' }}">
                                                Lps. {{ number_format($saldo, 2) }}
                                            </strong>
                                        </p>
                                    </div>

                                    <div class="mt-auto">
                                        <div class="d-flex flex-wrap gap-2 acciones-cita">

                                            <a href="{{ route('citas.edit', $cita->id) }}"
                                               class="btn btn-outline-primary btn-sm">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                                Editar
                                            </a>

                                            <a href="{{ route('citas.abonar', $cita) }}"
                                               class="btn btn-outline-success btn-sm">
                                                <i class="fa-solid fa-money-bill-wave"></i>
                                                Abonar
                                            </a>

                                            <a href="#"
                                               class="btn btn-outline-secondary btn-sm"
                                               onclick="mostrarHistorial(
                                                   {{ $cita->id }},
                                                   @json($cita->cliente_id)
                                               )">
                                                <i class="fa-solid fa-clock-rotate-left"></i>
                                                Historial
                                            </a>

                                            <a href="{{ route('citas.pdf', $cita->id) }}"
                                               target="_blank"
                                               class="btn btn-outline-secondary btn-sm">
                                                <i class="fa-solid fa-file-pdf"></i>
                                                PDF
                                            </a>

                                            <form action="{{ route('citas.cancelar', $cita->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('¿Deseas cancelar esta cita?')">
                                                @csrf
                                                @method('PUT')

                                                <button type="submit"
                                                        class="btn btn-outline-danger btn-sm">
                                                    <i class="fa-solid fa-ban"></i>
                                                    Cancelar
                                                </button>
                                            </form>

                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                    @empty

                        <div class="col-12">
                            <div class="card border-0 shadow-sm">
                                <div class="card-body text-center py-5">
                                    <i class="fa-solid fa-calendar-xmark text-primary fs-1 mb-3"></i>

                                    <h4>No se encontraron citas</h4>

                                    @if($buscar)
                                        <p class="text-muted mb-0">
                                            No hay resultados para:
                                            <strong>"{{ $buscar }}"</strong>.
                                        </p>
                                    @else
                                        <p class="text-muted mb-0">
                                            Aún no hay citas pendientes registradas.
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>

                    @endforelse
                </div>

                @if(method_exists($citas, 'links'))
                    <div class="d-flex justify-content-center mt-3">
                        {{ $citas->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>








<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

function mostrarHistorial(citaId, clienteId) {

    // CLIENTE REGISTRADO
    if (clienteId !== null) {

        window.location.href =
            "{{ route('citas.historial', ':cliente') }}"
            .replace(':cliente', clienteId);

        return;
    }


    // CLIENTE MANUAL
    Swal.fire({

        icon: 'info',

        title: 'Cliente no registrado',

        text: 'Para consultar el historial de este cliente primero debes registrarlo.',

        showCancelButton: true,

        confirmButtonText: 'Registrar cliente',

        cancelButtonText: 'Cancelar',

        confirmButtonColor: '#198754',

        cancelButtonColor: '#dc3545'

    }).then((result) => {

        if (result.isConfirmed) {

            window.location.href =
                "{{ route('clientes.registrarDesdeCita', ':cita') }}"
                .replace(':cita', citaId);

        }

    });

}

</script>
@endsection
