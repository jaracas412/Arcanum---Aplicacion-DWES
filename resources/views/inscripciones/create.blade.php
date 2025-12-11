@extends('layouts.app')

@section('content')
<div class="flex justify-center">
    <div class="magic-card p-8 rounded-lg shadow-lg w-full max-w-lg">
        <h2 class="text-2xl font-bold text-yellow-500 mb-6 magic-font">Inscribirse a una Clase</h2>
        
        <form action="{{ route('inscripciones.store') }}" method="POST">
            @csrf
            
            @if(Auth::user()->email === 'admin@arcanum.com')
                <div class="mb-4">
                    <label for="usuario_id" class="block text-gray-300 mb-2">Seleccionar Alumno</label>
                    <select name="usuario_id" id="usuario_id" class="w-full p-3 rounded magic-input">
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" class="bg-gray-800">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="mb-6">
                <label for="clase_id" class="block text-gray-300 mb-2">Seleccionar Clase</label>
                <select name="clase_id" id="clase_id" class="w-full p-3 rounded magic-input" required>
                    <option value="" class="bg-gray-800">Elige una clase...</option>
                    @foreach($clases as $clase)
                        <option value="{{ $clase->id }}" class="bg-gray-800">{{ $clase->nombre }}</option>
                    @endforeach
                </select>
            </div>
            
            <button type="submit" class="w-full py-3 rounded font-bold magic-btn">Realizar Inscripción</button>
        </form>
    </div>
</div>
@endsection
