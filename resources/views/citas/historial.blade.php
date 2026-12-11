@extends('layouts.app')

@section('title', 'Historial de citas')

@section('content')

@vite(['resources/css/historial.css'])

<div class="historial-container">

    {{-- ENCABEZADO --}}
    <div class="historial-header">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>

                <h2>
                    Historial de citas
                </h2>

                <p>
                    Consulta todas las citas registradas para este cliente.
                </p>

            </div>

            <a href="{{ route('citas.index') }}" class="btn-volver">
                ← Volver a citas
            </a>
          

        </div>

    </div>


    {{-- INFORMACIÓN DEL CLIENTE --}}
       @if($clienteModel)
        <div class="cliente-card">
            <div class="cliente-info">
                <div class="cliente-avatar">
                    {{ strtoupper(substr($clienteModel->nombre, 0, 1)) }}
                </div>
                <div>
                    <h5>
                        {{ $clienteModel->nombre }}
                        {{ $clienteModel->apellido }}
                    </h5>
                    <span>
                        Historial de atención
                    </span>
                </div>
            </div>

            <div class="cliente-acciones">
               <div class="cliente-acciones">

    <a
        href="{{ route('citas.createDesdeHistorial', ['cliente' => $clienteModel->id]) }}"
        class="btn btn-outline-primary"
    >
        <i class="fa-solid fa-calendar-plus me-1"></i>
        Nueva cita
    </a>

</div>
            </div>
        </div>
    @endif


    {{-- CITAS --}}
           <div class="historial-header">

            <div class="historial-titulo">

                <h4>
                    Historial
                </h4>

                <span class="badge-total">
                    {{ $citas->count() }}
                    {{ $citas->count() == 1 ? 'cita' : 'citas' }}
                </span>

            </div>


            <form
                method="GET"
                action="{{ route('citas.historial', $clienteModel->id) }}"
                class="historial-buscador">

                <div class="buscador-wrapper">

                    <i class="fa-solid fa-magnifying-glass buscador-icono"></i>

                    <input
                        type="text"
                        name="buscar"
                        placeholder="Buscar en el historial..."
                        value="{{ $buscar ?? '' }}">

                    @if(!empty($buscar))

                        <a
                            href="{{ route('citas.historial', $clienteModel->id) }}"
                            class="btn-limpiar"
                            title="Limpiar búsqueda">

                            <i class="fa-solid fa-xmark"></i>

                        </a>

                    @endif

                    <button
                        type="submit"
                        class="btn-buscar"
                        title="Buscar">

                        <i class="fa-solid fa-arrow-right"></i>

                    </button>

                </div>

            </form>

        </div>


        @if($citas->count() > 0)

            <div class="timeline">

                @foreach($citas as $cita)

                    <div class="cita-item">

                        <div class="timeline-dot"></div>

                        <div class="cita-content">

                            <div class="cita-top">

                                <div>

                                    <div class="cita-fecha">

                                        📅 {{ \Carbon\Carbon::parse($cita->fecha_cita)->format('d/m/Y') }}

                                    </div>

                                    <div class="cita-hora">

                                        🕐 {{ $cita->hora }}

                                    </div>

                                </div>


                                @php

                                    $estado = strtolower($cita->estado ?? 'pendiente');

                                @endphp

                                <span class="estado
                                    @if($estado == 'completada') estado-completada
                                    @elseif($estado == 'cancelada') estado-cancelada
                                    @else estado-pendiente
                                    @endif">

                                    {{ ucfirst($estado) }}

                                </span>

                            </div>


                            <div class="cita-info">

                                <div class="info-item">

                                    <span class="info-label">
                                        Servicio
                                    </span>

                                    <span class="info-value">
                                        {{ $cita->zonas ?? 'No especificado' }}
                                    </span>

                                </div>


                                @if($cita->observaciones)

                                    <div class="info-item">

                                        <span class="info-label">
                                            Observaciones
                                        </span>

                                        <span class="info-value">
                                            {{ $cita->observaciones }}
                                        </span>

                                    </div>

                                @endif

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="empty-state">

                <div class="empty-icon">
                    📅
                </div>

                <h5>
                    No hay citas registradas
                </h5>

                <p>
                    Este cliente todavía no tiene citas en su historial.
                </p>

            </div>

        @endif

    </div>

</div>

@endsection