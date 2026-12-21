<?php

namespace App\Controllers;

use App\Libraries\WompiService;
use App\Models\ClientesModel;
use App\Models\ConfiguracionModel;
use App\Models\PaqueteModel;
use App\Models\ReservaTuristicaModel;
use App\Models\WompiModel;

class PagosWompi extends BaseController
{
    public function checkout(string $referencia)
    {
        $wompiModel = new WompiModel();
        $wompiService = new WompiService();
        $pago = $wompiModel->obtenerPorReferencia($referencia);

        if (!$pago) {
            return view('layout/wompi/confirmacion', [
                'ok' => false,
                'status' => 'NOT_FOUND',
                'titulo' => 'Enlace de pago no encontrado',
                'mensaje' => 'La referencia de pago solicitada no existe o ha expirado.',
                'logoUrl' => ConfiguracionModel::obtenerLogoUrl(),
            ]);
        }

        $cfg = $wompiModel->obtenerConfig(true);
        $reservaModel = new ReservaTuristicaModel();
        $clienteModel = new ClientesModel();
        $paqueteModel = new PaqueteModel();

        $reserva = $reservaModel->find((int) $pago['reserva_turistica_id']);
        $cliente = $reserva ? $clienteModel->find((int) $reserva['cliente_id']) : null;
        $paquete = $reserva ? $paqueteModel->find((int) $reserva['paquete_id']) : null;

        $firma = !empty($cfg['integrity_secret'])
            ? $wompiService->generarFirmaIntegridad(
                (string) $pago['referencia'],
                (int) $pago['monto_centavos'],
                (string) $pago['moneda'],
                (string) $cfg['integrity_secret']
            )
            : '';

        return view('layout/wompi/checkout', [
            'pago' => $pago,
            'reserva' => $reserva,
            'cliente' => $cliente,
            'paquete' => $paquete,
            'publicKey' => $cfg['public_key'] ?? '',
            'modo' => $cfg['modo'] ?? 'sandbox',
            'activo' => !empty($cfg['activo']),
            'firmaIntegridad' => $firma,
            'redirectUrl' => base_url('pagar/confirmacion'),
            'logoUrl' => ConfiguracionModel::obtenerLogoUrl(),
        ]);
    }

    public function confirmacion()
    {
        $txId = trim((string) $this->request->getGet('id'));
        $logoUrl = ConfiguracionModel::obtenerLogoUrl();

        if ($txId === '') {
            return view('layout/wompi/confirmacion', [
                'ok' => false,
                'status' => 'PENDING',
                'titulo' => 'Verificando pago',
                'mensaje' => 'No se recibió el identificador de transacción desde Wompi.',
                'logoUrl' => $logoUrl,
            ]);
        }

        $service = new WompiService();
        $consulta = $service->consultarTransaccion($txId);
        if (!$consulta['ok']) {
            return view('layout/wompi/confirmacion', [
                'ok' => false,
                'status' => 'ERROR',
                'titulo' => 'No pudimos verificar el pago en este momento',
                'mensaje' => $consulta['message'] . ' Si ya realizaste el pago, el sistema lo acreditará automáticamente vía Webhook.',
                'txId' => $txId,
                'logoUrl' => $logoUrl,
            ]);
        }

        $tx = $consulta['data'];
        $res = $service->procesarTransaccion($tx);
        $status = strtoupper((string) ($tx['status'] ?? 'PENDING'));
        $montoCop = isset($tx['amount_in_cents']) ? ((float) $tx['amount_in_cents'] / 100) : 0;

        $titulos = [
            'APPROVED' => '¡Pago aprobado con éxito!',
            'PENDING'  => 'Tu pago está en proceso de validación',
            'DECLINED' => 'Pago rechazado por la entidad',
            'VOIDED'   => 'Transacción anulada',
            'ERROR'    => 'Ocurrió un error en la transacción',
        ];
        $mensajes = [
            'APPROVED' => 'Tu depósito fue recibido y acreditado automáticamente a tu reserva en Brisa & Destino.',
            'PENDING'  => 'Estamos esperando la confirmación final de tu banco. En cuanto Wompi lo apruebe, se acreditará automáticamente.',
            'DECLINED' => 'La transacción fue rechazada. Puedes volver a intentarlo con otro medio de pago.',
            'VOIDED'   => 'La transacción fue anulada.',
            'ERROR'    => 'Ocurrió un inconveniente al procesar el pago.',
        ];

        return view('layout/wompi/confirmacion', [
            'ok' => ($status === 'APPROVED'),
            'status' => $status,
            'titulo' => $titulos[$status] ?? 'Resultado del pago',
            'mensaje' => $mensajes[$status] ?? '',
            'txId' => $txId,
            'referencia' => $tx['reference'] ?? '',
            'metodo' => $tx['payment_method_type'] ?? 'Wompi',
            'montoCop' => $montoCop,
            'reservaId' => $res['reserva_turistica_id'] ?? null,
            'logoUrl' => $logoUrl,
        ]);
    }

    /**
     * Webhook oficial de Wompi (POST /wompi/webhook)
     */
    public function webhook()
    {
        $raw = (string) $this->request->getBody();
        $payload = json_decode($raw, true);

        if (!is_array($payload)) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'message' => 'JSON inválido']);
        }

        $service = new WompiService();
        $headerChecksum = $this->request->getHeaderLine('X-Event-Checksum');
        if (!$service->validarFirmaWebhook($payload, $headerChecksum ?: null)) {
            log_message('error', 'Wompi webhook firma inválida.');
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'message' => 'Firma inválida']);
        }

        $event = (string) ($payload['event'] ?? '');
        $tx = $payload['data']['transaction'] ?? null;

        if ($event === 'transaction.updated' && is_array($tx)) {
            $res = $service->procesarTransaccion($tx);
            log_message('info', 'Wompi webhook procesado: ' . json_encode($res));
            return $this->response->setStatusCode(200)->setJSON(['ok' => true, 'result' => $res]);
        }

        return $this->response->setStatusCode(200)->setJSON(['ok' => true, 'ignored' => true]);
    }
}
