<div>
    <style>
        .viewer-container {
            background: #f8f9fa;
            min-height: 100vh;
            padding: 30px 20px;
        }

        .viewer-card {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .doc-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 30px;
        }

        .doc-header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .doc-meta-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .meta-item {
            background: rgba(255, 255, 255, 0.2);
            padding: 15px;
            border-radius: 10px;
        }

        .meta-item strong {
            display: block;
            font-size: 12px;
            opacity: 0.9;
            margin-bottom: 5px;
        }

        .doc-actions {
            padding: 20px 30px;
            background: #f8f9fa;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-volver {
            background: #6c757d;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-volver:hover {
            background: #5a6268;
        }

        .btn-descargar {
            background: #28a745;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            font-size: 16px;
        }

        .btn-descargar:hover {
            background: #218838;
        }

        .pdf-viewer {
            width: 100%;
            height: 800px;
            border: none;
            background: #525659;
        }

        .no-pdf-message {
            padding: 60px 30px;
            text-align: center;
            background: #e3f2fd;
            margin: 30px;
            border-radius: 15px;
        }

        .no-pdf-message h3 {
            color: #1976d2;
            margin-bottom: 15px;
        }

        .no-pdf-message p {
            color: #1565c0;
            line-height: 1.6;
        }

        .sample-content {
            padding: 40px;
            line-height: 1.8;
            color: #333;
        }

        .sample-content h2 {
            color: #667eea;
            margin-top: 30px;
            margin-bottom: 15px;
        }

        .sample-content h3 {
            color: #764ba2;
            margin-top: 20px;
            margin-bottom: 10px;
        }

        .sample-content h4 {
            color: #555;
            margin-top: 15px;
            margin-bottom: 8px;
        }

        .sample-content ul,
        .sample-content ol {
            margin-left: 30px;
            margin-bottom: 15px;
        }

        .sample-content li {
            margin-bottom: 8px;
        }

        .info-acceso {
            background: #d1ecf1;
            border-left: 4px solid #17a2b8;
            padding: 20px;
            margin: 30px;
            border-radius: 10px;
        }

        .info-acceso strong {
            color: #0c5460;
        }
    </style>

    <div class="viewer-container">
        <div class="viewer-card">
            <div class="doc-header">
                <h1>📄 {{ $documento->nombre }}</h1>
                <p>{{ $documento->descripcion }}</p>

                <div class="doc-meta-info">
                    <div class="meta-item">
                        <strong>CÓDIGO</strong>
                        <div>{{ $documento->codigo }}</div>
                    </div>
                    <div class="meta-item">
                        <strong>VERSIÓN</strong>
                        <div>{{ $documento->version }}</div>
                    </div>
                    <div class="meta-item">
                        <strong>CATEGORÍA</strong>
                        <div>{{ $documento->categoria }}</div>
                    </div>
                    <div class="meta-item">
                        <strong>ACCESO DESDE</strong>
                        <div>{{ $acceso->created_at->format('d/m/Y') }}</div>
                    </div>
                </div>
            </div>

            <div class="doc-actions">
                <a href="{{ route('usuario.mis-documentos') }}" class="btn-volver">
                    ← Volver a mis documentos
                </a>
                <button wire:click="descargarPDF" class="btn-descargar">
                    📥 Descargar PDF
                </button>
            </div>

            <div class="no-pdf-message">
                <h3>📄 Vista previa del documento</h3>
                <p>Puedes descargar el PDF completo haciendo clic en el botón "Descargar PDF".</p>
                <p style="margin-top: 15px;">A continuación se muestra el contenido del documento:</p>
            </div>

            <div class="sample-content">
                <h2>{{ $documento->nombre }}</h2>
                <p><strong>Código:</strong> {{ $documento->codigo }} | <strong>Versión:</strong>
                    {{ $documento->version }}</p>

                <h3>1. Objeto y campo de aplicación</h3>
                <p>Esta norma internacional especifica los requisitos para un sistema de gestión de
                    {{ strtolower($documento->categoria) }} cuando una organización:</p>
                <ul>
                    <li>Necesita demostrar su capacidad para proporcionar de forma coherente productos y servicios
                        que satisfagan los requisitos del cliente.</li>
                    <li>Aspira a aumentar la satisfacción del cliente a través de la aplicación eficaz del sistema.
                    </li>
                    <li>Incluye los procesos para la mejora continua del sistema.</li>
                </ul>

                <h3>2. Referencias normativas</h3>
                <p>Los documentos de referencia siguientes son indispensables para la aplicación de este documento.
                    Para las referencias con fecha, sólo se aplica la edición citada.</p>

                <h3>3. Términos y definiciones</h3>
                <p>Para los fines de este documento, se aplican los términos y definiciones incluidos en las
                    normativas internacionales relacionadas.</p>

                <h3>4. Contexto de la organización</h3>
                <h4>4.1 Comprensión de la organización y su contexto</h4>
                <p>La organización debe determinar las cuestiones externas e internas que son pertinentes para su
                    propósito y dirección estratégica.</p>

                <h4>4.2 Comprensión de las necesidades y expectativas</h4>
                <p>La organización debe determinar:</p>
                <ol>
                    <li>Las partes interesadas que son pertinentes al sistema de gestión</li>
                    <li>Los requisitos pertinentes de estas partes interesadas</li>
                    <li>Los requisitos legales y reglamentarios aplicables</li>
                </ol>

                <h3>5. Liderazgo</h3>
                <p>La alta dirección debe demostrar liderazgo y compromiso con respecto al sistema de gestión
                    mediante:</p>
                <ul>
                    <li>La asunción de responsabilidades sobre la eficacia del sistema</li>
                    <li>El establecimiento de la política y los objetivos</li>
                    <li>La integración de los requisitos en los procesos de negocio</li>
                    <li>La promoción del uso del enfoque a procesos</li>
                    <li>El aseguramiento de que los recursos necesarios estén disponibles</li>
                </ul>

                <h3>6. Planificación</h3>
                <h4>6.1 Acciones para abordar riesgos y oportunidades</h4>
                <p>Al planificar el sistema de gestión, la organización debe considerar las cuestiones referidas en
                    el apartado 4.1 y los requisitos referidos en el apartado 4.2.</p>

                <h3>7. Soporte</h3>
                <p>La organización debe determinar y proporcionar los recursos necesarios para el establecimiento,
                    implementación, mantenimiento y mejora continua del sistema.</p>

                <h3>8. Operación</h3>
                <p>La organización debe planificar, implementar y controlar los procesos necesarios para cumplir los
                    requisitos y llevar a cabo las acciones determinadas.</p>

                <h3>9. Evaluación del desempeño</h3>
                <p>La organización debe evaluar el desempeño y la eficacia del sistema de gestión mediante el
                    seguimiento, la medición, el análisis y la evaluación.</p>

                <h3>10. Mejora</h3>
                <p>La organización debe determinar y seleccionar las oportunidades de mejora e implementar cualquier
                    acción necesaria para cumplir los requisitos del cliente y aumentar su satisfacción.</p>

                <div
                    style="margin-top: 40px; padding-top: 20px; border-top: 2px solid #e0e0e0; color: #666; font-size: 14px;">
                    <p><strong>Nota:</strong> Este es contenido de ejemplo para fines demostrativos. El documento
                        real contiene información técnica detallada y específica de la norma
                        {{ $documento->codigo }}.</p>
                </div>
            </div>

            <div class="info-acceso">
                <strong>ℹ️ Información de acceso:</strong>
                <p style="margin-top: 10px; color: #0c5460;">
                    Tienes acceso permanente a este documento. Última visualización: {{ now()->format('d/m/Y H:i') }}
                    @if ($acceso->fecha_vencimiento)
                        | Vence el: {{ $acceso->fecha_vencimiento->format('d/m/Y') }}
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>
