<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Panel del Cliente
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Bienvenida -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-2xl font-bold mb-2">
                        ¡Bienvenido, {{ Auth::user()->name }}!
                    </h3>

                    <p class="text-gray-600">
                        Desde aquí podrás gestionar tus citas y consultar los servicios disponibles.
                    </p>
                </div>
            </div>

            <!-- Tarjetas -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white p-6 rounded-lg shadow">
                    <h4 class="text-lg font-bold mb-2">
                        Mis Citas
                    </h4>

                    <p class="text-gray-600">
                        Consulta y administra tus citas programadas.
                    </p>

                    <a href="{{ route('citas.index') }}"
                       class="inline-block mt-4 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Ver citas
                    </a>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h4 class="text-lg font-bold mb-2">
                        Servicios
                    </h4>

                    <p class="text-gray-600">
                        Explora los servicios disponibles del spa.
                    </p>

                    <a href="{{ route('servicios.index') }}"
                       class="inline-block mt-4 px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Ver servicios
                    </a>
                </div>

                <div class="bg-white p-6 rounded-lg shadow">
                    <h4 class="text-lg font-bold mb-2">
                        Mi Perfil
                    </h4>

                    <p class="text-gray-600">
                        Actualiza tu información personal.
                    </p>

                    <a href="{{ route('profile.edit') }}"
                       class="inline-block mt-4 px-4 py-2 bg-purple-600 text-white rounded hover:bg-purple-700">
                        Editar perfil
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>