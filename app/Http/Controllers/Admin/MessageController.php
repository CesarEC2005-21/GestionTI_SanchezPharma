<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MessageContact;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function messageContact(Request $request){
        $query = MessageContact::with('sede')->latest();
        
        // Búsqueda por nombre o correo
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nombre', 'LIKE', "%{$search}%")
                ->orWhere('correo', 'LIKE', "%{$search}%");
            });
        }
        
        // Filtro por fecha
        if ($request->has('date') && !empty($request->date)) {
            $query->whereDate('fecha', $request->date);
        }
        
        $messages = $query->paginate(10);
        
        return view('admin.messageContact', compact('messages'));
    }

    public function showMessage($id)
{
    $message = MessageContact::with('sede')->findOrFail($id);
    return response()->json($message);
}

public function destroyMessage($id)
{
    $message = MessageContact::findOrFail($id);
    $message->delete();
    
    return redirect()->route('messageContact')
        ->with('success', 'Mensaje eliminado correctamente');
}

public function showPublic($id)
{
    $message = MessageContact::findOrFail($id);
    $message->update(['mostrar_publico' => true]);
    
    return redirect()->route('messageContact')
        ->with('success', 'Mensaje ahora visible públicamente');
}

public function hidePublic($id)
{
    $message = MessageContact::findOrFail($id);
    $message->update(['mostrar_publico' => false]);
    
    return redirect()->route('messageContact')
        ->with('success', 'Mensaje ocultado de la vista pública');
}

}
