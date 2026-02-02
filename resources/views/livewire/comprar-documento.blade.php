<div>
    <style>
        .compra-container {
            background: #f8f9fa;
            min-height: 100vh;
            padding: 30px 20px;
        }

        .compra-card {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .doc-info {
            border-left: 5px solid #667eea;
            padding-left: 20px;
            margin-bottom: 30px;
        }

        .doc-info h2 {
            color: #333;
            margin-bottom: 10px;
        }

        .doc-info p {
            color: #666;
            line-height: 1.6;
        }

        .precio-section {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }

        .precio-section h3 {
            font-size: 18px;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .precio-section .precio {
            font-size: 48px;
            font-weight: bold;
        }

        .qr-section {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }

        .qr-section h3 {
            color: #333;
            margin-bottom: 20px;
        }

        .qr-code {
            background: white;
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .qr-placeholder {
            width: 200px;
            height: 200px;
            background: linear-gradient(45deg, #667eea 25%, transparent 25%, transparent 75%, #667eea 75%, #667eea),
                linear-gradient(45deg, #667eea 25%, transparent 25%, transparent 75%, #667eea 75%, #667eea);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
            margin: 0 auto;
            border: 3px solid #333;
        }

        .instrucciones {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
        }

        .instrucciones h4 {
            color: #856404;
            margin-bottom: 15px;
        }

        .instrucciones ol {
            margin-left: 20px;
            color: #856404;
        }

        .instrucciones li {
            margin-bottom: 10px;
        }

        .upload-section {
            border: 2px dashed #667eea;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 20px;
        }

        .file-input {
            display: none;
        }

        .btn-upload-label {
            background: #667eea;
            color: white;
            padding: 15px 30px;
            border-radius: 10px;
            cursor: pointer;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-upload-label:hover {
            background: #764ba2;
        }

        .btn-enviar {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #28a745, #20c997);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-enviar:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }

        .btn-enviar:disabled {
            opacity: 0.5;
            cursor: not-allowed;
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
            border-left: 4px solid #28a745;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border-left: 4px solid #17a2b8;
        }

        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border-left: 4px solid #ffc107;
        }

        .estado-badge {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 20px;
            font-weight: 600;
            margin-top: 15px;
        }

        .estado-pendiente {
            background: #fff3cd;
            color: #856404;
        }

        .estado-aprobado {
            background: #d4edda;
            color: #155724;
        }

        .estado-rechazado {
            background: #f8d7da;
            color: #721c24;
        }

        .btn-volver {
            background: #6c757d;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
            transition: all 0.3s;
        }

        .btn-volver:hover {
            background: #5a6268;
        }
    </style>

    <div class="compra-container">
        <div class="compra-card">
            <a href="{{ route('usuario.catalogo') }}" class="btn-volver">← Volver al catálogo</a>

            @if (session()->has('message'))
                <div class="alert alert-success">{{ session('message') }}</div>
            @endif

            @if (session()->has('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            @if ($compra && $compra->estado === 'aprobado')
                <div class="alert alert-success">
                    ✅ Tu pago fue aprobado. Ya puedes acceder al documento.
                </div>
                <a href="{{ route('usuario.ver-documento', $documento->id) }}" class="btn-enviar">
                    📖 Ver Documento
                </a>
            @elseif($compra && $compra->estado === 'rechazado')
                <div class="alert alert-error">
                    ❌ Tu pago fue rechazado.
                    @if ($compra->observaciones)
                        <br><strong>Motivo:</strong> {{ $compra->observaciones }}
                    @endif
                    <br>Por favor, vuelve a subir tu comprobante.
                </div>
            @endif

            <div class="doc-info">
                <h2>{{ $documento->nombre }}</h2>
                <p><strong>Código:</strong> {{ $documento->codigo }}</p>
                <p><strong>Versión:</strong> {{ $documento->version }}</p>
                <p><strong>Categoría:</strong> {{ $documento->categoria }}</p>
                <p>{{ $documento->descripcion }}</p>
            </div>

            <div class="precio-section">
                <h3>Precio del documento</h3>
                <div class="precio">Bs. {{ number_format($documento->precio, 2) }}</div>
            </div>

            <div class="qr-section">
                <h3>📱 Código QR de Pago</h3>
                <div class="qr-code">
                    <div class="qr-placeholder"></div>
                </div>
                <p style="color: #666; font-size: 14px; margin-bottom: 10px;">
                    <strong>Código de referencia:</strong> {{ $codigoQR }}
                </p>
                <p style="color: #999; font-size: 12px;">
                    Este es un QR simulado. En producción conectarías con una pasarela de pago real.
                </p>
            </div>

            <div class="instrucciones">
                <h4>📋 Instrucciones de pago:</h4>
                <ol>
                    <li>Escanea el código QR con tu app de banco</li>
                    <li>Realiza el pago por el monto exacto</li>
                    <li>Toma captura de pantalla del comprobante</li>
                    <li>Sube el comprobante en el formulario de abajo</li>
                    <li>Espera la verificación del administrador (generalmente 24-48 hrs)</li>
                </ol>
            </div>

            @if (!$compra || $compra->estado !== 'aprobado')
                <form wire:submit.prevent="subirComprobante">
                    <div class="upload-section">
                        <h4 style="margin-bottom: 20px;">📤 Subir Comprobante de Pago</h4>

                        <input type="file" wire:model="comprobante" accept="image/*" id="comprobante"
                            class="file-input">

                        <label for="comprobante" class="btn-upload-label">
                            📁 Seleccionar imagen
                        </label>

                        @if ($comprobante)
                            <p style="margin-top: 15px; color: #28a745; font-weight: 600;">
                                ✅ Archivo seleccionado: {{ $comprobante->getClientOriginalName() }}
                            </p>
                        @endif

                        @error('comprobante')
                            <p style="color: #dc3545; margin-top: 10px; font-weight: 600;">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-enviar" wire:loading.attr="disabled">
                        <span wire:loading.remove>💾 Enviar Comprobante</span>
                        <span wire:loading>⏳ Subiendo...</span>
                    </button>
                </form>

                @if ($compra)
                    <div style="text-align: center; margin-top: 20px;">
                        <span class="estado-badge estado-{{ $compra->estado }}">
                            @if ($compra->estado === 'pendiente')
                                ⏳ Pago pendiente de verificación
                            @elseif($compra->estado === 'aprobado')
                                ✅ Pago aprobado
                            @else
                                ❌ Pago rechazado
                            @endif
                        </span>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
