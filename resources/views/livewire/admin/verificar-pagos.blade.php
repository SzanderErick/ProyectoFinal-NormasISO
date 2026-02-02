<div>
    <style>
        .admin-container {
            background: #f8f9fa;
            min-height: 100vh;
            padding: 30px 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 5px solid;
        }

        .stat-card.pendiente {
            border-color: #ffc107;
        }

        .stat-card.aprobado {
            border-color: #28a745;
        }

        .stat-card.rechazado {
            border-color: #dc3545;
        }

        .stat-card.total {
            border-color: #667eea;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 36px;
            font-weight: bold;
            color: #333;
        }

        .filtros {
            background: white;
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 20px;
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .filtro-btn {
            padding: 10px 20px;
            border: 2px solid #e0e0e0;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: 600;
        }

        .filtro-btn.active {
            background: #667eea;
            color: white;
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
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-pendiente {
            background: #fff3cd;
            color: #856404;
        }

        .badge-aprobado {
            background: #d4edda;
            color: #155724;
        }

        .badge-rechazado {
            background: #f8d7da;
            color: #721c24;
        }

        .btn-ver {
            background: #17a2b8;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-ver:hover {
            background: #138496;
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
            max-height: 90vh;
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

        .comprobante-img {
            width: 100%;
            max-width: 500px;
            border-radius: 10px;
            margin: 20px auto;
            display: block;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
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

        textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            resize: vertical;
            min-height: 100px;
            font-family: inherit;
        }

        .modal-actions {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .btn-aprobar {
            flex: 1;
            background: #28a745;
            color: white;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-aprobar:hover {
            background: #218838;
        }

        .btn-rechazar {
            flex: 1;
            background: #dc3545;
            color: white;
            padding: 15px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-rechazar:hover {
            background: #c82333;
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

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
    </style>

    <div class="admin-container">
        @if (session()->has('message'))
            <div class="alert alert-success">{{ session('message') }}</div>
        @endif

        @if (session()->has('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        <div class="stats-grid">
            <div class="stat-card pendiente">
                <div class="stat-label">⏳ Pendientes</div>
                <div class="stat-value">{{ $estadisticas['pendientes'] }}</div>
            </div>
            <div class="stat-card aprobado">
                <div class="stat-label">✅ Aprobadas</div>
                <div class="stat-value">{{ $estadisticas['aprobadas'] }}</div>
            </div>
            <div class="stat-card rechazado">
                <div class="stat-label">❌ Rechazadas</div>
                <div class="stat-value">{{ $estadisticas['rechazadas'] }}</div>
            </div>
            <div class="stat-card total">
                <div class="stat-label">📊 Total</div>
                <div class="stat-value">{{ $estadisticas['total'] }}</div>
            </div>
        </div>

        <div class="filtros">
            <strong>Filtrar:</strong>
            <button wire:click="$set('filtroEstado', 'pendiente')"
                class="filtro-btn {{ $filtroEstado === 'pendiente' ? 'active' : '' }}">
                Pendientes
            </button>
            <button wire:click="$set('filtroEstado', 'aprobado')"
                class="filtro-btn {{ $filtroEstado === 'aprobado' ? 'active' : '' }}">
                Aprobadas
            </button>
            <button wire:click="$set('filtroEstado', 'rechazado')"
                class="filtro-btn {{ $filtroEstado === 'rechazado' ? 'active' : '' }}">
                Rechazadas
            </button>
            <button wire:click="$set('filtroEstado', '')" class="filtro-btn {{ $filtroEstado === '' ? 'active' : '' }}">
                Todas
            </button>
        </div>

        <div class="tabla-container">
            @if ($compras->isEmpty())
                <div class="empty-state">
                    <h3>📭 No hay compras en esta categoría</h3>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Usuario</th>
                            <th>Documento</th>
                            <th>Monto</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($compras as $compra)
                            <tr>
                                <td>
                                    <strong>{{ $compra->user->name }}</strong><br>
                                    <small style="color: #666;">{{ $compra->user->email }}</small>
                                </td>
                                <td>
                                    <strong>{{ $compra->documento->nombre }}</strong><br>
                                    <small style="color: #666;">{{ $compra->documento->codigo }}</small>
                                </td>
                                <td><strong>Bs. {{ number_format($compra->monto, 2) }}</strong></td>
                                <td>{{ $compra->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge badge-{{ $compra->estado }}">
                                        @if ($compra->estado === 'pendiente')
                                            ⏳ Pendiente
                                        @elseif($compra->estado === 'aprobado')
                                            ✅ Aprobado
                                        @else
                                            ❌ Rechazado
                                        @endif
                                    </span>
                                </td>
                                <td>
                                    <button wire:click="verComprobante({{ $compra->id }})" class="btn-ver">
                                        👁️ Ver
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div style="padding: 20px;">
                    {{ $compras->links() }}
                </div>
            @endif
        </div>
    </div>

    @if ($comprbanteModal)
        <div class="modal" wire:click.self="cerrarModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>🔍 Verificar Pago</h2>
                    <button wire:click="cerrarModal" class="btn-close">✖ Cerrar</button>
                </div>

                <div class="info-section">
                    <div class="info-row">
                        <strong>Usuario:</strong>
                        <span>{{ $comprbanteModal->user->name }} ({{ $comprbanteModal->user->email }})</span>
                    </div>
                    <div class="info-row">
                        <strong>Documento:</strong>
                        <span>{{ $comprbanteModal->documento->nombre }}</span>
                    </div>
                    <div class="info-row">
                        <strong>Monto:</strong>
                        <span>Bs. {{ number_format($comprbanteModal->monto, 2) }}</span>
                    </div>
                    <div class="info-row">
                        <strong>Código QR:</strong>
                        <span>{{ $comprbanteModal->codigo_qr }}</span>
                    </div>
                    <div class="info-row">
                        <strong>Fecha:</strong>
                        <span>{{ $comprbanteModal->created_at->format('d/m/Y H:i:s') }}</span>
                    </div>
                    <div class="info-row">
                        <strong>Estado:</strong>
                        <span class="badge badge-{{ $comprbanteModal->estado }}">
                            {{ ucfirst($comprbanteModal->estado) }}
                        </span>
                    </div>
                </div>

                @if ($comprbanteModal->comprobante_path)
                    <h4 style="margin-bottom: 15px;">📷 Comprobante subido:</h4>
                    <img src="{{ Storage::url($comprbanteModal->comprobante_path) }}" alt="Comprobante"
                        class="comprobante-img">
                @else
                    <div class="alert alert-error">❌ No se subió comprobante</div>
                @endif

                @if ($comprbanteModal->estado === 'pendiente')
                    <div style="margin-top: 30px;">
                        <label style="display: block; margin-bottom: 10px; font-weight: 600;">
                            📝 Observaciones (opcional para aprobar, obligatorio para rechazar):
                        </label>
                        <textarea wire:model="observaciones" placeholder="Escribe aquí el motivo del rechazo o comentarios adicionales..."></textarea>
                        @error('observaciones')
                            <p style="color: #dc3545; margin-top: 10px;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="modal-actions">
                        <button wire:click="aprobarPago({{ $comprbanteModal->id }})" class="btn-aprobar">
                            ✅ Aprobar Pago
                        </button>
                        <button wire:click="rechazarPago({{ $comprbanteModal->id }})" class="btn-rechazar">
                            ❌ Rechazar Pago
                        </button>
                    </div>
                @else
                    <div class="info-section" style="margin-top: 20px;">
                        <strong>Observaciones:</strong>
                        <p>{{ $comprbanteModal->observaciones ?? 'Sin observaciones' }}</p>
                        @if ($comprbanteModal->aprobador)
                            <p style="margin-top: 10px; color: #666;">
                                <strong>Procesado por:</strong> {{ $comprbanteModal->aprobador->name }}
                                @if ($comprbanteModal->fecha_aprobacion)
                                    el {{ $comprbanteModal->fecha_aprobacion->format('d/m/Y H:i') }}
                                @endif
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
