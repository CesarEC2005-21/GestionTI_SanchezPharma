<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminUserRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::query()
            ->when(request('search'), function ($query) {
                $search = request('search');
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('dni', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(AdminUserRequest $request)
    {
        $userData = $request->validated();

        $user = User::create([
            'name' => $userData['name'],
            'username' => $userData['username'],
            'email' => $userData['email'],
            'password' => $userData['password'],
            'telefono' => $userData['telefono'],
            'dni' => $userData['dni'],
            'rol' => $userData['rol'],
            'verification_code' => $userData['verification_code'] ?? null,
            'verification_code_expires_at' => $userData['verification_code_expires_at'] ?? null,
        ]);

        return redirect()->route('users.index')->with('success', "Usuario {$user->name} creado correctamente");
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AdminUserRequest $request, User $user)
    {
        $userData = $request->validated();

        $updateData = [
            'name' => $userData['name'],
            'username' => $userData['username'],
            'email' => $userData['email'],
            'telefono' => $userData['telefono'],
            'dni' => $userData['dni'],
            'rol' => $userData['rol'],
            'verification_code' => $userData['verification_code'] ?? null,
            'verification_code_expires_at' => $userData['verification_code_expires_at'] ?? null,
        ];

        // Actualizar contraseña solo si se proporcionó
        if (!empty($userData['password'])) {
            $updateData['password'] = $userData['password'];
        }

        $user->update($updateData);

        return redirect()->route('users.index')->with('success', "Usuario {$user->name} actualizado correctamente");
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        // No permitir que un admin se elimine a sí mismo
        if (Auth::user()->id === $user->id) {
            return redirect()->back()
                ->with('error', 'No puedes eliminar tu propio usuario');
        }

        // Si tiene órdenes, no permitir eliminación
        if ($user->orders()->exists()) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar el usuario porque tiene órdenes registradas.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', "Usuario {$user->name} eliminado correctamente");
    }
}
