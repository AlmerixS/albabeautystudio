<div class="sin-productos">
    <div style="font-size: 45px; margin-bottom: 12px;">📦</div>

    @if($filtrosActivos > 0)
        <h4>Ningún producto coincide con los filtros</h4>
        <p class="mb-3">Prueba con otros filtros o quítalos para ver todo el inventario.</p>
        <a href="{{ route('productos.index', ['vista' => $vista]) }}" class="btn btn-outline-secondary">
            Quitar filtros
        </a>
    @else
        <h4>Todavía no hay productos</h4>
        <p class="mb-3">Los productos aparecen aquí cuando los registras en un viaje de compra.</p>
        <a href="{{ route('compras.index') }}" class="btn btn-rosa px-4">
            Ir a viajes de compra
        </a>
    @endif
</div>
