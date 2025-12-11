<?php

namespace App\Http\Controllers;

use App\Models\Casa;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
class CasaController extends Controller
{
    public function index(): View
    {
        $casas = Casa::all();
        return view('casas.index', compact('casas'));
    }

    public function create(): View
    {
        return view('casas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        try {
            $casa = new Casa($request->all());
            if ($request->hasFile('image')) {
                $casa->image = $this->upload($request, $casa);
            }
            $casa->save();
            $message = 'Casa creada con éxito.';
            $result = true;
        } catch (\Exception $e) {
            $message = 'Error al crear la casa: ' . $e->getMessage();
            $result = false;
        }

        if ($result) {
            return redirect()->route('casas.index')->with(['success' => $message]);
        } else {
            return back()->withInput()->withErrors(['error' => $message]);
        }
    }

    public function show(Casa $casa): View
    {
        return view('casas.show', compact('casa'));
    }

    public function edit(Casa $casa): View
    {
        return view('casas.edit', compact('casa'));
    }

    public function update(Request $request, Casa $casa): RedirectResponse
    {
        $rules = [
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        try {
            $data = $request->all();
            if ($request->hasFile('image')) {
                if ($casa->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($casa->image)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($casa->image);
                }
                $casa->image = $this->upload($request, $casa);
            }
            $casa->fill($request->except('image'));
            $casa->save();

            $message = 'Casa actualizada con éxito.';
            $result = true;
        } catch (\Exception $e) {
            $message = 'Error al actualizar la casa: ' . $e->getMessage();
            $result = false;
        }

        if ($result) {
            return redirect()->route('casas.index')->with(['success' => $message]);
        } else {
            return back()->withInput()->withErrors(['error' => $message]);
        }
    }

    public function destroy(Casa $casa): RedirectResponse
    {
        try {
            if ($casa->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($casa->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($casa->image);
            }
            $casa->delete();
            $message = 'Casa eliminada con éxito.';
            $result = true;
        } catch (\Exception $e) {
            $message = 'Error al eliminar la casa: ' . $e->getMessage();
            $result = false;
        }

        if ($result) {
            return redirect()->route('casas.index')->with(['success' => $message]);
        } else {
            return back()->withErrors(['error' => $message]);
        }
    }

    private function upload(Request $request, Casa $casa): string
    {
        $image = $request->file('image');
        $name = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        return $image->storeAs('casas', $name, 'public');
    }
}
