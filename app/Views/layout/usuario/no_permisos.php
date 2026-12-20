<?php
if (!session()->get('activo')) {
    $loginUrl = base_url('login');
    if (!headers_sent()) {
        header('Location: ' . $loginUrl);
        exit;
    }
    echo '<script>window.location.replace(' . json_encode($loginUrl) . ');</script>';
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Denegado — Brisa &amp; Destino</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            color: #0f172a;
        }
        .container {
            text-align: center;
            background-color: #ffffff;
            padding: 36px 40px;
            border-radius: 16px;
            box-shadow: 0 14px 36px rgba(11, 79, 108, 0.14);
            max-width: 440px;
            width: 92%;
        }
        h1 {
            color: #dc2626;
            margin: 0 0 12px;
            font-size: 26px;
        }
        p {
            color: #475569;
            margin: 0 0 26px;
            font-size: 15px;
        }
        .actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn {
            padding: 10px 20px;
            font-size: 14.5px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            background-color: #0E7490;
            color: #ffffff;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.2s;
        }
        .btn:hover {
            background-color: #0B4F6C;
        }
        .btn-outline {
            background-color: #f1f5f9;
            color: #0B4F6C;
        }
        .btn-outline:hover {
            background-color: #e2e8f0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Acceso Denegado</h1>
        <p>No tienes permisos para acceder a esta sección.</p>
        <div class="actions">
            <button onclick="window.history.back();" class="btn btn-outline">Volver Atrás</button>
            <a href="<?php echo base_url('dashboard'); ?>" class="btn">Ir al Dashboard</a>
        </div>
    </div>
</body>
</html>
