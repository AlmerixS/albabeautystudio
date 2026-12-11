@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>

    .dashboard-container {
        padding: 10px;
    }

    /* =====================================================
       ENCABEZADO
    ===================================================== */

    .dashboard-header {
        margin-bottom: 25px;
    }

    .dashboard-header h1 {
        font-size: 30px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #333;
    }

    .dashboard-header p {
        color: #888;
        margin: 0;
    }


    /* =====================================================
       TARJETAS
    ===================================================== */

    .dashboard-card {
        background: white;
        border: none;
        border-radius: 18px;
        padding: 22px;
        height: 100%;
        box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        transition: transform 0.2s ease;
    }

    .dashboard-card:hover {
        transform: translateY(-3px);
    }

    .card-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 23px;
        margin-bottom: 15px;
    }

    .icon-clientes {
        background: #fce4ec;
    }

    .icon-citas {
        background: #f3e5f5;
    }

    .icon-ventas {
        background: #e8f5e9;
    }

    .icon-total {
        background: #fff3e0;
    }

    .card-title {
        font-size: 14px;
        color: #888;
        margin-bottom: 5px;
    }

    .card-number {
        font-size: 27px;
        font-weight: 700;
        color: #333;
    }

    .card-description {
        font-size: 12px;
        color: #aaa;
        margin-top: 5px;
    }


    /* =====================================================
       CONTENEDORES
    ===================================================== */

    .dashboard-box {
        background: white;
        border-radius: 18px;
        padding: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.06);
        height: 100%;
    }

    .box-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .box-title {
        font-size: 18px;
        font-weight: 700;
        color: #333;
        margin: 0;
    }

    .box-subtitle {
        font-size: 13px;
        color: #999;
        margin-top: 4px;
    }


    /* =====================================================
       GRÁFICA
    ===================================================== */

    .grafica-container {
        position: relative;
        height: 330px;
    }


    /* =====================================================
       CALENDARIO
    ===================================================== */

    #calendario {
        width: 100%;
    }

    .fc {
        font-family: inherit;
    }

    .fc .fc-toolbar-title {
        font-size: 20px;
        font-weight: 700;
        color: #333;
    }

    .fc .fc-button {
        border: none !important;
        box-shadow: none !important;
        border-radius: 8px !important;
        font-weight: 600;
    }

    .fc .fc-button-primary {
        background: #e91e63 !important;
    }

    .fc .fc-button-primary:hover {
        background: #c2185b !important;
    }

    .fc .fc-daygrid-day-number {
        color: #555;
        text-decoration: none;
    }

    .fc .fc-col-header-cell-cushion {
        color: #777;
        text-decoration: none;
    }

    .fc .fc-daygrid-event {
        border-radius: 6px;
        padding: 3px 5px;
        font-size: 12px;
        cursor: pointer;
    }


    /* =====================================================
       CITA DE HOY
    ===================================================== */

    .badge-citas {
        background: #fce4ec;
        color: #e91e63;
        padding: 7px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }


    /* =====================================================
       RESPONSIVE
    ===================================================== */

    @media (max-width: 768px) {

        .dashboard-header h1 {
            font-size: 24px;
        }

        .dashboard-box {
            padding: 18px;
        }

        .grafica-container {
            height: 250px;
        }

        .fc .fc-toolbar {
            flex-direction: column;
            gap: 10px;
        }

    }

</style>

<style>
    /* ===== Modo oscuro ===== */
    /* Versión oscura de los colores de arriba (tema en data-bs-theme) */

    [data-bs-theme="dark"] .dashboard-header h1 {
        color: #d6d6d6;
    }

    [data-bs-theme="dark"] .dashboard-header p {
        color: #acacac;
    }

    [data-bs-theme="dark"] .dashboard-card {
        background: #211f24;
    }

    [data-bs-theme="dark"] .icon-clientes {
        background: #342127;
    }

    [data-bs-theme="dark"] .icon-citas {
        background: #302232;
    }

    [data-bs-theme="dark"] .icon-ventas {
        background: #233224;
    }

    [data-bs-theme="dark"] .icon-total {
        background: #342c21;
    }

    [data-bs-theme="dark"] .card-title {
        color: #acacac;
    }

    [data-bs-theme="dark"] .card-number {
        color: #d6d6d6;
    }

    [data-bs-theme="dark"] .card-description {
        color: #a3a3a3;
    }

    [data-bs-theme="dark"] .dashboard-box {
        background: #211f24;
    }

    [data-bs-theme="dark"] .box-title {
        color: #d6d6d6;
    }

    [data-bs-theme="dark"] .box-subtitle {
        color: #a8a8a8;
    }

    [data-bs-theme="dark"] .fc .fc-toolbar-title {
        color: #d6d6d6;
    }

    [data-bs-theme="dark"] .fc .fc-daygrid-day-number {
        color: #cccccc;
    }

    [data-bs-theme="dark"] .fc .fc-col-header-cell-cushion {
        color: #b0b0b0;
    }

    [data-bs-theme="dark"] .badge-citas {
        background: #342127;
        color: #ec79a0;
    }
</style>


<div class="dashboard-container">


    {{-- =====================================================
         ENCABEZADO
    ====================================================== --}}

    <div class="dashboard-header">

        <h1>
            Dashboard
        </h1>

        <p>
            Resumen general de Alba Beauty Studio
        </p>

    </div>


    {{-- =====================================================
         TARJETAS
    ====================================================== --}}

    <div class="row g-4 mb-4">


        {{-- CLIENTES --}}

        <div class="col-xl-3 col-md-6">

            <div class="dashboard-card">

                <div class="card-icon icon-clientes">
                    <i class="fa-solid fa-people-group"></i>
                </div>

                <div class="card-title">
                    Clientes
                </div>

                <div class="card-number">
                    {{ number_format($totalClientes) }}
                </div>

                <div class="card-description">
                    Clientes registrados
                </div>

            </div>

        </div>


        {{-- CITAS HOY --}}

        <div class="col-xl-3 col-md-6">

            <div class="dashboard-card">

                <div class="card-icon icon-citas">
                    📅
                </div>

                <div class="card-title">
                    Citas hoy
                </div>

                <div class="card-number">
                    {{ number_format($citasHoy) }}
                </div>

                <div class="card-description">
                    Citas programadas para hoy
                </div>

            </div>

        </div>


        {{-- VENTAS DEL MES --}}

        <div class="col-xl-3 col-md-6">

            <div class="dashboard-card">

                <div class="card-icon icon-ventas">
                    🛍️
                </div>

                <div class="card-title">
                    Ventas del mes
                </div>

                <div class="card-number">

                    L {{ number_format($ventasMes, 2) }}

                </div>

                <div class="card-description">
                    Ingresos registrados este mes
                </div>

            </div>

        </div>


        {{-- CANTIDAD DE VENTAS --}}

        <div class="col-xl-3 col-md-6">

            <div class="dashboard-card">

                <div class="card-icon icon-total">
                    💰
                </div>

                <div class="card-title">
                    Operaciones del mes
                </div>

                <div class="card-number">
                    {{ number_format($cantidadVentasMes) }}
                </div>

                <div class="card-description">
                    Ventas realizadas este mes
                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         GRÁFICA DE VENTAS
    ====================================================== --}}

    <div class="row g-4 mb-4">

        <div class="col-lg-7">

            <div class="dashboard-box">

                <div class="box-header">

                    <div>

                        <h3 class="box-title">
                            📈 Ventas por mes
                        </h3>

                        <div class="box-subtitle">
                            Ingresos registrados durante {{ now()->year }}
                        </div>

                    </div>

                </div>


                <div class="grafica-container">

                    <canvas id="graficaVentas"></canvas>

                </div>

            </div>

        </div>


        {{-- INFORMACIÓN DE CITAS --}}

        <div class="col-lg-5">

            <div class="dashboard-box">

                <div class="box-header">

                    <div>

                        <h3 class="box-title">
                            📅 Calendario de citas
                        </h3>

                        <div class="box-subtitle">
                            Consulta las citas programadas
                        </div>

                    </div>

                    <span class="badge-citas">
                        {{ $citasHoy }} hoy
                    </span>

                </div>

                <div id="calendario"></div>

            </div>

        </div>

    </div>


</div>


{{-- =========================================================
     CHART.JS
========================================================= --}}

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


{{-- =========================================================
     FULLCALENDAR
========================================================= --}}

<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>

<script>

    /*
    |--------------------------------------------------------------------------
    | GRÁFICA DE VENTAS
    |--------------------------------------------------------------------------
    */

    const labelsVentas =
        @json($labelsVentas);

    const datosVentas =
        @json($datosVentas);


    const ctx =
        document
            .getElementById('graficaVentas')
            .getContext('2d');


    new Chart(ctx, {

        type: 'line',

        data: {

            labels: labelsVentas,

            datasets: [

                {

                    label: 'Ventas',

                    data: datosVentas,

                    borderWidth: 3,

                    tension: 0.4,

                    fill: true,

                    pointRadius: 5,

                    pointHoverRadius: 7

                }

            ]

        },

        options: {

            responsive: true,

            maintainAspectRatio: false,

            plugins: {

                legend: {
                    display: false
                },

                tooltip: {

                    callbacks: {

                        label: function(context) {

                            return ' L ' +
                                Number(
                                    context.raw
                                ).toLocaleString(
                                    'es-HN',
                                    {
                                        minimumFractionDigits: 2
                                    }
                                );

                        }

                    }

                }

            },

            scales: {

                y: {

                    beginAtZero: true,

                    ticks: {

                        callback: function(value) {

                            return 'L ' +
                                Number(value)
                                    .toLocaleString(
                                        'es-HN'
                                    );

                        }

                    }

                }

            }

        }

    });


    /*
    |--------------------------------------------------------------------------
    | CALENDARIO
    |--------------------------------------------------------------------------
    */

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const calendario =
                document.getElementById(
                    'calendario'
                );


            const calendar =
                new FullCalendar.Calendar(
                    calendario,
                    {

                        initialView:
                            'dayGridMonth',

                        locale: 'es',

                        height: 'auto',

                        events:
                            @json($eventosCitas),

                        headerToolbar: {

                            left:
                                'prev,next today',

                            center:
                                'title',

                            right:
                                'dayGridMonth,listMonth'

                        },

                        buttonText: {

                            today:
                                'Hoy',

                            month:
                                'Mes',

                            list:
                                'Lista'

                        },

                        eventClick:
                            function(info) {

                                info.jsEvent.preventDefault();

                                const evento =
                                    info.event;

                                const datos =
                                    evento.extendedProps;


                                let mensaje = `
                                    <strong>
                                        ${datos.cliente}
                                    </strong>
                                    <br><br>

                                    🕐 ${datos.hora}
                                    <br>

                                    📌 Estado:
                                    ${datos.estado}
                                `;


                                if (
                                    datos.tratamiento
                                ) {

                                    mensaje += `
                                        <br>
                                        💆 Tratamiento:
                                        ${datos.tratamiento}
                                    `;

                                }


                                if (
                                    datos.zonas
                                ) {

                                    mensaje += `
                                        <br>
                                        ✨ Zonas:
                                        ${datos.zonas}
                                    `;

                                }


                                Swal.fire({

                                    title:
                                        'Detalle de cita',

                                    html:
                                        mensaje,

                                    icon:
                                        'info',

                                    showCancelButton:
                                        true,

                                    confirmButtonText:
                                        'Ver cita',

                                    cancelButtonText:
                                        'Cerrar'

                                }).then(
                                    function(result) {

                                        if (
                                            result.isConfirmed &&
                                            evento.url
                                        ) {

                                            window.location.href =
                                                evento.url;

                                        }

                                    }
                                );

                            }

                    }
                );


            calendar.render();

        }
    );

</script>

@endsection

