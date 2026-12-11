<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\ParametroCompra;
use App\Services\Bitacora;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/*
| Configuración de compras: valores por defecto de los viajes
| (dólar, ISV, gastos, margen) y categorías de productos.
*/
class ConfiguracionCompraController extends Controller
{
    public const ICONOS = [
        'fa-tag' => 'Etiqueta',
        'fa-shirt' => 'Ropa',
        'fa-pills' => 'Medicamentos',
        'fa-pump-soap' => 'Skin care',
        'fa-shoe-prints' => 'Zapatos',
        'fa-bag-shopping' => 'Carteras',
        'fa-gem' => 'Accesorios',
        'fa-spray-can-sparkles' => 'Perfumes',
        'fa-palette' => 'Maquillaje',
        'fa-baby' => 'Niños',
        'fa-house' => 'Hogar',
        'fa-gift' => 'Regalos',
    ];

    public function index()
    {
        $parametros = ParametroCompra::actual();

        $categorias = Categoria::withCount('productos')
            ->orderBy('orden')
            ->orderBy('nombre')
            ->get();

        return view('configuracion.compras', [
            'parametros' => $parametros,
            'categorias' => $categorias,
            'iconos' => self::ICONOS,
        ]);
    }

    public function actualizarParametros(Request $request)
    {
        $datos = $request->validate([
            'tipo_cambio' => 'required|numeric|min:0.0001',
            'porcentaje_isv_usa' => 'required|numeric|min:0|max:100',
            'porcentaje_gasto' => 'required|numeric|min:0|max:100',
            'multiplicador_venta' => 'required|numeric|min:0.01',
        ]);

        $parametros = ParametroCompra::actual()->fill($datos);
        $cambios = Bitacora::cambios($parametros);
        $parametros->save();

        Bitacora::registrar('editar', 'Parámetros de compra', 'Cambió los valores por defecto de los viajes de compra', $parametros, $cambios);

        return back()->with(
            'success',
            'Valores por defecto actualizados. Se usarán en los próximos viajes.'
        );
    }

    public function guardarCategoria(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100|unique:categorias,nombre',
            'icono' => ['required', Rule::in(array_keys(self::ICONOS))],
        ]);

        $datos['orden'] = (int) Categoria::max('orden') + 1;
        $datos['activo'] = true;

        $categoria = Categoria::create($datos);

        Bitacora::registrar('crear', 'Parámetros de compra', "Agregó la categoría «{$categoria->nombre}»", $categoria);

        return back()->with('success', 'Categoría agregada.');
    }

    public function actualizarCategoria(Request $request, Categoria $categoria)
    {
        $datos = $request->validate([
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias', 'nombre')->ignore($categoria->id),
            ],
            'icono' => ['required', Rule::in(array_keys(self::ICONOS))],
        ]);

        $categoria->fill($datos);
        $cambios = Bitacora::cambios($categoria);
        $categoria->save();

        Bitacora::registrar('editar', 'Parámetros de compra', "Editó la categoría «{$categoria->nombre}»", $categoria, $cambios);

        return back()->with('success', 'Categoría actualizada.');
    }

    public function cambiarEstadoCategoria(Categoria $categoria)
    {
        $categoria->update(['activo' => !$categoria->activo]);

        Bitacora::registrar(
            'estado',
            'Parámetros de compra',
            ($categoria->activo ? 'Activó' : 'Desactivó') . " la categoría «{$categoria->nombre}»",
            $categoria
        );

        return back()->with(
            'success',
            $categoria->activo
                ? "La categoría {$categoria->nombre} está activa otra vez."
                : "La categoría {$categoria->nombre} ya no aparecerá al registrar productos."
        );
    }
}
