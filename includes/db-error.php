<?php

declare(strict_types=1);

/** @var string $mensajeError */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Error de conexión · BookManager</title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
            background: radial-gradient(circle at top left, #312e81, #0f172a 55%);
            color: #e2e8f0;
        }
        .card {
            width: 100%;
            max-width: 620px;
            background: rgba(15, 23, 42, .72);
            border: 1px solid rgba(148, 163, 184, .25);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 30px 60px rgba(2, 6, 23, .45);
            backdrop-filter: blur(10px);
        }
        .icon {
            width: 64px; height: 64px;
            display: grid; place-items: center;
            border-radius: 18px;
            background: rgba(239, 68, 68, .15);
            border: 1px solid rgba(239, 68, 68, .35);
            font-size: 30px;
            margin-bottom: 22px;
        }
        h1 { margin: 0 0 12px; font-size: 26px; letter-spacing: -.02em; }
        p { margin: 0 0 16px; line-height: 1.65; color: #cbd5e1; }
        code, .detalle {
            font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
            font-size: 13px;
        }
        .detalle {
            display: block;
            padding: 14px 16px;
            margin: 20px 0;
            border-radius: 12px;
            background: rgba(2, 6, 23, .7);
            border: 1px solid rgba(148, 163, 184, .2);
            color: #fca5a5;
            word-break: break-word;
        }
        ul { margin: 0 0 24px; padding-left: 20px; color: #cbd5e1; line-height: 1.9; }
        .acciones { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 11px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            border: 1px solid transparent;
            transition: transform .15s ease, background .15s ease;
        }
        .btn:hover { transform: translateY(-1px); }
        .btn-primary { background: #6366f1; color: #fff; }
        .btn-primary:hover { background: #4f46e5; }
        .btn-ghost { border-color: rgba(148, 163, 184, .35); color: #e2e8f0; }
        .btn-ghost:hover { background: rgba(148, 163, 184, .12); }
        .nota { margin-top: 26px; padding-top: 18px; border-top: 1px solid rgba(148, 163, 184, .2); font-size: 12.5px; color: #94a3b8; }
    </style>
</head>
<body>
    <main class="card">
        <div class="icon" aria-hidden="true">⚠️</div>
        <h1>No se pudo conectar con la base de datos</h1>
        <p>BookManager necesita una conexión activa a MySQL para funcionar.</p>

        <?php if (!empty($mensajeError)): ?>
            <code class="detalle"><?= e($mensajeError) ?></code>
        <?php endif; ?>

        <p>Revisa lo siguiente:</p>
        <ul>
            <li>Que el servicio de MySQL esté iniciado.</li>
            <li>Que la base de datos <strong>dblibreria</strong> exista y tenga las tablas importadas.</li>
            <li>Las credenciales de <code>config/database.php</code> (host, puerto, usuario y contraseña).</li>
        </ul>

        <div class="acciones">
            <a class="btn btn-primary" href="<?= e(url('index.php')) ?>">Reintentar</a>
        </div>

        <p class="nota">Consejo: en InfinityFree el host suele ser <code>sqlXXX.infinityfree.com</code> y el nombre de la base de datos incluye el prefijo <code>epiz_</code>.</p>
    </main>
</body>
</html>
