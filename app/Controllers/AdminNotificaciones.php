<?php

namespace App\Controllers;

use App\Libraries\NotificacionService;
use App\Models\DetallespermisosModel;
use App\Models\NotificacionConfigModel;

class AdminNotificaciones extends BaseController
{
    protected NotificacionConfigModel $configModel;
    protected DetallespermisosModel $permisos;

    public function __construct()
    {
        $this->configModel = new NotificacionConfigModel();
        $this->permisos = new DetallespermisosModel();
    }

    private function tienePermiso(): bool
    {
        $session = session();
        if (!$session->get('activo')) {
            return false;
        }
        $userId = $session->get('idUsuario');
        $rol = strtolower((string) $session->get('rol'));
        if ($rol === 'administrador') {
            return true;
        }
        $permissions = $this->permisos->where('id_usuarios', $userId)->findAll();
        $ids = array_column($permissions, 'id_permisos');
        return in_array(3, $ids);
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
        echo view('layout/notificaciones/notificaciones');
        echo view('layout/admin/footer');
    }

    public function listarCorreos()
    {
        if (!$this->tienePermiso()) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        }
        $cuentas = $this->configModel->listarCorreos();
        foreach ($cuentas as &$c) {
            $c['has_api_key'] = !empty($c['api_key']);
            $c['has_smtp_pass'] = !empty($c['smtp_pass']);
            $c['api_key'] = '';
            $c['smtp_pass'] = '';
        }
        return $this->response->setJSON(['ok' => true, 'data' => $cuentas]);
    }

    public function guardarCorreo()
    {
        if (!$this->tienePermiso()) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        }

        $id = $this->request->getPost('id');
        $id = ($id !== null && $id !== '') ? (int) $id : null;
        $proveedor = strtolower(trim((string) $this->request->getPost('proveedor')));
        if (!in_array($proveedor, ['brevo', 'resend', 'smtp'], true)) {
            $proveedor = 'brevo';
        }

        $remitenteCorreo = trim((string) $this->request->getPost('remitente_correo'));
        if (!filter_var($remitenteCorreo, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Ingresa un correo remitente válido.']);
        }

        $data = [
            'etiqueta' => trim((string) $this->request->getPost('etiqueta')) ?: strtoupper($proveedor),
            'proveedor' => $proveedor,
            'api_key' => trim((string) $this->request->getPost('api_key')),
            'smtp_host' => trim((string) $this->request->getPost('smtp_host')),
            'smtp_port' => (int) ($this->request->getPost('smtp_port') ?: 587),
            'smtp_user' => trim((string) $this->request->getPost('smtp_user')),
            'smtp_pass' => (string) $this->request->getPost('smtp_pass'),
            'smtp_crypto' => trim((string) $this->request->getPost('smtp_crypto')) ?: 'tls',
            'remitente_correo' => $remitenteCorreo,
            'remitente_nombre' => trim((string) $this->request->getPost('remitente_nombre')) ?: 'BRISA & DESTINO',
            'es_predeterminada' => $this->request->getPost('es_predeterminada') ? 1 : 0,
            'activo' => 1,
        ];

        $savedId = $this->configModel->guardarCorreo($data, $id);
        return $this->response->setJSON([
            'ok' => true,
            'id' => $savedId,
            'message' => $id ? 'Cuenta de correo actualizada correctamente.' : 'Cuenta de correo agregada correctamente.',
        ]);
    }

    public function marcarPredeterminada($id)
    {
        if (!$this->tienePermiso()) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        }
        $ok = $this->configModel->marcarPredeterminada((int) $id);
        return $this->response->setJSON([
            'ok' => $ok,
            'message' => $ok ? 'Cuenta establecida como predeterminada.' : 'No se encontró la cuenta.',
        ]);
    }

    public function eliminarCorreo($id)
    {
        if (!$this->tienePermiso()) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        }
        $ok = $this->configModel->eliminarCorreo((int) $id);
        return $this->response->setJSON([
            'ok' => $ok,
            'message' => $ok ? 'Cuenta eliminada correctamente.' : 'No se pudo eliminar la cuenta.',
        ]);
    }

    public function probarCorreo()
    {
        if (!$this->tienePermiso()) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        }
        $destino = trim((string) $this->request->getPost('correo_prueba'));
        $cuentaId = $this->request->getPost('cuenta_id');
        $cuentaId = ($cuentaId !== null && $cuentaId !== '') ? (int) $cuentaId : null;

        $service = new NotificacionService();
        $html = '<p>¡Hola!</p><p>Este es un <strong>correo de prueba</strong> enviado desde el panel administrativo de <strong>Brisa &amp; Destino</strong>.</p><p>Tu servicio de correo electrónico está configurado y funcionando correctamente.</p>';
        $res = $service->enviarCorreo($destino, 'Correo de prueba — BRISA & DESTINO', $html, $cuentaId);
        return $this->response->setJSON($res);
    }

    public function obtenerSms()
    {
        if (!$this->tienePermiso()) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        }
        $sms = $this->configModel->obtenerSms();
        $sms['has_token'] = !empty($sms['auth_token']);
        $sms['auth_token'] = '';
        return $this->response->setJSON(['ok' => true, 'data' => $sms]);
    }

    public function guardarSms()
    {
        if (!$this->tienePermiso()) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        }
        $data = [
            'proveedor' => 'twilio',
            'account_sid' => trim((string) $this->request->getPost('account_sid')),
            'auth_token' => trim((string) $this->request->getPost('auth_token')),
            'from_number' => trim((string) $this->request->getPost('from_number')),
            'codigo_pais_default' => trim((string) $this->request->getPost('codigo_pais_default')) ?: '+57',
            'activo' => $this->request->getPost('activo') ? 1 : 0,
        ];
        $ok = $this->configModel->guardarSms($data);
        return $this->response->setJSON([
            'ok' => $ok,
            'message' => $ok ? 'Configuración de Twilio SMS guardada correctamente.' : 'No se pudo guardar la configuración SMS.',
        ]);
    }

    public function probarSms()
    {
        if (!$this->tienePermiso()) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Sin permisos']);
        }
        $telefono = trim((string) $this->request->getPost('telefono_prueba'));
        $service = new NotificacionService();
        $res = $service->enviarSms($telefono, 'Hola desde BRISA & DESTINO: Este es un SMS de prueba. Tu integración con Twilio funciona correctamente.', true);
        return $this->response->setJSON($res);
    }
}
