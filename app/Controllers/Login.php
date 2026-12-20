<?php
namespace App\Controllers;
use App\Models\UsuariosModel;
use App\Libraries\NotificacionService;

class Login extends BaseController
{

    protected $usuario; 

    public function __construct() {
        $this->usuario = new UsuariosModel();
    }
      // login
    public function login(){
        echo view('layout/login/login');
    }
    // validar
    public function validar()
    {
        $correo = $this->request->getPost('correo');
        $clave = $this->request->getPost('password');

        $data = $this->usuario->where('correo', $correo)->first();

        if (!empty($data) && hash('sha256', $clave) === $data['clave']) {
            $dato = [
                'idUsuario' => $data['id'],
                'nombre' => $data['nombre'],
                'apellido' => $data['apellidos'],
                'rol' => $data['rol'],
                'activo' => true,
            ];
            $session = session();
            $session->set($dato);
            $msg = array('ok' => true, 'post' => 'Logueado.');
        }else{
            $msg = array('ok' => false, 'post' => 'Usuario o contraseña incorrecta');
        }
        echo json_encode($msg, JSON_UNESCAPED_UNICODE);
        die();
    }
    public function recuperar()
    {
        $correo = trim((string) $this->request->getPost('correo'));
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Ingresa un correo electrónico válido.']);
        }

        $user = $this->usuario->where('correo', $correo)->where('estado', 1)->first();
        if (!$user) {
            return $this->response->setJSON(['ok' => false, 'message' => 'No existe un usuario activo registrado con ese correo.']);
        }

        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
        $nuevaClave = '';
        for ($i = 0; $i < 10; $i++) {
            $nuevaClave .= $chars[random_int(0, strlen($chars) - 1)];
        }

        $claveAnterior = $user['clave'];
        $nuevoHash = hash('sha256', $nuevaClave);
        $this->usuario->update($user['id'], ['clave' => $nuevoHash]);

        $nombre = trim(($user['nombre'] ?? '') . ' ' . ($user['apellidos'] ?? ''));
        $html = '<p>Hola <strong>' . htmlspecialchars($nombre ?: 'Usuario', ENT_QUOTES, 'UTF-8') . '</strong>,</p>' .
            '<p>Recibimos una solicitud para restaurar la contraseña de tu cuenta en <strong>Brisa &amp; Destino</strong>.</p>' .
            '<div style="background:#f0f9ff;border:1px solid #bae6fd;border-radius:10px;padding:14px 18px;margin:16px 0;text-align:center;">' .
            '<div style="font-size:12px;color:#0B4F6C;text-transform:uppercase;letter-spacing:0.6px;margin-bottom:4px;">Tu nueva contraseña temporal</div>' .
            '<div style="font-size:22px;font-weight:700;color:#083344;letter-spacing:1.5px;">' . htmlspecialchars($nuevaClave, ENT_QUOTES, 'UTF-8') . '</div>' .
            '</div>' .
            '<p>Te recomendamos iniciar sesión y <strong>cambiar esta contraseña desde tu Perfil</strong> por seguridad.</p>';

        $notif = new NotificacionService();
        $envio = $notif->enviarCorreo($correo, 'Restauración de contraseña — Brisa & Destino', $html);

        if (empty($envio['ok'])) {
            // Revertir la contraseña si el correo no se pudo enviar
            $this->usuario->update($user['id'], ['clave' => $claveAnterior]);
            return $this->response->setJSON([
                'ok' => false,
                'message' => 'No se pudo enviar el correo de recuperación: ' . ($envio['message'] ?? 'Verifica la configuración de correo en Administración.'),
            ]);
        }

        return $this->response->setJSON([
            'ok' => true,
            'message' => 'Hemos enviado una nueva contraseña temporal a ' . $correo . '. Revisa tu bandeja de entrada o spam.',
        ]);
    }

    public function logout() {
        $session = session();
        $session->destroy();
        return redirect()->to( base_url( 'login' ) );
    }
}
