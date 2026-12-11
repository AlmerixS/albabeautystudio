@extends('layouts.app')

@section('title', 'Citas canceladas')

@section('content')

@include('citas._por_estado', [
    'titulo' => 'Citas canceladas',
    'descripcion' => 'Citas canceladas cuya fecha todavía no llega. Las anteriores están en el historial.',
    'ruta' => 'citas.canceladas',
    'icono' => 'fa-ban',
    'tono' => 'rojo',
    'estado' => 'cancelada',
    'vacio' => 'No hay citas canceladas próximas.',
])

@endsection
