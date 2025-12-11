@extends('layouts.app')

@section('content')
    <div class="container mx-auto">
        <div class="flex justify-between items-center mb-10 animate-fade-in">
            <div>
                <h2
                    class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-red-400 to-yellow-600 magic-font">
                    Casas Legendarias
                </h2>
                <p class="text-gray-400 mt-2">Los cuatro pilares de Arcanum.</p>
            </div>

            @if(Auth::check() && Auth::user()->email === 'admin@arcanum.com')
                <a href="{{ route('casas.create') }}"
                    class="px-6 py-3 rounded-full font-bold magic-btn flex items-center gap-2 shadow-lg">
                    <span>+</span> Nueva Casa
                </a>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($casas as $casa)
                <div
                    class="magic-card p-0 rounded-2xl shadow-xl flex flex-col group relative overflow-hidden h-full border-0 transform hover:-translate-y-2 transition-transform duration-500">
                    <!-- Image/Banner -->
                    <div class="h-40 overflow-hidden relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#111928] to-transparent z-10 opacity-90"></div>
                        @if($casa->image)
                            <img src="{{ asset('storage/' . $casa->image) }}" alt="{{ $casa->nombre }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @else
                            <div class="w-full h-full bg-gray-800 flex items-center justify-center text-gray-600">
                                <span class="text-4xl opacity-30">🏰</span>
                            </div>
                        @endif
                    </div>

                    <!-- Content -->
                    <div class="p-6 pt-2 flex flex-col flex-grow bg-[#111928]/80 backdrop-blur-sm relative z-20">
                        <h3 class="text-2xl font-bold text-center mb-2 magic-font 
                                {{ $casa->nombre == 'Gryffindor' ? 'text-red-400' : '' }}
                                {{ $casa->nombre == 'Slytherin' ? 'text-green-400' : '' }}
                                {{ $casa->nombre == 'Ravenclaw' ? 'text-blue-400' : '' }}
                                {{ $casa->nombre == 'Hufflepuff' ? 'text-yellow-400' : '' }}
                            ">{{ $casa->nombre }}</h3>

                        <p class="text-gray-400 text-sm mb-6 flex-grow leading-relaxed text-center line-clamp-4">
                            {{ Str::limit($casa->descripcion, 100) }}
                        </p>

                        <div class="flex justify-center items-center mt-auto space-x-4">
                            <a href="{{ route('casas.show', $casa) }}"
                                class="p-2 rounded-full bg-white/5 hover:bg-white/10 text-gray-300 hover:text-white transition-colors"
                                title="Ver Detalles">
                                <span class="sr-only">Ver</span> 👁️
                            </a>

                            @if(Auth::check() && Auth::user()->email === 'admin@arcanum.com')
                                <a href="{{ route('casas.edit', $casa) }}"
                                    class="p-2 rounded-full bg-white/5 hover:bg-yellow-500/20 text-yellow-500 hover:text-yellow-400 transition-colors"
                                    title="Editar">
                                    <span class="sr-only">Editar</span> ✏️
                                </a>
                                <form action="{{ route('casas.destroy', $casa) }}" method="POST"
                                    onsubmit="return confirm('¿Estás seguro?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="p-2 rounded-full bg-white/5 hover:bg-red-500/20 text-red-500 hover:text-red-400 transition-colors"
                                        title="Borrar">
                                        <span class="sr-only">Borrar</span> 🗑️
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection