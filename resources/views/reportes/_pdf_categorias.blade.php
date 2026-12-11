@if($datos['categorias_ventas']->isEmpty())
    <p class="gris">Sin ventas en este período.</p>
@else
    <table class="datos">
        <thead><tr><th>Categoría</th><th class="num">Unidades</th><th class="num">Vendido</th><th class="num">Costo</th><th class="num">Utilidad</th></tr></thead>
        <tbody>
            @foreach($datos['categorias_ventas'] as $cat)
                <tr>
                    <td>{{ $cat->nombre }}</td>
                    <td class="num">{{ $cat->unidades }}</td>
                    <td class="num">{{ $L($cat->ingresos) }}</td>
                    <td class="num rojo">{{ $L($cat->costo) }}</td>
                    <td class="num {{ $color($cat->utilidad) }}">{{ $L($cat->utilidad) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endif
