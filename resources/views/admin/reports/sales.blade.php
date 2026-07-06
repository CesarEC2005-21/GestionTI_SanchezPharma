@extends('templates.appAdmin')

@section('title', 'Reportes de Ventas')

@push('styles')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/Admin/reports/salesStyle.css')
    @vite('resources/css/layouts/footerAdmin.css')
@endpush

@section('content')
    <div class="container-sales">
        <h1>Bienvenido, {{ Auth::user()->name }}</h1>
        <div class="title-sales">
            <h2>Reportes de Ventas</h2>
        </div>

        <!-- Resumen de Totales -->
        <div class="resumen-sales">
            <div class="info-sales">
                <div class="card-sales">
                    <h5 class="card-title">Hoy</h5>
                    <h3 class="card-text">S/. {{ number_format($dailyTotal, 2) }}</h3>
                </div>
            </div>
            <div class="info-sales">
                <div class="card-sales">
                    <h5 class="card-title">Este Mes</h5>
                    <h3 class="card-text">S/. {{ number_format($monthlyTotal, 2) }}</h3>
                </div>
            </div>
            <div class="info-sales">
                <div class="card-sales">
                    <h5 class="card-title">Este Año</h5>
                    <h3 class="card-text">S/. {{ number_format($yearlyTotal, 2) }}</h3>
                </div>
            </div>
        </div>

        <!-- Filtros -->
        <div class="filtro-sales">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.reports.sales') }}">
                    <div class="row">
                        <div>
                            <label for="year">Año</label>
                            <select name="year" id="year" class="form-control">
                                @for ($i = date('Y'); $i >= 2020; $i--)
                                    <option value="{{ $i }}" {{ request('year') == $i ? 'selected' : '' }}>
                                        {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label for="month">Mes</label>
                            <select name="month" id="month" class="form-control">
                                <option value="">Todos</option>
                                @for ($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>
                                        {{ Carbon\Carbon::create()->month($i)->monthName }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label for="day">Día</label>
                            <input type="number" name="day" id="day" class="form-control" min="1"
                                max="31" value="{{ request('day') }}">
                        </div>
                        <div>
                            <label for="customer">Cliente</label>
                            <input type="text" name="customer" id="customer" class="form-control"
                                value="{{ request('customer') }}" placeholder="Buscar cliente...">
                        </div>
                    </div>
                    <div>
                        <div>
                            <button type="submit" class="btn">
                                <i class="fas fa-filter"></i> Filtrar
                            </button>
                            <a href="{{ route('admin.reports.sales') }}" class="btn">
                                <i class="fas fa-sync-alt"></i> Limpiar
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Gráfico de Ventas -->
        <div class="grafico-sales">
            <div>
                <h5>Ventas por Período</h5>
            </div>
            <div class="card-body">
                <div class="chart-container" style="position: relative; height:400px; width:100%">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Listado de Ventas -->
        <div class="list-sales">
            <div>
                <h5>Detalle de Ventas</h5>
                <div>
                    <a href="{{ route('admin.reports.export', request()->query()) }}" class="btn">
                        <i class="fas fa-file-excel"></i> Exportar a Excel
                    </a>
                </div>
            </div>
            <div>
                <div>
                    <table class="table">
                        <thead>
                            <tr>
                                <th># Orden</th>
                                <th>Fecha</th>
                                <th>Cliente</th>
                                <th>Método Pago</th>
                                <th>Monto Total</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td>#{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}</td>
                                    <td>{{ $order->fecha_completado->format('d/m/Y H:i') }}</td>
                                    <td>{{ $order->user->name }}</td>
                                    <td>{{ ucfirst($order->pago->metodo_pago) }}</td>
                                    <td>S/. {{ number_format($order->total, 2) }}</td>
                                    <td>
                                        <a href="{{ route('orders.show', $order->id) }}" class="btn btn-sm btn-info"
                                            title="Ver detalle">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">No se encontraron órdenes</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-right"><strong>Total:</strong></td>
                                <td><strong>S/. {{ number_format($orders->sum('total'), 2) }}</strong></td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        {{-- Paginación --}}
        @if ($orders->hasPages())
            <nav class="custom-pagination">
                <ul>
                    {{-- Botón anterior --}}
                    @if ($orders->onFirstPage())
                        <li class="disabled"><span>&laquo; Anterior</span></li>
                    @else
                        <li><a href="{{ $orders->previousPageUrl() }}">&laquo; Anterior</a></li>
                    @endif

                    {{-- Números de página --}}
                    @foreach ($orders->getUrlRange(1, $orders->lastPage()) as $page => $url)
                        @if ($page == $orders->currentPage())
                            <li class="active"><span>{{ $page }}</span></li>
                        @else
                            <li><a href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach

                    {{-- Botón siguiente --}}
                    @if ($orders->hasMorePages())
                        <li><a href="{{ $orders->nextPageUrl() }}">Siguiente &raquo;</a></li>
                    @else
                        <li class="disabled"><span>Siguiente &raquo;</span></li>
                    @endif
                </ul>
            </nav>
        @endif
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/moment"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-moment"></script>
    <script>
        $(document).ready(function() {
            // Configurar gráfico de ventas
            var ctx = document.getElementById('salesChart').getContext('2d');
            var salesChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [],
                    datasets: [{
                        label: 'Ventas Totales (S/.)',
                        data: [],
                        backgroundColor: 'rgba(54, 162, 235, 0.5)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Ventas por Período'
                        },
                        legend: {
                            display: true,
                            position: 'top'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'S/. ' + context.raw.toFixed(2);
                                },
                                title: function(context) {
                                    // Mostrar cliente o fecha según el contexto
                                    return context[0].label;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'S/. ' + value;
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

            // Función para cargar datos del gráfico
            function loadChartData() {
                // Mostrar indicador de carga
                $('.chart-container').append('<div class="chart-loading">Cargando datos...</div>');

                // Obtener valores de los filtros
                const filters = {
                    year: $('#year').val(),
                    month: $('#month').val(),
                    day: $('#day').val(),
                    customer: $('#customer').val()
                };

                $.ajax({
                    url: '{{ route('admin.reports.sales.period') }}',
                    type: 'GET',
                    data: filters,
                    success: function(data) {
                        if (data && data.length > 0) {
                            let labels = [];
                            let totals = [];

                            if (filters.customer) {
                                // Datos agrupados por cliente
                                data.forEach(item => {
                                    labels.push(item.period); // Nombre del cliente
                                    totals.push(item.total);
                                });

                                // Actualizar título del gráfico
                                salesChart.options.plugins.title = {
                                    display: true,
                                    text: 'Ventas por Cliente'
                                };
                            } else {
                                // Datos agrupados por tiempo
                                const sortedData = data.sort((a, b) => new Date(a.period) - new Date(b
                                    .period));

                                // Formatear etiquetas según el nivel de detalle
                                labels = sortedData.map(item => {
                                    if (filters.day) {
                                        return new Date(item.period).toLocaleTimeString(
                                            'es-PE', {
                                                hour: '2-digit'
                                            });
                                    } else if (filters.month) {
                                        return new Date(item.period).getDate() + ' ' +
                                            new Date(item.period).toLocaleString('es-PE', {
                                                month: 'short'
                                            });
                                    } else {
                                        return new Date(item.period).toLocaleString('es-PE', {
                                            month: 'short',
                                            year: 'numeric'
                                        });
                                    }
                                });

                                totals = sortedData.map(item => item.total);

                                // Actualizar título del gráfico
                                salesChart.options.plugins.title = {
                                    display: true,
                                    text: 'Ventas por Período'
                                };
                            }

                            // Actualizar gráfico
                            salesChart.data.labels = labels;
                            salesChart.data.datasets[0].data = totals;
                            salesChart.update();
                        } else {
                            // Mostrar mensaje cuando no hay datos
                            salesChart.data.labels = ['No hay datos'];
                            salesChart.data.datasets[0].data = [0];
                            salesChart.update();
                        }
                    },
                    error: function() {
                        alert('Error al cargar los datos del gráfico');
                    },
                    complete: function() {
                        // Ocultar indicador de carga
                        $('.chart-loading').remove();
                    }
                });
            }

            // Cargar datos iniciales
            loadChartData();

            // Recargar gráfico al cambiar filtros
            $('form').on('submit', function(e) {
                e.preventDefault();
                loadChartData();

                // Opcional: recargar la tabla también
                window.location.href = $(this).attr('action') + '?' + $(this).serialize();
            });
        });
    </script>
    @vite('resources/js/headerAdmin.js')
@endpush
