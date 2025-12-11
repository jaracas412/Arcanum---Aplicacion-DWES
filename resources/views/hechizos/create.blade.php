@extends('layouts.app')

@section('content')
    <div class="flex justify-center">
        <div class="magic-card p-8 rounded-lg shadow-lg w-full max-w-lg">
            <h2 class="text-2xl font-bold text-yellow-500 mb-6 magic-font">Crear Nuevo Hechizo</h2>

            <form action="{{ route('hechizos.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label for="nombre" class="block text-gray-300 mb-2">Nombre del Hechizo</label>
                    <input type="text" name="nombre" id="nombre" class="w-full p-3 rounded magic-input" required>
                </div>

                <div class="mb-4">
                    <label for="clase_id" class="block text-gray-300 mb-2">Clase Asociada</label>
                    <select name="clase_id" id="clase_id" class="w-full p-3 rounded magic-input" required>
                        <option value="" class="bg-gray-800">Selecciona una Clase</option>
                        @foreach($clases as $clase)
                            <option value="{{ $clase->id }}" class="bg-gray-800">{{ $clase->nombre }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-6">
                    <label for="efecto" class="block text-gray-300 mb-2">Efecto</label>
                    <textarea name="efecto" id="efecto" rows="4" class="w-full p-3 rounded magic-input"></textarea>
                </div>

                <div class="mb-6">
                    <label for="image" class="block text-gray-300 mb-2">Imagen</label>
                    <input type="file" name="image" id="image" class="w-full p-3 rounded magic-input text-gray-300">
                </div>

                <button type="submit" class="w-full py-3 rounded font-bold magic-btn">Guardar Hechizo</button>
            </form>
        </div>
    </div>
@endsection