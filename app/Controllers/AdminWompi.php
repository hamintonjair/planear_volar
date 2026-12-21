<?php

namespace App\Controllers;

use App\Libraries\NotificacionService;
use App\Libraries\WompiService;
use App\Models\ClientesModel;
use App\Models\DetallespermisosModel;
use App\Models\PaqueteModel;
use App\Models\ReservaTuristicaModel;
use App\Models\WompiModel;

class AdminWompi extends BaseController
{
    protected WompiModel $wompiModel;
    protected DetallespermisosModel $permisos;

    public function __construct()
    {
        $this->wompiModel = new WompiModel();
        $this->permisos = new DetallespermisosModel();
    }

    private function tienePermiso(): bool
    {
        $session = session();
        if (!$session->get('activo')) {
            return false;
        }
        if (strtolower((string) $session->get('rol')) === 'administrador') {
            return true;
        }
        $userId = $session->get('idUsuario');
        $perms = $this->permisos->where('id_usuarios', $userId)->findAll();
        $ids = array_column($perms, 'id_permisos');
        return in_array(3, $ids) || in_array(5, $ids);
    }

    public function index()
    {
        if (!session()->get('activo')) {
            return redirect()->to(base_url('login'));
        }
        if (!$this->tienePermiso()) {
            echo view('layout/usuario/no_permisos');
            return;
        }

        echo view('layout/admin/head');
        echo view('layout/admin/nabvar');
        echo view('layout/admin/aside');
        echo view('layout/wompi/configuracion_wompi');
        echo view('layout/admin/footer');
    }

    public function obtener()
    {
        if (!$this->tienePermiso()) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        }
        $cfg = $this->wompiModel->obtenerConfig(false);
        return $this->response->setJSON(['ok' => true, 'data' => $cfg]);
    }

    public function guardar()
    {
        if (!$this->tienePermiso()) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        }

        $publicKey = trim((string) $this->request->getPost('public_key'));
        $privateKey = trim((string) $this->request->getPost('private_key'));
        $eventsSecret = trim((string) $this->request->getPost('events_secret'));
        $integritySecret = trim((string) $this->request->getPost('integrity_secret'));

        if ($integritySecret !== '' && preg_match('/^(test|prod)_events_/i', $integritySecret)) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Pegaste el Secreto de Eventos en el campo de Integridad. El Secreto de Integridad debe empezar por test_integrity_ o prod_integrity_.',
            ]);
        }
        if ($eventsSecret !== '' && preg_match('/^(test|prod)_integrity_/i', $eventsSecret)) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Pegaste el Secreto de Integridad en el campo de Eventos. El Secreto de Eventos debe empezar por test_events_ o prod_events_.',
            ]);
        }

        $ok = $this->wompiModel->guardarConfig([
            'modo' => $this->request->getPost('modo'),
            'public_key' => $publicKey,
            'private_key' => $privateKey,
            'events_secret' => $eventsSecret,
            'integrity_secret' => $integritySecret,
            'activo' => $this->request->getPost('activo') ? 1 : 0,
        ]);

        return $this->response->setJSON([
            'ok' => $ok,
            'message' => $ok ? 'Claves de Wompi guardadas y cifradas correctamente.' : 'No se pudo guardar la configuración de Wompi.',
        ]);
    }

    /**
     * Genera un enlace de pago Wompi para una reserva turística y lo envía al correo del cliente.
     */
    public function enviarEnlacePago()
    {
        if (!$this->tienePermiso()) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        }

        $reservaId = (int) $this->request->getPost('reserva_id');
        $montoSolicitado = (float) $this->request->getPost('monto');
        $enviarEmail = $this->request->getPost('enviar_correo') !== '0';

        $cfg = $this->wompiModel->obtenerConfig(true);
        if (empty($cfg['activo']) || empty($cfg['public_key']) || empty($cfg['integrity_secret'])) {
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'Primero configura y activa tu pasarela Wompi (Llave Pública y Secreto de Integridad) en Administración > Pasarela Wompi.',
            ]);
        }

        $reservaModel = new ReservaTuristicaModel();
        $clienteModel = new ClientesModel();
        $paqueteModel = new PaqueteModel();

        $reserva = $reservaModel->find($reservaId);
        if (!$reserva) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Reserva no encontrada.']);
        }

        $saldoPendiente = max(0, (float) $reserva['costo'] - (float) $reserva['abono']);
        $montoCobrar = $montoSolicitado > 0 ? min($montoSolicitado, max($saldoPendiente, (float) $reserva['costo'])) : ($saldoPendiente > 0 ? $saldoPendiente : (float) $reserva['costo']);

        if ($montoCobrar <= 0) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Esta reserva ya se encuentra pagada en su totalidad.']);
        }

        $cliente = $clienteModel->find($reserva['cliente_id']);
        $paquete = $paqueteModel->find($reserva['paquete_id']);
        $correoCliente = trim((string) ($cliente['correo'] ?? ''));
        $nombreCliente = trim(($cliente['nombre'] ?? '') . ' ' . ($cliente['apellidos'] ?? ''));
        $nombrePaquete = (string) ($paquete['nombre_paquete'] ?? ('Reserva #' . $reservaId));

        $intento = $this->wompiModel->crearIntentoPago($reservaId, $montoCobrar, $correoCliente);
        $linkPago = base_url('pagar/' . $intento['referencia']);

        $emailSent = false;
        $emailMsg = '';
        if ($enviarEmail && $correoCliente !== '') {
            $montoFmt = '$' . number_format($montoCobrar, 0, ',', '.') . ' COP';
            $totalFmt = '$' . number_format((float) $reserva['costo'], 0, ',', '.') . ' COP';
            $html = '<p>Hola <strong>' . htmlspecialchars($nombreCliente ?: 'Cliente', ENT_QUOTES, 'UTF-8') . '</strong>,</p>'
                . '<p>Tu factura de reserva en <strong>Brisa &amp; Destino</strong> está lista para pago en línea de forma segura con <strong>Wompi</strong> (PSE, Nequi, Bancolombia o Tarjeta):</p>'
                . '<div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;padding:14px 18px;margin:16px 0;">'
                . '<div><strong>Reserva #:</strong> ' . $reservaId . '</div>'
                . '<div><strong>Paquete turístico:</strong> ' . htmlspecialchars($nombrePaquete, ENT_QUOTES, 'UTF-8') . '</div>'
                . '<div><strong>Valor total del paquete:</strong> ' . $totalFmt . '</div>'
                . '<div><strong>Valor a pagar ahora:</strong> <span style="color:#0B4F6C;font-size:17px;font-weight:700;">' . $montoFmt . '</span></div>'
                . '<div><strong>Referencia:</strong> <code>' . htmlspecialchars($intento['referencia'], ENT_QUOTES, 'UTF-8') . '</code></div>'
                . '</div>'
                . '<p style="text-align:center;margin:22px 0;">'
                . '<a href="' . htmlspecialchars($linkPago, ENT_QUOTES, 'UTF-8') . '" style="display:inline-block;background:#0E7490;color:#ffffff;text-decoration:none;padding:13px 28px;border-radius:10px;font-weight:700;font-size:15px;">Pagar ahora con Wompi</a>'
                . '</p>'
                . '<p style="font-size:12.5px;color:#64748b;">Si el botón no abre, copia y pega este enlace en tu navegador:<br>' . htmlspecialchars($linkPago, ENT_QUOTES, 'UTF-8') . '</p>';

            $notif = new NotificacionService();
            $resEmail = $notif->enviarCorreo($correoCliente, 'Enlace de pago de tu reserva #' . $reservaId . ' — Brisa & Destino', $html);
            $emailSent = !empty($resEmail['ok']);
            $emailMsg = (string) ($resEmail['message'] ?? '');
        }

        return $this->response->setJSON([
            'ok' => true,
            'referencia' => $intento['referencia'],
            'link_pago' => $linkPago,
            'email_sent' => $emailSent,
            'message' => $emailSent
                ? 'Enlace de pago Wompi generado y enviado al correo ' . $correoCliente . '.'
                : 'Enlace de pago Wompi generado correctamente. ' . ($emailMsg ? '(' . $emailMsg . ')' : 'Puedes copiarlo y enviarlo al cliente.'),
        ]);
    }

    /**
     * Verifica manualmente el estado de la última transacción Wompi de una reserva.
     */
    public function verificarPago($reservaId)
    {
        if (!$this->tienePermiso()) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        }

        $pago = $this->wompiModel->obtenerUltimoPagoReserva((int) $reservaId);
        if (!$pago) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Esta reserva aún no tiene un enlace de pago Wompi generado.']);
        }

        if (empty($pago['wompi_tx_id'])) {
            return $this->response->setJSON([
                'ok' => true,
                'estado' => $pago['estado'],
                'message' => 'El enlace está en estado ' . $pago['estado'] . '. Aún no se ha registrado una transacción completada en Wompi.',
            ]);
        }

        $service = new WompiService();
        $consulta = $service->consultarTransaccion($pago['wompi_tx_id']);
        if (!$consulta['ok']) {
            return $this->response->setJSON(['ok' => false, 'message' => $consulta['message']]);
        }

        $res = $service->procesarTransaccion($consulta['data']);
        return $this->response->setJSON([
            'ok' => true,
            'estado' => $res['status'] ?? $pago['estado'],
            'message' => 'Estado verificado en Wompi: ' . ($res['status'] ?? $pago['estado']),
        ]);
    }
}
