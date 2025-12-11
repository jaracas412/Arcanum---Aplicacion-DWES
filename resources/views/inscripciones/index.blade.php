@extends('layouts.app')

@section('content')
    <div class="container mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 gap-4 animate-fade-in">
            <div>
                <h2
                    class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-green-300 to-emerald-500 magic-font">
                    Mis Inscripciones
                </h2>
                <p class="text-gray-400 mt-2">Gestiona tu carga académica.</p>
            </div>
            <a href="{{ route('inscripciones.create') }}"
                class="px-6 py-3 rounded-full font-bold magic-btn flex items-center gap-2 shadow-lg">
                <span>+</span> Inscribirse a Clase
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($inscripciones as $inscripcion)
                <div class="magic-card p-6 rounded-2xl shadow-lg relative flex flex-col group border-l-4 border-l-green-500/50">
                    <div class="flex items-start justify-between mb-4">
                        <h3 class="text-xl font-bold text-green-200 magic-font">{{ $inscripcion->clase->nombre }}</h3>
                        <div class="p-2 bg-green-500/10 rounded-lg">
                            <span class="text-2xl">📜</span>
                        </div>
                    </div>

                    <p class="text-gray-400 text-sm mb-6 flex-grow leading-relaxed">
                        {{ Str::limit($inscripcion->clase->descripcion, 80) }}
                    </p>

                    @if(Auth::user()->email === 'admin@arcanum.com')
                        <div class="mb-4 pt-4 border-t border-white/5">
                            <p class="text-xs text-uppercase tracking-wider text-gray-500 font-bold">Estudiante</p>
                            <p class="text-white">{{ $inscripcion->user->name }}</p>
                        </div>
                    @endif

                    <div class="flex justify-end mt-auto pt-4 border-t border-white/5">
                        <form action="{{ route('inscripciones.destroy', $inscripcion->id) }}" method="POST"
                            onsubmit="return confirm('¿Deseas cancelar esta inscripción?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="text-red-400 hover:text-white px-4 py-2 rounded-full border border-red-500/30 hover:bg-red-500/20 text-xs font-bold uppercase tracking-wider transition-all">
                                Cancelar Matrícula
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-16 text-center magic-card rounded-3xl border-dashed border-2 border-gray-700">
                    <div class="text-6xl mb-4 opacity-50">🎓</div>
                    <h3 class="text-2xl font-bold text-gray-300 mb-2">Aún no tienes inscripciones</h3>
                    <p class="text-gray-500 mb-8">Explora el catálogo de clases para comenzar tu aprendizaje.</p>
                    <a href="{{ route('clases.index') }}"
                        class="px-6 py-3 rounded-full bg-white/5 hover:bg-white/10 text-white font-bold transition-colors">
                        Ver Clases Disponibles
                    </a>
                </div>
            @endforelse
        </div>
    </div>
@endsection