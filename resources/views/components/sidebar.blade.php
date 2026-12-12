@php
    $clientesAbierto = request()->routeIs('clientes.*');
    $citasAbierto = request()->routeIs('citas.*');

    $usuario = Auth::user();
    $inicial = mb_strtoupper(mb_substr($usuario?->name ?? 'A', 0, 1));
    $pinAbierto = \App\Support\PinSeguridad::desbloqueado();
    $saldosPendientes = $usuario ? \App\Models\Cita::saldosPendientes()->count() : 0;
@endphp

<style>
    .alba-sidebar {
        width: 260px;
        height: 100vh;
        height: 100dvh;
        position: sticky;
        top: 0;
        padding: 18px 14px 14px;
        display: flex;
        flex-direction: column;
        overflow-y: auto;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        scrollbar-color: rgba(255, 255, 255, .15) transparent;
    }

    /* Encabezado */
    .alba-sidebar .sidebar-header {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 6px 8px 16px;
        text-align: left;
    }

    .alba-sidebar .logo-icono {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #e76f9c, #c94775);
        color: white;
        font-size: 1.2rem;
        box-shadow: 0 6px 14px rgba(201, 71, 117, .3);
        flex-shrink: 0;
    }

    .alba-sidebar .sidebar-header h4 {
        margin: 0;
        color: #fc609b;
        font-weight: 700;
        font-size: 1.12rem;
    }

    .alba-sidebar .sidebar-header small {
        color: #c98aa3;
        font-size: .76rem;
    }

    .sidebar-separador {
        border-top: 1px solid rgba(255, 255, 255, .1);
        margin: 0 4px 6px;
    }

    /* Secciones */
    /* La animación de Bootstrap al abrir submenús, con la curva de la app */
    .alba-sidebar .collapsing {
        transition: height .3s var(--alba-ease-hoja, ease);
    }

    .sidebar-seccion {
        list-style: none;
        margin: 14px 0 4px;
        padding: 0 12px;
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: 1.1px;
        text-transform: uppercase;
        color: #7d848b;
    }

    .sidebar-menu {
        gap: 2px;
        padding: 0;
    }

    /* Enlaces */
    .sidebar-link {
        width: 100%;
        border: 0;
        background: transparent;
        color: #dee2e6;
        text-decoration: none;
        padding: 10px 12px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 500;
        font-size: .93rem;
        letter-spacing: -.005em;
        text-align: left;
        touch-action: manipulation;
        -webkit-user-select: none;
        user-select: none;
        -webkit-touch-callout: none;
        transition: background-color .18s ease, color .18s ease, transform .16s var(--alba-ease-out, ease-out);
    }

    /* Contador de saldos pendientes */
    .sidebar-contador {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 0 !important;
        margin-left: auto;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        border-radius: 999px;
        background: #c94775;
        color: #fff;
        font-size: .7rem;
        font-weight: 700;
        line-height: 20px;
        text-align: center;
        font-variant-numeric: tabular-nums;
    }

    /* En el botón de Citas solo se ve cuando el submenú está cerrado */
    .sidebar-toggle .sidebar-contador-cerrado {
        margin-right: 8px;
        transition: opacity .18s ease;
    }

    .sidebar-toggle[aria-expanded="true"] .sidebar-contador-cerrado {
        opacity: 0;
    }

    /* Candado de las secciones que piden PIN */
    .sidebar-candado {
        margin-left: auto;
        width: auto !important;
        font-size: .68rem !important;
        opacity: .45;
    }

    .sidebar-link:focus-visible {
        color: #ff9cc0;
        background: rgba(255, 255, 255, .06);
        outline: none;
        box-shadow: inset 0 0 0 2px rgba(255, 156, 192, .45);
    }

    /* Al presionar: se hunde un poco, al instante */
    .sidebar-link:active,
    .sidebar-submenu a:active {
        transform: scale(.98);
        background: rgba(255, 255, 255, .09);
    }

    /* El hover solo existe con mouse (en el celular se quedaría pegado) */
    @media (hover: hover) and (pointer: fine) {
        .sidebar-link:hover {
            color: #ff9cc0;
            background: rgba(255, 255, 255, .06);
        }

        .sidebar-submenu a:hover {
            color: #ff9cc0;
            background: rgba(255, 255, 255, .06);
        }
    }

    .sidebar-link.active,
    .sidebar-link.active:hover {
        color: white;
        transform: none;
        background: linear-gradient(135deg, #df5f8e, #c94775);
        box-shadow: 0 6px 14px rgba(201, 71, 117, .25);
    }

    .sidebar-link > i:first-child,
    .sidebar-link span i {
        width: 18px;
        text-align: center;
        opacity: .9;
    }

    .sidebar-toggle {
        justify-content: space-between;
    }

    .sidebar-toggle span {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .submenu-arrow {
        font-size: .7rem;
        transition: transform .3s var(--alba-ease-hoja, ease);
    }

    .sidebar-toggle[aria-expanded="true"] .submenu-arrow {
        transform: rotate(180deg);
    }

    /* Submenús */
    .sidebar-submenu {
        list-style: none;
        margin: 2px 0 6px 20px;
        padding: 2px 0 2px 12px;
        border-left: 2px solid rgba(223, 95, 142, .35);
    }

    .sidebar-submenu a {
        display: block;
        color: #adb5bd;
        text-decoration: none;
        font-size: .86rem;
        padding: 7px 10px;
        border-radius: 8px;
        touch-action: manipulation;
        -webkit-user-select: none;
        user-select: none;
        transition: background-color .18s ease, color .18s ease, transform .16s var(--alba-ease-out, ease-out);
    }

    .sidebar-submenu a.active {
        color: #ff9cc0;
        background: rgba(223, 95, 142, .16);
        font-weight: 600;
    }

    .sidebar-submenu a i {
        width: 18px;
        text-align: center;
        margin-right: 6px;
    }

    /* Usuario al pie */
    .sidebar-usuario {
        margin-top: auto;
        padding-top: 14px;
    }

    .sidebar-usuario-caja {
        display: flex;
        align-items: center;
        gap: 10px;
        background: rgba(255, 255, 255, .05);
        border-radius: 12px;
        padding: 10px 12px;
    }

    .sidebar-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(223, 95, 142, .25);
        color: #ff9cc0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        flex-shrink: 0;
    }

    .sidebar-usuario-caja .nombre {
        color: #e9ecef;
        font-size: .85rem;
        font-weight: 600;
        line-height: 1.2;
    }

    .sidebar-usuario-caja small {
        color: #7d848b;
        font-size: .72rem;
    }
</style>

<div id="sidebar" class="alba-sidebar">

    <div class="sidebar-header">
        <div class="logo-icono">
            <i class="fa-solid fa-wand-magic-sparkles"></i>
        </div>
        <div>
            <h4>Alba Beauty</h4>
            <small>Gestión de belleza</small>
        </div>
    </div>

    <div class="sidebar-separador"></div>

    <ul class="nav flex-column sidebar-menu">

        {{-- PRINCIPAL --}}
        <li class="sidebar-seccion">Principal</li>

        <li class="nav-item">
            <a href="{{ route('dashboard') }}"
               class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>
        </li>

        {{-- AGENDA --}}
        <li class="sidebar-seccion">Agenda</li>

        <li class="nav-item">
            <button class="sidebar-link sidebar-toggle {{ $clientesAbierto ? 'active' : '' }}"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#submenuClientes"
                    aria-expanded="{{ $clientesAbierto ? 'true' : 'false' }}">
                <span><i class="fa-solid fa-users"></i> Clientes</span>
                <i class="fa-solid fa-chevron-down submenu-arrow"></i>
            </button>

            <div class="collapse {{ $clientesAbierto ? 'show' : '' }}" id="submenuClientes">
                <ul class="sidebar-submenu">
                    <li>
                        <a href="{{ route('clientes.index') }}"
                           class="{{ request()->routeIs('clientes.index') ? 'active' : '' }}">
                            <i class="fa-regular fa-circle-user"></i> Registrados
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('clientes.veractivas') }}"
                           class="{{ request()->routeIs('clientes.veractivas') ? 'active' : '' }}">
                            <i class="fa-solid fa-user-slash"></i> Deshabilitados
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        <li class="nav-item">
            <button class="sidebar-link sidebar-toggle {{ $citasAbierto ? 'active' : '' }}"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#submenuCitas"
                    aria-expanded="{{ $citasAbierto ? 'true' : 'false' }}">
                <span><i class="fa-solid fa-calendar-days"></i> Citas</span>
                @if($saldosPendientes > 0)
                    <span class="sidebar-contador sidebar-contador-cerrado" title="{{ $saldosPendientes }} saldos pendientes">{{ $saldosPendientes }}</span>
                @endif
                <i class="fa-solid fa-chevron-down submenu-arrow"></i>
            </button>

            <div class="collapse {{ $citasAbierto ? 'show' : '' }}" id="submenuCitas">
                <ul class="sidebar-submenu">
                    <li>
                        <a href="{{ route('citas.index') }}"
                           class="{{ request()->routeIs('citas.index') ? 'active' : '' }}">
                            <i class="fa-regular fa-calendar-check"></i> Pendientes
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('citas.saldos') }}"
                           class="d-flex align-items-center gap-1 {{ request()->routeIs('citas.saldos') ? 'active' : '' }}">
                            <i class="fa-solid fa-hand-holding-dollar"></i> Saldos pendientes
                            @if($saldosPendientes > 0)
                                <span class="sidebar-contador" title="Cuentas por cobrar">{{ $saldosPendientes }}</span>
                            @endif
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('citas.historialGeneral') }}"
                           class="{{ request()->routeIs('citas.historialGeneral') ? 'active' : '' }}">
                            <i class="fa-solid fa-box-archive"></i> Historial
                        </a>
                    </li>
                </ul>
            </div>
        </li>

        {{-- INVENTARIO --}}
        <li class="sidebar-seccion">Inventario</li>

        <li class="nav-item">
            <a href="{{ route('compras.index') }}"
               class="sidebar-link {{ request()->routeIs('compras.*') ? 'active' : '' }}">
                <i class="fa-solid fa-plane-departure"></i>
                <span>Viajes de compra</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('productos.index') }}"
               class="sidebar-link {{ request()->routeIs('productos.*') ? 'active' : '' }}">
                <i class="fa-solid fa-boxes-stacked"></i>
                <span>Productos</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('configuracion.compras') }}"
               class="sidebar-link {{ request()->routeIs('configuracion.*') ? 'active' : '' }}">
                <i class="fa-solid fa-sliders"></i>
                <span>Parámetros de compra</span>
            </a>
        </li>

        {{-- FINANZAS --}}
        <li class="sidebar-seccion">Finanzas</li>

        <li class="nav-item">
            <a href="{{ route('ventas.index') }}"
               class="sidebar-link {{ request()->routeIs('ventas.*') ? 'active' : '' }}">
                <i class="fa-solid fa-cash-register"></i>
                <span>Ventas</span>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('reportes.index') }}"
               class="sidebar-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
                <i class="fa-solid fa-chart-pie"></i>
                <span>Reportes</span>
                <i class="fa-solid {{ $pinAbierto ? 'fa-lock-open' : 'fa-lock' }} sidebar-candado"
                   title="{{ $pinAbierto ? 'Desbloqueada' : 'Pide PIN' }}" aria-hidden="true"></i>
            </a>
        </li>

        {{-- ADMINISTRACIÓN --}}
        <li class="sidebar-seccion">Administración</li>

        <li class="nav-item">
            <a href="{{ route('usuarios.index') }}"
               class="sidebar-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
                <i class="fa-solid fa-user-shield"></i>
                <span>Usuarios autorizados</span>
                <i class="fa-solid {{ $pinAbierto ? 'fa-lock-open' : 'fa-lock' }} sidebar-candado"
                   title="{{ $pinAbierto ? 'Desbloqueada' : 'Pide PIN' }}" aria-hidden="true"></i>
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('bitacora.index') }}"
               class="sidebar-link {{ request()->routeIs('bitacora.*') ? 'active' : '' }}">
                <i class="fa-solid fa-clipboard-list"></i>
                <span>Bitácora</span>
                <i class="fa-solid {{ $pinAbierto ? 'fa-lock-open' : 'fa-lock' }} sidebar-candado"
                   title="{{ $pinAbierto ? 'Desbloqueada' : 'Pide PIN' }}" aria-hidden="true"></i>
            </a>
        </li>
    </ul>

    @if($usuario)
        <div class="sidebar-usuario">
            <div class="sidebar-usuario-caja">
                <div class="sidebar-avatar">{{ $inicial }}</div>
                <div class="text-truncate">
                    <div class="nombre text-truncate">{{ $usuario->name }}</div>
                    <small>{{ $usuario->username ? '@' . $usuario->username : $usuario->email }}</small>
                </div>
            </div>
        </div>
    @endif
</div>
