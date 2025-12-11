@extends('layouts.app')

@section('content')
    <div class="flex justify-center items-center min-h-[80vh]">
        <div class="magic-card p-10 rounded-2xl shadow-2xl w-full max-w-lg relative overflow-hidden group">
            <!-- Decorative glow -->
            <div class="absolute top-0 left-0 w-full h-2 bg-gradient-to-r from-purple-500 via-indigo-500 to-purple-600">
            </div>
            <div
                class="absolute -bottom-20 -left-20 w-40 h-40 bg-purple-500/10 rounded-full blur-3xl group-hover:bg-purple-500/20 transition-all duration-500">
            </div>

            <h2
                class="text-3xl font-bold text-center mb-8 text-transparent bg-clip-text bg-gradient-to-r from-purple-300 to-indigo-300 magic-font">
                Solicitud de Ingreso</h2>

            <form action="{{ route('register') }}" method="POST" class="space-y-5">
                @csrf
                <div>
                    <label for="name" class="block text-gray-300 mb-2 font-medium">Nombre del Mago/Bruja</label>
                    <input type="text" name="name" id="name" class="w-full p-3 rounded-xl magic-input"
                        placeholder="Ej: Merlin Ambrosius" required autofocus>
                </div>

                <div>
                    <label for="email" class="block text-gray-300 mb-2 font-medium">Correo Mágico</label>
                    <input type="email" name="email" id="email" class="w-full p-3 rounded-xl magic-input"
                        placeholder="nombre@arcanum.com" required>
                </div>

                <div>
                    <label for="casa_id" class="block text-gray-300 mb-2 font-medium">Casa Predestinada</label>
                    <div class="relative">
                        <select name="casa_id" id="casa_id" class="w-full p-3 rounded-xl magic-input appearance-none"
                            required>
                            <option value="" class="bg-[#1a1a2e]">Selecciona tu Casa</option>
                            @foreach($casas as $casa)
                                <option value="{{ $casa->id }}" class="bg-[#1a1a2e]">{{ $casa->nombre }}</option>
                            @endforeach
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-gray-400">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                <path
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" fill-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-gray-300 mb-2 font-medium">Contraseña</label>
                        <input type="password" name="password" id="password" class="w-full p-3 rounded-xl magic-input"
                            placeholder="••••••••" required>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-gray-300 mb-2 font-medium">Confirmar</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="w-full p-3 rounded-xl magic-input" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="w-full py-4 rounded-xl font-bold magic-btn text-lg mt-4">Firmar
                    Solicitud</button>
            </form>

            <p class="mt-8 text-center text-gray-400 text-sm">
                ¿Ya perteneces a la academia? <a href="{{ route('login') }}"
                    class="text-purple-400 hover:text-purple-300 font-bold transition-colors">Entra a tu sala común</a>
            </p>
        </div>
    </div>
@endsection