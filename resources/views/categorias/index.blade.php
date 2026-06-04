@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-xl shadow p-6">

    <h1 class="text-2xl font-bold mb-4">
        Gestión de Categorías
    </h1>

    <a href="{{ route('categorias.create') }}"
       class="bg-green-600 text-white px-4 py-2 rounded-lg">
        Nueva Categoría
    </a>

</div>

@endsection