<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function profile()
    {
        return view('client.profile');
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'required|string|max:50',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'telefono' => 'nullable|string|max:20',
            'dni' => 'nullable|string|max:20',
        ]);

        $user->update($request->only('name', 'email', 'username', 'telefono', 'dni'));

        return back()->with('success', 'Perfil actualizado correctamente');
    }

    public function password(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        /** @var \App\Models\User $user */
        $user = $request->user();
        $user->password = $request->new_password; // activa mutador
        $user->save();

        return back()->with('success', 'Contraseña cambiada correctamente');
    }
}
