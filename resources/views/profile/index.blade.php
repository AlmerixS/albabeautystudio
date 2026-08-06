@extends('layouts.app')


@section('title','Dashboard')


@section('content')


<h1>
   VISTA PERFILES
</h1>


<div class="row">

    @foreach($perfiles as $perfil)
    <div class="col-md-4">

        <div class="card shadow">

            <div class="card-body">
                <h3><b>Username:  </b>{{$perfil->name}}</h3>
                <p><b>email:  </b>{{$perfil->email}}</p>
                <p><b>creado en:  </b>{{$perfil->created_at}}</p>
                <p><b>editado en: </b>{{$perfil->updated_at}}</p>
            </div>

        </div>

    </div>
    @endforeach

</div>


@endsection