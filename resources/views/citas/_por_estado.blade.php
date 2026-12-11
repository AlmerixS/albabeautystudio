{{--
    Listado de citas de un estado (Pagadas / Canceladas).

    Variables:
      $citas        Paginador de citas
      $buscar       Texto buscado
      $titulo       Título del encabezado
      $descripcion  Texto bajo el título
      $ruta         Nombre de la ruta de este listado (para buscar y limpiar)
      $icono        Ícono de Font Awesome del encabezado
      $tono         verde | rojo  (color del estado, según el patrón de la app)
      $estado       pagada | cancelada (clase de la etiqueta de estado)
      $vacio        Mensaje cuando no hay citas
--}}

<style>
    .cita-estado-card {
        border: 0;
        border-radius: 14px;
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    @media (hover: hover) and (pointer: fine) {
        .cita-estado-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 .75rem 1.5rem rgba(0, 0, 0, .08) !important;
        }
    }

    .cita-estado-card .card-header {
        background: linear-gradient(135deg, #fdf5f8, #ffffff);
        border-bottom: 1px solid #f1dce3;
    }

    .cita-estado-card .detalle-cita {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 12px;
    }

    .cita-estado-card .detalle-cita p:last-child {
        margin-bottom: 0;
    }

    .cita-estado-card .acciones-cita .btn {
        border-radius: 8px;
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .cita-estado-card .card-header {
        background: linear-gradient(135deg, #342128, #211f24);
        border-bottom: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .cita-estado-card .detalle-cita {
        background: #16181a;
    }
</style>

<div class="row">
    <div class="col-12">

        {{-- Encabezado --}}
        <div class="alba-encabezado mb-4">
            <div class="row align-items-center g-3">
                <div class="col-md-8">
                    <div class="d-flex align-items-center">
                        <div class="alba-icono {{ $tono }} me-3">
                            <i class="fa-solid {{ $icono }}"></i>
                        </div>
                        <div>
                            <h3>{{ $titulo }}</h3>
                            <p>{{ $descripcion }}</p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 d-flex flex-wrap gap-2 justify-content-md-end">
                    <a href="{{ route('citas.index') }}" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-arrow-left me-1"></i>
                        Pendientes
                    </a>
                    <a href="{{ route('citas.historialGeneral', ['estado' => $estado === 'pagada' ? 'pagadas' : 'canceladas']) }}"
                       class="btn btn-outline-primary">
                        <i class="fa-solid fa-box-archive me-1"></i>
                        Historial
                    </a>
                </div>
            </div>
        </div>

        {{-- Buscador --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-3">
                <form action="{{ route($ruta) }}" method="GET">
                    <div class="row g-2 align-items-center">
                        <div class="col-md-9">
                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </span>
                                <input type="text"
                                       name="buscar"
                                       class="form-control"
                                       value="{{ $buscar }}"
                                       placeholder="Buscar por cliente o zona a trabajar...">
                            </div>
                        </div>

                        <div class="col-md-3 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100">
                                Buscar
                            </button>

                            @if($buscar)
                                <a href="{{ route($ruta) }}"
                                   class="btn btn-outline-secondary"
                                   title="Limpiar búsqueda">
                                    <i class="fa-solid fa-xmark"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Listado --}}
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
                    <div class="card cita-estado-card shadow-sm h-100">

                        <div class="card-header p-3">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <h5 class="mb-1 fw-bold">
                                        <i class="fa-solid fa-user text-primary me-1"></i>
                                        {{ $nombreCliente }}
                                    </h5>
                                    <small class="text-muted">
                                        <i class="fa-solid fa-calendar-days me-1"></i>
                                        {{ optional($cita->fecha_cita)->format('d/m/Y') }} · {{ \Illuminate\Support\Str::substr($cita->hora, 0, 5) }}
                                    </small>
                                </div>

                                <span class="estado estado-{{ $estado }}">
                                    {{ $cita->estado }}
                                </span>
                            </div>
                        </div>

                        <div class="card-body d-flex flex-column p-3">
                            <p class="mb-3">
                                <i class="fa-solid fa-spa text-primary me-1"></i>
                                <strong>Zonas:</strong> {{ $cita->zonas }}
                            </p>

                            <div class="detalle-cita mb-3">
                                <p class="d-flex justify-content-between">
                                    <span class="text-muted">Precio</span>
                                    <strong>Lps. {{ number_format($cita->precio, 2) }}</strong>
                                </p>

                                <p class="d-flex justify-content-between">
                                    <span class="text-muted">Abonado</span>
                                    <strong class="text-success">Lps. {{ number_format($abono, 2) }}</strong>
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
                                        <i class="fa-solid fa-receipt"></i>
                                        Pagos
                                    </a>

                                    <a href="{{ route('citas.pdf', $cita->id) }}"
                                       target="_blank"
                                       class="btn btn-outline-secondary btn-sm">
                                        <i class="fa-solid fa-file-pdf"></i>
                                        PDF
                                    </a>

                                    @if($cita->estado !== 'Cancelada')
                                        <form action="{{ route('citas.cancelar', $cita->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Deseas cancelar esta cita?')">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="fa-solid fa-ban"></i>
                                                Cancelar
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            @empty

                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="fa-solid {{ $icono }} text-primary fs-1 mb-3"></i>

                            @if($buscar)
                                <h4>Sin resultados</h4>
                                <p class="text-muted mb-3">
                                    No se encontraron citas para <strong>"{{ $buscar }}"</strong>.
                                </p>
                                <a href="{{ route($ruta) }}" class="btn btn-outline-secondary">
                                    Limpiar búsqueda
                                </a>
                            @else
                                <h4>{{ $vacio }}</h4>
                                <p class="text-muted mb-3">Las de fechas anteriores se guardan en el historial.</p>
                                <a href="{{ route('citas.historialGeneral', ['estado' => $estado === 'pagada' ? 'pagadas' : 'canceladas']) }}"
                                   class="btn btn-outline-primary">
                                    Ver historial
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

            @endforelse
        </div>

        @if($citas->hasPages())
            <div class="d-flex justify-content-center mt-3">
                {{ $citas->links() }}
            </div>
        @endif

    </div>
</div>
