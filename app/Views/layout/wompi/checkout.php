<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pago en línea — Brisa &amp; Destino</title>
    <link href="<?= base_url('assets/img/favicon.ico') ?>" rel="icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #06283D 0%, #0B4F6C 52%, #0E7490 100%);
            display: flex;
            flex-direction: column;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .pay-wrap {
            flex: 1 0 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 28px 14px;
        }
        .pay-card {
            width: 100%;
            max-width: 560px;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(4, 24, 38, 0.38);
        }
        .pay-head {
            background: linear-gradient(135deg, #083344 0%, #0E7490 100%);
            color: #fff;
            padding: 26px 28px;
            text-align: center;
        }
        .pay-logo {
            background: #fff;
            border-radius: 12px;
            padding: 8px 16px;
            display: inline-block;
            margin-bottom: 12px;
        }
        .pay-logo img { max-height: 52px; max-width: 190px; object-fit: contain; display: block; }
        .pay-amount {
            font-size: 30px;
            font-weight: 800;
            color: #0B4F6C;
        }
        .pay-footer {
            background: rgba(6, 40, 61, 0.85);
            color: rgba(224, 242, 254, 0.85);
            font-size: 12.5px;
            padding: 12px 24px;
            text-align: center;
        }
        .pay-footer a { color: #7dd3fc; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
    <main class="pay-wrap">
        <div class="pay-card">
            <div class="pay-head">
                <div class="pay-logo">
                    <img src="<?= esc($logoUrl) ?>" alt="Brisa & Destino">
                </div>
                <h4 class="mb-1 fw-bold">Pago Seguro de Reserva</h4>
                <small class="text-white-50">
                    <?= $modo === 'sandbox' ? 'Ambiente de Pruebas Wompi (Sandbox)' : 'Pagos seguros procesados por Wompi' ?>
                </small>
            </div>
            <div class="p-4">
                <div class="text-center mb-4">
                    <div class="text-muted small text-uppercase fw-semibold">Valor a pagar</div>
                    <div class="pay-amount">$<?= number_format((float) $pago['monto_cop'], 0, ',', '.') ?> <span class="fs-6 text-muted">COP</span></div>
                </div>

                <div class="bg-light border rounded-3 p-3 mb-4 small">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Reserva #:</span>
                        <strong>#<?= (int) $pago['reserva_turistica_id'] ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Paquete turístico:</span>
                        <strong><?= esc($paquete['nombre_paquete'] ?? 'Paquete turístico') ?></strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Cliente:</span>
                        <strong><?= esc(trim(($cliente['nombre'] ?? '') . ' ' . ($cliente['apellidos'] ?? ''))) ?></strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Referencia:</span>
                        <code><?= esc($pago['referencia']) ?></code>
                    </div>
                </div>

                <?php if ($pago['estado'] === 'APPROVED'): ?>
                    <div class="alert alert-success text-center mb-3">
                        <i class="fas fa-check-circle fa-2x mb-2 d-block"></i>
                        <strong>¡Esta factura ya fue pagada y aprobada!</strong>
                        <?php if (!empty($pago['wompi_tx_id'])): ?>
                            <div class="small mt-1">Transacción Wompi: <code><?= esc($pago['wompi_tx_id']) ?></code></div>
                        <?php endif; ?>
                    </div>
                <?php elseif (!$activo || empty($publicKey) || empty($firmaIntegridad)): ?>
                    <div class="alert alert-warning text-center mb-3">
                        La pasarela de pagos Wompi aún no está configurada por el administrador.
                    </div>
                <?php else: ?>
                    <div class="text-center my-3">
                        <form>
                            <script
                                src="https://checkout.wompi.co/widget.js"
                                data-render="button"
                                data-public-key="<?= esc($publicKey) ?>"
                                data-currency="<?= esc($pago['moneda']) ?>"
                                data-amount-in-cents="<?= (int) $pago['monto_centavos'] ?>"
                                data-reference="<?= esc($pago['referencia']) ?>"
                                data-signature:integrity="<?= esc($firmaIntegridad) ?>"
                                data-redirect-url="<?= esc($redirectUrl) ?>"
                                <?php if (!empty($cliente['correo'])): ?>
                                data-customer-data:email="<?= esc($cliente['correo']) ?>"
                                <?php endif; ?>
                                <?php if (!empty($cliente['nombre'])): ?>
                                data-customer-data:full-name="<?= esc(trim(($cliente['nombre'] ?? '') . ' ' . ($cliente['apellidos'] ?? ''))) ?>"
                                <?php endif; ?>
                            ></script>
                        </form>
                    </div>
                    <p class="text-center text-muted small mb-0">
                        <i class="fas fa-shield-alt text-success me-1"></i>
                        Paga con PSE, Nequi, Bancolombia o Tarjeta de Crédito/Débito.
                    </p>
                <?php endif; ?>

                <div class="text-center mt-4">
                    <a href="<?= base_url() ?>" class="text-decoration-none small fw-semibold" style="color:#0E7490;">
                        <i class="fas fa-arrow-left me-1"></i> Volver a Brisa &amp; Destino
                    </a>
                </div>
            </div>
        </div>
    </main>

    <footer class="pay-footer">
        Copyright &copy; <?= date('Y') ?> Brisa &amp; Destino &bull;
        <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer">Developer Jojama — Visite mi página web</a>
    </footer>
</body>
</html>
