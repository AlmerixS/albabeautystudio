<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        Alba Beauty Studio
    </title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>


<body>


<div class="min-vh-100 d-flex align-items-center">

    <div class="container">


        <div class="row align-items-center">


            <!-- TEXTO -->

            <div class="col-md-6">


                <h1 class="display-3 fw-bold text-primary">
                    Alba Beauty Studio
                </h1>


                <h3 class="mt-3 text-secondary">
                    Belleza, elegancia y cuidado personal
                </h3>


                <p class="lead mt-4">

                    Descubre una experiencia única de belleza
                    diseñada para resaltar tu esencia.

                    En Alba Beauty Studio ofrecemos servicios
                    profesionales con dedicación, estilo y calidad.

                </p>


                <div class="mt-4">


                    <a href="{{ route('login') }}" 
                       class="btn btn-primary btn-lg px-5">

                        Iniciar sesión

                    </a>


                </div>


            </div>




            <!-- TARJETA DECORATIVA -->


            <div class="col-md-6 mt-5 mt-md-0">


                <div class="card shadow-lg border-0 rounded-4">


                    <div class="card-body text-center p-5">


                        <div class="display-1">
                            💇‍♀️
                        </div>


                        <h2 class="mt-3">
                            Tu belleza,
                            nuestro compromiso
                        </h2>


                        <p class="text-muted mt-3">

                            Agenda, administra clientes,
                            controla servicios y lleva el control
                            de tu negocio desde una sola plataforma.

                        </p>


                        <div class="row mt-4">


                            <div class="col-4">

                                <h4 class="text-primary">
                                    ✨
                                </h4>

                                <small>
                                    Estilo
                                </small>

                            </div>


                            <div class="col-4">

                                <h4 class="text-primary">
                                    💎
                                </h4>

                                <small>
                                    Calidad
                                </small>

                            </div>


                            <div class="col-4">

                                <h4 class="text-primary">
                                    ❤️
                                </h4>

                                <small>
                                    Confianza
                                </small>

                            </div>


                        </div>


                    </div>


                </div>


            </div>



        </div>


    </div>


</div>



</body>
</html>