<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title', 'Alba Beauty Studio')
    </title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>


<body>


<div class="d-flex">


    <!-- MENU LATERAL -->
    @include('components.sidebar')


    <!-- CONTENIDO -->
    <main id="content" class="flex-grow-1">

        <nav class="navbar navbar-light bg-white shadow-sm px-4">

            <button 
                class="btn btn-outline-dark"
                id="toggleSidebar">

                ☰
            </button>


      <div class="dropdown ms-auto">

    <button 
        class="btn btn-light dropdown-toggle"
        type="button"
        data-bs-toggle="dropdown">

        {{ Auth::user()->name }}

    </button>


    <ul class="dropdown-menu dropdown-menu-end">


        <li>

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button 
                    type="submit"
                    class="dropdown-item">

                    Cerrar sesión

                </button>

            </form>

        </li>


    </ul>

</div>

        </nav>


        <div class="p-4">

            @yield('content')

        </div>


    </main>


</div>



<script>

const button = document.getElementById('toggleSidebar');

const sidebar = document.getElementById('sidebar');

button.onclick = () => {

    sidebar.classList.toggle('hide');

};

</script>


</body>
</html>