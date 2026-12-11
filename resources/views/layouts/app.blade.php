<!DOCTYPE html>

<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, interactive-widget=resizes-content">

    <meta name="theme-color" content="#fafafb">

    <meta name="color-scheme" content="light dark">

    {{--
        Tema claro / oscuro. Va antes de cargar los estilos para que la página
        no parpadee en blanco al abrir en modo oscuro. Si la persona nunca eligió,
        se sigue la preferencia del sistema.
    --}}
    <script>
        (function () {
            var guardado = null;
            try { guardado = localStorage.getItem('alba.tema'); } catch (e) {}
            var oscuro = guardado ? guardado === 'oscuro' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.setAttribute('data-bs-theme', oscuro ? 'dark' : 'light');
            document.querySelector('meta[name="theme-color"]').setAttribute('content', oscuro ? '#141316' : '#fafafb');
        })();
    </script>

    <title>
        @yield('title', 'Alba Beauty Studio')
    </title>

    <!-- Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />

    <!-- Bootstrap / Vite -->
    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }
    </style>

    @stack('styles')

</head>


<body>

    <div class="app-shell">

        <!-- ==========================================================
             SIDEBAR
        =========================================================== -->

        @include('components.sidebar')

        <!-- Velo que oscurece el contenido cuando el menú está abierto en celular -->
        <div class="sidebar-velo" id="sidebarVelo" aria-hidden="true"></div>


        <!-- ==========================================================
             CONTENIDO PRINCIPAL
        =========================================================== -->

        <main id="content">

            <!-- BARRA SUPERIOR -->

            <header class="alba-topbar" id="albaTopbar">

                <button
                    type="button"
                    class="btn-icono"
                    id="toggleSidebar"
                    aria-label="Mostrar u ocultar menú"
                    aria-controls="sidebar"
                    aria-expanded="false"
                >
                    <i class="fa-solid fa-bars"></i>
                </button>

                <div class="alba-topbar-titulo">
                    @yield('title', 'Alba Beauty Studio')
                </div>


                <!-- TEMA CLARO / OSCURO -->

                <button
                    type="button"
                    class="btn-icono ms-auto"
                    id="botonTema"
                    aria-label="Cambiar a modo oscuro"
                    title="Cambiar a modo oscuro"
                >
                    <i class="fa-solid fa-moon icono-luna"></i>
                    <i class="fa-solid fa-sun icono-sol"></i>
                </button>


                <!-- USUARIO -->

                <div class="dropdown">

                    <button
                        class="alba-usuario-btn"
                        type="button"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >
                        <span class="avatar">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                        <span class="nombre">{{ Auth::user()->name }}</span>
                        <i class="fa-solid fa-chevron-down"></i>
                    </button>


                    <ul class="dropdown-menu dropdown-menu-end">

                        <li class="px-3 pt-2 pb-1">
                            <div class="fw-semibold small text-truncate">{{ Auth::user()->name }}</div>
                            <div class="text-muted small text-truncate">{{ Auth::user()->email }}</div>
                        </li>

                        <li><hr class="dropdown-divider"></li>

                        @if(\App\Support\PinSeguridad::desbloqueado())
                            <li>
                                <form method="POST" action="{{ route('seguridad.bloquear') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="fa-solid fa-lock me-2 text-muted"></i>
                                        Bloquear secciones protegidas
                                    </button>
                                </form>
                            </li>
                        @endif

                        <li>

                            <form
                                method="POST"
                                action="{{ route('logout') }}"
                            >

                                @csrf

                                <button
                                    type="submit"
                                    class="dropdown-item"
                                >
                                    <i class="fa-solid fa-arrow-right-from-bracket me-2 text-muted"></i>
                                    Cerrar sesión
                                </button>

                            </form>

                        </li>

                    </ul>

                </div>

            </header>


            <!-- ======================================================
                 CONTENIDO DE CADA VISTA
            ======================================================= -->

            <div class="contenido">

                @yield('content')

            </div>

        </main>

    </div>


    <!-- ==========================================================
         MENÚ LATERAL Y BARRA SUPERIOR
    =========================================================== -->

    <script>

        (function () {

            const boton = document.getElementById('toggleSidebar');
            const sidebar = document.getElementById('sidebar');
            const velo = document.getElementById('sidebarVelo');
            const barra = document.getElementById('albaTopbar');

            if (!boton || !sidebar || !velo) {
                return;
            }

            const movil = window.matchMedia('(max-width: 991.98px)');
            const CLAVE = 'alba.menuOculto';

            /* ---------- Escritorio: ocultar / mostrar y recordarlo ---------- */

            if (!movil.matches && localStorage.getItem(CLAVE) === '1') {
                sidebar.style.transition = 'none';
                sidebar.classList.add('hide');
                requestAnimationFrame(() => requestAnimationFrame(() => sidebar.style.transition = ''));
            }

            boton.setAttribute('aria-expanded', !movil.matches && !sidebar.classList.contains('hide') ? 'true' : 'false');

            /* ---------- Celular: panel que se desliza ---------- */

            function abrir() {
                sidebar.classList.add('abierto');
                velo.classList.add('visible');
                document.body.classList.add('menu-abierto');
                boton.setAttribute('aria-expanded', 'true');
            }

            function cerrar() {
                sidebar.classList.remove('abierto');
                velo.classList.remove('visible');
                document.body.classList.remove('menu-abierto');
                boton.setAttribute('aria-expanded', 'false');
            }

            boton.addEventListener('click', function () {
                if (movil.matches) {
                    sidebar.classList.contains('abierto') ? cerrar() : abrir();
                    return;
                }

                const oculto = sidebar.classList.toggle('hide');
                localStorage.setItem(CLAVE, oculto ? '1' : '0');
                boton.setAttribute('aria-expanded', oculto ? 'false' : 'true');
            });

            velo.addEventListener('click', cerrar);

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && sidebar.classList.contains('abierto')) {
                    cerrar();
                    boton.focus();
                }
            });

            movil.addEventListener('change', function () {
                cerrar();
                sidebar.classList.toggle('hide', !movil.matches && localStorage.getItem(CLAVE) === '1');
            });

            /*
             * Arrastrar para cerrar: el panel sigue al dedo 1:1, con resistencia
             * si se jala de más, y al soltar decide con la velocidad del gesto
             * (no solo con la posición), igual que en iOS.
             */
            let inicioX = 0, inicioY = 0, dx = 0, decidido = false, horizontal = false;
            let historial = [];
            const ancho = () => sidebar.getBoundingClientRect().width;

            function resistencia(exceso, dimension) {
                const c = 0.55;
                return (exceso * dimension * c) / (dimension + c * Math.abs(exceso));
            }

            function proyectar(velocidad) {
                const d = 0.998;
                return (velocidad / 1000) * d / (1 - d);
            }

            sidebar.addEventListener('pointerdown', function (e) {
                if (!movil.matches || !sidebar.classList.contains('abierto') || e.pointerType === 'mouse') {
                    return;
                }
                inicioX = e.clientX;
                inicioY = e.clientY;
                dx = 0;
                decidido = false;
                horizontal = false;
                historial = [{ x: e.clientX, t: e.timeStamp }];
            });

            sidebar.addEventListener('pointermove', function (e) {
                if (!historial.length) {
                    return;
                }

                const mx = e.clientX - inicioX;
                const my = e.clientY - inicioY;

                // Umbral de 10 px antes de decidir la dirección del gesto
                if (!decidido) {
                    if (Math.hypot(mx, my) < 10) {
                        return;
                    }
                    decidido = true;
                    horizontal = Math.abs(mx) > Math.abs(my);
                    if (horizontal) {
                        try { sidebar.setPointerCapture(e.pointerId); } catch (_) {}
                        sidebar.classList.add('arrastrando');
                        velo.classList.add('arrastrando');
                    }
                }

                if (!horizontal) {
                    return;
                }

                const w = ancho();
                dx = mx > 0 ? resistencia(mx, w) : Math.max(mx, -w);
                sidebar.style.transform = `translateX(${dx}px)`;
                velo.style.opacity = String(Math.max(0, 1 + dx / w));

                historial.push({ x: e.clientX, t: e.timeStamp });
                if (historial.length > 5) {
                    historial.shift();
                }
            });

            function soltar() {
                if (!historial.length) {
                    return;
                }

                const eraHorizontal = horizontal;
                const primero = historial[0];
                const ultimo = historial[historial.length - 1];
                const dt = Math.max(1, ultimo.t - primero.t);
                const velocidad = ((ultimo.x - primero.x) / dt) * 1000; // px/s
                historial = [];
                decidido = false;
                horizontal = false;

                if (!eraHorizontal) {
                    return;
                }

                sidebar.classList.remove('arrastrando');
                velo.classList.remove('arrastrando');

                const w = ancho();
                const destino = dx + proyectar(velocidad);
                const debeCerrar = destino < -w / 2;

                // Duración según lo que falta recorrer y la velocidad del dedo
                const restante = debeCerrar ? w + dx : Math.abs(dx);
                const rapidez = Math.abs(velocidad);
                const ms = rapidez > 200 ? Math.min(420, Math.max(180, (restante / rapidez) * 1000 * 2)) : 380;
                sidebar.style.transitionDuration = `${ms}ms`;
                velo.style.transitionDuration = `${ms}ms`;

                // El panel parte desde donde está ahora (valor en pantalla)
                sidebar.style.transform = '';
                velo.style.opacity = '';
                debeCerrar ? cerrar() : abrir();

                setTimeout(() => {
                    sidebar.style.transitionDuration = '';
                    velo.style.transitionDuration = '';
                }, ms + 50);
            }

            sidebar.addEventListener('pointerup', soltar);
            sidebar.addEventListener('pointercancel', soltar);

            /* ---------- Tema claro / oscuro ---------- */

            const html = document.documentElement;
            const botonTema = document.getElementById('botonTema');
            const sistemaOscuro = window.matchMedia('(prefers-color-scheme: dark)');
            const sinMovimiento = window.matchMedia('(prefers-reduced-motion: reduce)');

            const esOscuro = () => html.getAttribute('data-bs-theme') === 'dark';

            // Las gráficas (Chart.js) pintan con colores propios: se ajustan al
            // tema justo antes de dibujarse, así que también aplica a las que
            // se crean después de cargar la página.
            function coloresGrafica(grafica) {
                const texto = esOscuro() ? '#a19da6' : '#666';
                const reja = esOscuro() ? 'rgba(255, 255, 255, .07)' : 'rgba(0, 0, 0, .08)';
                // Se cambia la configuración original: Chart.js la vuelve a leer al actualizar
                const opciones = grafica.config.options = grafica.config.options || {};
                opciones.scales = opciones.scales || {};
                const ids = new Set([...Object.keys(opciones.scales), ...Object.keys(grafica.scales || {})]);
                if (['bar', 'line'].includes(grafica.config.type)) {
                    ids.add('x');
                    ids.add('y');
                }
                ids.forEach((id) => {
                    const escala = opciones.scales[id] = opciones.scales[id] || {};
                    escala.ticks = Object.assign({}, escala.ticks, { color: texto });
                    if (!escala.grid || escala.grid.display !== false) {
                        escala.grid = Object.assign({}, escala.grid, { color: reja });
                    }
                });
                opciones.plugins = opciones.plugins || {};
                opciones.plugins.legend = opciones.plugins.legend || {};
                opciones.plugins.legend.labels = Object.assign({}, opciones.plugins.legend.labels, { color: texto });
            }

            let pluginRegistrado = false;
            function registrarPluginGraficas() {
                if (pluginRegistrado || !window.Chart || !window.Chart.register) return;
                window.Chart.register({ id: 'temaAlba', beforeUpdate: coloresGrafica });
                pluginRegistrado = true;
            }

            function temaGraficas() {
                registrarPluginGraficas();
                if (!window.Chart || !window.Chart.instances) return;
                Object.values(window.Chart.instances).forEach((grafica) => {
                    coloresGrafica(grafica);
                    grafica.update('none');
                });
            }

            registrarPluginGraficas();

            function ponerTema(oscuro) {
                html.setAttribute('data-bs-theme', oscuro ? 'dark' : 'light');
                document.querySelector('meta[name="theme-color"]').setAttribute('content', oscuro ? '#141316' : '#fafafb');
                const etiqueta = oscuro ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro';
                botonTema.setAttribute('aria-label', etiqueta);
                botonTema.setAttribute('title', etiqueta);
                temaGraficas();
            }

            // El cambio de tema se funde suavemente (si el navegador lo permite)
            function cambiarTema(oscuro) {
                if (!document.startViewTransition || sinMovimiento.matches) {
                    ponerTema(oscuro);
                    return;
                }
                html.classList.add('cambiando-tema');
                const transicion = document.startViewTransition(() => ponerTema(oscuro));
                transicion.finished.finally(() => html.classList.remove('cambiando-tema'));
            }

            ponerTema(esOscuro());
            window.addEventListener('load', temaGraficas);

            botonTema.addEventListener('click', function () {
                const oscuro = !esOscuro();
                try { localStorage.setItem('alba.tema', oscuro ? 'oscuro' : 'claro'); } catch (e) {}
                cambiarTema(oscuro);
            });

            // Si nunca eligió un tema, sigue al sistema cuando este cambie
            sistemaOscuro.addEventListener('change', function (e) {
                let guardado = null;
                try { guardado = localStorage.getItem('alba.tema'); } catch (_) {}
                if (!guardado) cambiarTema(e.matches);
            });

            // Al imprimir, siempre en claro
            let temaAntesDeImprimir = null;
            window.addEventListener('beforeprint', function () {
                temaAntesDeImprimir = esOscuro();
                if (temaAntesDeImprimir) ponerTema(false);
            });
            window.addEventListener('afterprint', function () {
                if (temaAntesDeImprimir) ponerTema(true);
                temaAntesDeImprimir = null;
            });

            /* ---------- Barra superior: línea solo cuando hay scroll ---------- */

            if (barra) {
                const revisar = () => {
                    barra.classList.toggle('con-scroll', window.scrollY > 4);
                    // El título pequeño aparece cuando el grande ya salió de la vista
                    barra.classList.toggle('con-titulo', window.scrollY > 90);
                };
                revisar();
                window.addEventListener('scroll', revisar, { passive: true });
            }

        })();

    </script>


    @stack('scripts')

</body>

</html>