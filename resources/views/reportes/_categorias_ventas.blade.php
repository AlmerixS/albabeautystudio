@if($datos['categorias_ventas']->isEmpty())
    <div class="vacio">Sin ventas en este período.</div>
@else
    <div class="table-responsive">
        <table class="tabla-reporte">
            <thead>
                <tr>
                    <th>Categoría</th>
                    <th class="num">Unid.</th>
                    <th class="num">Vendido</th>
                    <th class="num">Costo</th>
                    <th class="num">Utilidad</th>
                </tr>
            </thead>
            <tbody>
                @foreach($datos['categorias_ventas'] as $cat)
                    <tr>
                        <td>{{ $cat->nombre }}</td>
                        <td class="num">{{ $cat->unidades }}</td>
                        <td class="num">{{ $L($cat->ingresos) }}</td>
                        <td class="num negativo">{{ $L($cat->costo) }}</td>
                        <td class="num {{ $signo($cat->utilidad) }}">{{ $L($cat->utilidad) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <small class="text-muted d-block mt-2">Antes del descuento general de cada venta.</small>
@endif
