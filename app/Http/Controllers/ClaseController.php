<?php

namespace App\Http\Controllers;

use App\Models\Clase;
use Illuminate\Http\Request;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class ClaseController extends Controller
{
    public function index(): View
    {
        $clases = Clase::all();
        return view('clases.index', compact('clases'));
    }

    public function create(): View
    {
        if (Auth::user()->email !== 'admin@arcanum.com') {
            abort(403);
        }
        return view('clases.create');
    }

    public function store(Request $request): RedirectResponse
    {
        if (Auth::user()->email !== 'admin@arcanum.com') {
            abort(403);
        }

        $rules = [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ];

        $messages = [
            'nombre.required' => 'El nombre de la clase es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
            'descripcion.string' => 'La descripción debe ser texto.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        try {
            Clase::create($request->all());
            $message = 'Clase creada con éxito.';
            $result = true;
        } catch (\Exception $e) {
            $message = 'Error al crear la clase: ' . $e->getMessage();
            $result = false;
        }

        if ($result) {
            return redirect()->route('clases.index')->with(['success' => $message]);
        } else {
            return back()->withInput()->withErrors(['error' => $message]);
        }
    }

    public function show(Clase $clase): View
    {
        return view('clases.show', compact('clase'));
    }

    public function edit(Clase $clase): View
    {
        if (Auth::user()->email !== 'admin@arcanum.com') {
            abort(403);
        }
        return view('clases.edit', compact('clase'));
    }

    public function update(Request $request, Clase $clase): RedirectResponse
    {
        if (Auth::user()->email !== 'admin@arcanum.com') {
            abort(403);
        }

        $rules = [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
        ];

        $messages = [
            'nombre.required' => 'El nombre de la clase es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
            'descripcion.string' => 'La descripción debe ser texto.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        try {
            $clase->update($request->all());
            $message = 'Clase actualizada con éxito.';
            $result = true;
        } catch (\Exception $e) {
            $message = 'Error al actualizar la clase.';
            $result = false;
        }

        if ($result) {
            return redirect()->route('clases.index')->with(['success' => $message]);
        } else {
            return back()->withInput()->withErrors(['error' => $message]);
        }
    }

    public function destroy(Clase $clase): RedirectResponse
    {
        if (Auth::user()->email !== 'admin@arcanum.com') {
            abort(403);
        }

        try {
            $clase->delete();
            $message = 'Clase eliminada con éxito.';
            $result = true;
        } catch (\Exception $e) {
            $message = 'Error al eliminar la clase.';
            $result = false;
        }

        if ($result) {
            return redirect()->route('clases.index')->with(['success' => $message]);
        } else {
            return back()->withErrors(['error' => $message]);
        }
    }
}
