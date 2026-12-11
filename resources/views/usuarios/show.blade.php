@extends('layouts.app')

@section('title', 'Ingresos de ' . $usuario->name)

@section('content')

<style>
    .usuarios-container {
        padding: 30px;
        background: #f8f9fa;
        min-height: 100vh;
    }

    .usuarios-header {
        background: linear-gradient(135deg, #ffffff, #fdf5f8);
        border-radius: 20px;
        padding: 26px 30px;
        margin-bottom: 22px;
        border: 1px solid #f1dce3;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
    }

    .avatar-grande {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: #f4e9ed;
        color: #c4577d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 24px;
        flex-shrink: 0;
    }

    .tarjeta {
        background: white;
        border-radius: 18px;
        border: 1px solid #eee;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
        overflow: hidden;
    }

    .tabla-ingresos {
        width: 100%;
        border-collapse: collapse;
    }

    .tabla-ingresos thead th {
        background: #fdf5f8;
        color: #777;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 12px 16px;
        border-bottom: 1px solid #f0dce3;
    }

    .tabla-ingresos td {
        padding: 12px 16px;
        border-bottom: 1px solid #f3f3f3;
        font-size: 14px;
    }

    .tabla-ingresos small {
        color: #999;
    }
</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .usuarios-container {
        background: #16181a;
    }

    [data-bs-theme="dark"] .usuarios-header {
        background: linear-gradient(135deg, #211f24, #342128);
        border: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .avatar-grande {
        background: #302428;
        color: #d78ea7;
    }

    [data-bs-theme="dark"] .tarjeta {
        background: #211f24;
        border: 1px solid #3b3b3b;
    }

    [data-bs-theme="dark"] .tabla-ingresos thead th {
        background: #342128;
        color: #b0b0b0;
        border-bottom: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .tabla-ingresos td {
        border-bottom: 1px solid #393939;
    }

    [data-bs-theme="dark"] .tabla-ingresos small {
        color: #a8a8a8;
    }
</style>

<div class="usuarios-container">

    <div class="usuarios-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="avatar-grande">{{ mb_strtoupper(mb_substr($usuario->name, 0, 1)) }}</div>
            <div>
                <h2 class="mb-0">{{ $usuario->name }}</h2>
                <div class="text-muted">
                    {{ $usuario->username ? '@' . $usuario->username . ' · ' : '' }}{{ $usuario->email }}
                </div>
            </div>
        </div>
        <a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary" style="border-radius:10px">
            <i class="fa-solid fa-arrow-left me-1"></i> Usuarios
        </a>
    </div>

    <div class="tarjeta">
        <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <strong><i class="fa-solid fa-clock-rotate-left me-1 text-primary"></i> Historial de ingresos</strong>
            <div class="d-flex align-items-center gap-3">
                <small class="text-muted">{{ $ingresos->total() }} ingreso(s) registrados</small>
                <a href="{{ route('bitacora.index', ['usuario' => $usuario->id]) }}" class="btn btn-sm btn-outline-primary">
                    <i class="fa-solid fa-clipboard-list me-1"></i> Ver su actividad
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="tabla-ingresos">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Hora</th>
                        <th>Dispositivo</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ingresos as $ingreso)
                        <tr>
                            <td>
                                {{ $ingreso->created_at->locale('es')->isoFormat('dddd D [de] MMMM, YYYY') }}
                                <br><small>{{ $ingreso->created_at->locale('es')->diffForHumans() }}</small>
                            </td>
                            <td class="text-nowrap">{{ $ingreso->created_at->format('h:i A') }}</td>
                            <td>{{ $ingreso->dispositivo }}</td>
                            <td><small>{{ $ingreso->ip }}</small></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-5">
                                Todavía no hay ingresos registrados para este usuario.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($ingresos->hasPages())
        <div class="mt-4 d-flex justify-content-center">{{ $ingresos->links() }}</div>
    @endif
</div>

@endsection
