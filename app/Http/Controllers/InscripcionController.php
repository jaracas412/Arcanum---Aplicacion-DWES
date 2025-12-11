<?php

namespace App\Http\Controllers;

use App\Models\Inscripcion;
use App\Models\Clase;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class InscripcionController extends Controller
{
    public function index(): View
    {
        if (Auth::user()->email === 'admin@arcanum.com') {
            $inscripciones = Inscripcion::with(['user', 'clase'])->get();
        } else {
            $inscripciones = Inscripcion::with(['user', 'clase'])->where('usuario_id', Auth::id())->get();
        }

        return view('inscripciones.index', compact('inscripciones'));
    }

    public function create(): View
    {
        $clases = Clase::all();
        $users = User::all();
        return view('inscripciones.create', compact('clases', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $rules = [
            'clase_id' => 'required|exists:clases,id',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        try {
            $userId = Auth::id();
            if ($request->has('usuario_id') && Auth::user()->email === 'admin@arcanum.com') {
                $userId = $request->usuario_id;
            }

            Inscripcion::create([
                'usuario_id' => $userId,
                'clase_id' => $request->clase_id,
            ]);
            $message = 'Inscripción realizada con éxito.';
            $result = true;
        } catch (\Exception $e) {
            $message = 'Error al realizar la inscripción: ' . $e->getMessage();
            $result = false;
        }

        if ($result) {
            return redirect()->route('inscripciones.index')->with(['success' => $message]);
        } else {
            return back()->withInput()->withErrors(['error' => $message]);
        }
    }

    public function destroy($id): RedirectResponse
    {
        try {
            $inscripcion = Inscripcion::find($id);

            if (!$inscripcion) {
                return back()->withErrors(['error' => 'Inscripción no encontrada.']);
            }

            if (Auth::user()->email !== 'admin@arcanum.com' && $inscripcion->usuario_id !== Auth::id()) {
                abort(403);
            }

            $inscripcion->delete();
            $message = 'Inscripción eliminada correctamente.';
            $result = true;
        } catch (\Exception $e) {
            $message = 'Error al eliminar la inscripción: ' . $e->getMessage();
            $result = false;
        }

        if ($result) {
            return redirect()->route('inscripciones.index')->with(['success' => $message]);
        } else {
            return back()->withErrors(['error' => $message]);
        }
    }
}
