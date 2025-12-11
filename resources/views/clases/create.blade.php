@extends('layouts.app')

@section('content')
<div class="flex justify-center">
    <div class="magic-card p-8 rounded-lg shadow-lg w-full max-w-lg">
        <h2 class="text-2xl font-bold text-yellow-500 mb-6 magic-font">Crear Nueva Clase</h2>
        
        <form action="{{ route('clases.store') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="nombre" class="block text-gray-300 mb-2">Nombre de la Clase</label>
                <input type="text" name="nombre" id="nombre" class="w-full p-3 rounded magic-input" required>
            </div>
            
            <div class="mb-6">
                <label for="descripcion" class="block text-gray-300 mb-2">Descripción</label>
                <textarea name="descripcion" id="descripcion" rows="4" class="w-full p-3 rounded magic-input"></textarea>
            </div>
            
            <button type="submit" class="w-full py-3 rounded font-bold magic-btn">Guardar Clase</button>
        </form>
    </div>
</div>
@endsection
