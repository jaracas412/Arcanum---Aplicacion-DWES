@extends('layouts.app')

@section('content')
    <div class="flex justify-center">
        <div class="magic-card p-8 rounded-lg shadow-lg w-full max-w-2xl">
            <h2 class="text-3xl font-bold text-yellow-500 mb-2 magic-font">{{ $hechizo->nombre }}</h2>
            @if($hechizo->image)
                <img src="{{ asset('storage/' . $hechizo->image) }}" alt="{{ $hechizo->nombre }}"
                    class="w-full h-64 object-cover rounded mb-6">
            @endif
            <p class="text-gray-400 text-lg mb-4 italic">Clase: {{ $hechizo->clase->nombre }}</p>

            <div class="bg-indigo-900 bg-opacity-50 p-4 rounded border border-indigo-700">
                <h3 class="text-xl font-bold text-yellow-400 mb-2 magic-font">Efecto</h3>
                <p class="text-gray-300 text-lg">{{ $hechizo->efecto }}</p>
            </div>

            <div class="mt-8">
                <a href="{{ route('hechizos.index') }}" class="text-yellow-500 hover:text-yellow-400">Volver a Hechizos</a>
            </div>
        </div>
    </div>
@endsection