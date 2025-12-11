@extends('layouts.app')

@section('content')
    <div class="flex justify-center">
        <div class="magic-card p-8 rounded-lg shadow-lg w-full max-w-2xl">
            <h2 class="text-3xl font-bold text-yellow-500 mb-4 magic-font">{{ $casa->nombre }}</h2>
            @if($casa->image)
                <img src="{{ asset('storage/' . $casa->image) }}" alt="{{ $casa->nombre }}"
                    class="w-full h-64 object-cover rounded mb-6">
            @endif
            <p class="text-gray-300 text-lg mb-6">{{ $casa->descripcion }}</p>

            <h3 class="text-xl font-bold text-yellow-400 mb-4 magic-font">Miembros</h3>
            <ul class="list-disc list-inside text-gray-300">
                @foreach($casa->users as $user)
                    <li>{{ $user->name }}</li>
                @endforeach
            </ul>

            <div class="mt-8">
                <a href="{{ route('casas.index') }}" class="text-yellow-500 hover:text-yellow-400">Volver a Casas</a>
            </div>
        </div>
    </div>
@endsection