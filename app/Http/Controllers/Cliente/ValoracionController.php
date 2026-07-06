<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Valoracion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ValoracionController extends Controller
{
    public function store(Request $request, Product $producto)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para valorar productos.');
        }

        $request->validate([
            'calificacion' => 'required|integer|min:1|max:5',
            'comentario' => 'nullable|string|max:500',
        ]);

        $valoracionExistente = Valoracion::where('user_id', Auth::id())
            ->where('producto_id', $producto->id)
            ->first();

        if ($valoracionExistente) {
            return back()->with('error', 'Ya has valorado este producto. Puedes editar tu valoración existente.');
        }

        Valoracion::create([
            'producto_id' => $producto->id,
            'user_id' => Auth::id(),
            'calificacion' => $request->calificacion,
            'comentario' => $request->comentario,
            'fecha' => now(),
        ]);

        return back()->with('success', 'Tu valoración ha sido registrada con éxito.');
    }

    public function update(Request $request, Valoracion $valoracion)
    {
        if (Auth::id() !== $valoracion->user_id) {
            abort(403, 'No tienes permiso para editar esta valoración.');
        }

        $request->validate([
            'calificacion' => 'required|integer|min:1|max:5',
            'comentario' => 'nullable|string|max:500',
        ]);

        $valoracion->update([
            'calificacion' => $request->calificacion,
            'comentario' => $request->comentario,
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Valoración actualizada correctamente.');
    }

    public function destroy(Valoracion $valoracion)
    {
        // Verificar si el usuario es administrador
        $isAdmin = Auth::user()->isAdmin();
        
        // Verificar si el usuario es el dueño de la valoración
        $isOwner = Auth::id() === $valoracion->user_id;

        // Solo permitir eliminar si es admin o dueño
        if (!$isAdmin && !$isOwner) {
            abort(403, 'No tienes permiso para eliminar esta valoración.');
        }

        // Mensaje diferente para admin y para cliente
        $message = $isAdmin 
            ? 'Valoración eliminada por el administrador.' 
            : 'Tu valoración ha sido eliminada.';

        $valoracion->delete();

        return back()->with('success', $message);
    }
}
