@extends('layouts.app')

@section('contenido')

<h1>Vista de Edición de Calificación</h1>
@isset($id)
<p>el id a editar: {{ $id }}</p>
@endisset
@endsection
