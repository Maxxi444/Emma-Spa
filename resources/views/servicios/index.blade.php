@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-xl shadow p-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-bold">
            Gestión de Servicios
        </h1>

        <a href="{{ route('servicios.create') }}"
           class="bg-purple-600 text-white px-4 py-2 rounded-lg">
            Nuevo Servicio
        </a>

    </div>

    <p class="text-gray-500">
        Aquí aparecerán los servicios.
    </p>

</div>

@endsection