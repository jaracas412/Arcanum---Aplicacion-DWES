@extends('layouts.app')

@section('content')
    <div class="container mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4 animate-fade-in">
            <div>
                <h2
                    class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-blue-300 to-indigo-500 magic-font border-b-2 border-indigo-500/30 pb-2">
                    Catálogo de Clases
                </h2>
                <p class="text-gray-400 mt-2">Domina nuevas disciplinas mágicas.</p>
            </div>

            @if(Auth::check() && Auth::user()->email === 'admin@arcanum.com')
                <a href="{{ route('clases.create') }}"
                    class="px-6 py-3 rounded-full font-bold magic-btn flex items-center gap-2 shadow-lg">
                    <span>+</span> Nueva Clase
                </a>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($clases as $clase)
                <div class="magic-card p-8 rounded-2xl shadow-xl flex flex-col group relative overflow-hidden h-full">
                    <div
                        class="absolute -right-10 -top-10 w-32 h-32 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 transition-all duration-500">
                    </div>

                    <h3 class="text-2xl font-bold text-blue-200 mb-4 magic-font relative z-10">{{ $clase->nombre }}</h3>
                    <p
                        class="text-gray-300 mb-6 flex-grow leading-relaxed relative z-10 text-sm border-l-2 border-blue-500/30 pl-4">
                        {{ Str::limit($clase->descripcion, 120) }}
                    </p>

                    <div class="flex justify-between items-center mt-auto pt-4 border-t border-white/5 relative z-10">
                        <a href="{{ route('clases.show', $clase) }}"
                            class="text-blue-400 hover:text-white text-sm font-bold uppercase tracking-wider transition-colors">
                            Ver Detalles
                        </a>

                        @if(Auth::check() && Auth::user()->email === 'admin@arcanum.com')
                            <div class="flex gap-3">
                                <a href="{{ route('clases.edit', $clase) }}"
                                    class="text-yellow-500/80 hover:text-yellow-400 transition-colors" title="Editar">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                        </path>
                                    </svg>
                                </a>
                                <form action="{{ route('clases.destroy', $clase) }}" method="POST"
                                    onsubmit="return confirm('¿Estás seguro?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500/80 hover:text-red-400 transition-colors"
                                        title="Borrar">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                            </path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection