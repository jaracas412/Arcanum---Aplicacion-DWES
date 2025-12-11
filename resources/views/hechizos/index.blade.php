@extends('layouts.app')

@section('content')
    <div class="container mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4 animate-fade-in">
            <div>
                <h2
                    class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-300 to-pink-500 magic-font border-b-2 border-purple-500/30 pb-2">
                    Grimorio de Hechizos
                </h2>
                <p class="text-gray-400 mt-2">Artes arcanas antiguas y modernas.</p>
            </div>

            @if(Auth::check() && Auth::user()->email === 'admin@arcanum.com')
                <a href="{{ route('hechizos.create') }}"
                    class="px-6 py-3 rounded-full font-bold magic-btn flex items-center gap-2 shadow-lg">
                    <span>+</span> Nuevo Hechizo
                </a>
            @endif
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($hechizos as $hechizo)
                <div class="magic-card p-0 rounded-2xl shadow-xl flex flex-col group relative overflow-hidden h-full border-0">
                    <!-- Image Section -->
                    <div class="h-48 overflow-hidden relative">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#111928] to-transparent z-10 opacity-90"></div>
                        @if($hechizo->image)
                            <img src="{{ asset('storage/' . $hechizo->image) }}" alt="{{ $hechizo->nombre }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                        @else
                            <div
                                class="w-full h-full bg-gray-800 flex items-center justify-center text-gray-600 group-hover:bg-gray-700 transition-colors">
                                <span class="text-4xl opacity-30">✨</span>
                            </div>
                        @endif
                        <div class="absolute bottom-4 left-6 z-20">
                            <span
                                class="px-3 py-1 bg-purple-600/50 backdrop-blur-md rounded-full text-xs font-bold text-white uppercase tracking-wider border border-white/20">
                                {{ $hechizo->clase->nombre }}
                            </span>
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="p-6 pt-2 flex flex-col flex-grow bg-[#111928]/80 backdrop-blur-sm">
                        <h3 class="text-2xl font-bold text-purple-200 mb-2 magic-font">{{ $hechizo->nombre }}</h3>
                        <p class="text-gray-400 text-sm mb-6 flex-grow leading-relaxed line-clamp-3">
                            {{ $hechizo->efecto }}
                        </p>

                        <div class="flex justify-between items-center mt-auto pt-4 border-t border-white/5">
                            <a href="{{ route('hechizos.show', $hechizo) }}"
                                class="text-purple-400 hover:text-white text-sm font-bold uppercase tracking-wider transition-colors">
                                Consultar
                            </a>

                            @if(Auth::check() && Auth::user()->email === 'admin@arcanum.com')
                                <div class="flex gap-3">
                                    <a href="{{ route('hechizos.edit', $hechizo) }}"
                                        class="text-yellow-500/80 hover:text-yellow-400 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                            </path>
                                        </svg>
                                    </a>
                                    <form action="{{ route('hechizos.destroy', $hechizo) }}" method="POST"
                                        onsubmit="return confirm('¿Estás seguro?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500/80 hover:text-red-400 transition-colors">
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
                </div>
            @endforeach
        </div>
    </div>
@endsection