<?php

namespace App\Libraries;

use App\Models\WompiModel;
use App\Models\ReservaTuristicaModel;
use App\Models\ClientesModel;
use App\Models\PaqueteModel;
use App\Models\GuiaModel;
use App\Models\ConfiguracionModel;
use Dompdf\Dompdf;

class WompiService
{
    protected WompiModel $wompiModel;

    public function __construct()
    {
        $this->wompiModel = new WompiModel();
    }

    public function obtenerBaseApi(string $modo): string
    {
        return $modo === 'production'
            ? 'https://production.wompi.co/v1'
            : 'https://sandbox.wompi.co/v1';
    }

    /**
     * Firma oficial de integridad Wompi: SHA256(referencia + monto_centavos + moneda + secreto_integridad)
     */
    public function generarFirmaIntegridad(string $referencia, int $montoCentavos, string $moneda, string $integritySecret): string
    {
        return hash('sha256', $referencia . $montoCentavos . $moneda . $integritySecret);
    }

    /**
     * Consulta una transacción en la API de Wompi por su transaction ID.
     */
    public function consultarTransaccion(string $transactionId): array
    {
        $cfg = $this->wompiModel->obtenerConfig(true);
        $url = $this->obtenerBaseApi($cfg['modo']) . '/transactions/' . urlencode($transactionId);

        $ch = curl_init($url);
        $headers = ['Accept: application/json'];
        if (!empty($cfg['private_key'])) {
            $headers[] = 'Authorization: Bearer ' . $cfg['private_key'];
        }
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
            CURLOPT_HTTPHEADER => $headers,
        ]);
        $resp = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($err) {
            return ['ok' => false, 'message' => 'Error de conexión con Wompi: ' . $err];
        }
        $json = json_decode((string) $resp, true);
        if ($code >= 200 && $code < 300 && !empty($json['data'])) {
            return ['ok' => true, 'data' => $json['data']];
        }
        return ['ok' => false, 'message' => 'No se pudo consultar la transacción en Wompi (HTTP ' . $code . ').'];
    }

    /**
     * Valida la firma de un Webhook de Wompi usando el Secreto de Eventos.
     */
    public function validarFirmaWebhook(array $payload, ?string $headerChecksum = null): bool
    {
        $cfg = $this->wompiModel->obtenerConfig(true);
        $secret = trim((string) ($cfg['events_secret'] ?? ''));
        if ($secret === '') {
            return true; // Si aún no se configuró secreto de eventos, aceptar en modo demo
        }

        $props = $payload['signature']['properties'] ?? [];
        $checksum = $headerChecksum ?: ($payload['signature']['checksum'] ?? '');
        $timestamp = $payload['timestamp'] ?? '';
        if (empty($props) || $checksum === '' || $timestamp === '') {
            return false;
        }

        $concat = '';
        foreach ($props as $propPath) {
            $parts = explode('.', $propPath);
            $val = $payload['data'] ?? [];
            foreach ($parts as $p) {
                if (is_array($val) && array_key_exists($p, $val)) {
                    $val = $val[$p];
                } else {
                    $val = '';
                    break;
                }
            }
            $concat .= (string) $val;
        }
        $concat .= (string) $timestamp . $secret;
        $expected = hash('sha256', $concat);
        return hash_equals(strtolower($expected), strtolower((string) $checksum));
    }

    /**
     * Sincroniza el resultado de una transacción de Wompi con `pagos_wompi` y `reservas_turistica`.
     */
    public function procesarTransaccion(array $tx): array
    {
        $referencia = trim((string) ($tx['reference'] ?? ''));
        $status = strtoupper(trim((string) ($tx['status'] ?? 'PENDING')));
        $txId = trim((string) ($tx['id'] ?? ''));
        $metodo = trim((string) ($tx['payment_method_type'] ?? 'WOMPI'));
        $amountCents = (int) ($tx['amount_in_cents'] ?? 0);

        if ($referencia === '') {
            return ['ok' => false, 'message' => 'Referencia vacía en transacción Wompi.'];
        }

        $pago = $this->wompiModel->obtenerPorReferencia($referencia);
        if (!$pago) {
            return ['ok' => false, 'message' => 'No existe un registro de pago para la referencia ' . $referencia];
        }

        $updateData = [
            'estado' => $status,
            'wompi_tx_id' => $txId ?: ($pago['wompi_tx_id'] ?? null),
            'metodo_pago' => $metodo,
            'respuesta_raw' => json_encode($tx, JSON_UNESCAPED_UNICODE),
        ];

        if ($status === 'APPROVED') {
            $updateData['pagado_en'] = date('Y-m-d H:i:s');
        }

        $this->wompiModel->actualizarPago((int) $pago['id'], $updateData);

        // Acreditar al abono de la reserva turística UNA SOLA VEZ si fue aprobado
        if ($status === 'APPROVED' && empty($pago['aplicado_a_reserva'])) {
            $reservaModel = new ReservaTuristicaModel();
            $reserva = $reservaModel->find((int) $pago['reserva_turistica_id']);
            if ($reserva) {
                $montoAcreditar = $amountCents > 0 ? ($amountCents / 100) : (float) $pago['monto_cop'];
                $nuevoAbono = min((float) $reserva['costo'], (float) $reserva['abono'] + $montoAcreditar);
                $reservaModel->update((int) $reserva['id'], [
                    'abono' => $nuevoAbono,
                    'estado' => 'Reservado',
                ]);
                $this->wompiModel->actualizarPago((int) $pago['id'], ['aplicado_a_reserva' => 1]);

                // Registrar en el historial de pagos de la reserva
                $saldoRestante = max(0, (float) $reserva['costo'] - $nuevoAbono);
                $tipoHist = ($saldoRestante <= 0) ? ((float) $reserva['abono'] > 0 ? 'saldo' : 'contado') : 'abono';
                $this->wompiModel->registrarPagoHistorial(
                    (int) $reserva['id'],
                    $montoAcreditar,
                    $tipoHist,
                    'Wompi (' . $metodo . ')',
                    $referencia,
                    'Tx Wompi: ' . $txId
                );

                // Enviar correo oficial de confirmación de pago + Factura PDF adjunta desde Brisa & Destino
                $correoDestino = trim((string) ($pago['correo_cliente'] ?? ''));
                if ($correoDestino !== '') {
                    try {
                        $htmlConf = '<p>¡Hemos recibido tu pago correctamente en <strong>Brisa &amp; Destino</strong>!</p>'
                            . '<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:14px 18px;margin:16px 0;">'
                            . '<div><strong>Reserva #:</strong> ' . (int) $reserva['id'] . '</div>'
                            . '<div><strong>Referencia:</strong> <code>' . htmlspecialchars($referencia, ENT_QUOTES, 'UTF-8') . '</code></div>'
                            . '<div><strong>ID Transacción Wompi:</strong> <code>' . htmlspecialchars($txId, ENT_QUOTES, 'UTF-8') . '</code></div>'
                            . '<div><strong>Método de pago:</strong> ' . htmlspecialchars($metodo, ENT_QUOTES, 'UTF-8') . '</div>'
                            . '<div><strong>Valor depositado:</strong> <strong style="color:#15803d;">$' . number_format($montoAcreditar, 0, ',', '.') . ' COP</strong></div>'
                            . '<div><strong>Total abonado:</strong> $' . number_format($nuevoAbono, 0, ',', '.') . ' COP</div>'
                            . '<div><strong>Saldo pendiente:</strong> ' . ($saldoRestante > 0 ? '$' . number_format($saldoRestante, 0, ',', '.') . ' COP' : '<strong style="color:#15803d;">Pagado 100%</strong>') . '</div>'
                            . '</div>'
                            . '<p>Adjunto encontrarás tu <strong>Factura PDF actualizada</strong> con el detalle de este pago.</p>'
                            . '<p>Gracias por confiar en <strong>Brisa &amp; Destino</strong>.</p>';

                        $attachments = [];
                        $pdfBytes = $this->generarPdfFacturaBytes((int) $reserva['id']);
                        if ($pdfBytes !== null) {
                            $attachments[] = [
                                'name' => 'factura_reserva_' . (int) $reserva['id'] . '.pdf',
                                'content' => $pdfBytes,
                                'mime' => 'application/pdf',
                            ];
                        }

                        $notif = new NotificacionService();
                        $notif->enviarCorreo($correoDestino, 'Confirmación de pago y Factura — Reserva #' . (int) $reserva['id'] . ' | Brisa & Destino', $htmlConf, null, true, $attachments);
                    } catch (\Throwable $e) {
                        log_message('error', 'Error enviando correo de confirmación Wompi: ' . $e->getMessage());
                    }
                }
            }
        }

        return [
            'ok' => true,
            'status' => $status,
            'referencia' => $referencia,
            'wompi_tx_id' => $txId,
            'reserva_turistica_id' => (int) $pago['reserva_turistica_id'],
        ];
    }

    /**
     * Genera los bytes de la factura PDF actualizada para adjuntar en correos automáticos.
     */
    public function generarPdfFacturaBytes(int $reservaId): ?string
    {
        try {
            $reservaModel = new ReservaTuristicaModel();
            $reserva = $reservaModel->find($reservaId);
            if (!$reserva) {
                return null;
            }
            $empresaModel = new ConfiguracionModel();
            $clienteModel = new ClientesModel();
            $paqueteModel = new PaqueteModel();
            $guiaModel = new GuiaModel();

            $reserva['empresa'] = $empresaModel->find();
            $reserva['cliente'] = $clienteModel->find($reserva['cliente_id']);
            $reserva['paquete'] = $paqueteModel->find($reserva['paquete_id']);
            $reserva['state'] = $reserva['estado'];
            $reserva['pago_wompi'] = $this->wompiModel->obtenerUltimoPagoReserva($reservaId);
            $reserva['historial_pagos'] = $this->wompiModel->listarHistorialPagosReserva($reservaId);

            if (!empty($reserva['guia_id'])) {
                $reserva['guia'] = $guiaModel->find($reserva['guia_id']);
            } else {
                $reserva['guia_nombre'] = 'Sin Guía';
            }

            $html = view('layout/reservas/reservar/factura', ['reserva' => $reserva]);
            $dompdf = new Dompdf();
            $options = $dompdf->getOptions();
            $options->set('isRemoteEnabled', true);
            $dompdf->setOptions($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            return $dompdf->output();
        } catch (\Throwable $e) {
            log_message('error', 'Error generando PDF factura en WompiService: ' . $e->getMessage());
            return null;
        }
    }
}
