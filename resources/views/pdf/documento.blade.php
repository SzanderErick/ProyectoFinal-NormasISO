<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $documento->codigo }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            padding: 40px;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #667eea;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }

        h1 {
            color: #667eea;
            font-size: 28px;
        }

        .meta-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        h2 {
            color: #667eea;
            margin-top: 30px;
            font-size: 20px;
        }

        h3 {
            color: #764ba2;
            margin-top: 20px;
            font-size: 16px;
        }

        h4 {
            color: #555;
            margin-top: 15px;
            font-size: 14px;
        }

        ul,
        ol {
            margin-left: 30px;
        }

        li {
            margin-bottom: 8px;
        }

        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 2px solid #e0e0e0;
            text-align: center;
            color: #666;
            font-size: 12px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>{{ $documento->nombre }}</h1>
        <p>{{ $documento->descripcion }}</p>
    </div>

    <div class="meta-info">
        <p><strong>Código:</strong> {{ $documento->codigo }}</p>
        <p><strong>Versión:</strong> {{ $documento->version }}</p>
        <p><strong>Categoría:</strong> {{ $documento->categoria }}</p>
        <p><strong>Generado:</strong> {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <h2>1. Objeto y campo de aplicación</h2>
    <p>Esta norma internacional especifica los requisitos para un sistema de gestión de
        {{ strtolower($documento->categoria) }} cuando una organización:</p>
    <ul>
        <li>Necesita demostrar su capacidad para proporcionar de forma coherente productos y servicios que satisfagan
            los requisitos del cliente.</li>
        <li>Aspira a aumentar la satisfacción del cliente a través de la aplicación eficaz del sistema.</li>
        <li>Incluye los procesos para la mejora continua del sistema.</li>
    </ul>

    <h2>2. Referencias normativas</h2>
    <p>Los documentos de referencia siguientes son indispensables para la aplicación de este documento. Para las
        referencias con fecha, sólo se aplica la edición citada.</p>

    <h2>3. Términos y definiciones</h2>
    <p>Para los fines de este documento, se aplican los términos y definiciones incluidos en las normativas
        internacionales relacionadas.</p>

    <h2>4. Contexto de la organización</h2>
    <h3>4.1 Comprensión de la organización y su contexto</h3>
    <p>La organización debe determinar las cuestiones externas e internas que son pertinentes para su propósito y
        dirección estratégica.</p>

    <h3>4.2 Comprensión de las necesidades y expectativas</h3>
    <p>La organización debe determinar:</p>
    <ol>
        <li>Las partes interesadas que son pertinentes al sistema de gestión</li>
        <li>Los requisitos pertinentes de estas partes interesadas</li>
        <li>Los requisitos legales y reglamentarios aplicables</li>
    </ol>

    <h2>5. Liderazgo</h2>
    <p>La alta dirección debe demostrar liderazgo y compromiso con respecto al sistema de gestión mediante:</p>
    <ul>
        <li>La asunción de responsabilidades sobre la eficacia del sistema</li>
        <li>El establecimiento de la política y los objetivos</li>
        <li>La integración de los requisitos en los procesos de negocio</li>
        <li>La promoción del uso del enfoque a procesos</li>
        <li>El aseguramiento de que los recursos necesarios estén disponibles</li>
    </ul>

    <h2>6. Planificación</h2>
    <h3>6.1 Acciones para abordar riesgos y oportunidades</h3>
    <p>Al planificar el sistema de gestión, la organización debe considerar las cuestiones referidas en el apartado 4.1
        y los requisitos referidos en el apartado 4.2.</p>

    <h2>7. Soporte</h2>
    <p>La organización debe determinar y proporcionar los recursos necesarios para el establecimiento, implementación,
        mantenimiento y mejora continua del sistema.</p>

    <h2>8. Operación</h2>
    <p>La organización debe planificar, implementar y controlar los procesos necesarios para cumplir los requisitos y
        llevar a cabo las acciones determinadas.</p>

    <h2>9. Evaluación del desempeño</h2>
    <p>La organización debe evaluar el desempeño y la eficacia del sistema de gestión mediante el seguimiento, la
        medición, el análisis y la evaluación.</p>

    <h2>10. Mejora</h2>
    <p>La organización debe determinar y seleccionar las oportunidades de mejora e implementar cualquier acción
        necesaria para cumplir los requisitos del cliente y aumentar su satisfacción.</p>

    <div class="footer">
        <p><strong>{{ $documento->codigo }}</strong> - Documento generado automáticamente</p>
        <p>Sistema de Gestión de Normas ISO | {{ now()->format('Y') }}</p>
    </div>
</body>

</html>
