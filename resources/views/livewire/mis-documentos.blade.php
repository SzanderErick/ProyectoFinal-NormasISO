<div>
    <style>
        .documentos-container {
            background: #f8f9fa;
            min-height: 100vh;
            padding: 30px 20px;
        }

        .documentos-header {
            max-width: 1200px;
            margin: 0 auto 30px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .documentos-header h1 {
            color: #667eea;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .search-box {
            margin-top: 20px;
        }

        .search-box input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
        }

        .search-box input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .documentos-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
        }

        .documento-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 3px 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }

        .documento-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .card-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 20px;
        }

        .card-header h3 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .card-codigo {
            font-size: 14px;
            opacity: 0.9;
        }

        .card-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .card-descripcion {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 15px;
            flex-grow: 1;
        }

        .card-info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 15px;
            padding-top: 15px;
            border-top: 1px solid #e0e0e0;
        }

        .info-item {
            font-size: 13px;
        }

        .info-item strong {
            display: block;
            color: #667eea;
            font-size: 11px;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .card-footer {
            padding: 0 20px 20px;
        }

        .btn-ver {
            width: 100%;
            background: #667eea;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            text-decoration: none;
            display: block;
        }

        .btn-ver:hover {
            background: #5568d3;
            transform: scale(1.02);
        }

        .estado-acceso {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }

        .estado-activo {
            background: #d4edda;
            color: #155724;
        }

        .estado-vencido {
            background: #f8d7da;
            color: #721c24;
        }

        .empty-state {
            max-width: 600px;
            margin: 60px auto;
            text-align: center;
            background: white;
            padding: 60px 40px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .empty-state-icon {
            font-size: 80px;
            margin-bottom: 20px;
        }

        .empty-state h2 {
            color: #667eea;
            font-size: 24px;
            margin-bottom: 15px;
        }

        .empty-state p {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        .btn-catalogo {
            background: #667eea;
            color: white;
            padding: 15px 30px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            transition: all 0.3s;
        }

        .btn-catalogo:hover {
            background: #5568d3;
            transform: scale(1.05);
        }

        .pagination-container {
            max-width: 1200px;
            margin: 30px auto;
        }
    </style>

    <div class="documentos-container">
        <div class="documentos-header">
            <h1>📚 Mis Documentos</h1>
            <p style="color: #666;">Accede a todos los documentos normativos que has adquirido</p>

            <div class="search-box">
                <input type="text" wire:model.live="search" placeholder="🔍 Buscar por nombre o código...">
            </div>
        </div>

        @if ($accesos->count() > 0)
            <div class="documentos-grid">
                @foreach ($accesos as $acceso)
                    <div class="documento-card">
                        <div class="card-header">
                            <h3>{{ $acceso->documento->nombre }}</h3>
                            <div class="card-codigo">{{ $acceso->documento->codigo }}</div>
                        </div>

                        <div class="card-body">
                            <p class="card-descripcion">
                                {{ Str::limit($acceso->documento->descripcion, 120) }}
                            </p>

                            <div class="card-info">
                                <div class="info-item">
                                    <strong>Versión</strong>
                                    <div>{{ $acceso->documento->version }}</div>
                                </div>
                                <div class="info-item">
                                    <strong>Categoría</strong>
                                    <div>{{ $acceso->documento->categoria }}</div>
                                </div>
                                <div class="info-item">
                                    <strong>Fecha de acceso</strong>
                                    <div>{{ $acceso->created_at->format('d/m/Y') }}</div>
                                </div>
                                <div class="info-item">
                                    <strong>Estado</strong>
                                    <div>
                                        @if ($acceso->activo && (!$acceso->fecha_vencimiento || $acceso->fecha_vencimiento > now()))
                                            <span class="estado-acceso estado-activo">✓ Activo</span>
                                        @else
                                            <span class="estado-acceso estado-vencido">✗ Vencido</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <a href="{{ route('usuario.ver-documento', $acceso->documento_normativo_id) }}"
                                class="btn-ver">
                                📄 Ver Documento
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination-container">
                {{ $accesos->links() }}
            </div>
        @else
            <div class="empty-state">
                <div class="empty-state-icon">📭</div>
                <h2>No tienes documentos adquiridos</h2>
                <p>
                    Todavía no has comprado ningún documento normativo. <br>
                    Explora nuestro catálogo y adquiere los documentos que necesites.
                </p>
                <a href="{{ route('usuario.catalogo') }}" class="btn-catalogo">
                    🔍 Explorar Catálogo
                </a>
            </div>
        @endif
    </div>
</div>
