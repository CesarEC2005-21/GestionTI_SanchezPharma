@extends('templates.appAdmin')

@section('title', 'Mensajes de los Clientes')

@push('styles')
    @vite('resources/css/Admin/homeAdmin.css')
    @vite('resources/css/layouts/headerAdmin.css')
    @vite('resources/css/layouts/footerAdmin.css')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .admin-messages {
            padding: 2rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .messages-header {
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .search-form {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .search-group,
        .date-group {
            display: flex;
            align-items: center;
            border: 1px solid #ddd;
            border-radius: 4px;
            overflow: hidden;
        }

        .search-group input,
        .date-group input {
            padding: 0.5rem;
            border: none;
            outline: none;
        }

        .search-button,
        .date-button {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            cursor: pointer;
        }

        .search-button:hover,
        .date-button:hover {
            background: #45a049;
        }

        .clear-filter {
            color: #666;
            text-decoration: none;
            font-size: 0.9rem;
            margin-left: 1rem;
        }

        .clear-filter:hover {
            text-decoration: underline;
        }

        .messages-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1rem;
        }

        .messages-table th,
        .messages-table td {
            padding: 0.75rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .messages-table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .messages-table tr:hover {
            background-color: #f5f5f5;
        }

        .actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .view-btn,
        .reply-btn,
        .delete-btn {
            padding: 0.3rem 0.6rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .view-btn {
            background-color: #17a2b8;
            color: white;
        }

        .reply-btn {
            background-color: #28a745;
            color: white;
            text-decoration: none;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
        }

        .view-btn:hover {
            background-color: #138496;
        }

        .reply-btn:hover {
            background-color: #218838;
            color: white;
        }

        .delete-btn:hover {
            background-color: #c82333;
        }

        .no-messages {
            text-align: center;
            padding: 2rem;
            color: #666;
        }

        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 1rem;
        }

        /* Modal styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 2rem;
            border-radius: 8px;
            width: 60%;
            max-width: 700px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            position: relative;
        }

        .close-modal {
            position: absolute;
            right: 1rem;
            top: 1rem;
            font-size: 1.5rem;
            cursor: pointer;
            color: #aaa;
        }

        .close-modal:hover {
            color: #333;
        }

        .modal-body {
            margin-top: 1rem;
        }

        .message-content {
            margin-top: 1rem;
            padding: 1rem;
            background-color: #f8f9fa;
            border-radius: 4px;
            white-space: pre-wrap;
        }

        .public-btn {
            padding: 0.3rem 0.6rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.3rem;
            background-color: #6c757d;
            color: white;
        }

        .public-btn:hover {
            background-color: #5a6268;
        }

        .public-form {
            margin: 0;
        }

        @media (max-width: 768px) {
            .modal-content {
                width: 90%;
                margin: 10% auto;
            }

            .messages-table {
                display: block;
                overflow-x: auto;
            }

            .actions {
                flex-direction: column;
            }
        }
    </style>
@endpush

@section('content')
    <section class="admin-messages">
        <h1>Mensajes de Clientes</h1>

        <div class="messages-header">
            <form action="{{ route('messageContact') }}" method="GET" class="search-form">
                <div class="search-group">
                    <input type="text" name="search" placeholder="Buscar por usuario..."
                        value="{{ request('search') }}">
                    <button type="submit" class="search-button">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <div class="date-group">
                    <input type="date" name="date" value="{{ request('date') }}">
                    <button type="submit" class="date-button">
                        <i class="fas fa-calendar-alt"></i>
                    </button>
                </div>
                @if (request('search') || request('date'))
                    <a href="{{ route('messageContact') }}" class="clear-filter">Limpiar filtros</a>
                @endif
            </form>
        </div>

        <div class="messages-container">
            @if ($messages->isEmpty())
                <p class="no-messages">No hay mensajes disponibles.</p>
            @else
                <table class="messages-table">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Asunto</th>
                            <th>Sede</th>
                            <th>Fecha</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($messages as $message)
                            <tr>
                                <td>{{ $message->nombre }}</td>
                                <td>{{ $message->correo }}</td>
                                <td>{{ Str::limit($message->asunto, 30) }}</td>
                                <td>{{ $message->sede->nombre ?? 'N/A' }}</td>
                                <td>{{ $message->fecha->format('d/m/Y H:i') }}</td>
                                <td class="actions">
                                    <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST"
                                        class="delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="delete-btn"
                                            onclick="return confirm('¿Estás seguro de eliminar este mensaje?')">
                                            <i class="fas fa-trash"></i> Eliminar
                                        </button>
                                    </form>
                                    @if ($message->mostrar_publico)
                                        <form action="{{ route('admin.messages.hide', $message->id) }}" method="POST"
                                            class="public-form">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="public-btn" title="Ocultar de la vista pública">
                                                <i class="fas fa-eye-slash"></i> Ocultar
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.messages.show', $message->id) }}" method="POST"
                                            class="public-form">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="public-btn" title="Mostrar en vista pública">
                                                <i class="fas fa-eye"></i> Mostrar
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Paginación --}}
                @if ($messages->hasPages())
                    <nav class="custom-pagination">
                        <ul>
                            {{-- Botón anterior --}}
                            @if ($messages->onFirstPage())
                                <li class="disabled"><span>&laquo; Anterior</span></li>
                            @else
                                <li><a href="{{ $messages->previousPageUrl() }}">&laquo; Anterior</a></li>
                            @endif

                            {{-- Números de página --}}
                            @foreach ($messages->getUrlRange(1, $messages->lastPage()) as $page => $url)
                                @if ($page == $messages->currentPage())
                                    <li class="active"><span>{{ $page }}</span></li>
                                @else
                                    <li><a href="{{ $url }}">{{ $page }}</a></li>
                                @endif
                            @endforeach

                            {{-- Botón siguiente --}}
                            @if ($messages->hasMorePages())
                                <li><a href="{{ $messages->nextPageUrl() }}">Siguiente &raquo;</a></li>
                            @else
                                <li class="disabled"><span>Siguiente &raquo;</span></li>
                            @endif
                        </ul>
                    </nav>
                @endif
            @endif
        </div>

        <!-- Modal para ver mensaje completo -->
        <div class="modal" id="messageModal">
            <div class="modal-content">
                <span class="close-modal">&times;</span>
                <h2>Detalles del Mensaje</h2>
                <div class="modal-body">
                    <p><strong>Nombre:</strong> <span id="modal-nombre"></span></p>
                    <p><strong>Correo:</strong> <span id="modal-correo"></span></p>
                    <p><strong>Asunto:</strong> <span id="modal-asunto"></span></p>
                    <p><strong>Sede:</strong> <span id="modal-sede"></span></p>
                    <p><strong>Fecha:</strong> <span id="modal-fecha"></span></p>
                    <p><strong>Mensaje:</strong></p>
                    <div id="modal-mensaje" class="message-content"></div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    @vite('resources/js/headerAdmin.js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Modal functionality
            const modal = document.getElementById('messageModal');
            const closeModal = document.querySelector('.close-modal');
            const viewButtons = document.querySelectorAll('.view-btn');

            viewButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const messageId = this.getAttribute('data-message-id');
                    fetchMessageDetails(messageId);
                });
            });

            closeModal.addEventListener('click', function() {
                modal.style.display = 'none';
            });

            window.addEventListener('click', function(event) {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });

            function fetchMessageDetails(messageId) {
                fetch(`/admin/messages/${messageId}`)
                    .then(response => response.json())
                    .then(data => {
                        document.getElementById('modal-nombre').textContent = data.nombre;
                        document.getElementById('modal-correo').textContent = data.correo;
                        document.getElementById('modal-asunto').textContent = data.asunto;
                        document.getElementById('modal-sede').textContent = data.sede ? data.sede.nombre :
                            'N/A';
                        document.getElementById('modal-fecha').textContent = new Date(data.fecha)
                            .toLocaleString();
                        document.getElementById('modal-mensaje').textContent = data.mensaje;
                        modal.style.display = 'block';
                    })
                    .catch(error => console.error('Error:', error));
            }
        });
    </script>
@endpush
