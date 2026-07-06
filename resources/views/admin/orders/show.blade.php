@extends('templates.appAdmin')

@section('title', 'Detalle de Orden #' . $order->id)

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/orders/showStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
    <div class="order-detail-container">
        <div class="order-header">
            <h1>Detalle de Orden #{{ $order->id }}</h1>
            <a href="{{ route('orders.index') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Volver a órdenes
            </a>
            <a href="{{ route('homeAdmin') }}">Panel Principal</a>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header bg-primary">
                        <h5 class="mb-0"><i class="fas fa-box-open mr-2"></i> Productos</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Producto</th>
                                        <th>Cantidad</th>
                                        <th>Precio Unitario</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td>
                                                <div class="product-info">
                                                    @if ($item->product->imagen)
                                                        <img src="{{ asset('storage/' . $item->product->imagen) }}"
                                                            alt="{{ $item->product->nombre }}" class="product-image">
                                                    @endif
                                                    <span>{{ $item->product->nombre }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $item->cantidad }}</td>
                                            <td>S/.{{ number_format($item->precio_unitario, 2) }}</td>
                                            <td>S/.{{ number_format($item->subtotal, 2) }}</td>
                                        </tr>
                                    @endforeach
                                    @if ($order->shipping_cost > 0)
                                        <tr class="bg-light">
                                            <td colspan="3" class="text-right font-weight-bold">Subtotal:</td>
                                            <td class="font-weight-bold">
                                                S/.{{ number_format($order->items->sum('subtotal'), 2) }}</td>
                                        </tr>
                                        <tr class="bg-light">
                                            <td colspan="3" class="text-right font-weight-bold">Costo de envío:</td>
                                            <td class="font-weight-bold">S/.{{ number_format($order->shipping_cost, 2) }}</td>
                                        </tr>
                                    @endif
                                    <tr class="bg-light">
                                        <td colspan="3" class="text-right font-weight-bold">Total:</td>
                                        <td class="font-weight-bold">S/.{{ number_format($order->total, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-info">
                        <h5 class="mb-0"><i class="fas fa-history mr-2"></i> Historial de Estado</h5>
                    </div>
                    <div class="card-body">
                        @if ($order->history->count() > 0)
                            <ul class="list-group">
                                @foreach ($order->history as $history)
                                    <li class="list-group-item">
                                        <div class="history-item">
                                            <div>
                                                <span class="font-weight-bold">De:</span>
                                                <span class="badge status-badge {{ $history->estado_anterior }}">
                                                    {{ ucfirst($history->estado_anterior) }}
                                                </span>
                                                <span class="font-weight-bold mx-2">a:</span>
                                                <span class="badge status-badge {{ $history->estado_nuevo }}">
                                                    {{ ucfirst($history->estado_nuevo) }}
                                                </span>
                                            </div>
                                            <small
                                                class="text-muted">{{ $history->created_at->format('d/m/Y H:i') }}</small>
                                        </div>
                                        @if ($history->comentario)
                                            <div class="history-comment mt-2">
                                                <strong>Comentario:</strong> {{ $history->comentario }}
                                            </div>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="text-center py-3 text-muted">
                                No hay historial registrado para esta orden
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header bg-success">
                        <h5 class="mb-0"><i class="fas fa-info-circle mr-2"></i> Resumen</h5>
                    </div>
                    <div class="card-body">
                        <div class="current-status">
                            <span class="current-status-label">Estado actual:</span>
                            <span class="badge status-badge {{ $order->estado }}">
                                {{ ucfirst($order->estado) }}
                            </span>
                        </div>

                        <div class="info-section">
                            <h6><i class="fas fa-user mr-2"></i> Información del Cliente</h6>
                            <p><strong>Nombre:</strong> {{ $order->user->name }}</p>
                            <p><strong>Email:</strong> {{ $order->user->email }}</p>
                            <p><strong>Fecha:</strong> {{ $order->fecha->format('d/m/Y H:i') }}</p>
                        </div>

                        <div class="info-section">
                            <h6><i class="fas fa-truck mr-2"></i> Información de Envío</h6>
                            @if ($order->sede)
                                <p><strong>Tipo:</strong> Recojo en tienda</p>
                                <p><strong>Sede:</strong> {{ $order->sede->nombre }}</p>
                                <p><strong>Dirección:</strong> {{ $order->sede->direccion }}</p>
                            @else
                                <p><strong>Tipo:</strong> Envío a domicilio</p>
                                <p><strong>Dirección:</strong> {{ $order->shipping_address ?? 'N/A' }}</p>
                                <p><strong>Teléfono:</strong> {{ $order->shipping_phone ?? 'N/A' }}</p>
                                <p><strong>Correo:</strong> {{ $order->shipping_email ?? 'N/A' }}</p>
                                <p><strong>Distrito:</strong> {{ $order->shipping_city ?? 'N/A' }}</p>
                                <p><strong>Provincia:</strong> {{ $order->shipping_state ?? 'N/A' }}</p>
                                <p><strong>Código Postal:</strong> {{ $order->shipping_zip_code ?? 'N/A' }}</p>
                                <p><strong>Costo de envío:</strong> ${{ number_format($order->shipping_cost, 2) }}</p>
                                @if ($order->shipping_notes)
                                    <p><strong>Notas:</strong> {{ $order->shipping_notes }}</p>
                                @endif
                            @endif
                        </div>

                        <div class="info-section">
                            <h6><i class="fas fa-credit-card mr-2"></i> Información de Pago</h6>
                            @if ($order->pago)
                                <p><strong>Método:</strong> {{ ucfirst($order->pago->metodo_pago) }}</p>
                                <p><strong>Monto:</strong> S/.{{ number_format($order->pago->monto, 2) }}</p>
                                <p><strong>Estado:</strong>
                                    @if ($order->pago->confirmado)
                                        <span class="badge badge-success">Confirmado</span>
                                    @else
                                        <span class="badge badge-warning">Pendiente</span>
                                    @endif
                                </p>
                                @if ($order->pago->numero_transaccion)
                                    <p><strong>N° Transacción:</strong> {{ $order->pago->numero_transaccion }}</p>
                                @endif
                            @else
                                <p>No hay información de pago registrada</p>
                            @endif
                        </div>

                        <hr>

                        {{-- Sección del formulario de cambio de estado --}}
                        <div class="info-section">
                            <h6><i class="fas fa-sync-alt mr-2"></i> Cambiar Estado</h6>
                            <form action="{{ route('orders.update', $order) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="form-group">
                                    <select name="estado" class="form-control" required>
                                        <option value="">Seleccione nuevo estado</option>
                                        @php
                                            $allowedTransitions = [
                                                'pendiente' => ['pagado'],
                                                'pagado' => ['enviado', 'completado'],
                                                'enviado' => ['completado', 'cancelado'],
                                                'completado' => [],
                                                'cancelado' => [],
                                            ];
                                            $currentStatus = $order->estado;
                                        @endphp

                                        @foreach ($allowedTransitions[$currentStatus] as $status)
                                            <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <textarea name="comentario" class="form-control" placeholder="Comentario (opcional, requerido para cancelaciones)"
                                        rows="3" @if ($order->estado === 'enviado' && in_array('cancelado', $allowedTransitions[$currentStatus])) required @endif></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block"
                                    @if (empty($allowedTransitions[$currentStatus])) disabled @endif>
                                    <i class="fas fa-save mr-2"></i> Actualizar Estado
                                </button>

                                @if (empty($allowedTransitions[$currentStatus]))
                                    <p class="text-muted small mt-2">No hay cambios permitidos para órdenes en estado
                                        {{ $currentStatus }}</p>
                                @endif
                            </form>
                        </div>

                        {{-- Sección de eliminación --}}
                        @if ($order->estado === 'cancelado')
                            <hr>
                            <form action="{{ route('orders.destroy', $order) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-block"
                                    onclick="return confirm('¿Estás seguro de eliminar permanentemente esta orden cancelada?')">
                                    <i class="fas fa-trash mr-2"></i> Eliminar Orden Cancelada
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite('resources/js/headerAdmin.js')
    <script>
        // Confirmación antes de eliminar
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForm = document.querySelector('form[action*="destroy"]');

            if (deleteForm) {
                deleteForm.addEventListener('submit', function(e) {
                    if (!confirm(
                            '¿Estás seguro de eliminar permanentemente esta orden? Esta acción no se puede deshacer.'
                        )) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
@endpush
