<div>
    <style>
        .dashboard-container {
            background: #f8f9fa;
            min-height: 100vh;
            padding: 30px 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            border-left: 5px solid;
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        .stat-card.usuarios {
            border-color: #667eea;
        }

        .stat-card.ventas {
            border-color: #28a745;
        }

        .stat-card.pendientes {
            border-color: #ffc107;
        }

        .stat-card.accesos {
            border-color: #17a2b8;
        }

        .stat-card.ingresos {
            border-color: #fd7e14;
        }

        .stat-card.documentos {
            border-color: #6f42c1;
        }

        .stat-icon {
            font-size: 40px;
            margin-bottom: 15px;
        }

        .stat-label {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            font-size: 42px;
            font-weight: bold;
            color: #333;
        }

        .stat-value.money::before {
            content: 'Bs. ';
            font-size: 20px;
            color: #666;
        }

        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .panel {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }

        .panel h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .list-item {
            padding: 15px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.3s;
        }

        .list-item:last-child {
            border-bottom: none;
        }

        .list-item:hover {
            background: #f8f9fa;
        }

        .item-name {
            font-weight: 600;
            color: #333;
        }

        .item-detail {
            color: #666;
            font-size: 14px;
        }

        .badge {
            background: #667eea;
            color: white;
            padding: 5px 12px;
            border-radius: 15px;
            font-size: 13px;
            font-weight: 600;
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }

        .welcome-banner {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 40px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.3);
        }

        .welcome-banner h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .welcome-banner p {
            font-size: 16px;
            opacity: 0.95;
        }

        .quick-actions {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }

        .btn-action {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .btn-action:hover {
            background: white;
            color: #667eea;
        }

        .category-stats {
            display: grid;
            gap: 15px;
        }

        .category-bar {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .category-name {
            min-width: 120px;
            font-weight: 600;
            color: #333;
        }

        .progress-bar {
            flex: 1;
            height: 30px;
            background: #e0e0e0;
            border-radius: 15px;
            overflow: hidden;
            position: relative;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 10px;
            color: white;
            font-weight: 600;
            font-size: 13px;
            transition: width 0.5s;
        }
    </style>

    <div class="dashboard-container">
        <div class="welcome-banner">
            <h1>👑 Bienvenido, {{ Auth::user()->name }}</h1>
            <p>Panel de Administración - Sistema de Documentos Normativos</p>
            <div class="quick-actions">
                <a href="{{ route('admin.pagos') }}" class="btn-action">
                    ⏳ Verificar Pagos ({{ $estadisticas['pagos_pendientes'] }})
                </a>
                <a href="{{ route('admin.usuarios') }}" class="btn-action">
                    👥 Gestionar Usuarios
                </a>
                <a href="{{ route('admin.accesos') }}" class="btn-action">
                    🔑 Control de Accesos
                </a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card usuarios">
                <div class="stat-icon">👥</div>
                <div class="stat-label">Usuarios Activos</div>
                <div class="stat-value">{{ $estadisticas['usuarios_activos'] }}</div>
            </div>

            <div class="stat-card ventas">
                <div class="stat-icon">✅</div>
                <div class="stat-label">Documentos Vendidos</div>
                <div class="stat-value">{{ $estadisticas['documentos_vendidos'] }}</div>
            </div>

            <div class="stat-card pendientes">
                <div class="stat-icon">⏳</div>
                <div class="stat-label">Pagos Pendientes</div>
                <div class="stat-value">{{ $estadisticas['pagos_pendientes'] }}</div>
            </div>

            <div class="stat-card accesos">
                <div class="stat-icon">🔑</div>
                <div class="stat-label">Accesos Totales</div>
                <div class="stat-value">{{ $estadisticas['accesos_totales'] }}</div>
            </div>

            <div class="stat-card ingresos">
                <div class="stat-icon">💰</div>
                <div class="stat-label">Ingresos Totales</div>
                <div class="stat-value money">{{ number_format($estadisticas['total_ingresos'], 2) }}</div>
            </div>

            <div class="stat-card documentos">
                <div class="stat-icon">📚</div>
                <div class="stat-label">Documentos Disponibles</div>
                <div class="stat-value">{{ $estadisticas['documentos_disponibles'] }}</div>
            </div>
        </div>

        <div class="content-grid">
            <div class="panel">
                <h3>🏆 Documentos Más Vendidos</h3>
                @if ($documentosMasVendidos->isEmpty())
                    <div class="empty-state">No hay ventas aún</div>
                @else
                    @foreach ($documentosMasVendidos as $doc)
                        <div class="list-item">
                            <div>
                                <div class="item-name">{{ $doc->nombre }}</div>
                                <div class="item-detail">{{ $doc->codigo }}</div>
                            </div>
                            <span class="badge">{{ $doc->compras_count }} ventas</span>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="panel">
                <h3>💳 Ventas Recientes</h3>
                @if ($ventasRecientes->isEmpty())
                    <div class="empty-state">No hay ventas recientes</div>
                @else
                    @foreach ($ventasRecientes as $venta)
                        <div class="list-item">
                            <div>
                                <div class="item-name">{{ $venta->user->name }}</div>
                                <div class="item-detail">{{ $venta->documento->nombre }}</div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-weight: 600; color: #28a745;">Bs.
                                    {{ number_format($venta->monto, 2) }}</div>
                                <div class="item-detail">{{ $venta->created_at->diffForHumans() }}</div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="panel">
                <h3>👤 Usuarios Recientes</h3>
                @if ($usuariosRecientes->isEmpty())
                    <div class="empty-state">No hay usuarios registrados</div>
                @else
                    @foreach ($usuariosRecientes as $user)
                        <div class="list-item">
                            <div>
                                <div class="item-name">{{ $user->name }}</div>
                                <div class="item-detail">{{ $user->email }}</div>
                            </div>
                            <div class="item-detail">{{ $user->created_at->diffForHumans() }}</div>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="panel">
                <h3>📊 Ventas por Categoría</h3>
                @if ($ventasPorCategoria->isEmpty())
                    <div class="empty-state">No hay datos de categorías</div>
                @else
                    <div class="category-stats">
                        @php
                            $maxVentas = $ventasPorCategoria->max('total');
                        @endphp
                        @foreach ($ventasPorCategoria as $cat)
                            <div class="category-bar">
                                <div class="category-name">{{ $cat->categoria }}</div>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: {{ ($cat->total / $maxVentas) * 100 }}%">
                                        {{ $cat->total }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
