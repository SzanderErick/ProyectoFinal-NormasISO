<div>
    <style>
        .admin-container {
            background: #f8f9fa;
            min-height: 100vh;
            padding: 30px 20px;
        }

        .search-box {
            width: 100%;
            max-width: 500px;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            margin-bottom: 30px;
        }

        .search-box:focus {
            outline: none;
            border-color: #667eea;
        }

        .tabla-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #667eea;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .badge {
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: 600;
        }

        .badge-activo {
            background: #d4edda;
            color: #155724;
        }

        .badge-inactivo {
            background: #f8d7da;
            color: #721c24;
        }

        .btn-action {
            padding: 6px 12px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s;
            margin-right: 5px;
        }

        .btn-historial {
            background: #17a2b8;
            color: white;
        }

        .btn-historial:hover {
            background: #138496;
        }

        .btn-baja {
            background: #dc3545;
            color: white;
        }

        .btn-baja:hover {
            background: #c82333;
        }

        .btn-activar {
            background: #28a745;
            color: white;
        }

        .btn-activar:hover {
            background: #218838;
        }

        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal-content {
            background: white;
            border-radius: 15px;
            padding: 30px;
            max-width: 800px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .btn-close {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        .historial-section {
            margin-bottom: 30px;
        }

        .historial-section h4 {
            color: #667eea;
            margin-bottom: 15px;
        }

        .historial-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
        }
    </style>

    <div class="admin-container">
        <h2 style="margin-bottom: 20px; color: #333;">👥 Gestión de Usuarios</h2>

        @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        @if (session()->has('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <input type="text" wire:model.live="search" placeholder="🔍 Buscar usuarios por nombre o email..."
            class="search-box">

        @if ($usuarios->isEmpty())
            <div class="empty-state">
                <h3>📭 No hay usuarios registrados</h3>
                <p>Los usuarios aparecerán aquí cuando se registren</p>
            </div>
        @else
            <div class="tabla-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Compras</th>
                            <th>Accesos</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($usuarios as $user)
                            <tr>
                                <td><strong>#{{ $user->id }}</strong></td>
                                <td><strong>{{ $user->name }}</strong></td>
                                <td>{{ $user->email }}</td>
                                <td><span class="badge badge-activo">{{ $user->compras_count }}</span></td>
                                <td><span class="badge badge-activo">{{ $user->accesos_count }}</span></td>
                                <td>
                                    @if ($user->activo)
                                        <span class="badge badge-activo">✅ Activo</span>
                                    @else
                                        <span class="badge badge-inactivo">❌ Inactivo</span>
                                    @endif
                                </td>
                                <td>
                                    <button wire:click="verHistorial({{ $user->id }})"
                                        class="btn-action btn-historial">
                                        📊 Historial
                                    </button>
                                    @if ($user->activo)
                                        <button wire:click="darDeBaja({{ $user->id }})" class="btn-action btn-baja">
                                            🔒 Dar de Baja
                                        </button>
                                    @else
                                        <button wire:click="reactivar({{ $user->id }})"
                                            class="btn-action btn-activar">
                                            ✅ Reactivar
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 20px; display: flex; justify-content: center;">
                {{ $usuarios->links() }}
            </div>
        @endif
    </div>

    @if ($mostrarHistorial && $usuarioSeleccionado)
        <div class="modal" wire:click.self="cerrarHistorial">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>📊 Historial de {{ $usuarioSeleccionado->name }}</h2>
                    <button wire:click="cerrarHistorial" class="btn-close">✖ Cerrar</button>
                </div>

                <div class="historial-section">
                    <h4>💳 Compras Realizadas ({{ $usuarioSeleccionado->compras->count() }})</h4>
                    @if ($usuarioSeleccionado->compras->isEmpty())
                        <p style="color: #999;">No ha realizado compras</p>
                    @else
                        @foreach ($usuarioSeleccionado->compras as $compra)
                            <div class="historial-item">
                                <strong>{{ $compra->documento->nombre }}</strong>
                                <div style="display: flex; justify-content: space-between; margin-top: 10px;">
                                    <span>💰 Bs. {{ number_format($compra->monto, 2) }}</span>
                                    <span>📅 {{ $compra->created_at->format('d/m/Y H:i') }}</span>
                                    <span
                                        class="badge badge-{{ $compra->estado == 'aprobado' ? 'activo' : ($compra->estado == 'rechazado' ? 'inactivo' : 'badge') }}">
                                        {{ ucfirst($compra->estado) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                <div class="historial-section">
                    <h4>🔑 Accesos Activos ({{ $usuarioSeleccionado->accesos->count() }})</h4>
                    @if ($usuarioSeleccionado->accesos->isEmpty())
                        <p style="color: #999;">No tiene accesos activos</p>
                    @else
                        @foreach ($usuarioSeleccionado->accesos as $acceso)
                            <div class="historial-item">
                                <strong>{{ $acceso->documento->nombre }}</strong>
                                <div style="display: flex; justify-content: space-between; margin-top: 10px;">
                                    <span>📅 Desde: {{ $acceso->created_at->format('d/m/Y') }}</span>
                                    <span
                                        class="badge badge-activo">{{ $acceso->activo ? '✅ Activo' : '❌ Inactivo' }}</span>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
