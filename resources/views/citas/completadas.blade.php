@extends('layouts.app')

@section('title', 'Citas pagadas')

@section('content')

@include('citas._por_estado', [
    'titulo' => 'Citas pagadas',
    'descripcion' => 'Citas ya pagadas que todavía no llegan. Las anteriores están en el historial.',
    'ruta' => 'citas.verPagadas',
    'icono' => 'fa-circle-check',
    'tono' => 'verde',
    'estado' => 'pagada',
    'vacio' => 'No hay citas pagadas próximas.',
])

@endsection
