<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Casa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        if (Auth::user()->email !== 'admin@arcanum.com') {
            abort(403);
        }
        $users = User::with('casa')->get();
        return view('users.index', compact('users'));
    }

    public function create(): View
    {
        if (Auth::user()->email !== 'admin@arcanum.com') {
            abort(403);
        }
        $casas = Casa::all();
        return view('users.create', compact('casas'));
    }

    public function store(Request $request): RedirectResponse
    {
        if (Auth::user()->email !== 'admin@arcanum.com') {
            abort(403);
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'casa_id' => 'required|exists:casas,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        try {
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);
            $user->casa_id = $request->casa_id;

            if ($request->hasFile('image')) {
                $user->image = $this->upload($request, $user);
            }

            $user->save();

            $message = 'Usuario creado con éxito.';
            $result = true;
        } catch (\Exception $e) {
            $message = 'Error al crear el usuario: ' . $e->getMessage();
            $result = false;
        }

        if ($result) {
            return redirect()->route('users.index')->with(['success' => $message]);
        } else {
            return back()->withInput()->withErrors(['error' => $message]);
        }
    }

    public function edit(User $user): View
    {
        if (Auth::user()->email !== 'admin@arcanum.com' && Auth::id() !== $user->id) {
            abort(403);
        }
        $casas = Casa::all();
        return view('users.edit', compact('user', 'casas'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        if (Auth::user()->email !== 'admin@arcanum.com' && Auth::id() !== $user->id) {
            abort(403);
        }

        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'casa_id' => 'required|exists:casas,id',
            'password' => 'nullable|string|min:8|confirmed',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return back()->withInput()->withErrors($validator);
        }

        try {
            $user->name = $request->name;
            $user->email = $request->email;
            $user->casa_id = $request->casa_id;

            if ($request->filled('password')) {
                $user->password = Hash::make($request->password);
            }

            if ($request->hasFile('image')) {
                if ($user->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->image)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($user->image);
                }
                $user->image = $this->upload($request, $user);
            }

            $user->save();

            $message = 'Perfil actualizado con éxito.';
            $result = true;
        } catch (\Exception $e) {
            $message = 'Error al actualizar el perfil: ' . $e->getMessage();
            $result = false;
        }

        if ($result) {
            return redirect()->route('home')->with(['success' => $message]);
        } else {
            return back()->withInput()->withErrors(['error' => $message]);
        }
    }

    public function destroy(User $user): RedirectResponse
    {
        if (Auth::user()->email !== 'admin@arcanum.com') {
            abort(403);
        }

        try {
            if ($user->image && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->image)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->image);
            }
            $user->delete();
            $message = 'Usuario eliminado con éxito.';
            $result = true;
        } catch (\Exception $e) {
            $message = 'Error al eliminar el usuario: ' . $e->getMessage();
            $result = false;
        }

        if ($result) {
            return redirect()->route('users.index')->with(['success' => $message]);
        } else {
            return back()->withErrors(['error' => $message]);
        }
    }

    private function upload(Request $request, User $user): string
    {
        $image = $request->file('image');
        $name = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        return $image->storeAs('users', $name, 'public');
    }

    public function profile(): View
    {
        $user = Auth::user();
        $user->load('casa', 'clases');  
        return view('users.profile', compact('user'));
    }
}
