@extends('layouts.app')

@section('content')
    <div class="container mx-auto">
        <div class="max-w-5xl mx-auto magic-card rounded-3xl overflow-hidden shadow-2xl animate-fade-in relative">
            <!-- Background Banner -->
            <div class="h-48 bg-gradient-to-r from-indigo-900 via-purple-900 to-indigo-900 relative">
                <div
                    class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-30">
                </div>
            </div>

            <div class="px-8 pb-8">
                <div class="md:flex gap-10">
                    <!-- Sidebar / Photo -->
                    <div class="-mt-24 md:w-1/3 flex flex-col items-center">
                        <div class="relative group">
                            @if($user->image)
                                <img src="{{ asset('storage/' . $user->image) }}" alt="{{ $user->name }}"
                                    class="w-56 h-56 rounded-full object-cover border-8 border-[#1a1a2e] shadow-2xl relative z-10 group-hover:scale-105 transition-transform duration-500">
                            @else
                                <div
                                    class="w-56 h-56 rounded-full bg-gradient-to-br from-indigo-600 to-purple-700 border-8 border-[#1a1a2e] shadow-2xl flex items-center justify-center text-6xl relative z-10 text-white">
                                    🧙‍♂️
                                </div>
                            @endif
                            <div
                                class="absolute inset-0 rounded-full bg-yellow-500/20 blur-xl -z-0 scale-110 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            </div>
                        </div>

                        <h2 class="text-3xl font-bold text-white mt-6 magic-font text-center">{{ $user->name }}</h2>
                        <span
                            class="inline-block mt-2 px-4 py-1 rounded-full bg-white/10 text-yellow-400 font-bold border border-yellow-500/30 uppercase tracking-widest text-xs">
                            {{ $user->casa ? $user->casa->nombre : 'Sin Casa' }}
                        </span>

                        <div class="mt-8 w-full">
                            <a href="{{ route('users.edit', $user) }}"
                                class="block w-full py-3 text-center rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-gray-300 font-medium transition-all hover:text-white">
                                Editar Perfil
                            </a>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="md:w-2/3 mt-8 md:mt-0 pt-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-10">
                            <div class="magic-card p-6 rounded-2xl bg-black/20 border-0">
                                <label class="block text-gray-500 text-xs font-bold uppercase tracking-wider mb-2">Email
                                    Mágico</label>
                                <p class="text-xl text-white font-medium">{{ $user->email }}</p>
                            </div>
                            <div class="magic-card p-6 rounded-2xl bg-black/20 border-0">
                                <label class="block text-gray-500 text-xs font-bold uppercase tracking-wider mb-2">Fecha de
                                    Ingreso</label>
                                <p class="text-xl text-white font-medium">{{ $user->created_at->format('d/m/Y') }}</p>
                            </div>
                        </div>

                        <h3 class="text-2xl font-bold text-yellow-500 magic-font mb-6 flex items-center gap-3">
                            <span class="text-3xl">📜</span> Clases Inscritas
                        </h3>

                        @if($user->clases->count() > 0)
                            <div class="grid grid-cols-1 gap-4">
                                @foreach($user->clases as $clase)
                                    <div
                                        class="group magic-card p-5 rounded-xl border border-white/5 hover:border-yellow-500/30 bg-white/5 hover:bg-white/10 transition-all flex justify-between items-center">
                                        <div>
                                            <h4
                                                class="text-lg font-bold text-yellow-100 group-hover:text-yellow-400 transition-colors">
                                                {{ $clase->nombre }}</h4>
                                            <p class="text-sm text-gray-400">{{ Str::limit($clase->descripcion, 80) }}</p>
                                        </div>
                                        <a href="{{ route('clases.show', $clase) }}"
                                            class="w-10 h-10 rounded-full flex items-center justify-center bg-white/5 hover:bg-yellow-500 hover:text-black transition-all text-gray-400">
                                            &rarr;
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center p-10 border-2 border-dashed border-gray-700 rounded-xl">
                                <p class="text-gray-400 italic mb-4">No estás inscrito en ninguna clase de magia aún.</p>
                                <a href="{{ route('inscripciones.index') }}"
                                    class="inline-block px-6 py-2 rounded-full border border-yellow-500/50 text-yellow-400 hover:bg-yellow-500/10 transition-colors">
                                    Explorar Clases
                                </a>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection