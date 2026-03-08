<?php
// Configuración de conexión a MySQL
$host     = getenv('DB_HOST') ?: 'db';
$dbname   = getenv('DB_NAME') ?: 'holamundo';
$user     = getenv('DB_USER') ?: 'appuser';
$password = getenv('DB_PASSWORD') ?: 'apppassword';

$connected = false;
$error     = '';
$mensaje   = '';

try {
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8";
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    // Crear tabla si no existe
    $pdo->exec("CREATE TABLE IF NOT EXISTS mensajes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        texto VARCHAR(255) NOT NULL,
        creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");

    // Insertar mensaje de ejemplo si la tabla está vacía
    $count = $pdo->query("SELECT COUNT(*) FROM mensajes")->fetchColumn();
    if ($count == 0) {
        $pdo->exec("INSERT INTO mensajes (texto) VALUES ('¡Hola Mundo desde MySQL!')");
    }

    // Obtener el mensaje
    $stmt    = $pdo->query("SELECT texto, creado_en FROM mensajes ORDER BY id DESC LIMIT 1");
    $row     = $stmt->fetch(PDO::FETCH_ASSOC);
    $mensaje = $row['texto'];
    $fecha   = $row['creado_en'];

    $connected = true;
} catch (PDOException $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hola Mundo - PHP + MySQL + Docker</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }

        .container {
            text-align: center;
            padding: 3rem;
            max-width: 700px;
            width: 90%;
        }

        .card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.4);
        }

        .emoji { font-size: 4rem; margin-bottom: 1rem; }

        h1 {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(90deg, #e94560, #0f3460, #53d8fb);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 0.5rem;
        }

        .subtitle {
            color: rgba(255,255,255,0.6);
            font-size: 1rem;
            margin-bottom: 2rem;
        }

        .db-message {
            background: rgba(83, 216, 251, 0.1);
            border: 1px solid rgba(83, 216, 251, 0.3);
            border-radius: 12px;
            padding: 1.2rem 1.5rem;
            margin: 1.5rem 0;
            font-size: 1.2rem;
            color: #53d8fb;
            font-weight: 600;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1.2rem;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .status.ok {
            background: rgba(52, 211, 153, 0.15);
            border: 1px solid rgba(52, 211, 153, 0.4);
            color: #34d399;
        }

        .status.error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.4);
            color: #f87171;
        }

        .dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: currentColor;
            animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.3; }
        }

        .tech-stack {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
            margin-top: 2rem;
        }

        .badge {
            padding: 0.4rem 1rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        .badge.php   { background: #7b68ee33; border: 1px solid #7b68ee; color: #a78bfa; }
        .badge.mysql { background: #f0932b33; border: 1px solid #f0932b; color: #fbbf24; }
        .badge.docker{ background: #2496ed33; border: 1px solid #2496ed; color: #60a5fa; }

        .error-box {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.3);
            border-radius: 12px;
            padding: 1rem;
            font-size: 0.85rem;
            color: #f87171;
            margin-top: 1rem;
            text-align: left;
            word-break: break-all;
        }

        .timestamp {
            color: rgba(255,255,255,0.4);
            font-size: 0.8rem;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="emoji">🐳</div>
        <h1>¡Hola Mundo!</h1>
        <p class="subtitle">PHP + MySQL + Docker Compose</p>

        <?php if ($connected): ?>
            <div class="status ok">
                <span class="dot"></span>
                Conectado a MySQL
            </div>
            <div class="db-message">
                💬 <?= htmlspecialchars($mensaje) ?>
                <div class="timestamp">📅 <?= htmlspecialchars($fecha) ?></div>
            </div>
        <?php else: ?>
            <div class="status error">
                <span class="dot"></span>
                Error de conexión
            </div>
            <div class="error-box">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <div class="tech-stack">
            <span class="badge php">PHP 8.2</span>
            <span class="badge mysql">MySQL 8.0</span>
            <span class="badge docker">Docker</span>
        </div>
    </div>
</div>
</body>
</html>
