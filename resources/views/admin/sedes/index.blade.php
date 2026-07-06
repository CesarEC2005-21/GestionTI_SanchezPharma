@extends('templates.appAdmin')

@section('title', 'IndexSede')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/sedes/indexStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
    <div class="admin-dashboard">
        <div class="welcome-section">
            <h1>Gestión de Sedes</h1>
            <p>Bienvenido, {{ Auth::user()->name }}. Estás autenticado como Administrador.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            </div>
        @endif

        <div class="admin-actions">
            <a href="{{ route('homeAdmin')}}" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver al Panel
            </a>
            <a href="{{ route('sedes.index') }}" class="btn-secondary">
                <i class="fas fa-store"></i> Sedes
            </a>
        </div>

        <div class="card">
            <div class="card-header">
                <i class="fas fa-building"></i> Listado de Sedes
            </div>
            <div class="card-body">
                <a href="{{ route('sedes.create') }}" class="add-btn">
                    <i class="fas fa-plus"></i> Nueva Sede
                </a>
                
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Dirección</th>
                            <th>Teléfono</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sedes as $sede)
                        <tr>
                            <td><span class="badge badge-primary">#{{ $sede->id }}</span></td>
                            <td>{{ $sede->nombre }}</td>
                            <td>{{ $sede->direccion ?? '-' }}</td>
                            <td>{{ $sede->telefono ?? '-' }}</td>
                            <td>
                                @if($sede->estado == 'abierto')
                                    <span class="status-open">Abierto</span>
                                @else
                                    <span class="status-closed">Cerrado</span>
                                @endif
                            </td>
                            <td class="actions">
                                <a href="{{ route('sedes.show', $sede->id) }}">
                                    <i class="fas fa-eye"></i> Ver
                                </a>
                                <a href="{{ route('sedes.edit', $sede->id) }}">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <form action="{{ route('sedes.destroy', $sede->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('¿Estás seguro de eliminar esta sede?')">
                                        <i class="fas fa-trash-alt"></i> Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-building"></i>
                                    <h4>No hay sedes registradas</h4>
                                    <p>Comienza agregando tu primera sede</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/headerAdmin.js')
@endpush
