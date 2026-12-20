<?php

namespace App\Controllers;

use App\Libraries\NotificacionService;
use App\Models\ReservaModel;
use App\Models\DetallespermisosModel;
use App\Models\DestinoModel;
use App\Models\PaqueteModel;
use App\Models\OfertaModel;

class AdminReservas extends BaseController
{
    protected $reservaModel, $permisos, $destinoModel, $paqueteModel;

    public function __construct()
    {
        $this->paqueteModel = new PaqueteModel();
        $this->reservaModel = new ReservaModel();
        $this->permisos = new DetallespermisosModel();
        $this->destinoModel = new DestinoModel();
        $this->asegurarColumnaTelefono();
    }

    private function asegurarColumnaTelefono(): void
    {
        try {
            $db = \Config\Database::connect();
            $col = $db->query("SHOW COLUMNS FROM `reservas` LIKE 'telefono'")->getRowArray();
            if ($col && stripos((string) ($col['Type'] ?? ''), 'varchar') === false) {
                $db->query("ALTER TABLE `reservas` MODIFY `telefono` VARCHAR(25) NOT NULL");
            }
        } catch (\Throwable $e) {
            log_message('error', 'Error asegurando reservas.telefono varchar: ' . $e->getMessage());
        }
    }

    public function reservasView()
    {
        $session = session();
        if (!$session->get('activo')) {
            return redirect()->to(base_url('login'));
        }
        $userId = $session->get('idUsuario');

        $permissions = $this->permisos->where('id_usuarios', $userId)->findAll();
        $data['permissions'] = array_column($permissions, 'id_permisos');

        if (in_array(11, $data['permissions']) || strtolower((string) $session->get('rol')) === 'administrador') {
            $reservas = $this->reservaModel->getReservasWithDestino();
            $ofertaModel = new OfertaModel();
            $data['reservas'] = $reservas;
            $data['ofertasActivas'] = $ofertaModel->where('estado', 'Aplicado')->findAll();

            echo view('layout/admin/head');
            echo view('layout/admin/nabvar');
            echo view('layout/admin/aside');
            echo view('layout/reservas/reservas', $data);
            echo view('layout/admin/footer');
        } else {
            echo view('layout/usuario/no_permisos');
        }
    }

    // actualizar estado de reserva + notificación por correo editable
    public function update()
    {
        $id = (int) $this->request->getPost('id');
        $estado = trim((string) $this->request->getPost('estado'));
        $asuntoPersonalizado = trim((string) $this->request->getPost('asunto'));
        $mensajePersonalizado = trim((string) $this->request->getPost('mensaje'));
        $destinoNombre = trim((string) $this->request->getPost('destino_nombre'));

        $reserva = $this->reservaModel->find($id);
        if (!$reserva) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Reserva no encontrada.'
            ]);
        }

        $result = $this->reservaModel->update($id, ['estado' => $estado]);
        if (!$result) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Error al actualizar el estado de la reserva.'
            ]);
        }

        $emailSent = false;
        $emailMsg = '';
        if (!empty($reserva['correo'])) {
            $notif = new NotificacionService();
            $nombre = trim(($reserva['nombre'] ?? '') . ' ' . ($reserva['apellidos'] ?? ''));
            $asunto = $asuntoPersonalizado !== ''
                ? $asuntoPersonalizado
                : 'Actualización de tu solicitud de reserva — Brisa & Destino';

            $bloqueResumen = '<div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;padding:12px 16px;margin-bottom:14px;">'
                . '<div style="font-size:14.5px;font-weight:700;color:#0B4F6C;">'
                . 'Paquete / Destino: ' . htmlspecialchars($destinoNombre !== '' ? $destinoNombre : ('#' . ($reserva['destino'] ?? '')), ENT_QUOTES, 'UTF-8')
                . '</div>'
                . '<div style="font-size:12.5px;color:#334155;margin-top:4px;">'
                . '<strong>Estado actual:</strong> ' . htmlspecialchars($estado, ENT_QUOTES, 'UTF-8')
                . '</div></div>';

            if ($mensajePersonalizado !== '') {
                $cuerpoHtml = $bloqueResumen . '<div style="white-space:pre-line;line-height:1.7;">' . nl2br(htmlspecialchars($mensajePersonalizado, ENT_QUOTES, 'UTF-8')) . '</div>';
            } else {
                $cuerpoHtml = $bloqueResumen . '<p>Hola <strong>' . htmlspecialchars($nombre ?: 'Viajero', ENT_QUOTES, 'UTF-8') . '</strong>, el estado de tu reserva en <strong>Brisa &amp; Destino</strong> ahora es: <strong>' . htmlspecialchars($estado, ENT_QUOTES, 'UTF-8') . '</strong>.</p>';
            }

            $resEmail = $notif->enviarCorreo($reserva['correo'], $asunto, $cuerpoHtml);
            $emailSent = !empty($resEmail['ok']);
            $emailMsg = (string) ($resEmail['message'] ?? '');
        }

        return $this->response->setJSON([
            'success' => true,
            'email_sent' => $emailSent,
            'message' => $emailSent
                ? 'Estado actualizado a "' . $estado . '" y correo enviado a ' . $reserva['correo'] . '.'
                : 'Estado actualizado a "' . $estado . '". ' . ($emailMsg ?: ''),
        ]);
    }
}
