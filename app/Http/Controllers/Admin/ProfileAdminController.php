<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class ProfileAdminController extends Controller
{
    public function profileAdmin()
    {
        return view('admin.profileAdmin', [
            'user' => Auth::user() // Cambiado a Auth::user()
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user(); // Cambiado a Auth::user()

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:50',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'telefono' => ['nullable', 'regex:/^[0-9]{9}$/',],
            'dni' => ['nullable', 'regex:/^[0-9]{8}$/',],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->update($validator->validated());

        return back()->with('success', 'Perfil actualizado correctamente');
    }

    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->password = $request->new_password;
        $user->save();

        return back()->with('success', 'Contraseña actualizada correctamente');
    }
}
