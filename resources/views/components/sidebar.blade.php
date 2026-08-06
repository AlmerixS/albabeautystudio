<div id="sidebar">


<div class="sidebar-header">

    <h4>
        💇‍♀️ Alba Beauty
    </h4>

</div>



<ul class="nav flex-column">


<li>
<a href="/dashboard">
🏠 Dashboard
</a>
</li>



<li>
<a class="dropdown-item" data-bs-toggle="dropdown"  href="{{route('clientes.index')}}">
👥 Clientes <i class="fa-solid fa-angle-down btn-sm"></i>
</a>
    <ul class="dropdown-menu bg-dark">
        <li><a href="{{route('clientes.index')}}"><i class="fa-regular fa-circle-user text-success"></i> Clientes Registrados</a></li>
        <li><a href="{{route('clientes.veractivas')}}"><i class="fa-solid fa-ban text-danger"></i> Clientes Deshabilitados</a></li>
    </ul>
</li>


<li>
<a href="{{route('citas.index')}}">
<i class="fa-brands fa-airbnb text-danger"></i> Citas
</a>
</li>


<li>
<a href="{{ route('compras.index')}}">
💄 Viajes
</a>
</li>


<li>
<a href="#">
📦 Productos
</a>
</li>


<li>
<a href="#">
💰 Ventas
</a>
</li>


<li>
<a href="#">
📊 Reportes
</a>
</li>

<li>
<a href="{{route('profile.index')}}">
<i class="fa-solid fa-user-shield text-info"></i>  Usuarios Autorizados
</a>
</li>

</ul>


</div>