@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-xl shadow p-6">

    <h1 class="text-2xl font-bold mb-4">
        Gestión de Ventas
    </h1>

    <a href="{{ route('ventas.create') }}"
       class="bg-yellow-600 text-white px-4 py-2 rounded-lg">
        Nueva Venta
    </a>

</div>

@endsection