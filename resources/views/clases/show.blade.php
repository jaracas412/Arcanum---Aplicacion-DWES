@extends('layouts.app')

@section('content')
<div class="flex justify-center">
    <div class="magic-card p-8 rounded-lg shadow-lg w-full max-w-2xl">
        <h2 class="text-3xl font-bold text-yellow-500 mb-4 magic-font">{{ $clase->nombre }}</h2>
        <p class="text-gray-300 text-lg mb-6">{{ $clase->descripcion }}</p>
        
        <h3 class="text-xl font-bold text-yellow-400 mb-4 magic-font">Hechizos Enseñados</h3>
        <ul class="list-disc list-inside text-gray-300 mb-6">
            @forelse($clase->hechizos as $hechizo)
                <li>{{ $hechizo->nombre }}: {{ $hechizo->efecto }}</li>
            @empty
                <li>No hay hechizos registrados aún.</li>
            @endforelse
        </ul>

        <h3 class="text-xl font-bold text-yellow-400 mb-4 magic-font">Alumnos Inscritos</h3>
        <ul class="list-disc list-inside text-gray-300">
            @forelse($clase->users as $user)
                <li>{{ $user->name }} ({{ $user->casa->nombre ?? 'Sin Casa' }})</li>
            @empty
                <li>No hay alumnos inscritos.</li>
            @endforelse
        </ul>

        <div class="mt-8">
            <a href="{{ route('clases.index') }}" class="text-yellow-500 hover:text-yellow-400">Volver a Clases</a>
        </div>
    </div>
</div>
@endsection
