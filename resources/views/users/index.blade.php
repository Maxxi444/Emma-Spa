@extends('layouts.admin')

@section('content')

<div class="bg-white rounded-xl shadow-lg p-6">

```
<div class="flex justify-between items-center mb-6">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Gestión de Usuarios
        </h1>

        <p class="text-gray-500">
            Administra los usuarios registrados en el sistema.
        </p>
    </div>

    <a href="{{ route('users.create') }}"
       class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-lg font-semibold">
        Nuevo Usuario
    </a>

</div>

<div class="overflow-x-auto">

    <table class="w-full border border-gray-200 rounded-lg">

        <thead class="bg-gray-100">

            <tr>
                <th class="p-3 text-left">ID</th>
                <th class="p-3 text-left">Nombre</th>
                <th class="p-3 text-left">Correo</th>
                <th class="p-3 text-left">Rol</th>
                <th class="p-3 text-center">Acciones</th>
            </tr>

        </thead>

        <tbody>

            @forelse($users as $user)

            <tr class="border-t">

                <td class="p-3">{{ $user->id }}</td>

                <td class="p-3">{{ $user->name }}</td>

                <td class="p-3">{{ $user->email }}</td>

                <td class="p-3">
                    {{ $user->role->name ?? 'Sin rol' }}
                </td>

                <td class="p-3 text-center">

                    <a href="{{ route('users.edit', $user) }}"
                       class="bg-yellow-500 text-white px-3 py-1 rounded">
                        Editar
                    </a>

                    <form action="{{ route('users.destroy', $user) }}"
                          method="POST"
                          class="inline">

                        @csrf
                        @method('DELETE')

                        <button
                            onclick="return confirm('¿Eliminar usuario?')"
                            class="bg-red-600 text-white px-3 py-1 rounded">
                            Eliminar
                        </button>

                    </form>

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="5" class="p-6 text-center text-gray-500">
                    No hay usuarios registrados.
                </td>

            </tr>

            @endforelse

        </tbody>

    </table>

</div>
```

</div>

@endsection
