<?php

namespace App\Controllers;

use App\Models\ReservaTuristicaModel;
use App\Models\ClientesModel;
use App\Models\PaqueteModel;
use App\Models\DetallespermisosModel;
use App\Models\GuiaModel;
use Dompdf\Dompdf;
use App\Models\ConfiguracionModel;
use App\Models\WompiModel;
use App\Libraries\NotificacionService;


class AdminReservaTuristica extends BaseController
{
    protected $reservarModel, $empresa, $facturaModel, $clienteModel, $paqueteModel, $guiaModel, $permisos;

    public function __construct()
    {
        $this->reservarModel = new ReservaTuristicaModel();
        $this->clienteModel = new ClientesModel();
        $this->paqueteModel = new PaqueteModel();
        $this->guiaModel = new GuiaModel();
        $this->permisos = new DetallespermisosModel();
        $this->empresa = new ConfiguracionModel();
    }
    // vista reservar
    public function viewReservar()
    {
        $session = session();
        if (!$session->get('activo')) {
            return redirect()->to(base_url('login'));
        }

        $wompiModel = new WompiModel();
        $cfgWompi = $wompiModel->obtenerConfig(true);
        $data['wompi_activo'] = !empty($cfgWompi['activo']) && !empty($cfgWompi['public_key']) && !empty($cfgWompi['integrity_secret']);

        $data['reservas'] = $this->reservarModel->findAll();
        $data['clientes'] = $this->clienteModel->where('estado', 1)->findAll();
        $data['paquetes'] = $this->paqueteModel->where('estado', 1)->findAll();
        $data['guias'] = $this->guiaModel->where('estado', 1)->findAll();

        $userId = $session->get('idUsuario');
        $permissions = $this->permisos->where('id_usuarios', $userId)->findAll();
        $data['permissions'] = array_column($permissions, 'id_permisos');

        if (in_array(5, $data['permissions']) || strtolower((string) $session->get('rol')) === 'administrador') {
            echo view('layout/admin/head');
            echo view('layout/admin/nabvar');
            echo view('layout/admin/aside');
            echo view('layout/reservas/reservar/reservar', $data);
            echo view('layout/admin/footer');
        } else {
            echo view('layout/usuario/no_permisos');
        }
    }

    // listar
    public function listar()
    {
        $session = session();
        if (!$session->get('activo')) {
            return redirect()->to(base_url('login'));
        }

        $wompiModel = new WompiModel();
        $pagosMap = $wompiModel->listarPagosPorReservas();
        $reservas = $this->reservarModel->orderBy('id', 'DESC')->findAll();

        foreach ($reservas as &$reserva) {
            $cli = $this->clienteModel->find($reserva['cliente_id']);
            $paq = $this->paqueteModel->find($reserva['paquete_id']);
            $reserva['cliente_nombre'] = $cli ? trim(($cli['nombre'] ?? '') . ' ' . ($cli['apellidos'] ?? '')) : 'Cliente eliminado';
            $reserva['cliente_correo'] = $cli['correo'] ?? '';
            $reserva['paquete_nombre'] = $paq ? ($paq['nombre_paquete'] ?? 'Sin paquete') : 'Paquete eliminado';
            if (!empty($reserva['guia_id'])) {
                $guia = $this->guiaModel->find($reserva['guia_id']);
                $reserva['guia_nombre'] = $guia ? $guia['nombre'] : 'Sin Guía';
            } else {
                $reserva['guia_nombre'] = 'Sin Guía';
            }
            $reserva['pago_wompi'] = $pagosMap[(int) $reserva['id']] ?? null;
        }

        $userId = $session->get('idUsuario');
        $permissions = $this->permisos->where('id_usuarios', $userId)->findAll();
        $data['permissions'] = array_column($permissions, 'id_permisos');

        if (in_array(5, $data['permissions']) || strtolower((string) $session->get('rol')) === 'administrador') {
            $guias = $this->guiaModel->where('estado', 1)->findAll();
            echo view('layout/admin/head');
            echo view('layout/admin/nabvar');
            echo view('layout/admin/aside');
            echo view('layout/reservas/reservar/listar', ['reservas' => $reservas, 'guias' => $guias]);
            echo view('layout/admin/footer');
        } else {
            echo view('layout/usuario/no_permisos');
        }
    }
    // reservar
    public function crear()
    {
        $data['clientes'] = $this->clienteModel->findAll();
        $data['paquetes'] = $this->paqueteModel->findAll();
        $data['guias'] = $this->guiaModel->findAll();

        echo view('reservas/listar', $data);
    }
    // ventas de las reservas (presencial o llamada, con opción de link Wompi o pago inmediato)
    public function store()
    {
        if (!session()->get('activo')) {
            return $this->response->setStatusCode(401)->setJSON(['success' => false, 'message' => 'Sesión expirada.']);
        }

        $clienteId = (int) $this->request->getPost('cliente_id');
        $paqueteId = (int) $this->request->getPost('paquete_id');
        $guiaRaw = $this->request->getPost('guia_id');
        $guiaId = is_numeric($guiaRaw) ? (int) $guiaRaw : 0;
        $fechaReserva = trim((string) $this->request->getPost('fecha_reserva'));
        $tipoPago = strtolower(trim((string) $this->request->getPost('tipo_pago'))); // contado | abono
        $modalidad = strtolower(trim((string) $this->request->getPost('modalidad_cobro'))); // wompi | presencial
        if (!in_array($modalidad, ['wompi', 'presencial'], true)) {
            $modalidad = 'presencial';
        }
        $metodoPresencial = trim((string) $this->request->getPost('metodo_presencial')) ?: 'Efectivo';
        $enviarFacturaEmail = $this->request->getPost('enviar_factura') !== '0';

        if ($clienteId <= 0 || $paqueteId <= 0 || $fechaReserva === '') {
            return $this->response->setJSON(['success' => false, 'message' => 'Completa cliente, paquete y fecha de reserva.']);
        }
        if (!in_array($tipoPago, ['contado', 'abono'], true)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Selecciona el tipo de pago (Contado o Abono).']);
        }

        $paquete = $this->paqueteModel->find($paqueteId);
        $cliente = $this->clienteModel->find($clienteId);
        if (!$paquete || !$cliente) {
            return $this->response->setJSON(['success' => false, 'message' => 'Cliente o paquete no válido.']);
        }

        $costoPost = (float) $this->request->getPost('valor');
        $costo = $costoPost > 0 ? $costoPost : (float) ($paquete['costo'] ?? 0);
        if ($costo <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'El paquete no tiene un costo válido.']);
        }

        if ($tipoPago === 'contado') {
            $montoAhora = $costo;
        } else {
            $montoAhora = (float) $this->request->getPost('abono');
            if ($montoAhora <= 0) {
                return $this->response->setJSON(['success' => false, 'message' => 'Ingresa un valor de abono mayor a $0.']);
            }
            if ($montoAhora > $costo) {
                return $this->response->setJSON(['success' => false, 'message' => 'El abono no puede ser mayor que el costo del paquete.']);
            }
        }

        $wompiModel = new WompiModel();
        if ($modalidad === 'wompi') {
            $cfgWompi = $wompiModel->obtenerConfig(true);
            if (empty($cfgWompi['activo']) || empty($cfgWompi['public_key']) || empty($cfgWompi['integrity_secret'])) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'La pasarela Wompi no está activa. Configúrala en Administración > Pasarela Wompi o selecciona "Pago recibido en oficina".',
                ]);
            }
            if ($montoAhora < 1500) {
                return $this->response->setJSON(['success' => false, 'message' => 'El valor mínimo para generar un enlace Wompi es de $1.500 COP.']);
            }
        }

        // Si paga por Wompi, el abono queda en 0 hasta que Wompi confirme el depósito.
        // Si paga en oficina (presencial), se acredita inmediatamente.
        $abonoInicial = ($modalidad === 'wompi') ? 0.0 : $montoAhora;

        $data = [
            'cliente_id' => $clienteId,
            'paquete_id' => $paqueteId,
            'guia_id' => $guiaId,
            'fecha_reserva' => $fechaReserva,
            'costo' => $costo,
            'estado' => 'Reservado',
            'abono' => $abonoInicial,
        ];

        $this->reservarModel->insert($data);
        $reservaId = (int) $this->reservarModel->getInsertID();

        $correoCliente = trim((string) ($cliente['correo'] ?? ''));
        $nombreCliente = trim(($cliente['nombre'] ?? '') . ' ' . ($cliente['apellidos'] ?? ''));
        $nombrePaquete = (string) ($paquete['nombre_paquete'] ?? ('Reserva #' . $reservaId));
        $linkPago = null;
        $emailSent = false;

        if ($modalidad === 'wompi') {
            $intento = $wompiModel->crearIntentoPago($reservaId, $montoAhora, $correoCliente);
            $linkPago = base_url('pagar/' . $intento['referencia']);

            if ($correoCliente !== '') {
                $montoFmt = '$' . number_format($montoAhora, 0, ',', '.') . ' COP';
                $totalFmt = '$' . number_format($costo, 0, ',', '.') . ' COP';
                $saldoDespues = max(0, $costo - $montoAhora);
                $etiquetaTipo = $tipoPago === 'contado' ? 'Pago total (Contado)' : 'Abono inicial';

                $html = '<p>Hola <strong>' . htmlspecialchars($nombreCliente ?: 'Cliente', ENT_QUOTES, 'UTF-8') . '</strong>,</p>'
                    . '<p>Hemos registrado tu reserva <strong>#' . $reservaId . '</strong> en <strong>Brisa &amp; Destino</strong>. Aquí tienes tu enlace seguro de pago con <strong>Wompi</strong> (PSE, Nequi, Bancolombia o Tarjeta):</p>'
                    . '<div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;padding:14px 18px;margin:16px 0;">'
                    . '<div><strong>Paquete turístico:</strong> ' . htmlspecialchars($nombrePaquete, ENT_QUOTES, 'UTF-8') . '</div>'
                    . '<div><strong>Fecha de reserva:</strong> ' . htmlspecialchars($fechaReserva, ENT_QUOTES, 'UTF-8') . '</div>'
                    . '<div><strong>Valor total del paquete:</strong> ' . $totalFmt . '</div>'
                    . '<div><strong>Modalidad:</strong> ' . $etiquetaTipo . '</div>'
                    . '<div><strong>Valor a pagar en este enlace:</strong> <span style="color:#0B4F6C;font-size:17px;font-weight:700;">' . $montoFmt . '</span></div>'
                    . ($saldoDespues > 0 ? '<div><strong>Saldo restante luego de este abono:</strong> $' . number_format($saldoDespues, 0, ',', '.') . ' COP</div>' : '')
                    . '<div><strong>Referencia:</strong> <code>' . htmlspecialchars($intento['referencia'], ENT_QUOTES, 'UTF-8') . '</code></div>'
                    . '</div>'
                    . '<p style="text-align:center;margin:22px 0;">'
                    . '<a href="' . htmlspecialchars($linkPago, ENT_QUOTES, 'UTF-8') . '" style="display:inline-block;background:#0E7490;color:#ffffff;text-decoration:none;padding:13px 28px;border-radius:10px;font-weight:700;font-size:15px;">Pagar ahora con Wompi</a>'
                    . '</p>'
                    . '<p style="font-size:12.5px;color:#64748b;">Una vez aprobado tu pago, recibirás automáticamente tu factura PDF actualizada.</p>';

                $notif = new NotificacionService();
                $resMail = $notif->enviarCorreo($correoCliente, 'Enlace de pago (' . $etiquetaTipo . ') — Reserva #' . $reservaId . ' | Brisa & Destino', $html);
                $emailSent = !empty($resMail['ok']);
            }

            return $this->response->setJSON([
                'success' => true,
                'reserva_id' => $reservaId,
                'modalidad' => 'wompi',
                'link_pago' => $linkPago,
                'email_sent' => $emailSent,
                'message' => $emailSent
                    ? 'Reserva #' . $reservaId . ' creada y enlace de pago Wompi enviado al correo ' . $correoCliente . '.'
                    : 'Reserva #' . $reservaId . ' creada y enlace de pago Wompi generado (puedes copiarlo y enviarlo al cliente).',
            ]);
        }

        // Pago presencial recibido en oficina: registrar en historial de pagos y enviar Factura PDF
        $wompiModel->registrarPagoHistorial(
            $reservaId,
            $montoAhora,
            $tipoPago === 'contado' ? 'contado' : 'abono',
            $metodoPresencial,
            null,
            $tipoPago === 'contado' ? 'Pago total presencial' : 'Abono inicial presencial'
        );

        if ($enviarFacturaEmail && $correoCliente !== '') {
            $doc = $this->construirPdfFactura($reservaId);
            $saldo = max(0, $costo - $montoAhora);
            $html = '<p>Hola <strong>' . htmlspecialchars($nombreCliente ?: 'Cliente', ENT_QUOTES, 'UTF-8') . '</strong>,</p>'
                . '<p>Hemos registrado tu reserva <strong>#' . $reservaId . '</strong> y tu pago presencial en <strong>Brisa &amp; Destino</strong>:</p>'
                . '<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:14px 18px;margin:16px 0;">'
                . '<div><strong>Paquete:</strong> ' . htmlspecialchars($nombrePaquete, ENT_QUOTES, 'UTF-8') . '</div>'
                . '<div><strong>Método:</strong> ' . htmlspecialchars($metodoPresencial, ENT_QUOTES, 'UTF-8') . '</div>'
                . '<div><strong>Valor pagado ahora:</strong> <strong style="color:#15803d;">$' . number_format($montoAhora, 0, ',', '.') . ' COP</strong></div>'
                . '<div><strong>Saldo pendiente:</strong> ' . ($saldo > 0 ? '$' . number_format($saldo, 0, ',', '.') . ' COP' : '<strong style="color:#15803d;">Pagado 100%</strong>') . '</div>'
                . '</div>'
                . '<p>Adjunto encontrarás tu <strong>Factura PDF</strong>.</p>';
            $atts = $doc ? [['name' => $doc['filename'], 'content' => $doc['pdf'], 'mime' => 'application/pdf']] : [];
            $notif = new NotificacionService();
            $resMail = $notif->enviarCorreo($correoCliente, 'Factura de tu reserva #' . $reservaId . ' — Brisa & Destino', $html, null, true, $atts);
            $emailSent = !empty($resMail['ok']);
        }

        return $this->response->setJSON([
            'success' => true,
            'reserva_id' => $reservaId,
            'modalidad' => 'presencial',
            'email_sent' => $emailSent,
            'factura_url' => base_url('reservas/generarFactura/' . $reservaId),
            'message' => 'Reserva #' . $reservaId . ' registrada correctamente' . ($emailSent ? ' y factura PDF enviada a ' . $correoCliente . '.' : '.'),
        ]);
    }
    
    // actualizar estado concactado
    public function actualizarEstado()
    {
        $id = $this->request->getPost('id');
        $estado = $this->request->getPost('estado');

        $this->reservarModel->update($id, ['estado' => $estado]);

        return $this->response->setJSON(['success' => true, 'message' => 'Estado actualizado correctamente.']);
    }
    // anular venta
    public function anular($id)
    {
        $this->reservarModel->update($id, ['estado' => 'Anulada']);
        return redirect()->to(base_url('reservas/hotel'));
    }
    // restaurar
    public function restaurar($id)
    {
        $this->reservarModel->update($id, ['estado' => 'Reservado']);
        return redirect()->to(base_url('reservas/hotel'));
    }
    // abonar presencial (oficina / transferencia / datáfono) con historial y factura PDF opcional
    public function abonar()
    {
        if (!session()->get('activo')) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'error' => 'Sesión expirada.']);
        }

        $reserva_id = (int) $this->request->getPost('reserva_id');
        $abono = (float) $this->request->getPost('abono');
        $metodo = trim((string) $this->request->getPost('metodo_pago')) ?: 'Efectivo';
        $nota = trim((string) $this->request->getPost('nota'));
        $notificar = $this->request->getPost('enviar_factura') !== '0';

        $reserva = $this->reservarModel->find($reserva_id);
        if (!$reserva) {
            return $this->response->setJSON(['ok' => false, 'error' => 'Reserva no encontrada.']);
        }

        $deudaActual = max(0, (float) $reserva['costo'] - (float) $reserva['abono']);
        if ($abono <= 0) {
            return $this->response->setJSON(['ok' => false, 'error' => 'Ingresa un valor mayor a $0.']);
        }
        if ($abono > $deudaActual + 0.01) {
            return $this->response->setJSON(['ok' => false, 'error' => 'El abono no puede ser mayor a la deuda ($' . number_format($deudaActual, 0, ',', '.') . ').']);
        }

        $nuevo_abono = min((float) $reserva['costo'], (float) $reserva['abono'] + $abono);
        $saldoRestante = max(0, (float) $reserva['costo'] - $nuevo_abono);

        $this->reservarModel->update($reserva_id, ['abono' => $nuevo_abono]);

        $wompiModel = new WompiModel();
        $wompiModel->registrarPagoHistorial(
            $reserva_id,
            $abono,
            $saldoRestante <= 0 ? 'saldo' : 'abono',
            $metodo,
            null,
            $nota !== '' ? $nota : ($saldoRestante <= 0 ? 'Pago de saldo restante' : 'Abono parcial presencial')
        );

        $emailSent = false;
        if ($notificar) {
            $cliente = $this->clienteModel->find($reserva['cliente_id']);
            $correo = trim((string) ($cliente['correo'] ?? ''));
            if ($correo !== '') {
                $doc = $this->construirPdfFactura($reserva_id);
                $nombreCli = trim(($cliente['nombre'] ?? '') . ' ' . ($cliente['apellidos'] ?? ''));
                $html = '<p>Hola <strong>' . htmlspecialchars($nombreCli ?: 'Cliente', ENT_QUOTES, 'UTF-8') . '</strong>,</p>'
                    . '<p>Confirmamos que hemos recibido tu pago para la reserva <strong>#' . $reserva_id . '</strong> en <strong>Brisa &amp; Destino</strong>:</p>'
                    . '<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:14px 18px;margin:16px 0;">'
                    . '<div><strong>Método de pago:</strong> ' . htmlspecialchars($metodo, ENT_QUOTES, 'UTF-8') . '</div>'
                    . '<div><strong>Valor recibido ahora:</strong> <strong style="color:#15803d;">$' . number_format($abono, 0, ',', '.') . ' COP</strong></div>'
                    . '<div><strong>Total abonado:</strong> $' . number_format($nuevo_abono, 0, ',', '.') . ' COP</div>'
                    . '<div><strong>Saldo pendiente:</strong> ' . ($saldoRestante > 0 ? '$' . number_format($saldoRestante, 0, ',', '.') . ' COP' : '<strong style="color:#15803d;">Pagado 100%</strong>') . '</div>'
                    . '</div>'
                    . '<p>Adjunto encontrarás tu <strong>Factura PDF actualizada</strong> con el historial de pagos.</p>';
                $atts = $doc ? [['name' => $doc['filename'], 'content' => $doc['pdf'], 'mime' => 'application/pdf']] : [];
                $notif = new NotificacionService();
                $resMail = $notif->enviarCorreo($correo, 'Comprobante de pago y Factura — Reserva #' . $reserva_id . ' | Brisa & Destino', $html, null, true, $atts);
                $emailSent = !empty($resMail['ok']);
            }
        }

        return $this->response->setJSON([
            'ok' => true,
            'success' => 'Pago registrado correctamente' . ($emailSent ? ' y factura PDF enviada al correo del cliente.' : '.'),
            'email_sent' => $emailSent,
        ]);
    }


    private function construirPdfFactura(int $reservaId): ?array
    {
        $reserva = $this->reservarModel->find($reservaId);
        if (!$reserva) {
            return null;
        }
        $wompiModel = new WompiModel();
        $reserva['empresa'] = $this->empresa->find();
        $reserva['cliente'] = $this->clienteModel->find($reserva['cliente_id']);
        $reserva['paquete'] = $this->paqueteModel->find($reserva['paquete_id']);
        $reserva['state'] = $reserva['estado'];
        $reserva['pago_wompi'] = $wompiModel->obtenerUltimoPagoReserva($reservaId);
        $reserva['historial_pagos'] = $wompiModel->listarHistorialPagosReserva($reservaId);

        if (!empty($reserva['guia_id'])) {
            $reserva['guia'] = $this->guiaModel->find($reserva['guia_id']);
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

        return [
            'pdf' => $dompdf->output(),
            'filename' => 'factura_reserva_' . $reservaId . '.pdf',
            'reserva' => $reserva,
        ];
    }

    // generar factura
    public function generarFactura($reservaId)
    {
        $doc = $this->construirPdfFactura((int) $reservaId);
        if (!$doc) {
            return $this->response->setStatusCode(404)->setBody('Reserva no encontrada.');
        }

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'inline; filename="' . $doc['filename'] . '"')
            ->setBody($doc['pdf']);
    }

    // enviar factura PDF adjunta por correo con mensaje personalizado
    public function enviarFacturaCorreo()
    {
        if (!session()->get('activo')) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'message' => 'Sesión expirada.']);
        }

        $reservaId = (int) $this->request->getPost('reserva_id');
        $correo = trim((string) $this->request->getPost('correo'));
        $asunto = trim((string) $this->request->getPost('asunto'));
        $mensaje = trim((string) $this->request->getPost('mensaje'));

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Ingresa un correo de destino válido.']);
        }

        $doc = $this->construirPdfFactura($reservaId);
        if (!$doc) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Reserva no encontrada.']);
        }

        $asuntoFinal = $asunto !== '' ? $asunto : ('Factura de tu reserva #' . $reservaId . ' — Brisa & Destino');
        $cuerpoHtml = '<div style="white-space:pre-line;line-height:1.7;">'
            . nl2br(htmlspecialchars($mensaje !== '' ? $mensaje : 'Adjuntamos la factura en PDF de tu reserva en Brisa & Destino.', ENT_QUOTES, 'UTF-8'))
            . '</div>'
            . '<div style="margin-top:16px;padding:12px 14px;background:#f0f9ff;border:1px solid #bae6fd;border-radius:8px;font-size:13px;color:#0B4F6C;">'
            . '<strong>Adjunto:</strong> ' . htmlspecialchars($doc['filename'], ENT_QUOTES, 'UTF-8') . '</div>';

        $notif = new NotificacionService();
        $res = $notif->enviarCorreo($correo, $asuntoFinal, $cuerpoHtml, null, true, [[
            'name' => $doc['filename'],
            'content' => $doc['pdf'],
            'mime' => 'application/pdf',
        ]]);

        return $this->response->setJSON([
            'ok' => !empty($res['ok']),
            'message' => !empty($res['ok'])
                ? 'Factura PDF enviada correctamente a ' . $correo . '.'
                : ($res['message'] ?? 'No se pudo enviar la factura por correo.'),
        ]);
    }

    // asignar o cambiar guía a una reserva existente (incluso ya pagada)
    public function asignarGuia()
    {
        if (!session()->get('activo')) {
            return $this->response->setStatusCode(401)->setJSON(['ok' => false, 'message' => 'Sesión expirada.']);
        }

        $reservaId = (int) $this->request->getPost('reserva_id');
        $guiaId = (int) $this->request->getPost('guia_id');
        $notificar = $this->request->getPost('notificar_cliente') === '1';

        $reserva = $this->reservarModel->find($reservaId);
        if (!$reserva) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Reserva no encontrada.']);
        }

        $ok = $this->reservarModel->update($reservaId, ['guia_id' => $guiaId]);
        if (!$ok) {
            return $this->response->setJSON(['ok' => false, 'message' => 'No se pudo actualizar el guía.']);
        }

        $guiaNombre = 'Sin Guía';
        if ($guiaId > 0) {
            $g = $this->guiaModel->find($guiaId);
            if ($g) {
                $guiaNombre = (string) $g['nombre'];
            }
        }

        $emailSent = false;
        if ($notificar) {
            $cliente = $this->clienteModel->find($reserva['cliente_id']);
            $correo = trim((string) ($cliente['correo'] ?? ''));
            if ($correo !== '') {
                $doc = $this->construirPdfFactura($reservaId);
                $nombreCli = trim(($cliente['nombre'] ?? '') . ' ' . ($cliente['apellidos'] ?? ''));
                $html = '<p>Hola <strong>' . htmlspecialchars($nombreCli ?: 'Cliente', ENT_QUOTES, 'UTF-8') . '</strong>,</p>'
                    . '<p>Te informamos que hemos actualizado el guía turístico asignado a tu reserva <strong>#' . $reservaId . '</strong> en <strong>Brisa &amp; Destino</strong>:</p>'
                    . '<div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;padding:12px 16px;margin:14px 0;">'
                    . '<strong>Guía asignado:</strong> ' . htmlspecialchars($guiaNombre, ENT_QUOTES, 'UTF-8')
                    . '</div>'
                    . '<p>Adjunto encontrarás tu factura PDF actualizada con esta información.</p>';

                $notif = new NotificacionService();
                $atts = $doc ? [['name' => $doc['filename'], 'content' => $doc['pdf'], 'mime' => 'application/pdf']] : [];
                $resEmail = $notif->enviarCorreo($correo, 'Guía asignado a tu reserva #' . $reservaId . ' — Brisa & Destino', $html, null, true, $atts);
                $emailSent = !empty($resEmail['ok']);
            }
        }

        return $this->response->setJSON([
            'ok' => true,
            'guia_nombre' => $guiaNombre,
            'email_sent' => $emailSent,
            'message' => 'Guía actualizado a "' . $guiaNombre . '"' . ($emailSent ? ' y factura actualizada enviada al correo del cliente.' : '.'),
        ]);
    }
}
