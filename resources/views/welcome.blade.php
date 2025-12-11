@extends('layouts.app')

@section('content')
<div class="relative min-h-[85vh] flex flex-col items-center justify-center text-center">
    
    <!-- Hero Section -->
    <div class="max-w-4xl mx-auto z-10 p-6 animate-fade-in">
        <h1 class="text-6xl md:text-8xl font-black text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 via-amber-500 to-yellow-300 drop-shadow-[0_0_15px_rgba(255,215,0,0.5)] mb-6 tracking-tight magic-font">
            ARCANUM
        </h1>
        <p class="text-xl md:text-2xl text-blue-100 mb-10 font-light tracking-wide max-w-2xl mx-auto leading-relaxed drop-shadow-md">
            Despierta tu magia interior. Domina las artes arcanas en la academia más prestigiosa del mundo mágico.
        </p>
        
        <div class="flex flex-col md:flex-row gap-6 justify-center items-center">
            @auth
                <a href="{{ route('home') }}" class="group relative px-8 py-4 rounded-full bg-gradient-to-r from-purple-600 to-indigo-600 text-white font-bold text-lg shadow-[0_0_20px_rgba(124,58,237,0.5)] hover:shadow-[0_0_35px_rgba(124,58,237,0.8)] transition-all duration-300 transform hover:-translate-y-1 overflow-hidden">
                    <span class="relative z-10 flex items-center gap-2">
                        Entrar al Campus <span class="group-hover:translate-x-1 transition-transform">→</span>
                    </span>
                    <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300"></div>
                </a>
            @else
                <a href="{{ route('register') }}" class="group relative px-8 py-4 rounded-full bg-gradient-to-r from-amber-500 to-yellow-600 text-black font-bold text-lg shadow-[0_0_20px_rgba(255,191,0,0.5)] hover:shadow-[0_0_35px_rgba(255,191,0,0.8)] transition-all duration-300 transform hover:-translate-y-1">
                    <span class="relative z-10">Comienza tu Viaje</span>
                </a>
                <a href="{{ route('login') }}" class="px-8 py-4 rounded-full border border-white/30 text-white hover:bg-white/10 hover:border-white/60 transition-all duration-300 backdrop-blur-sm font-semibold tracking-wide">
                    Ya soy un Mago
                </a>
            @endauth
        </div>
    </div>

    <!-- Feature Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-20 max-w-6xl mx-auto px-4 w-full z-10">
        <!-- Card 1 -->
        <div class="magic-card p-8 rounded-2xl text-left hover:bg-white/5 group">
            <div class="w-14 h-14 bg-red-500/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 border border-red-500/30">
                <span class="text-3xl">🏰</span>
            </div>
            <h3 class="text-2xl font-bold text-red-200 mb-3 magic-font">4 Grandes Casas</h3>
            <p class="text-gray-400 leading-relaxed group-hover:text-gray-300 transition-colors">
                Únete a Gryffindor, Slytherin, Ravenclaw o Hufflepuff. Compite por la gloria eterna de tu casa.
            </p>
        </div>

        <!-- Card 2 -->
        <div class="magic-card p-8 rounded-2xl text-left hover:bg-white/5 group">
            <div class="w-14 h-14 bg-blue-500/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 border border-blue-500/30">
                <span class="text-3xl">⚡</span>
            </div>
            <h3 class="text-2xl font-bold text-blue-200 mb-3 magic-font">Hechizos Poderosos</h3>
            <p class="text-gray-400 leading-relaxed group-hover:text-gray-300 transition-colors">
                Desde un simple Wingardium Leviosa hasta los encantamientos más complejos y antiguos.
            </p>
        </div>

        <!-- Card 3 -->
        <div class="magic-card p-8 rounded-2xl text-left hover:bg-white/5 group">
            <div class="w-14 h-14 bg-green-500/20 rounded-xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300 border border-green-500/30">
                <span class="text-3xl">📜</span>
            </div>
            <h3 class="text-2xl font-bold text-green-200 mb-3 magic-font">Maestría Arcana</h3>
            <p class="text-gray-400 leading-relaxed group-hover:text-gray-300 transition-colors">
                Aprende de los mejores profesores. Domina Defensa Contra las Artes Oscuras, Pociones y más.
            </p>
        </div>
    </div>
    
</div>
@endsection
