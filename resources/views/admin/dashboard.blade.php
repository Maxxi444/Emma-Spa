@extends('layouts.admin')

@section('content')

<div class="mb-8">

    <h1 class="text-3xl font-bold text-slate-800">
        Bienvenido, {{ Auth::user()->name }}
    </h1>

    <p class="text-slate-500">
        Panel principal de Emma Spa
    </p>

</div>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-gray-500">Usuarios</h3>
        <p class="text-4xl font-bold mt-2">0</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-gray-500">Productos</h3>
        <p class="text-4xl font-bold mt-2">0</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-gray-500">Citas</h3>
        <p class="text-4xl font-bold mt-2">0</p>
    </div>

    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="text-gray-500">Ventas</h3>
        <p class="text-4xl font-bold mt-2">$0</p>
    </div>

</div>

<div class="mt-8 bg-white rounded-xl shadow p-6">

    <h2 class="text-xl font-bold mb-3">
        Resumen General
    </h2>

    <p class="text-gray-600">
        Desde este panel puedes gestionar usuarios, productos, clientes,
        servicios, citas y ventas del sistema.
    </p>

</div>

@endsection