@extends('layouts.app')

@section('title', 'Sección protegida')

@section('content')

<style>
    .pin-pagina {
        min-height: calc(100dvh - 180px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 12px 0 32px;
    }

    .pin-tarjeta {
        width: 100%;
        max-width: 400px;
        background: var(--alba-superficie, var(--bs-body-bg));
        border: 1px solid var(--bs-border-color);
        border-radius: 20px;
        padding: 32px 28px 26px;
        box-shadow: 0 12px 32px rgba(0, 0, 0, .06);
        text-align: center;
    }

    .pin-tarjeta .alba-icono {
        margin-bottom: 14px;
    }

    .pin-tarjeta h1 {
        font-size: 1.35rem;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .pin-tarjeta .explicacion {
        color: var(--bs-secondary-color);
        font-size: .95rem;
        margin-bottom: 22px;
    }

    .pin-campo {
        position: relative;
    }

    .pin-campo input {
        text-align: center;
        font-size: 1.5rem;
        font-variant-numeric: tabular-nums;
        letter-spacing: .45em;
        padding: 12px 72px 12px calc(12px + .45em);
        border-radius: 14px;
    }

    /* Sin el ícono de error de Bootstrap: chocaría con "Mostrar" */
    .pin-campo input.is-invalid {
        background-image: none;
        padding-right: 72px;
    }

    .pin-campo input::placeholder {
        letter-spacing: .3em;
        font-size: 1.1rem;
        color: var(--bs-tertiary-color);
    }

    .pin-campo .ver-pin {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        border: 0;
        background: transparent;
        color: var(--bs-secondary-color);
        font-size: .85rem;
        font-weight: 600;
        padding: 6px 8px;
        border-radius: 8px;
    }

    .pin-campo .ver-pin:active {
        transform: translateY(-50%) scale(.96);
    }

    .pin-contador {
        font-size: .8rem;
        color: var(--bs-tertiary-color);
        margin-top: 6px;
        font-variant-numeric: tabular-nums;
    }

    .pin-tarjeta .nota {
        font-size: .82rem;
        color: var(--bs-secondary-color);
        margin: 16px 0 0;
    }

    .pin-tarjeta.sacudir {
        animation: pin-sacudir .4s var(--alba-ease-out, ease-out);
    }

    @keyframes pin-sacudir {
        20% { transform: translateX(-8px); }
        40% { transform: translateX(7px); }
        60% { transform: translateX(-5px); }
        80% { transform: translateX(3px); }
    }

    @media (prefers-reduced-motion: reduce) {
        .pin-tarjeta.sacudir {
            animation: none;
        }
    }
</style>

<div class="pin-pagina">
    <div class="pin-tarjeta {{ $errors->has('pin') ? 'sacudir' : '' }}">

        <span class="alba-icono"><i class="fa-solid fa-lock"></i></span>

        <h1>Sección protegida</h1>

        @if(! $configurado)
            <p class="explicacion mb-0">
                <strong>{{ $seccion }}</strong> necesita un PIN de seguridad, pero todavía no hay uno
                configurado. Pide al administrador que lo agregue en el sistema.
            </p>
        @else
            <p class="explicacion">
                Para entrar a <strong>{{ $seccion }}</strong> escribe el PIN de seguridad de 8 números.
            </p>

            <form method="POST" action="{{ route('seguridad.verificar') }}" id="formPin" novalidate>
                @csrf

                <label for="pin" class="visually-hidden">PIN de seguridad</label>
                <div class="pin-campo">
                    <input
                        type="password"
                        name="pin"
                        id="pin"
                        class="form-control @error('pin') is-invalid @enderror"
                        inputmode="numeric"
                        pattern="[0-9]*"
                        maxlength="8"
                        autocomplete="off"
                        placeholder="••••••••"
                        aria-describedby="pinAyuda"
                        @disabled($bloqueado)
                        autofocus
                    >
                    <button type="button" class="ver-pin" id="verPin" aria-pressed="false">Mostrar</button>
                </div>

                <div class="pin-contador" id="pinAyuda" aria-live="polite">0 de 8</div>

                @error('pin')
                    <div class="text-danger small mt-2" role="alert">{{ $message }}</div>
                @else
                    @if($bloqueado)
                        <div class="text-danger small mt-2" role="alert">
                            Demasiados intentos. Espera {{ max(1, (int) ceil($espera / 60)) }} min e inténtalo de nuevo.
                        </div>
                    @endif
                @enderror

                <button type="submit" class="btn btn-primary w-100 mt-3 py-2" id="botonPin" @disabled($bloqueado)>
                    Desbloquear
                </button>
            </form>

            <p class="nota">
                Quedará abierta {{ $minutos }} minutos mientras la uses. Puedes bloquearla antes desde tu menú de usuario.
            </p>
        @endif

        <a href="{{ route('dashboard') }}" class="btn btn-link btn-sm text-secondary mt-2">Volver al inicio</a>
    </div>
</div>

@if($configurado)
<script>
    (function () {
        const campo = document.getElementById('pin');
        const contador = document.getElementById('pinAyuda');
        const formulario = document.getElementById('formPin');
        const boton = document.getElementById('botonPin');
        const ver = document.getElementById('verPin');

        if (!campo) return;

        const actualizar = () => {
            // Solo números, máximo 8
            const limpio = campo.value.replace(/\D/g, '').slice(0, 8);
            if (campo.value !== limpio) campo.value = limpio;
            contador.textContent = limpio.length + ' de 8';
        };

        campo.addEventListener('input', () => {
            actualizar();
            campo.classList.remove('is-invalid');

            // Al completar los 8 números se envía solo
            if (campo.value.length === 8 && !boton.disabled) {
                boton.disabled = true;
                formulario.requestSubmit ? formulario.requestSubmit() : formulario.submit();
            }
        });

        ver.addEventListener('click', () => {
            const visible = campo.type === 'password';
            campo.type = visible ? 'text' : 'password';
            ver.textContent = visible ? 'Ocultar' : 'Mostrar';
            ver.setAttribute('aria-pressed', visible);
            campo.focus();
        });

        formulario.addEventListener('submit', (e) => {
            actualizar();
            if (campo.value.length !== 8) {
                e.preventDefault();
                boton.disabled = false;
                campo.classList.add('is-invalid');
                campo.focus();
                return;
            }
            boton.disabled = true;
            boton.textContent = 'Verificando…';
        });

        @if($errors->has('pin'))
            campo.focus();
        @endif
    })();
</script>
@endif

@endsection
