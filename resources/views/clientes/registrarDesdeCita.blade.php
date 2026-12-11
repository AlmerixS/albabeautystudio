@extends('layouts.app')

@section('title', 'Registrar Cliente')

@section('content')

<div class="container">

    <div class="row">

        <div class="col-12">

            <div class="alba-encabezado">
                <div class="d-flex align-items-center">
                    <div class="alba-icono me-3">
                        <i class="fa-solid fa-user-plus"></i>
                    </div>
                    <div>
                        <h3>Registrar cliente</h3>
                        <p>Completa los datos para registrar este cliente.</p>
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

<br>

<div class="container">

    <div class="row">

        <div class="col-12">

            <div class="card">

                <div class="card-body">

                    <form
                        action="{{ route('clientes.guardarDesdeCita', $cita->id) }}"
                        method="POST">

                        @csrf

                        <div class="row">

                            {{-- DNI --}}
                            <div class="col-12">

                                <label>
                                    <b>DNI (Opcional)</b>
                                </label>

                                <input
                                    type="text"
                                    name="dni"
                                    class="form-control"
                                    value="{{ old('dni') }}">

                            </div>


                            <hr class="my-4">


                            {{-- NOMBRE --}}
                            <div class="col-md-6">

                                <label>
                                    <b>Nombre</b>
                                </label>

                                <input
                                    type="text"
                                    name="nombre"
                                    class="form-control"
                                    value="{{ old('nombre', $cita->cliente_manual) }}"
                                    required>

                            </div>


                            {{-- APELLIDO --}}
                            <div class="col-md-6">

                                <label>
                                    <b>Apellido</b>
                                </label>

                                <input
                                    type="text"
                                    name="apellido"
                                    class="form-control"
                                    value="{{ old('apellido') }}"
                                    required>

                            </div>


                            <hr class="my-4">


                            {{-- TELEFONO --}}
                            <div class="col-md-4">

                                <label>
                                    Código de país
                                </label>

                                <select
                                    name="codigo_pais"
                                    class="form-select"
                                    required>

                                    <option value="504">
                                        🇭🇳 +504 Honduras
                                    </option>

                                    <option value="503">
                                        🇸🇻 +503 El Salvador
                                    </option>

                                    <option value="502">
                                        🇬🇹 +502 Guatemala
                                    </option>

                                    <option value="501">
                                        🇧🇿 +501 Belice
                                    </option>

                                    <option value="505">
                                        🇳🇮 +505 Nicaragua
                                    </option>

                                    <option value="506">
                                        🇨🇷 +506 Costa Rica
                                    </option>

                                    <option value="507">
                                        🇵🇦 +507 Panamá
                                    </option>

                                    <option value="52">
                                        🇲🇽 +52 México
                                    </option>

                                    <option value="1">
                                        🇺🇸 +1 Estados Unidos
                                    </option>

                                </select>

                            </div>


                            <div class="col-md-8">

                                <label>
                                    Número
                                </label>

                                <input
                                    type="text"
                                    name="telefono"
                                    class="form-control"
                                    placeholder="Ej: 32980991"
                                    value="{{ old('telefono') }}"
                                    required>

                            </div>


                            <hr class="my-4">


                            {{-- SEXO --}}
                            <div class="col-12">

                                <label>
                                    <strong>Sexo (Opcional)</strong>
                                </label>

                                <select
                                    name="sexo"
                                    class="form-control">

                                    <option value="femenino">
                                        Femenino
                                    </option>

                                    <option value="masculino">
                                        Masculino
                                    </option>

                                </select>

                            </div>


                            <hr class="my-4">


                            {{-- BOTONES --}}
                            <div class="col-12">

                                <button
                                    type="submit"
                                    class="btn btn-primary">

                                    Registrar Cliente

                                </button>

                                <a
                                    href="{{ route('citas.index') }}"
                                    class="btn btn-outline-secondary">

                                    Cancelar

                                </a>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection