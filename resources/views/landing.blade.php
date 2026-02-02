<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Normas ISO - Acceso Digital</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .header {
            background: rgba(255, 255, 255, 0.98);
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
        }

        .btn-secondary:hover {
            background: #667eea;
            color: white;
        }

        .hero {
            padding: 80px 20px;
            text-align: center;
            color: white;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        .hero p {
            font-size: 20px;
            margin-bottom: 40px;
            opacity: 0.95;
        }

        .benefits {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 60px;
        }

        .benefit-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 30px;
            border-radius: 15px;
            text-align: center;
            transition: transform 0.3s;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .benefit-card:hover {
            transform: translateY(-10px);
        }

        .benefit-icon {
            font-size: 50px;
            margin-bottom: 20px;
        }

        .benefit-card h3 {
            color: #333;
            margin-bottom: 10px;
            font-size: 20px;
        }

        .benefit-card p {
            color: #666;
            line-height: 1.6;
        }

        .catalog-preview {
            background: white;
            padding: 60px 20px;
            margin-top: 60px;
        }

        .catalog-preview h2 {
            text-align: center;
            color: #333;
            font-size: 36px;
            margin-bottom: 40px;
        }

        .doc-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        .doc-card {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 10px;
            border-left: 4px solid #667eea;
        }

        .doc-card h4 {
            color: #333;
            margin-bottom: 10px;
            font-size: 18px;
        }

        .doc-meta {
            display: flex;
            gap: 15px;
            margin: 15px 0;
            font-size: 14px;
            color: #666;
        }

        .doc-status {
            background: #ffeaa7;
            color: #d63031;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .footer {
            background: rgba(0, 0, 0, 0.2);
            color: white;
            padding: 30px 20px;
            text-align: center;
            margin-top: 60px;
        }

        .footer-links {
            display: flex;
            justify-content: center;
            gap: 30px;
            margin-bottom: 20px;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .footer-links a:hover {
            opacity: 0.8;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="container">
            <nav class="nav">
                <div class="logo">📄 NormasISO Digital</div>
                <div class="nav-buttons">
                    <a href="{{ route('login') }}" class="btn btn-secondary">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Registrarse</a>
                </div>
            </nav>
        </div>
    </div>

    <div class="hero">
        <div class="container">
            <h1>Acceso digital a normas ISO y estándares internacionales</h1>
            <p>Compra individual o por paquetes. Acceso seguro y documentos siempre actualizados.</p>
            <a href="{{ route('register') }}" class="btn btn-primary"
                style="font-size: 18px; padding: 15px 40px;">Comenzar ahora</a>

            <div class="benefits">
                <div class="benefit-card">
                    <div class="benefit-icon">🔒</div>
                    <h3>Acceso Seguro</h3>
                    <p>Tus documentos protegidos con la mejor tecnología de cifrado</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">📚</div>
                    <h3>Documentos Actualizados</h3>
                    <p>Siempre las últimas versiones de normas ISO y estándares</p>
                </div>
                <div class="benefit-card">
                    <div class="benefit-icon">💳</div>
                    <h3>Compra Individual</h3>
                    <p>Paga solo por lo que necesitas. Sin suscripciones obligatorias</p>
                </div>
            </div>
        </div>
    </div>

    <div class="catalog-preview">
        <div class="container">
            <h2>Catálogo de Documentos</h2>
            <div class="doc-grid">
                @php
                    $documentos = \App\Models\DocumentoNormativo::where('activo', true)->take(6)->get();
                @endphp

                @foreach ($documentos as $doc)
                    <div class="doc-card">
                        <h4>{{ $doc->nombre }}</h4>
                        <div class="doc-meta">
                            <span>📁 {{ $doc->categoria }}</span>
                            <span>📅 {{ $doc->version }}</span>
                        </div>
                        <div class="doc-status">
                            🔒 Acceso restringido
                        </div>
                    </div>
                @endforeach
            </div>
            <div style="text-align: center; margin-top: 40px;">
                <a href="{{ route('register') }}" class="btn btn-primary">Ver catálogo completo</a>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="footer-links">
            <a href="#">Términos y Condiciones</a>
            <a href="#">Política de Privacidad</a>
            <a href="#">Contacto</a>
        </div>
        <p>&copy; 2026 NormasISO Digital. Todos los derechos reservados.</p>
    </div>
</body>

</html>
