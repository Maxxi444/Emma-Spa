@extends('layouts.app')

@section('content')

<div class="container">

    <h1>Editar Perfil</h1>

    <form method="POST" action="{{ route('profile.update') }}">

        @csrf
        @method('PATCH')

        <div class="mb-3">

            <label class="form-label">
                Nombre
            </label>

            <input
                type="text"
                name="name"
                value="{{ old('name', $user->name) }}"
                class="form-control"
            >

        </div>

        <div class="mb-3">

            <label class="form-label">
                Email
            </label>

            <input
                type="email"
                name="email"
                value="{{ old('email', $user->email) }}"
                class="form-control"
            >

        </div>

        <button type="submit" class="btn btn-primary">
            Guardar cambios
        </button>

    </form>

</div>

@endsection