@extends('layouts.app')

@section('content')
<div class="container mx-auto">
    <!-- Welcome Header -->
    <div class="text-center mb-16 animate-fade-in">
        <h1 class="text-5xl md:text-7xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-amber-600 mb-6 magic-font drop-shadow-sm">
            Bienvenido a Arcanum
        </h1>
        <p class="text-2xl text-blue-100 font-light max-w-3xl mx-auto">
            El conocimiento es poder. Continúa tu viaje mágico, <span class="text-yellow-400 font-semibold">{{ Auth::user()->name }}</span>.
        </p>
    </div>

    <!-- Quick Stats / User Info -->
    <div class="max-w-4xl mx-auto mb-16 transform hover:-translate-y-1 transition-transform duration-500">
        <div class="magic-card rounded-2xl p-8 flex flex-col md:flex-row items-center justify-between gap-8 border border-white/10 relative overflow-hidden">
            <div class="absolute -right-20 -top-20 w-64 h-64 bg-yellow-500/10 rounded-full blur-3xl"></div>
            
            <div class="flex items-center gap-6 z-10">
                <div class="w-24 h-24 rounded-full border-4 border-yellow-500/30 overflow-hidden shadow-lg bg-black/40">
                    @if(Auth::user()->image)
                        <img src="{{ asset('storage/' . Auth::user()->image) }}" alt="{{ Auth::user()->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-4xl">🧙‍♂️</div>
                    @endif
                </div>
                <div class="text-left">
                    <h2 class="text-3xl font-bold text-white magic-font mb-1">{{ Auth::user()->name }}</h2>
                    <p class="text-yellow-400/80 font-medium tracking-wide uppercase text-sm">
                        {{ Auth::user()->casa ? Auth::user()->casa->nombre : 'Estudiante Independiente' }}
                    </p>
                </div>
            </div>

            <div class="flex gap-8 text-center z-10">
                <div>
                    <span class="block text-4xl font-bold text-white">{{ Auth::user()->inscripciones->count() }}</span>
                    <span class="text-xs text-gray-400 uppercase tracking-widest">Clases Activas</span>
                </div>
                <!-- Future stats could go here -->
            </div>

            <a href="{{ route('users.edit', Auth::user()) }}" class="z-10 px-6 py-3 rounded-full border border-white/20 hover:bg-white/10 transition-colors text-sm font-bold tracking-wide">
                Editar Perfil
            </a>
        </div>
    </div>

    <!-- Main Navigation Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
        
        <!-- Module Card 1: Casas -->
        <a href="{{ Auth::user()->email === 'admin@arcanum.com' ? route('casas.index') : '#' }}" class="group magic-card p-8 rounded-2xl relative overflow-hidden block h-full">
            <div class="absolute inset-0 bg-gradient-to-br from-red-900/40 to-transparent opacity-50 group-hover:opacity-70 transition-opacity"></div>
            <div class="relative z-10 flex flex-col items-center text-center h-full">
                <div class="w-20 h-20 bg-red-500/20 rounded-full flex items-center justify-center mb-6 border border-red-500/30 group-hover:scale-110 transition-transform duration-500 shadow-[0_0_20px_rgba(239,68,68,0.2)]">
                    <span class="text-4xl">🏰</span>
                </div>
                <h3 class="text-2xl font-bold text-red-200 mb-3 magic-font">Casas</h3>
                <p class="text-gray-400 text-sm mb-6 flex-grow">
                    @if(Auth::user()->email === 'admin@arcanum.com')
                        Gestiona las cuatro grandes casas de la academia.
                    @else
                        Tu lealtad pertenece a {{ Auth::user()->casa->nombre ?? 'ninguna casa aún' }}.
                    @endif
                </p>
                @if(Auth::user()->email === 'admin@arcanum.com')
                    <span class="text-red-300 text-sm font-bold group-hover:underline">Administrar &rarr;</span>
                @endif
            </div>
        </a>

        <!-- Module Card 2: Clases -->
        <a href="{{ route('clases.index') }}" class="group magic-card p-8 rounded-2xl relative overflow-hidden block h-full">
            <div class="absolute inset-0 bg-gradient-to-br from-blue-900/40 to-transparent opacity-50 group-hover:opacity-70 transition-opacity"></div>
            <div class="relative z-10 flex flex-col items-center text-center h-full">
                <div class="w-20 h-20 bg-blue-500/20 rounded-full flex items-center justify-center mb-6 border border-blue-500/30 group-hover:scale-110 transition-transform duration-500 shadow-[0_0_20px_rgba(59,130,246,0.2)]">
                    <span class="text-4xl">📚</span>
                </div>
                <h3 class="text-2xl font-bold text-blue-200 mb-3 magic-font">Clases</h3>
                <p class="text-gray-400 text-sm mb-6 flex-grow">Explora el catálogo académico e inscríbete en nuevas materias.</p>
                <span class="text-blue-300 text-sm font-bold group-hover:underline">Ver Catálogo &rarr;</span>
            </div>
        </a>

        <!-- Module Card 3: Hechizos -->
        <a href="{{ route('hechizos.index') }}" class="group magic-card p-8 rounded-2xl relative overflow-hidden block h-full">
            <div class="absolute inset-0 bg-gradient-to-br from-purple-900/40 to-transparent opacity-50 group-hover:opacity-70 transition-opacity"></div>
            <div class="relative z-10 flex flex-col items-center text-center h-full">
                <div class="w-20 h-20 bg-purple-500/20 rounded-full flex items-center justify-center mb-6 border border-purple-500/30 group-hover:scale-110 transition-transform duration-500 shadow-[0_0_20px_rgba(168,85,247,0.2)]">
                    <span class="text-4xl">✨</span>
                </div>
                <h3 class="text-2xl font-bold text-purple-200 mb-3 magic-font">Hechizos</h3>
                <p class="text-gray-400 text-sm mb-6 flex-grow">Consulta el grimorio y descubre encantamientos antiguos.</p>
                <span class="text-purple-300 text-sm font-bold group-hover:underline">Abrir Libro &rarr;</span>
            </div>
        </a>

    </div>
</div>
@endsection
