@extends('layouts.app')

@section('title', 'Perfiles')

@section('content')

<style>
    .perfiles-hero {
        background: linear-gradient(135deg, #eef5ff, #ffffff);
        border: 0;
        border-radius: 20px;
    }

    .perfil-card {
        border: 0;
        border-radius: 16px;
        overflow: hidden;
        transition: transform .2s ease, box-shadow .2s ease;
        height: 100%;
    }

    .perfil-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 .8rem 1.5rem rgba(0, 0, 0, .12) !important;
    }

    .perfil-card-header {
        background: linear-gradient(135deg, #eaf3ff, #ffffff);
        border-bottom: 1px solid #dbeafe;
    }

    .perfil-avatar {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: #0d6efd;
        color: white;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        font-weight: bold;
        flex-shrink: 0;
    }

    .perfil-info {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 14px;
    }

    .perfil-info p:last-child {
        margin-bottom: 0;
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .perfiles-hero {
        background: linear-gradient(135deg, #212834, #211f24);
    }

    [data-bs-theme="dark"] .perfil-card-header {
        background: linear-gradient(135deg, #212934, #211f24);
        border-bottom: 1px solid #323a45;
    }

    [data-bs-theme="dark"] .perfil-info {
        background: #16181a;
    }
</style>

<div class="container my-4">

    {{-- Encabezado --}}
    <div class="card perfiles-hero shadow-sm mb-4">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex align-items-center">
                <div class="bg-primary-subtle text-primary rounded-3 p-3 me-3">
                    <i class="fa-solid fa-users fs-3"></i>
                </div>

                <div>
                    <h2 class="mb-1">Perfiles de usuarios</h2>
                    <p class="text-muted mb-0">
                        Consulta la información de los usuarios registrados en el sistema.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- Tarjetas --}}
    <div class="row">
        @forelse($perfiles as $perfil)

            @php
                $inicial = strtoupper(substr($perfil->name, 0, 1));
            @endphp

            <div class="col-12 col-md-6 col-xl-4 mb-4">
                <div class="card perfil-card shadow-sm">

                    <div class="perfil-card-header p-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="perfil-avatar">
                                {{ $inicial }}
                            </span>

                            <div>
                                <h5 class="mb-1 fw-bold">
                                    {{ $perfil->name }}
                                </h5>

                                <span class="badge bg-primary">
                                    <i class="fa-solid fa-user me-1"></i>
                                    Usuario
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-3">
                        <div class="perfil-info">

                            <p class="mb-3">
                                <span class="text-muted d-block small"><i class="fa-solid fa-envelope text-primary me-2"></i> Correo electrónico</span>
                                <strong class="text-break">{{ $perfil->email }}</strong>
                            </p>

                            <hr>

                            <p class="mb-3">
                                <i class="fa-solid fa-calendar-plus text-success me-2"></i>
                                <span class="text-muted">Registrado:</span>
                                <strong>
                                    {{ $perfil->created_at->format('d/m/Y h:i A') }}
                                </strong>
                            </p>

                            <p>
                                <i class="fa-solid fa-clock-rotate-left text-warning me-2"></i>
                                <span class="text-muted">Última edición:</span>
                                <strong>
                                    {{ $perfil->updated_at->format('d/m/Y h:i A') }}
                                </strong>
                            </p>

                        </div>
                    </div>

                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fa-solid fa-users-slash text-muted fs-1 mb-3"></i>
                        <h4>No hay perfiles registrados</h4>
                        <p class="text-muted mb-0">
                            Aún no existen usuarios para mostrar.
                        </p>
                    </div>
                </div>
            </div>

        @endforelse
    </div>

</div>

@endsection