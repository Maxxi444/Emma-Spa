<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Emma Spa') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="min-h-screen flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-white">

        <div class="p-6 border-b border-slate-700 text-center">

            <img
                src="{{ asset('images/Logo.jpg') }}"
                alt="Emma Spa"
                class="w-20 h-20 mx-auto rounded-full object-cover">

            <h1 class="mt-3 text-xl font-bold">
                Emma Spa
            </h1>

            <p class="text-sm text-slate-400">
                Sistema Administrativo
            </p>

        </div>

        <nav class="p-4 space-y-2">

            <a href="{{ route('dashboard') }}"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                Dashboard
            </a>

            <a href="{{ route('users.index') }}"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                Usuarios
            </a>

            <a href="{{ route('categorias.index') }}"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                Categorías
            </a>

            <a href="{{ route('productos.index') }}"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                Productos
            </a>

            <a href="{{ route('proveedores.index') }}"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                Proveedores
            </a>

            <a href="{{ route('clientes.index') }}"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                Clientes
            </a>

            <a href="{{ route('servicios.index') }}"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                Servicios
            </a>

            <a href="{{ route('citas.index') }}"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                Citas
            </a>

            <a href="{{ route('ventas.index') }}"
               class="block px-4 py-3 rounded-lg hover:bg-slate-800">
                Ventas
            </a>

        </nav>

    </aside>

    <!-- Contenido -->
    <div class="flex-1">

        <header class="bg-white shadow">

            <div class="px-6 py-4 flex justify-between items-center">

                <div>

                    <h2 class="text-2xl font-bold text-slate-800">
                        Panel Administrativo
                    </h2>

                    <p class="text-sm text-slate-500">
                        Emma Spa
                    </p>

                </div>

                <div class="flex items-center gap-4">

                    <span class="text-sm text-slate-500">
                        {{ now()->format('d/m/Y') }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button
                            type="submit"
                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                            Cerrar Sesión
                        </button>
                    </form>

                </div>

            </div>

        </header>

        <main class="p-6">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>