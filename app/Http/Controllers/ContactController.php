<?php

namespace App\Http\Controllers;

use App\Models\MessageContact;
use App\Models\Sede;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        $sedes = Sede::where('estado', 'abierto')->orderBy('nombre')->get();
        return view('pages.contacto', compact('sedes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'correo' => 'required|email|max:100',
            'asunto' => 'required|string|max:75',
            'mensaje' => 'required|string|max:255',
            'sede_id' => 'nullable|exists:sedes,id',
        ]);

        MessageContact::create([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'asunto' => $request->asunto,
            'mensaje' => $request->mensaje,
            'sede_id' => $request->sede_id,
        ]);

        return back()->with('success', '¡Consulta enviada! Te responderemos al correo que nos proporcionaste lo antes posible.');
    }
}
