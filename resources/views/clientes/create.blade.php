@extends('layouts.app')

@section('title', 'Nuevo cliente')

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
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <div>
                <h3>Nuevo cliente</h3>
                <p>Registra los datos de contacto de la clienta.</p>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('clientes.store') }}" method="post" class="form-cliente">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label for="apellido" class="form-label">Apellido</label>
                        <input type="text" id="apellido" name="apellido" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <label for="codigo_pais" class="form-label">Código de país</label>
                        <select id="codigo_pais" name="codigo_pais" class="form-select" required>
                                <option value="504">🇭🇳 +504 Honduras</option>
                                <option value="503">🇸🇻 +503 El Salvador</option>
                                <option value="502">🇬🇹 +502 Guatemala</option>
                                <option value="501">🇧🇿 +501 Belice</option>
                                <option value="505">🇳🇮 +505 Nicaragua</option>
                                <option value="506">🇨🇷 +506 Costa Rica</option>
                                <option value="507">🇵🇦 +507 Panamá</option>
                                <option value="52">🇲🇽 +52 México</option>
                                <option value="1">🇺🇸 +1 Estados Unidos</option>
                        </select>
                    </div>

                    <div class="col-md-8">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" id="telefono" name="telefono" class="form-control"
                               inputmode="tel" placeholder="Ej: 32980991" required>
                    </div>

                    <div class="col-md-6">
                        <label for="dni" class="form-label">DNI <span class="opcional">(opcional)</span></label>
                        <input type="text" id="dni" name="dni" class="form-control" inputmode="numeric">
                    </div>

                    <div class="col-md-6">
                        <label for="sexo" class="form-label">Sexo <span class="opcional">(opcional)</span></label>
                        <select name="sexo" id="sexo" class="form-select">
                            <option value="femenino">Femenino</option>
                            <option value="masculino">Masculino</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2 border-top pt-3 mt-4">
                    <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Regresar</a>
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i>
                        Guardar cliente
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

@endsection
