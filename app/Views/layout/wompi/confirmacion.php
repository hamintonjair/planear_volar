<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmación de Pago — Brisa &amp; Destino</title>
    <link href="<?= base_url('assets/img/favicon.ico') ?>" rel="icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #06283D 0%, #0B4F6C 52%, #0E7490 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 14px;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .conf-card {
            width: 100%;
            max-width: 520px;
            background: #fff;
            border-radius: 20px;
            padding: 36px 32px;
            text-align: center;
            box-shadow: 0 24px 60px rgba(4, 24, 38, 0.38);
        }
    </style>
</head>
<body>
    <div class="conf-card">
        <img src="<?= esc($logoUrl) ?>" alt="Brisa & Destino" style="max-height:56px;margin-bottom:18px;">
        <?php if (!empty($ok)): ?>
            <div class="text-success mb-2"><i class="fas fa-check-circle fa-4x"></i></div>
        <?php elseif (($status ?? '') === 'PENDING'): ?>
            <div class="text-warning mb-2"><i class="fas fa-clock fa-4x"></i></div>
        <?php else: ?>
            <div class="text-danger mb-2"><i class="fas fa-times-circle fa-4x"></i></div>
        <?php endif; ?>

        <h3 class="fw-bold mb-2" style="color:#083344;"><?= esc($titulo ?? 'Estado del pago') ?></h3>
        <p class="text-muted mb-4"><?= esc($mensaje ?? '') ?></p>

        <?php if (!empty($txId) || !empty($referencia)): ?>
            <div class="bg-light border rounded-3 p-3 text-start small mb-4">
                <?php if (!empty($referencia)): ?>
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Referencia:</span><code><?= esc($referencia) ?></code></div>
                <?php endif; ?>
                <?php if (!empty($txId)): ?>
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">ID Transacción Wompi:</span><code><?= esc($txId) ?></code></div>
                <?php endif; ?>
                <?php if (!empty($metodo)): ?>
                    <div class="d-flex justify-content-between mb-1"><span class="text-muted">Método de pago:</span><strong><?= esc($metodo) ?></strong></div>
                <?php endif; ?>
                <?php if (!empty($montoCop)): ?>
                    <div class="d-flex justify-content-between"><span class="text-muted">Valor depositado:</span><strong>$<?= number_format((float) $montoCop, 0, ',', '.') ?> COP</strong></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <a href="<?= base_url() ?>" class="btn btn-primary px-4" style="background:#0E7490;border-color:#0E7490;">
            Volver a Brisa &amp; Destino
        </a>
    </div>
</body>
</html>
