@if($datos['top_productos']->isEmpty())
    <div class="vacio">Sin ventas en este período.</div>
@else
    <div class="table-responsive">
        <table class="tabla-reporte">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Producto</th>
                    <th class="num">Unid.</th>
                    <th class="num">Vendido</th>
                    <th class="num">Utilidad</th>
                </tr>
            </thead>
            <tbody>
                @foreach($datos['top_productos'] as $i => $p)
                    <tr>
                        <td class="text-muted">{{ $i + 1 }}</td>
                        <td>
                            {{ $p->nombre }}
                            @if($p->marca)<div class="small text-muted">{{ $p->marca }}</div>@endif
                        </td>
                        <td class="num">{{ $p->unidades }}</td>
                        <td class="num">{{ $L($p->ingresos) }}</td>
                        <td class="num {{ $signo($p->utilidad) }}">{{ $L($p->utilidad) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
