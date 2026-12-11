@extends('layouts.app')

@section('title', 'Usuarios autorizados')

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

    .usuarios-header h1 {
        margin: 0;
        font-size: 28px;
        font-weight: 700;
        color: #333;
    }

    .tarjeta {
        background: white;
        border-radius: 18px;
        border: 1px solid #eee;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.04);
        overflow: hidden;
    }

    .resumen-usuarios {
        background: white;
        border: 1px solid #f1dce3;
        border-radius: 16px;
        padding: 14px 18px;
        height: 100%;
    }

    .resumen-usuarios small {
        display: block;
        color: #888;
        font-size: 12.5px;
    }

    .resumen-usuarios strong {
        font-size: 20px;
        color: #333;
    }

    .tabla-usuarios {
        width: 100%;
        border-collapse: collapse;
    }

    .tabla-usuarios thead th {
        background: #fdf5f8;
        color: #777;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .3px;
        padding: 13px 16px;
        white-space: nowrap;
        border-bottom: 1px solid #f0dce3;
    }

    .tabla-usuarios td {
        padding: 14px 16px;
        border-bottom: 1px solid #f3f3f3;
        vertical-align: middle;
        font-size: 14px;
    }

    .tabla-usuarios tbody tr:hover {
        background: #fffafc;
    }

    .avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #f4e9ed;
        color: #c4577d;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 17px;
        flex-shrink: 0;
    }

    .nombre-usuario {
        font-weight: 600;
        color: #333;
    }

    .username {
        color: #999;
        font-size: 13px;
    }

    .badge-tu {
        background: #e8f5ee;
        color: #2e7d55;
        font-size: 11px;
        font-weight: 700;
        border-radius: 6px;
        padding: 2px 7px;
        margin-left: 4px;
    }

    .ingreso small {
        display: block;
        color: #999;
        font-size: 12.5px;
    }

    .sin-ingreso {
        color: #bbb;
        font-style: italic;
    }

    .btn-rosa {
        background: #d96b91;
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 600;
    }

    .btn-rosa:hover {
        background: #c4577d;
        color: white;
    }

    .btn-accion {
        border: 1px solid #eadde2;
        background: white;
        color: #9d536e;
        border-radius: 8px;
        padding: 5px 9px;
        font-size: 13px;
    }

    .btn-accion:hover {
        background: #fdf5f8;
        color: #c4577d;
    }

    .btn-accion.peligro {
        color: #b5484a;
        border-color: #f0d6d6;
    }

    .btn-accion.peligro:hover {
        background: #fbecec;
    }

    .modal-content {
        border-radius: 18px;
        border: 0;
    }

    .modal-header {
        border-bottom: 1px solid #f3e6eb;
    }

    .modal label {
        font-size: 13px;
        font-weight: 600;
        color: #666;
        margin-bottom: 4px;
    }

    .modal .form-control {
        border-radius: 10px;
    }

    .nota-seguridad {
        background: #fff8e6;
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 13px;
        color: #8a6d1b;
    }

    @media (max-width: 768px) {
        .usuarios-container { padding: 14px; }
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

    [data-bs-theme="dark"] .usuarios-header h1 {
        color: #d6d6d6;
    }

    [data-bs-theme="dark"] .tarjeta {
        background: #211f24;
        border: 1px solid #3b3b3b;
    }

    [data-bs-theme="dark"] .resumen-usuarios {
        background: #211f24;
        border: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .resumen-usuarios small {
        color: #acacac;
    }

    [data-bs-theme="dark"] .resumen-usuarios strong {
        color: #d6d6d6;
    }

    [data-bs-theme="dark"] .tabla-usuarios thead th {
        background: #342128;
        color: #b0b0b0;
        border-bottom: 1px solid #47333a;
    }

    [data-bs-theme="dark"] .tabla-usuarios td {
        border-bottom: 1px solid #393939;
    }

    [data-bs-theme="dark"] .tabla-usuarios tbody tr:hover {
        background: #1c1618;
    }

    [data-bs-theme="dark"] .avatar {
        background: #302428;
        color: #d78ea7;
    }

    [data-bs-theme="dark"] .nombre-usuario {
        color: #d6d6d6;
    }

    [data-bs-theme="dark"] .username {
        color: #a8a8a8;
    }

    [data-bs-theme="dark"] .badge-tu {
        background: #23322a;
        color: #8fd6b2;
    }

    [data-bs-theme="dark"] .ingreso small {
        color: #a8a8a8;
    }

    [data-bs-theme="dark"] .sin-ingreso {
        color: #9f9f9f;
    }

    [data-bs-theme="dark"] .btn-accion {
        border: 1px solid #44383c;
        background: #211f24;
        color: #ca9bac;
    }

    [data-bs-theme="dark"] .btn-accion:hover {
        background: #342128;
        color: #d78ea7;
    }

    [data-bs-theme="dark"] .btn-accion.peligro {
        color: #d39293;
        border-color: #483434;
    }

    [data-bs-theme="dark"] .btn-accion.peligro:hover {
        background: #342121;
    }

    [data-bs-theme="dark"] .modal-header {
        border-bottom: 1px solid #433339;
    }

    [data-bs-theme="dark"] .modal label {
        color: #b4b4b4;
    }

    [data-bs-theme="dark"] .nota-seguridad {
        background: #342e21;
        color: #e6cb7f;
    }
</style>

@php
    $ingresosHoy = $usuarios->filter(fn ($u) => $u->ultimo_ingreso_at?->isToday())->count();

    // Qué modal reabrir si hubo un error de validación.
    $modalConError = null;
    if ($errors->crear->any()) {
        $modalConError = 'modalCrear';
    }
    foreach ($usuarios as $u) {
        if ($errors->{'editar' . $u->id}->any()) $modalConError = 'modalEditar' . $u->id;
        if ($errors->{'password' . $u->id}->any()) $modalConError = 'modalPassword' . $u->id;
    }
@endphp

<div class="usuarios-container">

    <div class="usuarios-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <h1>🛡️ Usuarios autorizados</h1>
            <p class="text-muted mb-0 mt-1">Quién puede entrar a la app y cuándo lo hizo por última vez.</p>
        </div>
        <button type="button" class="btn btn-rosa px-4 py-2" data-bs-toggle="modal" data-bs-target="#modalCrear">
            <i class="fa-solid fa-user-plus me-1"></i> Nuevo usuario
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm">
            <i class="fa-solid fa-circle-check me-1"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm">
            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ session('error') }}
        </div>
    @endif

    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="resumen-usuarios">
                <small>Usuarios con acceso</small>
                <strong>{{ $usuarios->count() }}</strong>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="resumen-usuarios">
                <small>Ingresaron hoy</small>
                <strong>{{ $ingresosHoy }}</strong>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="resumen-usuarios">
                <small>Total de ingresos registrados</small>
                <strong>{{ $usuarios->sum('inicios_sesion_count') }}</strong>
            </div>
        </div>
    </div>

    <div class="tarjeta">
        <div class="table-responsive">
            <table class="tabla-usuarios">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Correo</th>
                        <th>Último ingreso</th>
                        <th class="text-center">Ingresos</th>
                        <th>Creado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios as $usuario)
                        @php
                            $esYo = $usuario->is(auth()->user());
                            $ultimo = $usuario->iniciosSesion->first();
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar">{{ mb_strtoupper(mb_substr($usuario->name, 0, 1)) }}</div>
                                    <div>
                                        <div class="nombre-usuario">
                                            {{ $usuario->name }}
                                            @if($esYo)<span class="badge-tu">Tú</span>@endif
                                        </div>
                                        <div class="username">
                                            {{ $usuario->username ? '@' . $usuario->username : 'Sin nombre de usuario' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-break">{{ $usuario->email }}</td>
                            <td class="ingreso">
                                @if($usuario->ultimo_ingreso_at)
                                    {{ $usuario->ultimo_ingreso_at->format('d/m/Y') }} a las {{ $usuario->ultimo_ingreso_at->format('h:i A') }}
                                    <small>
                                        {{ $usuario->ultimo_ingreso_at->locale('es')->diffForHumans() }}
                                        @if($ultimo) · {{ $ultimo->dispositivo }} @endif
                                    </small>
                                @else
                                    <span class="sin-ingreso">Nunca ha ingresado</span>
                                @endif
                            </td>
                            <td class="text-center">{{ $usuario->inicios_sesion_count }}</td>
                            <td class="text-nowrap">{{ $usuario->created_at?->format('d/m/Y') }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('usuarios.show', $usuario) }}" class="btn-accion" title="Historial de ingresos">
                                    <i class="fa-solid fa-clock-rotate-left"></i>
                                </a>
                                <button type="button" class="btn-accion" title="Editar datos"
                                        data-bs-toggle="modal" data-bs-target="#modalEditar{{ $usuario->id }}">
                                    <i class="fa-solid fa-pen"></i>
                                </button>
                                <button type="button" class="btn-accion" title="Cambiar contraseña"
                                        data-bs-toggle="modal" data-bs-target="#modalPassword{{ $usuario->id }}">
                                    <i class="fa-solid fa-key"></i>
                                </button>
                                @unless($esYo)
                                    <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar a {{ $usuario->name }}? Ya no podrá iniciar sesión.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-accion peligro" title="Eliminar usuario">
                                            <i class="fa-solid fa-user-xmark"></i>
                                        </button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <p class="small text-muted mt-3">
        <i class="fa-solid fa-circle-info me-1"></i>
        Se puede iniciar sesión con el correo o con el nombre de usuario.
        Las contraseñas se guardan cifradas: nadie, ni siquiera la app, puede ver cuál es.
    </p>
</div>

{{-- ===================== MODAL: NUEVO USUARIO ===================== --}}
<div class="modal fade" id="modalCrear" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="{{ route('usuarios.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title"><i class="fa-solid fa-user-plus me-1"></i> Nuevo usuario</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                @include('usuarios._errores', ['bolsa' => $errors->crear])
                <div class="row g-3">
                    <div class="col-12">
                        <label for="crear_name">Nombre completo</label>
                        <input type="text" id="crear_name" name="name" class="form-control" required maxlength="255"
                               value="{{ $errors->crear->any() ? old('name') : '' }}">
                    </div>
                    <div class="col-6">
                        <label for="crear_username">Usuario</label>
                        <div class="input-group">
                            <span class="input-group-text">@</span>
                            <input type="text" id="crear_username" name="username" class="form-control" required
                                   minlength="3" maxlength="50" pattern="[A-Za-z0-9._\-]+" placeholder="alba"
                                   value="{{ $errors->crear->any() ? old('username') : '' }}">
                        </div>
                    </div>
                    <div class="col-6">
                        <label for="crear_email">Correo</label>
                        <input type="email" id="crear_email" name="email" class="form-control" required maxlength="255"
                               value="{{ $errors->crear->any() ? old('email') : '' }}">
                    </div>
                    <div class="col-6">
                        <label for="crear_password">Contraseña</label>
                        <input type="password" id="crear_password" name="password" class="form-control"
                               required minlength="8" autocomplete="new-password">
                    </div>
                    <div class="col-6">
                        <label for="crear_password_confirmation">Repetir contraseña</label>
                        <input type="password" id="crear_password_confirmation" name="password_confirmation"
                               class="form-control" required minlength="8" autocomplete="new-password">
                    </div>
                </div>
                <small class="text-muted d-block mt-2">Mínimo 8 caracteres.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-rosa">Crear usuario</button>
            </div>
        </form>
    </div>
</div>

@foreach($usuarios as $usuario)
    {{-- ===================== MODAL: EDITAR ===================== --}}
    @php $bolsaEditar = $errors->{'editar' . $usuario->id}; @endphp
    <div class="modal fade" id="modalEditar{{ $usuario->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" action="{{ route('usuarios.update', $usuario) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa-solid fa-pen me-1"></i> Editar a {{ $usuario->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    @include('usuarios._errores', ['bolsa' => $bolsaEditar])
                    <div class="row g-3">
                        <div class="col-12">
                            <label>Nombre completo</label>
                            <input type="text" name="name" class="form-control" required maxlength="255"
                                   value="{{ $bolsaEditar->any() ? old('name') : $usuario->name }}">
                        </div>
                        <div class="col-6">
                            <label>Usuario</label>
                            <div class="input-group">
                                <span class="input-group-text">@</span>
                                <input type="text" name="username" class="form-control" required
                                       minlength="3" maxlength="50" pattern="[A-Za-z0-9._\-]+"
                                       value="{{ $bolsaEditar->any() ? old('username') : $usuario->username }}">
                            </div>
                        </div>
                        <div class="col-6">
                            <label>Correo</label>
                            <input type="email" name="email" class="form-control" required maxlength="255"
                                   value="{{ $bolsaEditar->any() ? old('email') : $usuario->email }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-rosa">Guardar cambios</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ===================== MODAL: CONTRASEÑA ===================== --}}
    <div class="modal fade" id="modalPassword{{ $usuario->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form class="modal-content" action="{{ route('usuarios.password', $usuario) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fa-solid fa-key me-1"></i> Nueva contraseña</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    @include('usuarios._errores', ['bolsa' => $errors->{'password' . $usuario->id}])
                    <p class="mb-3">
                        Asigna una contraseña nueva a <strong>{{ $usuario->name }}</strong>.
                        No hace falta saber la anterior.
                    </p>
                    <div class="row g-3">
                        <div class="col-6">
                            <label>Contraseña nueva</label>
                            <input type="password" name="password" class="form-control" required minlength="8" autocomplete="new-password">
                        </div>
                        <div class="col-6">
                            <label>Repetir contraseña</label>
                            <input type="password" name="password_confirmation" class="form-control" required minlength="8" autocomplete="new-password">
                        </div>
                    </div>
                    <div class="nota-seguridad mt-3">
                        <i class="fa-solid fa-shield-halved me-1"></i>
                        La contraseña anterior deja de funcionar y se cierran las sesiones recordadas en otros equipos.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-rosa">Cambiar contraseña</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

@if($modalConError)
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById(@js($modalConError));
            if (modal && window.bootstrap) {
                new bootstrap.Modal(modal).show();
            } else if (modal) {
                setTimeout(() => window.bootstrap && new bootstrap.Modal(modal).show(), 300);
            }
        });
    </script>
@endif

@endsection
