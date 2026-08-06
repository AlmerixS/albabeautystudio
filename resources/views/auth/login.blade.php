<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color: #31105e; margin: 0; padding: 0;">

    <div class="container-fluid min-vh-100 d-flex flex-column justify-content-center align-items-center py-4">
        
        <!-- Tarjeta principal -->
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden" style="max-width: 450px; width: 100%; background-color: #f4f5f7;">
            
            <!-- Encabezado Morado con estilo de referencia -->
            <div class="card-header text-center py-5 position-relative border-0" style="background: linear-gradient(135deg, #49227c 0%, #5c2a96 100%);">
                <!-- Círculos decorativos de fondo -->
                <div class="position-absolute rounded-circle border border-white opacity-10" style="width: 120px; height: 120px; top: -40px; left: -40px;"></div>
                <div class="position-absolute rounded-circle border border-white opacity-10" style="width: 120px; height: 120px; bottom: -40px; right: -40px;"></div>
                
                <!-- Título WELCOME -->
                <div class="d-inline-block px-4 py-2 rounded-pill bg-white bg-opacity-10 backdrop-blur border border-white border-opacity-10 shadow-sm">
                    <h2 class="text-white text-uppercase fw-bold m-0" style="letter-spacing: 2px; font-size: 1.25rem;">Bienvenida Alba!</h2>
                </div>
            </div>

            <!-- Cuerpo del formulario -->
            <div class="card-body p-4 p-sm-5">
                <h3 class="text-center text-secondary fw-bold text-uppercase fs-6 mb-4">USER LOGIN</h3>

                <!-- Estado de sesión de Laravel -->
                @if (session('status'))
                    <div class="alert alert-success text-center small mb-3" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="mb-3">
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="Username" class="form-control rounded-pill py-2.5 px-4 text-center border-0 shadow-sm bg-white">
                        @if ($errors->has('email'))
                            <div class="text-danger text-center small mt-2">
                                {{ $errors->first('email') }}
                            </div>
                        @endif
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Password" class="form-control rounded-pill py-2.5 px-4 text-center border-0 shadow-sm bg-white">
                        @if ($errors->has('password'))
                            <div class="text-danger text-center small mt-2">
                                {{ $errors->first('password') }}
                            </div>
                        @endif
                    </div>

                    <!-- Remember Me -->
                    <div class="mb-4 form-check d-flex justify-content-center align-items-center">
                        <input id="remember_me" type="checkbox" class="form-check-input me-2" name="remember" style="cursor: pointer;">
                        <label class="form-check-label text-muted small" for="remember_me">
                            Remember me
                        </label>
                    </div>

                    <!-- Botón Principal (Sign in) -->
                    <div class="d-flex justify-content-center mb-4">
                        <button type="submit" class="btn rounded-pill text-white fw-semibold px-5 py-2 shadow-sm w-50" style="background-color: #d83581;">
                            Sign in
                        </button>
                    </div>

                    <!-- Enlaces inferiores -->
                    <div class="d-flex justify-content-between align-items-center small px-2">
                        @if (Route::has('password.request'))
                            <a class="text-muted text-decoration-none" href="{{ route('password.request') }}">
                                Forgot password?
                            </a>
                        @else
                            <span></span>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Pie de página -->
        <div class="text-white text-opacity-50 small mt-4">
            designed by Freepik style
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>