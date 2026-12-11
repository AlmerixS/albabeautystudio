@extends('layouts.app')

@section('title', 'Editar cliente')

@section('content')

<style>
    .form-cliente .form-label {
        margin-bottom: .35rem;
    }

    .form-cliente .opcional {
        font-weight: 400;
        color: var(--alba-texto-suave);
        font-size: .8rem;
    }
</style>

<div class="container py-2" style="max-width: 820px;">

    <div class="alba-encabezado mb-4">
        <div class="d-flex align-items-center">
            <div class="alba-icono me-3">
                <i class="fa-solid fa-user-pen"></i>
            </div>
            <div>
                <h3>Editar cliente</h3>
                <p>{{ $buscarcliente->nombre }} {{ $buscarcliente->apellido }}</p>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('clientes.update', $buscarcliente->id) }}" method="post" class="form-cliente">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" id="nombre" name="nombre" class="form-control"
                               value="{{ $buscarcliente->nombre }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="apellido" class="form-label">Apellido</label>
                        <input type="text" id="apellido" name="apellido" class="form-control"
                               value="{{ $buscarcliente->apellido }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" class="form-control"
                               inputmode="tel" value="{{ $buscarcliente->telefono }}" required>
                    </div>

                    <div class="col-md-6">
                        <label for="dni" class="form-label">DNI <span class="opcional">(opcional)</span></label>
                        <input type="text" id="dni" name="dni" class="form-control" inputmode="numeric"
                               value="{{ $buscarcliente->dni }}">
                    </div>

                    <div class="col-md-6">
                        <label for="sexo" class="form-label">Sexo <span class="opcional">(opcional)</span></label>
                        <select name="sexo" id="sexo" class="form-select">
                            <option value="femenino" {{ $buscarcliente->sexo == 'femenino' ? 'selected' : '' }}>Femenino</option>
                            <option value="masculino" {{ $buscarcliente->sexo == 'masculino' ? 'selected' : '' }}>Masculino</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-4">
                    <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Regresar</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i>
                        Guardar cambios
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
