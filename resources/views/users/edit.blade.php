@extends('layouts.app')

@section('content')
    <div class="flex justify-center">
        <div class="magic-card p-8 rounded-lg shadow-lg w-full max-w-lg">
            <h2 class="text-2xl font-bold text-yellow-500 mb-6 magic-font">Editar Perfil: {{ $user->name }}</h2>

            <form action="{{ route('users.update', $user) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label for="name" class="block text-gray-300 mb-2">Nombre</label>
                    <input type="text" name="name" id="name" value="{{ $user->name }}"
                        class="w-full p-3 rounded magic-input" required>
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-gray-300 mb-2">Email</label>
                    <input type="email" name="email" id="email" value="{{ $user->email }}"
                        class="w-full p-3 rounded magic-input" required>
                </div>

                <div class="mb-4">
                    <label for="casa_id" class="block text-gray-300 mb-2">Casa</label>
                    <select name="casa_id" id="casa_id" class="w-full p-3 rounded magic-input" required>
                        @foreach($casas as $casa)
                            <option value="{{ $casa->id }}" class="bg-gray-800" {{ $user->casa_id == $casa->id ? 'selected' : '' }}>{{ $casa->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label for="image" class="block text-gray-300 mb-2">Imagen de Perfil</label>
                    @if($user->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $user->image) }}" alt="{{ $user->name }}"
                                class="w-32 h-32 object-cover rounded-full">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" class="w-full p-3 rounded magic-input text-gray-300">
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-gray-300 mb-2">Nueva Contraseña (Opcional)</label>
                    <input type="password" name="password" id="password" class="w-full p-3 rounded magic-input"
                        placeholder="Dejar en blanco para mantener actual">
                </div>

                <div class="mb-6">
                    <label for="password_confirmation" class="block text-gray-300 mb-2">Confirmar Nueva Contraseña</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        class="w-full p-3 rounded magic-input">
                </div>

                <button type="submit" class="w-full py-3 rounded font-bold magic-btn">Actualizar Perfil</button>
            </form>
        </div>
    </div>
@endsection