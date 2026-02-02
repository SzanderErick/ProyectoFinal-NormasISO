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

        .badge-activo {
            background: #d4edda;
            color: #155724;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: 600;
        }

        .badge-inactivo {
            background: #f8d7da;
            color: #721c24;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: 600;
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

        .btn-auditoria {
            background: #17a2b8;
            color: white;
        }

        .btn-auditoria:hover {
            background: #138496;
        }

        .btn-revocar {
            background: #dc3545;
            color: white;
        }

        .btn-revocar:hover {
            background: #c82333;
        }

        .btn-restaurar {
            background: #28a745;
            color: white;
        }

        .btn-restaurar:hover {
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
            max-width: 700px;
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

        .info-section {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }

        .info-row:last-child {
            border-bottom: none;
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
        <h2 style="margin-bottom: 20px; color: #333;">🔑 Control de Accesos</h2>

        @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        @if (session()->has('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <input type="text" wire:model.live="search" placeholder="🔍 Buscar por usuario o documento..."
            class="search-box">

        @if ($accesos->isEmpty())
            <div class="empty-state">
                <h3>📭 No hay accesos registrados</h3>
                <p>Los accesos aparecerán aquí cuando se aprueben pagos</p>
            </div>
        @else
            <div class="tabla-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>Documento</th>
                            <th>Código</th>
                            <th>Fecha Acceso</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($accesos as $acceso)
                            <tr>
                                <td><strong>#{{ $acceso->id }}</strong></td>
                                <td>
                                    <strong>{{ $acceso->user->name }}</strong><br>
                                    <small style="color: #666;">{{ $acceso->user->email }}</small>
                                </td>
                                <td>
                                    <strong>{{ $acceso->documento->nombre }}</strong><br>
                                    <small style="color: #666;">{{ $acceso->documento->categoria }}</small>
                                </td>
                                <td>{{ $acceso->documento->codigo }}</td>
                                <td>{{ $acceso->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if ($acceso->activo)
                                        <span class="badge-activo">✅ Activo</span>
                                    @else
                                        <span class="badge-inactivo">❌ Revocado</span>
                                    @endif
                                </td>
                                <td>
                                    <button wire:click="verAuditoria({{ $acceso->id }})"
                                        class="btn-action btn-auditoria">
                                        📋 Auditoría
                                    </button>
                                    @if ($acceso->activo)
                                        <button wire:click="revocarAcceso({{ $acceso->id }})"
                                            class="btn-action btn-revocar">
                                            🔒 Revocar
                                        </button>
                                    @else
                                        <button wire:click="restaurarAcceso({{ $acceso->id }})"
                                            class="btn-action btn-restaurar">
                                            ✅ Restaurar
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div style="margin-top: 20px; display: flex; justify-content: center;">
                {{ $accesos->links() }}
            </div>
        @endif
    </div>

    @if ($mostrarAuditoria && $accesoAuditoria)
        <div class="modal" wire:click.self="cerrarAuditoria">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>📋 Auditoría de Acceso #{{ $accesoAuditoria->id }}</h2>
                    <button wire:click="cerrarAuditoria" class="btn-close">✖ Cerrar</button>
                </div>

                <div class="info-section">
                    <h4 style="color: #667eea; margin-bottom: 15px;">👤 Información del Usuario</h4>
                    <div class="info-row">
                        <strong>Nombre:</strong>
                        <span>{{ $accesoAuditoria->user->name }}</span>
                    </div>
                    <div class="info-row">
                        <strong>Email:</strong>
                        <span>{{ $accesoAuditoria->user->email }}</span>
                    </div>
                    <div class="info-row">
                        <strong>Estado Usuario:</strong>
                        <span class="{{ $accesoAuditoria->user->activo ? 'badge-activo' : 'badge-inactivo' }}">
                            {{ $accesoAuditoria->user->activo ? '✅ Activo' : '❌ Inactivo' }}
                        </span>
                    </div>
                </div>

                <div class="info-section">
                    <h4 style="color: #667eea; margin-bottom: 15px;">📄 Información del Documento</h4>
                    <div class="info-row">
                        <strong>Documento:</strong>
                        <span>{{ $accesoAuditoria->documento->nombre }}</span>
                    </div>
                    <div class="info-row">
                        <strong>Código:</strong>
                        <span>{{ $accesoAuditoria->documento->codigo }}</span>
                    </div>
                    <div class="info-row">
                        <strong>Categoría:</strong>
                        <span>{{ $accesoAuditoria->documento->categoria }}</span>
                    </div>
                    <div class="info-row">
                        <strong>Precio Pagado:</strong>
                        <span>Bs. {{ number_format($accesoAuditoria->compra->monto, 2) }}</span>
                    </div>
                </div>

                <div class="info-section">
                    <h4 style="color: #667eea; margin-bottom: 15px;">⏱️ Historial</h4>
                    <div class="info-row">
                        <strong>Acceso Creado:</strong>
                        <span>{{ $accesoAuditoria->created_at->format('d/m/Y H:i:s') }}</span>
                    </div>
                    <div class="info-row">
                        <strong>Última Modificación:</strong>
                        <span>{{ $accesoAuditoria->updated_at->format('d/m/Y H:i:s') }}</span>
                    </div>
                    <div class="info-row">
                        <strong>Pago Aprobado Por:</strong>
                        <span>
                            @if ($accesoAuditoria->compra->aprobador)
                                {{ $accesoAuditoria->compra->aprobador->name }}
                            @else
                                N/A
                            @endif
                        </span>
                    </div>
                    <div class="info-row">
                        <strong>Fecha Aprobación:</strong>
                        <span>
                            {{ $accesoAuditoria->compra->fecha_aprobacion ? $accesoAuditoria->compra->fecha_aprobacion->format('d/m/Y H:i:s') : 'N/A' }}
                        </span>
                    </div>
                    <div class="info-row">
                        <strong>Estado Actual:</strong>
                        <span class="{{ $accesoAuditoria->activo ? 'badge-activo' : 'badge-inactivo' }}">
                            {{ $accesoAuditoria->activo ? '✅ Activo' : '❌ Revocado' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
