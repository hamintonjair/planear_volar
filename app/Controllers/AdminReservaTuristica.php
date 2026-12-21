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
        // $data['reservas'] = $this->reservaModel->findAll();
        $data['reservas'] = $this->reservarModel->findAll();
        $data['clientes'] = $this->clienteModel->findAll();
        $data['paquetes'] = $this->paqueteModel->findAll();
        $data['guias'] = $this->guiaModel->findAll();

        $session = session();
        $userId = $session->get('idUsuario'); // Obtener el ID del usuario desde la sesión

        $permissions = $this->permisos->where('id_usuarios', $userId)->findAll();

        $data['permissions'] = array_column($permissions, 'id_permisos');
        if (in_array(5, $data['permissions'])) {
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
    // ventas de las reservan
    public function store()
    {
        if ($this->request->getPost('tipo_pago') == 'contado') {
            $costo = $this->request->getPost('valor');
            $abono = $this->request->getPost('valor'); // Asegúrate de que esta variable representa el abono correcto
        } else {
            $abono = $this->request->getPost('abono');
            $costo = $this->request->getPost('valor');
        }
    
        // Validación: Verificar si el abono supera el costo
        if ($abono > $costo) {
            return $this->response->setJSON(['success' => false, 'message' => 'El abono no puede ser mayor que el costo.']);
        }
    
        $data = [
            'cliente_id' => $this->request->getPost('cliente_id'),
            'paquete_id' => $this->request->getPost('paquete_id'),
            'guia_id' => $this->request->getPost('guia_id'),
            'fecha_reserva' => $this->request->getPost('fecha_reserva'),
            'costo' => $costo,
            'estado' => 'Reservado',
            'abono' => $abono,
        ];
    
        $this->reservarModel->insert($data);
    
        return $this->response->setJSON(['success' => true]);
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
    // abonar
    public function abonar()
    {
        $reserva_id = $this->request->getPost('reserva_id');
        $abono = $this->request->getPost('abono');

        // Obtener la reserva actual
        $reserva = $this->reservarModel->find($reserva_id);

        // Validar si el abono es mayor a la deuda actual
        if ($abono > ($reserva['costo'] - $reserva['abono'])) {
            // Retornar un error si el abono es mayor que la deuda
            return $this->response->setJSON(['error' => 'El abono no puede ser mayor a la deuda.']);
        }
        // Calcular el nuevo abono
        $nuevo_abono = $reserva['abono'] + $abono;

        // Actualizar la reserva en la base de datos
        $this->reservarModel->update($reserva_id, ['abono' => $nuevo_abono]);
        // Responder con éxito
        return $this->response->setJSON(['success' => 'Abono registrado correctamente.']);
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
