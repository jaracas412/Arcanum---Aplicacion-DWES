<?php

namespace App\Http\Controllers;

use App\Models\Hechizo;
use App\Models\Clase;
use Illuminate\Http\Request;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class HechizoController extends Controller
{
    public function index(): View
    {
        $hechizos = Hechizo::with('clase')->get();
        return view('hechizos.index', compact('hechizos'));
    }

    public function create(): View
    {
        if (Auth::user()->email !== 'admin@arcanum.com') {
            abort(403);
        }
        $clases = Clase::all();
        return view('hechizos.create', compact('clases'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (Auth::user()->email !== 'admin@arcanum.com') {
            abort(403);
        }

        $rules = [
            'nombre' => 'required|string|max:255',
            'efecto' => 'required|string',
            'clase_id' => 'required|exists:clases,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];

        $messages = [
            'nombre.required' => 'El nombre del hechizo es obligatorio.',
            'clase_id.required' => 'Debes seleccionar una clase.',
            'image.image' => 'El archivo debe ser una imagen.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        try {
            $hechizo = new Hechizo($request->all());
            if ($request->hasFile('image')) {
                $hechizo->image = $this->upload($request, $hechizo);
            }
            $hechizo->save();
            $message = 'Hechizo creado con éxito.';
            $result = true;
        } catch (\Exception $e) {
            $message = 'Error al crear el hechizo: ' . $e->getMessage();
            $result = false;
        }

        if ($result) {
            return redirect()->route('hechizos.index')->with(['success' => $message]);
        } else {
            return back()->withInput()->withErrors(['error' => $message]);
        }
    }

    public function show(Hechizo $hechizo): View
    {
        return view('hechizos.show', compact('hechizo'));
    }

    public function edit(Hechizo $hechizo): View
    {
        if (Auth::user()->email !== 'admin@arcanum.com') {
            abort(403);
        }
        $clases = Clase::all();
        return view('hechizos.edit', compact('hechizo', 'clases'));
    }

    public function update(Request $request, Hechizo $hechizo): RedirectResponse
    {
        if (Auth::user()->email !== 'admin@arcanum.com') {
            abort(403);
        }

        $rules = [
            'nombre' => 'required|string|max:255',
            'efecto' => 'required|string',
            'clase_id' => 'required|exists:clases,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        try {
            if ($request->hasFile('image')) {
                if ($hechizo->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($hechizo->image)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($hechizo->image);
                }
                $hechizo->image = $this->upload($request, $hechizo);
            }
            $hechizo->fill($request->except('image'));
            $hechizo->save();

            $message = 'Hechizo actualizado con éxito.';
            $result = true;
        } catch (\Exception $e) {
            $message = 'Error al actualizar el hechizo: ' . $e->getMessage();
            $result = false;
        }

        if ($result) {
            return redirect()->route('hechizos.index')->with(['success' => $message]);
        } else {
            return back()->withInput()->withErrors(['error' => $message]);
        }
    }

    public function destroy(Hechizo $hechizo): RedirectResponse
    {
        if (Auth::user()->email !== 'admin@arcanum.com') {
            abort(403);
        }

        try {
            if ($hechizo->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($hechizo->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($hechizo->image);
            }
            $hechizo->delete();
            $message = 'Hechizo eliminado con éxito.';
            $result = true;
        } catch (\Exception $e) {
            $message = 'Error al eliminar el hechizo: ' . $e->getMessage();
            $result = false;
        }

        if ($result) {
            return redirect()->route('hechizos.index')->with(['success' => $message]);
        } else {
            return back()->withErrors(['error' => $message]);
        }
    }

    private function upload(Request $request, Hechizo $hechizo): string
    {
        $image = $request->file('image');
        $name = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        return $image->storeAs('hechizos', $name, 'public');
    }
}
