@extends('layouts.app')

@section('content')
    <div class="flex justify-center items-center min-h-[70vh]">
        <div class="magic-card p-10 rounded-2xl shadow-2xl w-full max-w-md relative overflow-hidden group">
            <!-- Decorative glow -->
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-yellow-400 via-amber-500 to-yellow-600">
            </div>
            <div
                class="absolute -top-20 -right-20 w-40 h-40 bg-yellow-500/10 rounded-full blur-3xl group-hover:bg-yellow-500/20 transition-all duration-500">
            </div>

            <h2
                class="text-4xl font-bold text-center mb-8 text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-amber-500 magic-font">
                Acceso Arcano</h2>

            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="email" class="block text-gray-300 mb-2 font-medium">Correo Mágico</label>
                    <input type="email" name="email" id="email" class="w-full p-4 rounded-xl magic-input"
                        placeholder="nombre@arcanum.com" required autofocus>
                </div>

                <div>
                    <label for="password" class="block text-gray-300 mb-2 font-medium">Contraseña</label>
                    <input type="password" name="password" id="password" class="w-full p-4 rounded-xl magic-input"
                        placeholder="••••••••" required>
                </div>

                <button type="submit"
                    class="w-full py-4 rounded-xl font-bold magic-btn text-lg shadow-lg hover:shadow-yellow-500/20">
                    Abrir Portal
                </button>
            </form>

            <p class="mt-8 text-center text-gray-400 text-sm">
                ¿Aún no eres estudiante? <a href="{{ route('register') }}"
                    class="text-yellow-400 hover:text-yellow-300 font-bold transition-colors">Inicia tu inscripción</a>
            </p>
        </div>
    </div>
@endsection