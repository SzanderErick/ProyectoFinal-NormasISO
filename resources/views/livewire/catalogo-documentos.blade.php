<div>
    <style>
        .catalogo-container {
            background: #f8f9fa;
            min-height: 100vh;
            padding: 30px 20px;
        }

        .catalogo-header {
            background: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .catalogo-header h1 {
            color: #333;
            margin-bottom: 10px;
        }

        .search-section {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 15px;
            margin-top: 20px;
        }

        .search-input {
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            transition: border 0.3s;
        }

        .search-input:focus {
            outline: none;
            border-color: #667eea;
        }

        .select-filter {
            padding: 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 16px;
            min-width: 200px;
            cursor: pointer;
        }

        .doc-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .doc-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            transition: all 0.3s;
            border-left: 5px solid #667eea;
        }

        .doc-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
        }

        .doc-nombre {
            color: #333;
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .doc-codigo {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .doc-descripcion {
            color: #555;
            line-height: 1.6;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .doc-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }

        .doc-categoria {
            background: #667eea;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .doc-precio {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
        }

        .doc-status {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .badge-comprado {
            background: #d4edda;
            color: #155724;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .badge-bloqueado {
            background: #fff3cd;
            color: #856404;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .btn-comprar {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-comprar:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-ver {
            width: 100%;
            padding: 15px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-ver:hover {
            background: #218838;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
        }

        .empty-state h3 {
            color: #666;
            margin-bottom: 10px;
        }

        nav[role="navigation"] {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 30px;
        }

        nav[role="navigation"] span,
        nav[role="navigation"] a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 40px;
            height: 40px;
            padding: 0 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            text-decoration: none;
            color: #333;
            font-weight: 600;
            transition: all 0.3s;
            background: white;
        }

        nav[role="navigation"] a:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        nav[role="navigation"] span[aria-current="page"] {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
    </style>

    <div class="catalogo-container">
        <div class="catalogo-header">
            <h1>📚 Catálogo de Documentos Normativos</h1>
            <p style="color: #666; margin-top: 5px;">Explora nuestra colección de normas ISO y estándares internacionales
            </p>

            <div class="search-section">
                <input type="text" wire:model.live="search"
                    placeholder="🔍 Buscar por nombre, código o descripción..." class="search-input">
                <select wire:model.live="categoriaFiltro" class="select-filter">
                    <option value="">📁 Todas las categorías</option>
                    @foreach ($categorias as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @if ($documentos->isEmpty())
            <div class="empty-state">
                <h3>🔍 No se encontraron documentos</h3>
                <p>Intenta con otros términos de búsqueda</p>
            </div>
        @else
            <div class="doc-grid">
                @foreach ($documentos as $doc)
                    <div class="doc-card">
                        <div class="doc-nombre">{{ $doc->nombre }}</div>
                        <div class="doc-codigo">{{ $doc->codigo }} • Versión {{ $doc->version }}</div>
                        <div class="doc-descripcion">{{ Str::limit($doc->descripcion, 120) }}</div>

                        <div class="doc-meta">
                            <span class="doc-categoria">{{ $doc->categoria }}</span>
                            <span class="doc-precio">Bs. {{ number_format($doc->precio, 2) }}</span>
                        </div>

                        <div class="doc-status">
                            @if (Auth::user()->tieneAccesoA($doc->id))
                                <span class="badge-comprado">✅ Comprado</span>
                            @else
                                <span class="badge-bloqueado">🔒 Sin acceso</span>
                            @endif
                        </div>

                        @if (Auth::user()->tieneAccesoA($doc->id))
                            <a href="{{ route('usuario.ver-documento', $doc->id) }}" class="btn-ver">
                                📖 Ver Documento
                            </a>
                        @else
                            <a href="{{ route('usuario.comprar', $doc->id) }}" class="btn-comprar">
                                💳 Comprar Acceso
                            </a>
                        @endif
                    </div>
                @endforeach
            </div>

            {{ $documentos->links() }}
        @endif
    </div>
</div>
