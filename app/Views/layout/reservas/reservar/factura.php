<?php
$emp = $reserva['empresa'][0] ?? [];
$cli = $reserva['cliente'] ?? [];
$paq = $reserva['paquete'] ?? [];
$pagoW = $reserva['pago_wompi'] ?? null;
$costo = (float) ($reserva['costo'] ?? 0);
$abono = (float) ($reserva['abono'] ?? 0);
$saldo = max(0, $costo - $abono);
$estadoReserva = strtoupper((string) ($reserva['state'] ?? 'RESERVADO'));
$pagadoTotal = ($saldo <= 0 && $costo > 0);
$guiaNombre = !empty($reserva['guia']['nombre']) ? $reserva['guia']['nombre'] : ($reserva['guia_nombre'] ?? 'Sin Guía');

// Logo embebido en Base64 para que Dompdf siempre lo renderice sin depender de red
$logoSrc = '';
if (!empty($emp['logo']) && strpos((string) $emp['logo'], 'data:image/') === 0) {
    $logoSrc = (string) $emp['logo'];
} else {
    $localLogo = FCPATH . 'assets/img/logo.png';
    if (file_exists($localLogo)) {
        $logoSrc = 'data:image/png;base64,' . base64_encode((string) file_get_contents($localLogo));
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura de Reserva #<?= (int) $reserva['id']; ?></title>
    <style>
        @page { margin: 22px 26px; }
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #1e293b;
            margin: 0;
            padding: 0;
        }
        .header-bar {
            background-color: #0B4F6C;
            color: #ffffff;
            padding: 18px 22px;
            border-radius: 8px;
            margin-bottom: 18px;
        }
        .header-table { width: 100%; border-collapse: collapse; }
        .header-table td { vertical-align: middle; }
        .logo-box {
            background: #ffffff;
            padding: 6px 12px;
            border-radius: 8px;
            display: inline-block;
        }
        .logo-box img { max-height: 52px; max-width: 190px; }
        .doc-title { font-size: 18px; font-weight: bold; letter-spacing: 0.4px; margin: 0 0 4px 0; }
        .doc-meta { font-size: 11px; color: #bae6fd; margin: 0; }
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 6px;
        }
        .badge-paid { background: #16a34a; color: #ffffff; }
        .badge-pending { background: #f59e0b; color: #ffffff; }
        .badge-cancelled { background: #dc2626; color: #ffffff; }
        .info-grid { width: 100%; border-collapse: separate; border-spacing: 10px 0; margin: 0 -10px 18px -10px; }
        .info-card {
            width: 50%;
            vertical-align: top;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            padding: 12px 14px;
        }
        .info-card h4 {
            margin: 0 0 8px 0;
            font-size: 12px;
            color: #0B4F6C;
            text-transform: uppercase;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 5px;
        }
        .info-card p { margin: 3px 0; font-size: 11.5px; line-height: 1.45; }
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .items-table th {
            background-color: #0E7490;
            color: #ffffff;
            text-align: left;
            padding: 9px 12px;
            font-size: 11.5px;
            text-transform: uppercase;
        }
        .items-table td {
            padding: 9px 12px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 11.5px;
        }
        .items-table tr:nth-child(even) td { background-color: #f8fafc; }
        .text-right { text-align: right; }
        .wompi-box {
            background: #f0fdf4;
            border: 1px solid #86efac;
            border-radius: 8px;
            padding: 11px 14px;
            margin-bottom: 18px;
            font-size: 11.5px;
        }
        .wompi-box strong { color: #15803d; }
        .totals-wrap { width: 100%; border-collapse: collapse; }
        .totals-box {
            width: 280px;
            border-collapse: collapse;
            margin-left: auto;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
        }
        .totals-box td {
            padding: 8px 12px;
            font-size: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .totals-box tr.grand td {
            background: #0B4F6C;
            color: #ffffff;
            font-weight: bold;
            font-size: 13px;
            border-bottom: none;
        }
        .footer-note {
            margin-top: 28px;
            padding-top: 10px;
            border-top: 1px solid #e2e8f0;
            text-align: center;
            font-size: 10.5px;
            color: #64748b;
        }
    </style>
</head>
<body>
    <div class="header-bar">
        <table class="header-table">
            <tr>
                <td style="width:55%;">
                    <?php if ($logoSrc !== ''): ?>
                        <div class="logo-box"><img src="<?= $logoSrc; ?>" alt="Logo"></div>
                    <?php else: ?>
                        <div class="doc-title"><?= htmlspecialchars((string) ($emp['nombre_empresa'] ?? 'Brisa & Destino'), ENT_QUOTES, 'UTF-8'); ?></div>
                    <?php endif; ?>
                </td>
                <td style="width:45%; text-align:right;">
                    <div class="doc-title">FACTURA DE RESERVA #<?= (int) $reserva['id']; ?></div>
                    <p class="doc-meta">Fecha de emisión: <?= date('Y-m-d'); ?></p>
                    <p class="doc-meta">Fecha de reserva: <?= htmlspecialchars((string) ($reserva['fecha_reserva'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                    <?php if ($estadoReserva === 'ANULADA'): ?>
                        <span class="badge badge-cancelled">ANULADA</span>
                    <?php elseif ($pagadoTotal): ?>
                        <span class="badge badge-paid">PAGADO 100%</span>
                    <?php else: ?>
                        <span class="badge badge-pending">SALDO PENDIENTE</span>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
    </div>

    <table class="info-grid">
        <tr>
            <td class="info-card">
                <h4>Datos de la Agencia</h4>
                <p><strong>Empresa:</strong> <?= htmlspecialchars((string) ($emp['nombre_empresa'] ?? 'Brisa & Destino'), ENT_QUOTES, 'UTF-8'); ?></p>
                <?php if (!empty($emp['nit'])): ?>
                    <p><strong>NIT:</strong> <?= htmlspecialchars((string) $emp['nit'], ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>
                <p><strong>Ciudad:</strong> <?= htmlspecialchars((string) ($emp['ciudad'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Dirección:</strong> <?= htmlspecialchars((string) ($emp['direccion'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Teléfono:</strong> <?= htmlspecialchars((string) ($emp['telefono'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Correo:</strong> <?= htmlspecialchars((string) ($emp['correo'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
            </td>
            <td class="info-card">
                <h4>Datos del Cliente</h4>
                <p><strong>Nombre:</strong> <?= htmlspecialchars(trim(($cli['nombre'] ?? '') . ' ' . ($cli['apellidos'] ?? '')), ENT_QUOTES, 'UTF-8'); ?></p>
                <?php if (!empty($cli['cedula'])): ?>
                    <p><strong>Cédula / Doc:</strong> <?= htmlspecialchars((string) $cli['cedula'], ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>
                <p><strong>Teléfono:</strong> <?= htmlspecialchars((string) ($cli['telefono'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Correo:</strong> <?= htmlspecialchars((string) ($cli['correo'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Dirección:</strong> <?= htmlspecialchars((string) ($cli['direccion'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></p>
                <p><strong>Estado Reserva:</strong> <strong><?= htmlspecialchars($estadoReserva, ENT_QUOTES, 'UTF-8'); ?></strong></p>
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>Concepto / Servicio</th>
                <th>Detalles</th>
                <th class="text-right">Valor (COP)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Paquete Turístico</strong></td>
                <td>
                    <?= htmlspecialchars((string) ($paq['nombre_paquete'] ?? 'Paquete turístico'), ENT_QUOTES, 'UTF-8'); ?>
                    <?php if (!empty($paq['tiempo_estadia']) || !empty($paq['cant_personas'])): ?>
                        <br><span style="color:#64748b;font-size:10.5px;">
                            <?= htmlspecialchars((string) ($paq['tiempo_estadia'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                            <?= (!empty($paq['tiempo_estadia']) && !empty($paq['cant_personas'])) ? ' &bull; ' : ''; ?>
                            <?= htmlspecialchars((string) ($paq['cant_personas'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                    <?php endif; ?>
                </td>
                <td class="text-right"><strong>$<?= number_format($costo, 0, ',', '.'); ?></strong></td>
            </tr>
            <tr>
                <td><strong>Guía Asignado</strong></td>
                <td><?= htmlspecialchars((string) $guiaNombre, ENT_QUOTES, 'UTF-8'); ?></td>
                <td class="text-right">Incluido</td>
            </tr>
        </tbody>
    </table>

    <?php $historialPagos = $reserva['historial_pagos'] ?? []; ?>
    <?php if (!empty($historialPagos)): ?>
        <div style="margin-bottom:16px;">
            <div style="font-size:12px;font-weight:bold;color:#0B4F6C;text-transform:uppercase;margin-bottom:6px;">
                Historial de Pagos y Abonos Realizados
            </div>
            <table class="items-table" style="margin-bottom:0;">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Concepto</th>
                        <th>Medio / Canal</th>
                        <th>Referencia</th>
                        <th class="text-right">Monto (COP)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($historialPagos as $hp): ?>
                        <tr>
                            <td><?= htmlspecialchars((string) substr((string) ($hp['created_at'] ?? ''), 0, 16), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td style="text-transform:capitalize;"><?= htmlspecialchars((string) ($hp['tipo'] ?? 'abono'), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?= htmlspecialchars((string) ($hp['canal'] ?? 'Presencial'), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td style="font-size:10.5px;"><?= htmlspecialchars((string) ($hp['referencia'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></td>
                            <td class="text-right"><strong>$<?= number_format((float) ($hp['monto'] ?? 0), 0, ',', '.'); ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php elseif ($pagoW && strtoupper((string) ($pagoW['estado'] ?? '')) === 'APPROVED'): ?>
        <div class="wompi-box">
            <strong>&#10004; Pago en línea verificado vía Wompi</strong><br>
            Referencia: <strong><?= htmlspecialchars((string) ($pagoW['referencia'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></strong>
            &nbsp;&bull;&nbsp; ID Transacción: <strong><?= htmlspecialchars((string) ($pagoW['wompi_tx_id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></strong>
            &nbsp;&bull;&nbsp; Método: <strong><?= htmlspecialchars((string) ($pagoW['metodo_pago'] ?? 'Wompi'), ENT_QUOTES, 'UTF-8'); ?></strong>
            <?php if (!empty($pagoW['pagado_en'])): ?>
                &nbsp;&bull;&nbsp; Fecha: <?= htmlspecialchars((string) $pagoW['pagado_en'], ENT_QUOTES, 'UTF-8'); ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <table class="totals-wrap">
        <tr>
            <td></td>
            <td style="width:290px;">
                <table class="totals-box">
                    <tr>
                        <td>Valor Total del Paquete</td>
                        <td class="text-right"><strong>$<?= number_format($costo, 0, ',', '.'); ?> COP</strong></td>
                    </tr>
                    <tr>
                        <td>Valor Pagado / Abonado</td>
                        <td class="text-right" style="color:#15803d;"><strong>$<?= number_format($abono, 0, ',', '.'); ?> COP</strong></td>
                    </tr>
                    <tr class="grand">
                        <td><?= $pagadoTotal ? 'ESTADO DE CUENTA' : 'SALDO PENDIENTE'; ?></td>
                        <td class="text-right"><?= $pagadoTotal ? 'PAGADO 100%' : ('$' . number_format($saldo, 0, ',', '.') . ' COP'); ?></td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="footer-note">
        Gracias por viajar con <strong><?= htmlspecialchars((string) ($emp['nombre_empresa'] ?? 'Brisa & Destino'), ENT_QUOTES, 'UTF-8'); ?></strong>.<br>
        Este comprobante certifica el registro y estado de pago de su reserva turística.
    </div>
</body>
</html>
