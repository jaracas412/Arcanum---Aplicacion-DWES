@extends('layouts.app')

@section('content')
    <div class="container mx-auto">
        <div class="flex justify-between items-center mb-10 animate-fade-in">
            <h2
                class="text-4xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-amber-600 magic-font">
                Gestión de Usuarios
            </h2>
            <a href="{{ route('users.create') }}"
                class="px-6 py-3 rounded-full font-bold magic-btn flex items-center gap-2 shadow-lg">
                <span>+</span> Nuevo Usuario
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl shadow-2xl border border-white/10">
            <div class="overflow-x-auto">
                <table class="min-w-full bg-[#111928]/60 backdrop-blur-md">
                    <thead
                        class="bg-indigo-900/50 text-yellow-500 uppercase tracking-wider text-xs font-bold border-b border-white/10">
                        <tr>
                            <th class="px-6 py-4 text-left">Avatar</th>
                            <th class="px-6 py-4 text-left">Mago/Bruja</th>
                            <th class="px-6 py-4 text-left">Contacto</th>
                            <th class="px-6 py-4 text-left">Casa</th>
                            <th class="px-6 py-4 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @foreach($users as $user)
                            <tr class="hover:bg-indigo-600/20 transition-colors group">
                                <td class="px-6 py-4">
                                    <div
                                        class="w-12 h-12 rounded-full border-2 border-white/10 group-hover:border-yellow-500/50 transition-colors overflow-hidden">
                                        @if($user->image)
                                            <img src="{{ asset('storage/' . $user->image) }}" alt="{{ $user->name }}"
                                                class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-indigo-900 flex items-center justify-center text-lg">🧙‍♂️
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-medium text-white group-hover:text-yellow-200 transition-colors">
                                    {{ $user->name }}</td>
                                <td class="px-6 py-4 text-gray-300">{{ $user->email }}</td>
                                <td class="px-6 py-4">
                                    @if($user->casa)
                                        <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide border border-white/10 
                                                            {{ $user->casa->nombre == 'Gryffindor' ? 'bg-red-900/40 text-red-200 border-red-500/30' : '' }}
                                                            {{ $user->casa->nombre == 'Slytherin' ? 'bg-green-900/40 text-green-200 border-green-500/30' : '' }}
                                                            {{ $user->casa->nombre == 'Ravenclaw' ? 'bg-blue-900/40 text-blue-200 border-blue-500/30' : '' }}
                                                            {{ $user->casa->nombre == 'Hufflepuff' ? 'bg-yellow-900/40 text-yellow-200 border-yellow-500/30' : '' }}
                                                        ">
                                            {{ $user->casa->nombre }}
                                        </span>
                                    @else
                                        <span class="text-gray-500 text-sm italic">Sin Casa</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-3">
                                    <a href="{{ route('users.edit', $user) }}"
                                        class="text-indigo-300 hover:text-white font-medium text-sm transition-colors">Editar</a>
                                    @if($user->email !== 'admin@arcanum.com')
                                        <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline"
                                            onsubmit="return confirm('¿Eliminar usuario permanentemente?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-400 hover:text-red-300 font-medium text-sm transition-colors">Eliminar</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection