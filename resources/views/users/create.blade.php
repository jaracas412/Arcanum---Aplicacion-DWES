@extends('layouts.app')

@section('content')
    <div class="container mx-auto">
        <div class="max-w-md mx-auto magic-card p-8 rounded-lg shadow-lg">
            <h2 class="text-2xl font-bold text-yellow-500 mb-6 magic-font text-center">Nuevo Mago</h2>

            <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-4">
                    <label for="name" class="block text-gray-300 text-sm font-bold mb-2">Nombre</label>
                    <input type="text" name="name" id="name" class="w-full p-2 rounded magic-input"
                        value="{{ old('name') }}" required>
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-gray-300 text-sm font-bold mb-2">Email Mágico</label>
                    <input type="email" name="email" id="email" class="w-full p-2 rounded magic-input"
                        value="{{ old('email') }}" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-gray-300 text-sm font-bold mb-2">Contraseña</label>
                    <input type="password" name="password" id="password" class="w-full p-2 rounded magic-input" required>
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="block text-gray-300 text-sm font-bold mb-2">Confirmar
                        Contraseña</label>
                    <input type="password" name="password_confirmation" id="password_confirmation"
                        class="w-full p-2 rounded magic-input" required>
                </div>

                <div class="mb-4">
                    <label for="casa_id" class="block text-gray-300 text-sm font-bold mb-2">Casa</label>
                    <select name="casa_id" id="casa_id" class="w-full p-2 rounded magic-input" required>
                        <option value="">Selecciona una casa...</option>
                        @foreach($casas as $casa)
                            <option value="{{ $casa->id }}" {{ old('casa_id') == $casa->id ? 'selected' : '' }}>
                                {{ $casa->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-6">
                    <label for="image" class="block text-gray-300 text-sm font-bold mb-2">Avatar (Opcional)</label>
                    <input type="file" name="image" id="image" class="w-full p-2 rounded magic-input text-gray-300"
                        accept="image/*">
                </div>

                <div class="flex items-center justify-between">
                    <button type="submit" class="magic-btn px-4 py-2 rounded font-bold w-full">Registrar Mago</button>
                </div>
            </form>
        </div>
    </div>
@endsection