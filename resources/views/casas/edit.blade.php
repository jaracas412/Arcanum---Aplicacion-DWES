@extends('layouts.app')

@section('content')
    <div class="flex justify-center">
        <div class="magic-card p-8 rounded-lg shadow-lg w-full max-w-lg">
            <h2 class="text-2xl font-bold text-yellow-500 mb-6 magic-font">Editar Casa: {{ $casa->nombre }}</h2>

            <form action="{{ route('casas.update', $casa) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <label for="nombre" class="block text-gray-300 mb-2">Nombre de la Casa</label>
                    <input type="text" name="nombre" id="nombre" value="{{ $casa->nombre }}"
                        class="w-full p-3 rounded magic-input" required>
                </div>

                <div class="mb-6">
                    <label for="descripcion" class="block text-gray-300 mb-2">Descripción</label>
                    <textarea name="descripcion" id="descripcion" rows="4"
                        class="w-full p-3 rounded magic-input">{{ $casa->descripcion }}</textarea>
                </div>

                <div class="mb-6">
                    <label for="image" class="block text-gray-300 mb-2">Imagen</label>
                    @if($casa->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $casa->image) }}" alt="{{ $casa->nombre }}"
                                class="w-32 h-32 object-cover rounded">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" class="w-full p-3 rounded magic-input text-gray-300">
                </div>

                <button type="submit" class="w-full py-3 rounded font-bold magic-btn">Actualizar Casa</button>
            </form>
        </div>
    </div>
@endsection