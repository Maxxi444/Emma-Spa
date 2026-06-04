@extends('layouts.app')

@section('content')

<div class="container">

```
<h2>Crear Producto</h2>

<form action="{{ route('productos.store') }}"
      method="POST">

    @csrf

    <div class="mb-3">
        <label>Categoría</label>

        <select name="categoria_id"
                class="form-control">

            @foreach($categorias as $categoria)

                <option value="{{ $categoria->id }}">
                    {{ $categoria->nombre }}
                </option>

            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label>Proveedor</label>

        <select name="proveedor_id"
                class="form-control">

            @foreach($proveedores as $proveedor)

                <option value="{{ $proveedor->id }}">
                    {{ $proveedor->nombre }}
                </option>

            @endforeach

        </select>
    </div>

    <div class="mb-3">
        <label>Nombre</label>

        <input type="text"
               name="nombre"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Descripción</label>

        <textarea name="descripcion"
                  class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Precio Compra</label>

        <input type="number"
               step="0.01"
               name="precio_compra"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Precio Venta</label>

        <input type="number"
               step="0.01"
               name="precio_venta"
               class="form-control">
    </div>

    <div class="mb-3">
        <label>Stock</label>

        <input type="number"
               name="stock"
               class="form-control">
    </div>

    <button class="btn btn-success">
        Guardar
    </button>

</form>
```

</div>

@endsection
