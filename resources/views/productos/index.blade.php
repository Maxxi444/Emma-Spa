@extends('layouts.app')

@section('content')

<div class="container">

```
<div class="d-flex justify-content-between mb-3">
    <h2>Productos</h2>

    <a href="{{ route('productos.create') }}"
       class="btn btn-primary">
        Nuevo Producto
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered table-striped">

    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Categoría</th>
            <th>Proveedor</th>
            <th>Precio Compra</th>
            <th>Precio Venta</th>
            <th>Stock</th>
            <th width="180">Acciones</th>
        </tr>
    </thead>

    <tbody>

    @foreach($productos as $producto)

        <tr>

            <td>{{ $producto->id }}</td>

            <td>{{ $producto->nombre }}</td>

            <td>{{ $producto->categoria->nombre }}</td>

            <td>{{ $producto->proveedor->nombre }}</td>

            <td>${{ $producto->precio_compra }}</td>

            <td>${{ $producto->precio_venta }}</td>

            <td>{{ $producto->stock }}</td>

            <td>

                <a href="{{ route('productos.show',$producto->id) }}"
                   class="btn btn-info btn-sm">
                    Ver
                </a>

                <a href="{{ route('productos.edit',$producto->id) }}"
                   class="btn btn-warning btn-sm">
                    Editar
                </a>

                <form action="{{ route('productos.destroy',$producto->id) }}"
                      method="POST"
                      style="display:inline">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm">
                        Eliminar
                    </button>

                </form>

            </td>

        </tr>

    @endforeach

    </tbody>

</table>
```

</div>
@endsection
