@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-xl shadow p-6">

    <h1 class="text-2xl font-bold mb-4">
        Gestión de Proveedores
    </h1>

    <a href="{{ route('proveedores.create') }}"
       class="bg-orange-600 text-white px-4 py-2 rounded-lg">
        Nuevo Proveedor
    </a>

</div>

@endsection