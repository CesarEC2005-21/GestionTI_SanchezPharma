<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Sede\StoreSedeRequest;
use App\Http\Requests\Sede\UpdateSedeRequest;
use App\Models\Sede;
use Illuminate\Http\Request;

class SedeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sedes = Sede::latest()->paginate(10);
        return view('admin.sedes.index', compact('sedes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $estados = Sede::getEstados();
        return view('admin.sedes.create', compact('estados'));
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSedeRequest $request)
    {
        $data = $request->validated();
        
        // Si no se proporcionan coordenadas, establecer como null
        $data['latitud'] = $data['latitud'] ?? null;
        $data['longitud'] = $data['longitud'] ?? null;
        
        Sede::create($data);

        return redirect()->route('sedes.index')->with('success', 'Sede creada correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sede $sede)
    {
        return view('admin.sedes.show', compact('sede'));
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sede $sede)
    {
        $estados = Sede::getEstados();
        return view('admin.sedes.edit', compact('estados', 'sede'));
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSedeRequest $request, Sede $sede)
    {
        $data = $request->validated();
        
        // Si no se proporcionan coordenadas, mantener las existentes
        $data['latitud'] = $data['latitud'] ?? $sede->latitud;
        $data['longitud'] = $data['longitud'] ?? $sede->longitud;
        
        $sede->update($data);

        return redirect()->route('sedes.index')->with('success', 'Sede actualizada correctamente');
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sede $sede)
    {
        // Verificar si hay órdenes o mensajes asociados
        if ($sede->ordenes()->exists() || $sede->mensajesContacto()->exists()) {
            return redirect()->route('sedes.index')
                   ->with('error', 'No se puede eliminar la sede porque tiene registros asociados');
        }
        
        $sede->delete();

        return redirect()->route('sedes.index')->with('success', 'Sede eliminada correctamente');
        //
    }
}
